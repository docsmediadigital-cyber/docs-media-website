=== Danat Al Sharq ===
Contributors: danatalsharq
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A premium, responsive Contracting & Landscaping theme for Danat Al Sharq, with full Elementor support.

== Description ==

Danat Al Sharq is a calm, earthy theme for the Danat Al Sharq contracting and
landscaping company. The company logo is bundled (header mark, light footer logo and favicon). It works straight after activation (no plugins required) and is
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

1. Appearance → Themes → Add New → Upload Theme → choose danat-al-sharq.zip → Install → Activate.
   Then Settings → General: Site Title "Danat Al Sharq", Tagline "Contracting & Landscaping".
2. Settings → Reading: choose "A static page" and set your Home page (or keep "Latest posts" —
   the landing homepage shows either way).
3. Appearance → Customize:
   * Sagefield: Colors & Fonts — brand palette.
   * Sagefield: Business Info & Social — phone, email, address, hours, map, form recipient, social links.
   * Sagefield: Homepage Sections — edit or hide each section, upload your own photos.
   * Site Identity — upload your logo.
4. Appearance → Menus: create a menu and assign it to "Primary Menu". Use custom links such as
   /#services, /#about, /#projects, /#contact to scroll to homepage sections.

== SEO service pages ==

After activation a notice offers to create three SEO-ready pages:
* Landscaping Services (/landscaping-services/)
* Contracting Services (/contracting-services/)
* Contact Us (/contact-us/, uses the Contact Page template)

Each service page has a keyword-focused introduction, H2/H3 headings for every service,
"why choose us", a process section, FAQs (output as FAQPage schema) and a meta description
(the page excerpt). A "Main Menu" is created if no primary menu is assigned.

Set your city in Customize → Sagefield: SEO → Service area (e.g. "Doha, Qatar"). It is inserted
wherever [sagefield_area] appears in pages, replaces {area} in homepage headings, is added to page
titles of the service pages and to the LocalBusiness schema (areaServed).

The homepage also has "Landscaping" and "Contracting" sections (Customize → Homepage Sections)
whose buttons link to these pages automatically.

== Everything is editable in Elementor ==

With Elementor active, the theme builds the whole site from Elementor's own widgets:
* Header and footer: Appearance → Header & Footer → "Edit with Elementor" (works with free
  Elementor). The newest published part of each type is used on every page. Unpublish or
  delete it to fall back to the theme's built-in header/footer. The admin bar also shows
  "Edit Header" / "Edit Footer" links.
* Home and Contact Us: Heading, Text Editor, Image, Button, Icon Box, Icon List, Image Box,
  Testimonial, Star Rating, Accordion and Google Maps widgets. Previous layouts are kept in
  the post meta "_sf_backup_elementor_data".
* Images are imported into the Media Library so they can be swapped with the image picker.
* Extra widgets in the "Sagefield" category: Navigation Menu (free alternative to Elementor
  Pro's Nav Menu, with mobile menu), Quote / Contact Form, Service Card, Testimonial Card,
  Business Contact Info and Sagefield Section.
* Any new page or post edited with Elementor shows full width under the header and footer.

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

Danat Al Sharq WordPress Theme, (C) 2026.
The theme code is distributed under the terms of the GNU GPL v2 or later.
Icons and illustrations are original SVG artwork (GPL). The Danat Al Sharq logo files in assets/images belong to Danat Al Sharq.
Fonts: Fraunces and Manrope, SIL Open Font License, loaded from Google Fonts (optional).
