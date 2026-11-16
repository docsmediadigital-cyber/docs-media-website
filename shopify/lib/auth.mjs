// Shopify Admin API auth via the OAuth client credentials grant.
//
// Shopify issues a 24-hour Admin API token to an app (created in the Dev
// Dashboard) for a store in the same organization:
//   POST https://{shop}/admin/oauth/access_token
//   grant_type=client_credentials&client_id=...&client_secret=...
// There is no refresh token: renewal means repeating that request. This module
// caches the token on disk (owner-only permissions), renews it automatically
// before it expires, and retries once with a fresh token if Shopify answers 401.
//
// Secrets never leave this module: they are not logged, not written to the
// cache, and are scrubbed from error messages.

import { createHash } from "node:crypto";
import { chmod, mkdir, readFile, rename, rm, writeFile } from "node:fs/promises";
import { homedir } from "node:os";
import { dirname, join } from "node:path";

export const DEFAULT_API_VERSION = "2026-10";
/** Renew this long before expiry so no request ever carries a dying token. */
export const DEFAULT_REFRESH_MARGIN_MS = 10 * 60 * 1000;
const SHOP_PATTERN = /^[a-z0-9][a-z0-9-]*\.myshopify\.com$/;
const MAX_ATTEMPTS = 4;

export class ShopifyAuthError extends Error {
  constructor(message, { status, code } = {}) {
    super(message);
    this.name = "ShopifyAuthError";
    this.status = status;
    this.code = code;
  }
}

/** Accepts "ctfb0a-vs", "ctfb0a-vs.myshopify.com" or a full https:// URL. */
export function normalizeShopDomain(input) {
  if (!input) throw new ShopifyAuthError("SHOPIFY_STORE_DOMAIN is not set.");
  let shop = String(input).trim().toLowerCase();
  shop = shop.replace(/^https?:\/\//, "").replace(/\/.*$/, "");
  if (!shop.includes(".")) shop = `${shop}.myshopify.com`;
  if (!SHOP_PATTERN.test(shop)) {
    throw new ShopifyAuthError(
      `"${input}" is not a *.myshopify.com domain. Use the store's myshopify.com address, not a custom domain.`,
    );
  }
  return shop;
}

/**
 * Dev Dashboard client IDs are 32 hex characters and secrets are "shpss_" + 32
 * hex. Catch common paste mistakes (labels, quotes, spaces) with a clear message
 * instead of an opaque 400 from Shopify. Never echoes the values.
 */
export function checkCredentialShape(clientId, clientSecret) {
  const problems = [];
  const describe = (value, pattern, name, expected) => {
    const v = String(value);
    if (pattern.test(v)) return;
    const core = v.match(name === "SHOPIFY_CLIENT_ID" ? /[0-9a-f]{32}/ : /shpss_[0-9a-f]{32}/);
    problems.push(
      core && core[0] !== v
        ? `${name} has extra text around the real value (it is ${v.length} characters; expected ${expected}). Re-paste only the value, without labels, quotes or spaces.`
        : `${name} does not look like a Dev Dashboard value (expected ${expected}).`,
    );
  };
  describe(clientId, /^[0-9a-f]{32}$/, "SHOPIFY_CLIENT_ID", "32 hex characters");
  describe(clientSecret, /^shpss_[0-9a-f]{32}$/, "SHOPIFY_CLIENT_SECRET", '"shpss_" followed by 32 hex characters, 38 in total');
  if (problems.length) throw new ShopifyAuthError(problems.join("\n"));
}

export function defaultCachePath() {
  const base = process.env.XDG_CACHE_HOME || join(homedir(), ".cache");
  return join(base, "comfo-shopify", "admin-token.json");
}

/** Short, non-reversible fingerprint so a cache is never reused across apps or stores. */
function fingerprint(shop, clientId) {
  return createHash("sha256").update(`${shop}\n${clientId}`).digest("hex").slice(0, 16);
}

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

/**
 * @param {object} options
 * @param {string} options.shop            myshopify.com domain
 * @param {string} options.clientId        Dev Dashboard client ID
 * @param {string} options.clientSecret    Dev Dashboard client secret
 * @param {string} [options.apiVersion]
 * @param {string|null} [options.cachePath] null disables the disk cache
 * @param {number} [options.refreshMarginMs]
 * @param {typeof fetch} [options.fetchImpl]
 * @param {() => number} [options.now]
 * @param {(ms: number) => Promise<void>} [options.sleepImpl]
 */
export function createShopifyAuth(options) {
  const shop = normalizeShopDomain(options.shop);
  const { clientId, clientSecret } = options;
  if (!clientId) throw new ShopifyAuthError("SHOPIFY_CLIENT_ID is not set.");
  if (!clientSecret) throw new ShopifyAuthError("SHOPIFY_CLIENT_SECRET is not set.");
  checkCredentialShape(clientId, clientSecret);

  const apiVersion = options.apiVersion || DEFAULT_API_VERSION;
  const cachePath = options.cachePath === undefined ? defaultCachePath() : options.cachePath;
  const refreshMarginMs = options.refreshMarginMs ?? DEFAULT_REFRESH_MARGIN_MS;
  const fetchImpl = options.fetchImpl || globalThis.fetch;
  const now = options.now || Date.now;
  const wait = options.sleepImpl || sleep;
  const id = fingerprint(shop, clientId);

  /** @type {{access_token: string, scope: string, expires_at: number} | null} */
  let current = null;
  /** @type {Promise<any> | null} */
  let inFlight = null;

  const scrub = (text) =>
    String(text).split(clientSecret).join("[redacted]").split(clientId).join("[client-id]");

  const isFresh = (token) => Boolean(token) && token.expires_at - now() > refreshMarginMs;

  async function readCache() {
    if (!cachePath) return null;
    try {
      const data = JSON.parse(await readFile(cachePath, "utf8"));
      if (data.id !== id || typeof data.access_token !== "string") return null;
      return { access_token: data.access_token, scope: data.scope ?? "", expires_at: data.expires_at };
    } catch {
      return null; // missing or unreadable cache: just fetch a new token
    }
  }

  async function writeCache(token) {
    if (!cachePath) return;
    await mkdir(dirname(cachePath), { recursive: true, mode: 0o700 });
    const tmp = `${cachePath}.${process.pid}.tmp`;
    await writeFile(tmp, JSON.stringify({ id, shop, ...token }), { mode: 0o600 });
    await chmod(tmp, 0o600);
    await rename(tmp, cachePath); // atomic replace, never a half-written file
  }

  async function requestToken() {
    const body = new URLSearchParams({
      grant_type: "client_credentials",
      client_id: clientId,
      client_secret: clientSecret,
    });

    for (let attempt = 1; ; attempt++) {
      let response;
      try {
        response = await fetchImpl(`https://${shop}/admin/oauth/access_token`, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded", Accept: "application/json" },
          body,
        });
      } catch (error) {
        if (attempt < MAX_ATTEMPTS) {
          await wait(500 * 2 ** attempt);
          continue;
        }
        throw new ShopifyAuthError(`Could not reach ${shop}: ${scrub(error?.message ?? error)}`);
      }

      const text = await response.text();
      let data = {};
      try {
        data = text ? JSON.parse(text) : {};
      } catch {
        /* non-JSON error page */
      }

      if (response.ok && typeof data.access_token === "string") {
        const expiresIn = Number(data.expires_in) || 86399;
        return { access_token: data.access_token, scope: data.scope ?? "", expires_at: now() + expiresIn * 1000 };
      }

      const retryable = response.status === 429 || response.status >= 500;
      if (retryable && attempt < MAX_ATTEMPTS) {
        const retryAfter = Number(response.headers.get("retry-after"));
        await wait(Number.isFinite(retryAfter) && retryAfter > 0 ? retryAfter * 1000 : 500 * 2 ** attempt);
        continue;
      }

      const code = data.error || undefined;
      const detail = data.error_description || data.errors || data.error || text.slice(0, 200) || response.statusText;
      const notInstalled = typeof detail === "string" && /not installed/i.test(detail);
      const hint = notInstalled
        ? " Install the app on this store from the Dev Dashboard (your app → Home → Install app → choose the store), then retry."
        : code === "shop_not_permitted"
          ? " The app and the store must belong to the same Shopify organization, and the app must be installed on the store."
          : response.status === 400 || response.status === 401
            ? " Check the client ID/secret and that the app is installed on this store."
            : "";
      throw new ShopifyAuthError(
        `Token request failed (${response.status}): ${scrub(typeof detail === "string" ? detail : JSON.stringify(detail))}.${hint}`,
        { status: response.status, code },
      );
    }
  }

  /** Returns a valid Admin API token, renewing it if it is near expiry. */
  async function getAccessToken({ forceRefresh = false } = {}) {
    if (!forceRefresh && isFresh(current)) return current.access_token;
    if (!forceRefresh) {
      const cached = await readCache();
      if (isFresh(cached)) {
        current = cached;
        return current.access_token;
      }
    }
    // Concurrent callers share one token request.
    inFlight ??= (async () => {
      try {
        const token = await requestToken();
        current = token;
        await writeCache(token);
        return token;
      } finally {
        inFlight = null;
      }
    })();
    return (await inFlight).access_token;
  }

  /** Token metadata without the token itself — safe to print. */
  async function status() {
    const token = isFresh(current) ? current : (current ?? (await readCache()));
    if (!token) return { shop, cached: false };
    return {
      shop,
      cached: true,
      scopes: token.scope ? token.scope.split(",") : [],
      expiresAt: new Date(token.expires_at).toISOString(),
      minutesLeft: Math.max(0, Math.round((token.expires_at - now()) / 60000)),
      renewsAutomatically: true,
    };
  }

  async function clearCache() {
    current = null;
    if (cachePath) await rm(cachePath, { force: true });
  }

  /** Calls the GraphQL Admin API; renews the token and retries once on 401, backs off on throttling. */
  async function graphql(query, variables = {}) {
    let renewed = false;
    for (let attempt = 1; ; attempt++) {
      const token = await getAccessToken();
      const response = await fetchImpl(`https://${shop}/admin/api/${apiVersion}/graphql.json`, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json", "X-Shopify-Access-Token": token },
        body: JSON.stringify({ query, variables }),
      });

      if (response.status === 401 && !renewed) {
        renewed = true;
        await getAccessToken({ forceRefresh: true });
        continue;
      }
      if ((response.status === 429 || response.status >= 500) && attempt < MAX_ATTEMPTS) {
        await wait(1000 * 2 ** attempt);
        continue;
      }

      const data = await response.json().catch(() => ({}));
      const throttled = data.errors?.some?.((e) => e?.extensions?.code === "THROTTLED");
      if (throttled && attempt < MAX_ATTEMPTS) {
        await wait(1000 * 2 ** attempt);
        continue;
      }
      if (!response.ok || data.errors) {
        throw new ShopifyAuthError(
          `Admin API error (${response.status}): ${scrub(JSON.stringify(data.errors ?? data).slice(0, 500))}`,
          { status: response.status },
        );
      }
      return data.data;
    }
  }

  return { shop, apiVersion, getAccessToken, graphql, status, clearCache };
}

/** Loads KEY=VALUE pairs from a gitignored env file without overriding real env vars. */
export async function loadEnvFile(path) {
  let text;
  try {
    text = await readFile(path, "utf8");
  } catch {
    return false;
  }
  for (const line of text.split(/\r?\n/)) {
    const match = line.match(/^\s*(?:export\s+)?([A-Z0-9_]+)\s*=\s*(.*)\s*$/);
    if (!match) continue;
    const [, key, raw] = match;
    const value = raw.replace(/^(['"])(.*)\1$/, "$2");
    if (process.env[key] === undefined) process.env[key] = value;
  }
  return true;
}

export function createShopifyAuthFromEnv(env = process.env) {
  return createShopifyAuth({
    shop: env.SHOPIFY_STORE_DOMAIN,
    clientId: env.SHOPIFY_CLIENT_ID,
    clientSecret: env.SHOPIFY_CLIENT_SECRET,
    apiVersion: env.SHOPIFY_API_VERSION,
    cachePath: env.SHOPIFY_TOKEN_CACHE || undefined,
  });
}
