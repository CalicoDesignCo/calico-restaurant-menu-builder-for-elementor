# Release Test Report — 2.1.0

Tested on August 6, 2026.

## Automated results

- PHP syntax: passed on PHP 7.4, 8.1, 8.2, 8.3, 8.4, and 8.5.
- Minimum supported stack: passed on WordPress 6.5.9, PHP 7.4.33, and Elementor 3.20.0.
- Current stack: passed on WordPress 7.0.2, PHP 8.3.32, and Elementor 4.2.2.
- Public identity: WordPress recognized the exact plugin name and `calico-restaurant-menu-builder-for-elementor` text domain.
- Proposed slug: the official public plugin API returned 404, indicating no existing public listing as of the test date; final reservation remains subject to directory review.
- Unsupported Elementor guard: passed with Elementor 3.19.4; the widget remained unregistered and the compatibility notice was hooked.
- Widget registration: passed.
- Primary and legacy shortcodes: passed.
- Front-end stylesheet registration: passed.
- Shortcode escaping and missing-price rendering: passed.
- WordPress Plugin Check: no code or security findings. The source tree has one expected packaging warning for `RELEASE_CHECKLIST.md`; that internal file is excluded from the public ZIP.

## Manual release gates still required

- Test the Elementor editor and front end in a real browser at desktop, tablet, and mobile widths.
- Capture five genuine screenshots using the captions in `readme.txt`.
- Confirm RTL layout, keyboard navigation, and screen-reader output on a staging site.
- Confirm the dedicated product/support page is live.
- Add the WordPress.org username to `readme.txt` before repository submission.
