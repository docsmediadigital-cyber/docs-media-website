// Read-only snapshot of the store: granted scopes, settings, catalog, themes, shipping.
import { createShopifyAuthFromEnv } from "../lib/auth.mjs";
const auth = createShopifyAuthFromEnv();
const q = async (name, query) => {
  try { return await auth.graphql(query); } catch (e) { return { error: `${name}: ${e.message.slice(0, 200)}` }; }
};
const out = {};
out.scopes = (await q("scopes", `{ currentAppInstallation { accessScopes { handle } } }`)).currentAppInstallation?.accessScopes?.map((s) => s.handle);
out.shop = await q("shop", `{ shop { name email currencyCode weightUnit ianaTimezone billingAddress { countryCodeV2 city } primaryDomain { url } } }`);
out.counts = await q("counts", `{ productsCount { count } collectionsCount { count } }`);
out.themes = await q("themes", `{ themes(first: 20) { nodes { id name role } } }`);
out.locations = await q("locations", `{ locations(first: 5) { nodes { name address { countryCode } } } }`);
out.markets = await q("markets", `{ markets(first: 10) { nodes { name handle status } } }`);
out.pages = await q("pages", `{ pages(first: 20) { nodes { title handle } } }`);
out.menus = await q("menus", `{ menus(first: 10) { nodes { title handle } } }`);
out.shipping = await q("shipping", `{ deliveryProfiles(first: 3) { nodes { name profileLocationGroups { locationGroupZones(first: 10) { nodes { zone { name countries { code { countryCode } } } } } } } } }`);
console.log(JSON.stringify(out, null, 1));
