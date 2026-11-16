#!/usr/bin/env node
// Shopify Admin API token manager (client credentials grant).
//
//   node shopify/bin/token.mjs status    show cached token expiry and scopes (never the token)
//   node shopify/bin/token.mjs refresh   force a new 24h token now
//   node shopify/bin/token.mjs verify    get/renew a token and call the Admin API
//   node shopify/bin/token.mjs watch     keep a long-running cache fresh (renews before expiry)
//   node shopify/bin/token.mjs clear     delete the cached token
//
// Reads SHOPIFY_STORE_DOMAIN, SHOPIFY_CLIENT_ID, SHOPIFY_CLIENT_SECRET from the
// environment or from shopify/.env.local (gitignored).

import { spawnSync } from "node:child_process";
import { dirname, join } from "node:path";
import { fileURLToPath } from "node:url";

// Node's built-in fetch only honours HTTPS_PROXY when NODE_USE_ENV_PROXY=1 is set at startup.
if ((process.env.HTTPS_PROXY || process.env.https_proxy) && !process.env.NODE_USE_ENV_PROXY) {
  const result = spawnSync(process.execPath, process.argv.slice(1), {
    stdio: "inherit",
    env: { ...process.env, NODE_USE_ENV_PROXY: "1" },
  });
  process.exit(result.status ?? 1);
}

const { createShopifyAuthFromEnv, loadEnvFile, ShopifyAuthError } = await import("../lib/auth.mjs");

const here = dirname(fileURLToPath(import.meta.url));
await loadEnvFile(join(here, "..", ".env.local"));

const command = process.argv[2] || "status";

async function main() {
  const auth = createShopifyAuthFromEnv();

  switch (command) {
    case "status": {
      console.log(JSON.stringify(await auth.status(), null, 2));
      return;
    }
    case "refresh": {
      await auth.getAccessToken({ forceRefresh: true });
      console.log("New token issued.", JSON.stringify(await auth.status(), null, 2));
      return;
    }
    case "verify": {
      const data = await auth.graphql(`{ shop { name myshopifyDomain currencyCode plan { displayName } } }`);
      console.log("Admin API reachable:", JSON.stringify(data.shop, null, 2));
      console.log(JSON.stringify(await auth.status(), null, 2));
      return;
    }
    case "watch": {
      // Each loop asks for a token; getAccessToken only hits Shopify when the
      // cached one is within the refresh margin of expiry.
      const checkEveryMs = 5 * 60 * 1000;
      for (;;) {
        try {
          await auth.getAccessToken();
          const s = await auth.status();
          console.log(`${new Date().toISOString()} token ok, ${s.minutesLeft} min left`);
        } catch (error) {
          console.error(`${new Date().toISOString()} renewal failed: ${error.message}`);
        }
        await new Promise((resolve) => setTimeout(resolve, checkEveryMs));
      }
    }
    case "clear": {
      await auth.clearCache();
      console.log("Cached token deleted.");
      return;
    }
    default:
      console.error(`Unknown command "${command}". Use status | refresh | verify | watch | clear.`);
      process.exitCode = 2;
  }
}

main().catch((error) => {
  console.error(error instanceof ShopifyAuthError ? error.message : `Unexpected error: ${error.message}`);
  process.exitCode = 1;
});
