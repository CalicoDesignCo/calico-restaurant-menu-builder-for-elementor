# Release Test Report — 2.1.0

Originally tested on August 6, 2026. GitHub updater integration retested on August 29, 2026.

## Automated results

- PHP syntax: passed on PHP 7.4, 8.1, 8.2, 8.3, 8.4, and 8.5.
- Minimum supported stack: passed on WordPress 6.5.9, PHP 7.4.33, and Elementor 3.20.0.
- Current stack: passed on WordPress 7.0.2, PHP 8.3.32, and Elementor 4.2.3.
- Public identity: WordPress recognized the exact plugin name and `calico-restaurant-menu-builder-for-elementor` text domain.
- Proposed slug: the official public plugin API returned 404, indicating no existing public listing as of the test date; final reservation remains subject to directory review.
- Unsupported Elementor guard: passed with Elementor 3.19.4; the widget remained unregistered and the compatibility notice was hooked.
- Widget registration: passed.
- Primary and legacy shortcodes: passed.
- Front-end stylesheet registration: passed.
- Shortcode escaping and missing-price rendering: passed.
- Vendored Plugin Update Checker 5.7 loaded without naming or bootstrap errors on the minimum and current stacks.
- The standard `site_transient_update_plugins` and `plugins_api` hooks were registered for the unchanged plugin slug and main plugin file.
- All 44 bundled PHP files, including the updater library, passed parser validation on PHP 7.4.33.
- The plugin does not call `allowAutoupdateField()` and does not register an `auto_update_plugin` filter; updates remain administrator-initiated.
- WordPress Plugin Check: no code or security findings. The source tree has one expected packaging warning for `RELEASE_CHECKLIST.md`; that internal file is excluded from the public ZIP.

## Manual release gates still required

- Test the Elementor editor and front end in a real browser at desktop, tablet, and mobile widths.
- Capture five genuine screenshots using the captions in `readme.txt`.
- Confirm RTL layout, keyboard navigation, and screen-reader output on a staging site.
- Confirm the dedicated product/support page is live.
- Add the WordPress.org username to `readme.txt` before repository submission.
- After a future release newer than 2.1.0 is published, verify the live notice, version-details modal, release-asset download, directory-name preservation, and manual **Update now** flow from an installed 2.1.0 copy.
