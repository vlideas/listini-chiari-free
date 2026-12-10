=== VLideas B2B Prices ===
Contributors: vlideas
Tags: woocommerce, wholesale, b2b, pricing
Requires at least: 6.6
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 0.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Set fixed WooCommerce wholesale prices for one existing role by product or variation SKU. Free permanently; CSV preview is Pro.

== Description ==
Set one role's fixed prices in WooCommerce > B2B Prices. Catalog retail fields remain unchanged.
Prices use your catalog tax basis. Two-decimal currencies and integer quantities only.
Guest shoppers retain retail pricing. Users with multiple matching price roles retain retail prices.
Use existing roles; this plugin does not create roles or assign users.
The suspended Pro prototype demonstrated multi-role CSV, quantity tiers, preview differences and configuration snapshots.
The Free plugin remains fully usable without an account, subscription or time limit.
[Pro test outcome and historical price](https://vlideas.com/listini-b2b/#prezzo): 149 EUR/year per site plus applicable taxes, renewing at 149 EUR/year.
The Pro test ended on 10 December 2026 without enough traffic to evaluate demand. Development is suspended, with no launch date or notice form; Pro is not available to purchase. The historical proposal included twelve months of updates/support and continued use of the purchased version without renewal; it is not an active offer. No checkout or license service is included.
The optional link appears only below the form in WooCommerce > B2B Prices, not in site-wide notices or on your storefront.
This candidate build has not been submitted to WordPress.org.

Source code and support: https://github.com/vlideas/listini-chiari-free
Use synthetic examples in public reports; do not share customer data or credentials.

== Installation ==
Upload the ZIP in Plugins > Add New, activate WooCommerce and then this plugin.
Open WooCommerce > B2B Prices, select an existing role and enter SKU,price rows.

== Privacy ==
No external requests, analytics, tracking, customer data export or license checks.
Prices and configuration stay in WordPress options. Uninstall retains these settings.
The optional external product page opens only when you follow its link; no store data or tracking parameters are added.
That page has its own analytics; the Pro interest form is closed. Visiting it is not required to use Free.
Product-page privacy policy: https://vlideas.com/listini-b2b/privacy/

== Changelog ==
= 0.1.1 =
Reject empty and whitespace-only SKUs before WooCommerce lookup, preserving the previous table on any invalid row.
Includes contextual Pro information and product metadata from the earlier candidate; no new pricing features.
= 0.1.0 =
Initial local development build.
