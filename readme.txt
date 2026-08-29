=== Calico Restaurant Menu Builder For Elementor ===
Tags: restaurant menu, food menu, menu builder, elementor, price list
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.1.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Build responsive restaurant menus in Elementor with section headings, descriptions, prices, and flexible styling controls.

== Description ==

Calico Restaurant Menu Builder For Elementor helps restaurants, designers, and agencies create polished food and drink menus directly inside Elementor.

Build a menu from flexible rows:

* Section headings
* Standard menu items with an optional price and description
* Items with multiple labeled prices
* Notes
* Dividers
* Adjustable spacers

Style section headings, item names, descriptions, prices, multi-price options, notes, dividers, spacing, indentation, and leader dots with familiar Elementor controls. Responsive settings let you keep the dots, hide only the dots, or stack prices beneath item names on small screens.

Elementor Free is sufficient. Elementor Pro is not required.

The plugin does not create custom database tables or settings pages. Widget content is stored by Elementor as part of the page where the widget is used.

The plugin does not collect, transmit, or sell visitor data. It does not set cookies or load remote fonts or scripts.

For update checks, WordPress periodically requests public release metadata from `https://github.com/CalicoDesignCo/calico-restaurant-menu-builder-for-elementor`. This administrative request does not include menu content or visitor data. If an administrator clicks the standard WordPress "Update now" link, WordPress downloads the installable release ZIP from GitHub. The plugin does not enable automatic updates.

= Plain-text shortcode =

The primary interface is the Elementor widget. A plain-text shortcode is also available for simple menus:

`[rmbfe_restaurant_menu]`
`Appetizers`
`French Fries | $4.00 | Hand cut and lightly salted.`
`Soup | $6.00`
`---`
`[/rmbfe_restaurant_menu]`

A line without a pipe becomes a section heading. Item lines use `Name | Price | Description`. A line containing only `---` becomes a divider. Shortcode content is displayed as plain text; HTML is not rendered.

== Installation ==

1. Install and activate Elementor.
2. Upload the plugin ZIP through **Plugins > Add New > Upload Plugin**, or install it from the WordPress.org Plugin Directory when available.
3. Activate Calico Restaurant Menu Builder For Elementor.
4. Edit a page with Elementor.
5. Find **Calico Restaurant Menu Builder** in the General widget category.
6. Add section headings and menu-item rows, then adjust the Style and Layout controls.
7. Publish or update the page.

== Frequently Asked Questions ==

= Does this require Elementor Pro? =

No. Elementor Free is sufficient.

= Can I add multiple restaurant menus? =

Yes. Add the widget to multiple pages or use multiple widget instances on one page.

= Can I create food and drink sections? =

Yes. Use Section Heading rows to organize menu items into sections such as Appetizers, Entrees, Desserts, Cocktails, or Wine.

= Can I hide a price? =

Yes. Leave the price field empty. The item renders without leader dots or an empty price column.

= Is the menu responsive? =

Yes. Spacing and indentation have responsive controls, and the mobile behavior can keep leader dots, hide dots, or stack prices.

= Does the plugin work with every WordPress theme? =

It is designed to work with themes that support Elementor and follow WordPress coding standards. Theme-specific CSS can still affect typography or spacing.

= What happens if Elementor is inactive? =

WordPress identifies Elementor as a required dependency. The plugin also avoids loading its widget class when Elementor is unavailable.

= Does the plugin collect visitor data or use external services? =

It does not collect visitor data or set cookies. WordPress connects to the public GitHub repository only to check for plugin releases and, when an administrator manually starts an update, download the release package.

= What happens to my menus if I remove the plugin? =

The plugin does not delete Elementor page content. Elementor retains the saved widget settings in the affected pages, but the menu widget cannot render until the plugin is installed and active again.

= How do I get support? =

Use the support forum on the plugin's WordPress.org page. Include your WordPress, Elementor, PHP, and theme versions plus clear steps to reproduce the issue. Never post passwords or administrator credentials publicly.

== Screenshots ==

1. A finished restaurant menu with section headings, descriptions, prices, and leader dots.
2. Menu rows being edited in the Elementor panel.
3. Standard, multi-price, note, divider, and spacer row controls.
4. Typography, color, spacing, and leader-dot styling controls.
5. The responsive menu with stacked prices on a mobile viewport.

== Changelog ==

= 2.1.1 =

* Version-only release for testing GitHub-based update delivery. No plugin functionality changed.

= 2.1.0 =

* First public release by Calico Design.
* Added a responsive Elementor restaurant-menu widget with standard and multi-price items.
* Added section heading, note, divider, spacer, typography, color, spacing, and leader-dot controls.
* Added selectable section heading levels and an editor empty state.
* Improved missing-price rendering, RTL layout, responsive indentation, and mobile behavior.
* Added the `[rmbfe_restaurant_menu]` shortcode while retaining the legacy shortcode alias.
* Added Elementor version checks, translations, security hardening, and public-release metadata.
* Added manual update checking for stable releases in the public GitHub repository.

== Trademark Notice ==

Elementor is a trademark of Elementor Ltd. This plugin is an independent add-on and is not affiliated with, endorsed by, or sponsored by Elementor Ltd.
