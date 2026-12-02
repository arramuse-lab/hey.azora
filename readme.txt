=== Hey Azora Companion ===
Contributors: arramuselab
Tags: seo, schema, json-ld, llms-txt, core-web-vitals
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight Technical SEO, connected Schema.org @graph JSON-LD, WooCommerce MerchantReturnPolicy, /llms.txt, and 5-plugin Auto-Yield companion plugin.

== Description ==

Hey Azora Companion cleanly separates plugin-territory Technical SEO and opt-in Core Web Vitals controls from the Hey Azora WordPress theme, working seamlessly with any WordPress theme.

* **5-Plugin Auto-Yield**: Automatically yields meta descriptions, canonicals, Open Graph, Twitter Cards, and JSON-LD whenever Yoast SEO, Rank Math, All in One SEO, SEOPress, or The SEO Framework is active.
* **Connected Schema.org `@graph` JSON-LD**: Emits linked `Organization`, `WebSite` (`SearchAction`), `WebPage`, `ImageObject`, `BreadcrumbList`, `Product` (Azora Mouth Spray Peach Pop 10 mL with BPOM & HALAL metadata), `BlogPosting`, and `Person` entities.
* **WooCommerce `MerchantReturnPolicy`**: Enriches WooCommerce product offer structured data with configurable return policy metadata.
* **Dynamic `/llms.txt` Endpoint**: Serves a clean Markdown site & product index for AI and agentic crawlers while automatically yielding to physical `llms.txt` files.
* **Opt-In Performance Trimming**: Optional settings to remove legacy emoji scripts/head clutter and dequeue unused core block CSS on non-singular views.

== Installation ==

1. Upload `hey-azora-companion.zip` under **Plugins -> Add New -> Upload Plugin**.
2. Activate **Hey Azora Companion**.
3. Configure options at **Settings -> Hey Azora Companion**.

== Changelog ==

= 1.0.0 =
* Initial release with 5-plugin Auto-Yield, connected Schema.org @graph JSON-LD, Azora Mouth Spray Product schema, WooCommerce MerchantReturnPolicy, dynamic /llms.txt, and opt-in performance trimming.
