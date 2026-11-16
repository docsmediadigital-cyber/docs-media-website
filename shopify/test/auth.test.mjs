import assert from "node:assert/strict";
import { mkdtemp, readFile, stat } from "node:fs/promises";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { test } from "node:test";

import { checkCredentialShape, createShopifyAuth, normalizeShopDomain, ShopifyAuthError } from "../lib/auth.mjs";

const SECRET = `shpss_${"ab".repeat(16)}`;
const CLIENT_ID = "0123456789abcdef".repeat(2);

function jsonResponse(status, body, headers = {}) {
  return new Response(JSON.stringify(body), { status, headers: { "content-type": "application/json", ...headers } });
}

/** Fake Shopify: issues tok-1, tok-2, ...; GraphQL accepts only `validTokens`. */
function fakeShopify({ tokenResponses = [], expiresIn = 86399 } = {}) {
  const calls = { token: [], graphql: [] };
  let issued = 0;
  const validTokens = new Set();
  const fetchImpl = async (url, init) => {
    if (url.endsWith("/admin/oauth/access_token")) {
      calls.token.push({ url, body: Object.fromEntries(init.body) });
      const scripted = tokenResponses.shift();
      if (scripted) return scripted();
      const token = `tok-${++issued}`;
      validTokens.add(token);
      return jsonResponse(200, { access_token: token, scope: "read_products,write_products", expires_in: expiresIn });
    }
    calls.graphql.push({ url, token: init.headers["X-Shopify-Access-Token"] });
    if (!validTokens.has(init.headers["X-Shopify-Access-Token"])) return jsonResponse(401, { errors: "Invalid token" });
    return jsonResponse(200, { data: { shop: { name: "Comfo" } } });
  };
  return { fetchImpl, calls, validTokens };
}

async function tempCache() {
  return join(await mkdtemp(join(tmpdir(), "shopify-auth-")), "nested", "token.json");
}

const base = (extra) => ({
  shop: "ctfb0a-vs.myshopify.com",
  clientId: CLIENT_ID,
  clientSecret: SECRET,
  sleepImpl: async () => {},
  ...extra,
});

test("normalizes shop domains and rejects custom domains", () => {
  assert.equal(normalizeShopDomain("https://ctfb0a-vs.myshopify.com/"), "ctfb0a-vs.myshopify.com");
  assert.equal(normalizeShopDomain("ctfb0a-vs"), "ctfb0a-vs.myshopify.com");
  assert.throws(() => normalizeShopDomain("comfo.ae"), ShopifyAuthError);
  assert.throws(() => normalizeShopDomain("evil.com/.myshopify.com"), ShopifyAuthError);
});

test("sends a client credentials grant and caches the token with mode 600", async () => {
  const cachePath = await tempCache();
  const shop = fakeShopify();
  const auth = createShopifyAuth(base({ cachePath, fetchImpl: shop.fetchImpl }));

  assert.equal(await auth.getAccessToken(), "tok-1");
  assert.deepEqual(shop.calls.token[0].body, {
    grant_type: "client_credentials",
    client_id: CLIENT_ID,
    client_secret: SECRET,
  });
  assert.equal(shop.calls.token[0].url, "https://ctfb0a-vs.myshopify.com/admin/oauth/access_token");

  const file = await readFile(cachePath, "utf8");
  assert.ok(!file.includes(SECRET), "secret must never be cached");
  assert.equal((await stat(cachePath)).mode & 0o777, 0o600);
});

test("reuses a fresh token from memory and from disk", async () => {
  const cachePath = await tempCache();
  const shop = fakeShopify();
  const first = createShopifyAuth(base({ cachePath, fetchImpl: shop.fetchImpl }));
  await first.getAccessToken();
  await first.getAccessToken();

  const second = createShopifyAuth(base({ cachePath, fetchImpl: shop.fetchImpl }));
  assert.equal(await second.getAccessToken(), "tok-1");
  assert.equal(shop.calls.token.length, 1);
});

test("renews automatically inside the refresh margin before expiry", async () => {
  let clock = 1_000_000;
  const shop = fakeShopify();
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl, now: () => clock }));

  assert.equal(await auth.getAccessToken(), "tok-1");
  clock += (86399 - 11 * 60) * 1000; // 11 min left: still fresh
  assert.equal(await auth.getAccessToken(), "tok-1");
  clock += 2 * 60 * 1000; // 9 min left: inside the 10 min margin
  assert.equal(await auth.getAccessToken(), "tok-2");
});

test("concurrent callers share one token request", async () => {
  const shop = fakeShopify();
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl }));
  const tokens = await Promise.all(Array.from({ length: 5 }, () => auth.getAccessToken()));
  assert.deepEqual(new Set(tokens), new Set(["tok-1"]));
  assert.equal(shop.calls.token.length, 1);
});

test("graphql renews the token and retries once on 401", async () => {
  const shop = fakeShopify();
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl }));
  await auth.getAccessToken();
  shop.validTokens.clear(); // e.g. token revoked or app reinstalled

  const data = await auth.graphql("{ shop { name } }");
  assert.equal(data.shop.name, "Comfo");
  assert.deepEqual(shop.calls.graphql.map((c) => c.token), ["tok-1", "tok-2"]);
  assert.match(shop.calls.graphql[0].url, /\/admin\/api\/2026-10\/graphql\.json$/);
});

test("retries 429/5xx token responses, then succeeds", async () => {
  const shop = fakeShopify({
    tokenResponses: [() => jsonResponse(503, {}), () => jsonResponse(429, {}, { "retry-after": "1" })],
  });
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl }));
  assert.equal(await auth.getAccessToken(), "tok-1");
  assert.equal(shop.calls.token.length, 3);
});

test("errors explain shop_not_permitted and never leak the secret", async () => {
  const shop = fakeShopify({
    tokenResponses: [
      () => jsonResponse(400, { error: "shop_not_permitted", error_description: `bad ${SECRET} ${CLIENT_ID}` }),
    ],
  });
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl }));
  await assert.rejects(auth.getAccessToken(), (error) => {
    assert.equal(error.code, "shop_not_permitted");
    assert.match(error.message, /same Shopify organization/);
    assert.ok(!error.message.includes(SECRET));
    assert.ok(!error.message.includes(CLIENT_ID));
    return true;
  });
});

test("status never exposes the token", async () => {
  const shop = fakeShopify();
  const auth = createShopifyAuth(base({ cachePath: null, fetchImpl: shop.fetchImpl }));
  await auth.getAccessToken();
  const s = await auth.status();
  assert.ok(!JSON.stringify(s).includes("tok-1"));
  assert.equal(s.minutesLeft, 1440);
  assert.deepEqual(s.scopes, ["read_products", "write_products"]);
});

test("a cache from another app or store is ignored", async () => {
  const cachePath = await tempCache();
  const shopA = fakeShopify();
  await createShopifyAuth(base({ cachePath, fetchImpl: shopA.fetchImpl })).getAccessToken();
  const shopB = fakeShopify();
  const other = createShopifyAuth(base({ cachePath, clientId: "f".repeat(32), fetchImpl: shopB.fetchImpl }));
  await other.getAccessToken();
  assert.equal(shopB.calls.token.length, 1);
});

test("pasted labels around credentials are caught without echoing values", () => {
  assert.doesNotThrow(() => checkCredentialShape(CLIENT_ID, SECRET));
  assert.throws(
    () => checkCredentialShape(`${CLIENT_ID}_Client_ID`, `${SECRET}_Client_Secret`),
    (error) => {
      assert.match(error.message, /SHOPIFY_CLIENT_ID has extra text/);
      assert.match(error.message, /SHOPIFY_CLIENT_SECRET has extra text/);
      assert.ok(!error.message.includes(CLIENT_ID) && !error.message.includes(SECRET));
      return true;
    },
  );
  assert.throws(() => checkCredentialShape("nope", SECRET), /does not look like/);
});
