=== Sagefield ===
Contributors: sagefield
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A premium, responsive Contact & Landscaping theme with full Elementor support.

== Description ==

Sagefield is a calm, earthy theme for landscapers, garden designers and outdoor
contractors. It works straight after activation (no plugins required) and is
fully compatible with Elementor and Elementor Pro.

Palette: Sand #E8E1D2 · Cream #F5F1E8 · Olive #89845F · Forest #344436 · Moss #6F7258 · Earth #51483B

Features
* Ready-made landing homepage: Hero, Services, About, Process, Projects, Testimonials, Call to Action, Contact.
* Every text, image, link, color and section toggle is editable live in Appearance → Customize.
* Built-in secure contact / quote form (nonce, honeypot, time trap, rate limiting) — shortcode [sagefield_contact_form].
* Elementor: all Theme Builder locations (header, footer, single, archive), Elementor pages render full width,
  palette & fonts synced to Elementor Global Colors / Global Fonts automatically.
* Custom Elementor widgets (category "Sagefield"): Service Card, Testimonial Card, Quote / Contact Form,
  Business Contact Info, and Sagefield Section (drop any homepage section into an Elementor page).
* Page templates: Full Width (no title), Contact Page, Landscaping Landing (theme sections).
* SEO: semantic HTML5, one H1 per page, meta description + Open Graph (auto-disabled when Yoast, Rank Math,
  SEOPress or AIOSEO is active), LocalBusiness JSON-LD with services, breadcrumbs with schema markup.
* Performance: no jQuery, one small deferred script, lazy-loaded images, optional Google Fonts (can be disabled).
* Accessibility: skip link, keyboard-friendly menus, visible focus states, reduced-motion support.
* Translation ready (text domain: sagefield), block-editor palette and editor styles.

== Installation ==

1. Appearance → Themes → Add New → Upload Theme → choose sagefield.zip → Install → Activate.
2. Settings → Reading: choose "A static page" and set your Home page (or keep "Latest posts" —
   the landing homepage shows either way).
3. Appearance → Customize:
   * Sagefield: Colors & Fonts — brand palette.
   * Sagefield: Business Info & Social — phone, email, address, hours, map, form recipient, social links.
   * Sagefield: Homepage Sections — edit or hide each section, upload your own photos.
   * Site Identity — upload your logo.
4. Appearance → Menus: create a menu and assign it to "Primary Menu". Use custom links such as
   /#services, /#about, /#projects, /#contact to scroll to homepage sections.

== Using Elementor ==

* Install and activate Elementor (a notice with a one-click install link appears on activation).
* Edit any page with Elementor — it renders full width under the theme header and footer.
  For a blank canvas choose the "Elementor Canvas" or "Elementor Full Width" page layout.
* To design the homepage in Elementor, set a static front page and edit it with Elementor;
  the Elementor layout replaces the built-in sections automatically.
* Find the Sagefield widgets in the "Sagefield" category of the Elementor panel.
* With Elementor Pro, Theme Builder headers, footers, single and archive templates take over automatically.

== Contact form email ==

The form uses wp_mail(). For reliable delivery install an SMTP plugin (e.g. WP Mail SMTP).
Developers can hook into `sagefield_contact_submitted` to store leads.

== Frequently Asked Questions ==

= How do I hide a homepage section? =
Customize → Sagefield: Homepage Sections → (section) → untick "Show section".

= How do I change the colors? =
Customize → Sagefield: Colors & Fonts. Elementor's global colors update automatically on save.

== Changelog ==

= 1.0.0 =
* Initial release.

== Copyright ==

Sagefield WordPress Theme, (C) 2026.
Sagefield is distributed under the terms of the GNU GPL v2 or later.
All icons and illustrations are original SVG artwork bundled with the theme (GPL).
Fonts: Fraunces and Manrope, SIL Open Font License, loaded from Google Fonts (optional).
