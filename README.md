# Calico Restaurant Menu Builder For Elementor

Calico Restaurant Menu Builder For Elementor is a lightweight Elementor add-on for building responsive food and drink menus with section headings, item descriptions, standard prices, multiple-price options, notes, dividers, spacers, and leader dots.

## Requirements

- WordPress 6.5 or newer
- PHP 7.4 or newer
- Elementor 3.20.0 or newer
- Elementor Free or Pro; Pro is not required

## Using the Elementor widget

1. Activate Elementor and this plugin.
2. Edit a page with Elementor.
3. Add the **Calico Restaurant Menu Builder** widget from the General category.
4. Create rows and choose a row type for each.
5. Use the Layout and Style panels to adjust responsive spacing, typography, colors, leader dots, and mobile behavior.

Existing widget, control, and CSS identifiers from version 2.0.1 are retained in version 2.1.0.

## Shortcode

For simple plain-text menus, use:

```text
[rmbfe_restaurant_menu]
Appetizers
French Fries | $4.00 | Hand cut and lightly salted.
Soup | $6.00
---
[/rmbfe_restaurant_menu]
```

The legacy `[restaurant_menu_builder]` tag remains available for backward compatibility. Shortcode content is escaped and rendered as plain text.

## Data and privacy

The plugin creates no custom options, database tables, cookies, analytics, telemetry, or external requests. Elementor stores widget settings with the page content. Uninstalling the plugin does not delete that content.

## Support

After publication, use the plugin's WordPress.org support forum for public support. For private security reports, follow [SECURITY.md](SECURITY.md).

## Development

The development repository is the source of truth. WordPress.org SVN should contain release-ready files only: runtime plugin files in `/trunk` and versioned `/tags`, with directory artwork and screenshots in the repository-level `/assets` folder.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
