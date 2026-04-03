=== Mogura Schema Spark ===
Contributors: mogura82
Tags: schema, structured-data, json-ld, seo, aio
Requires at least: 6.0
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Easily add structured data (JSON-LD) to every page — no coding required. Built for AIO (AI Overview) optimization and Japanese websites.

== Description ==

**Mogura Schema Spark** is a free WordPress plugin that lets you add structured data (JSON-LD / Schema.org) to any post or page without writing a single line of code.

Set site-wide defaults per post type, manage individual pages from one settings screen, and override anything on a per-post basis — all from a clean, intuitive interface.

Designed with **AI Overview (AIO) optimization** in mind, Mogura Schema Spark helps search engines and AI-powered search features understand your content better.

= Supported Schema Types =

* **Article / BlogPosting / NewsArticle** — for blog posts and news
* **WebPage / AboutPage / ContactPage** — for static pages
* **FAQPage** — structured Q&A for rich results and AI extraction
* **LocalBusiness** — for restaurants, clinics, law firms, salons, and more
* **Organization** — company/brand identity with social links (sameAs)
* **BreadcrumbList** — auto-generated or manually defined breadcrumbs
* **WebSite** — site-level schema with optional SearchAction

= Key Features =

* **100% free** — all schema types included, no upsells
* **3-layer settings system** — site-wide defaults → per post type → per page override
* **Bulk page management** — view and change schema types for all pages in one screen, with instant AJAX save
* **Global site info** — set your organization name, phone, SNS links once; they flow automatically into every schema
* **Works alongside Yoast SEO & Rank Math** — Mogura Schema Spark outputs only what you configure, no conflicts
* **No bloat** — lightweight, no external requests, no tracking

= Who Is This For? =

* Web production agencies managing client sites
* Local businesses that need LocalBusiness rich results
* Content sites wanting FAQPage rich snippets
* Any WordPress site owner looking to improve visibility in AI-powered search

= How It Works =

1. Go to **Settings > Mogura Schema Spark** to set your organization info and post type defaults
2. Every new post/page automatically gets the right schema — no manual work needed
3. Need something different on a specific page? Open the post editor and override it in the Mogura Schema Spark meta box

== Installation ==

1. Upload the `schema-spark` folder to `/wp-content/plugins/`
2. Activate the plugin from the **Plugins** menu in WordPress
3. Go to **Settings > ⭐ Mogura Schema Spark** to configure site-wide defaults and organization info
4. Edit any post or page — you'll find the Mogura Schema Spark meta box below the editor

== Frequently Asked Questions ==

= Does this conflict with Yoast SEO or Rank Math? =

No. Mogura Schema Spark outputs its own `<script type="application/ld+json">` block independently. It does not modify or remove schema output from other plugins.

= Do I need to configure every post manually? =

No. You can set a default schema type per post type (e.g., all posts → Article, all pages → WebPage) in the settings screen. Mogura Schema Spark applies it automatically to new and existing content.

= Is the FAQPage schema compatible with Google's rich results? =

Yes. The output follows the Schema.org FAQPage specification and Google's structured data guidelines.

= Does it support custom post types? =

Yes. Any public custom post type appears in the default settings screen, and the meta box is available on all post type edit screens.

= Is there a Pro version? =

No. Mogura Schema Spark is fully free and open source. All features are available without any payment or account.

== Screenshots ==

1. Settings page — Default schema type per post type
2. Settings page — Individual page management with instant save
3. Settings page — Global organization and website info
4. Post editor — Mogura Schema Spark meta box with LocalBusiness fields
5. Post editor — FAQPage schema editor with dynamic Q&A rows
6. Front-end source — Clean JSON-LD output in page head

== Changelog ==

= 0.1.0 =
* Initial release
* Supported schema types: Article, WebPage, FAQPage, LocalBusiness, Organization, BreadcrumbList, WebSite
* 3-layer settings system: site defaults, per post type defaults, per page override
* Bulk page management screen with AJAX save
* Global organization and website info that flows into all schema types automatically
