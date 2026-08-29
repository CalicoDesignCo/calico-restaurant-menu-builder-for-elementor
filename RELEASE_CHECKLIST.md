# Release Checklist

## Required for GitHub releases

- [ ] Keep the plugin header version, `RMBFE_VERSION`, readme stable tag, changelog, Git tag, and ZIP version synchronized.
- [ ] Create a non-prerelease GitHub release tagged `vX.Y.Z` or `X.Y.Z`.
- [ ] Attach `calico-restaurant-menu-builder-for-elementor-X.Y.Z.zip` to the release.
- [ ] Confirm the ZIP contains one root folder named `calico-restaurant-menu-builder-for-elementor` and includes `vendor/plugin-update-checker`.
- [ ] From the previous stable plugin version, use **Dashboard > Updates > Check again** and confirm the standard update notice appears.
- [ ] Test **View version details** and the manual **Update now** flow on a disposable site.
- [ ] Confirm the installed directory remains `calico-restaurant-menu-builder-for-elementor` and all saved Elementor menus still render.
- [ ] Do not opt in to Plugin Update Checker's auto-update metadata or add an `auto_update_plugin` filter.

Version 2.1.0 contains the updater but must remain at 2.1.0 for the first detection test. Do not create a 2.1.1 release until the future update package is ready.

> The GitHub updater is for direct distribution. A WordPress.org submission build must omit external update delivery and comply with the current Plugin Directory guidelines.

## Required before WordPress.org submission

- [x] Confirm no public directory listing currently uses `calico-restaurant-menu-builder-for-elementor` (official API returned 404 on August 6, 2026).
- [ ] Obtain final approval for the preferred slug during WordPress.org review.
- [ ] Add the exact, case-sensitive WordPress.org username to the `Contributors` field in `readme.txt`.
- [ ] Publish the product page at `https://calicodesign.co/plugins/calico-restaurant-menu-builder-for-elementor/`.
- [ ] Confirm Calico Design's copyright and distribution authorization for all code and artwork.
- [ ] Run the current official WordPress Plugin Check and resolve or document every result.
- [ ] Validate `readme.txt` with the WordPress.org readme validator.
- [ ] Run WordPress Coding Standards with PHPCS.
- [ ] Run PHP syntax checks on PHP 7.4, 8.1, 8.2, 8.3, 8.4, and 8.5.
- [ ] Test the minimum matrix: WordPress 6.5, Elementor 3.20.0, PHP 7.4.
- [ ] Test the current matrix: WordPress 7.0.2, Elementor 4.2.2, PHP 8.3.
- [ ] Test Elementor inactive and an Elementor version below 3.20.0.
- [ ] Test activation, deactivation, reactivation, and uninstall/reinstall content retention.
- [ ] Test creation, editing, duplicate/copy-paste, template save/import, and multiple widgets.
- [ ] Test desktop, tablet, mobile, LTR, and RTL layouts.
- [ ] Test long names, long descriptions, missing prices, multiple prices, special characters, apostrophes, and currency symbols.
- [ ] Test Hello Elementor, the current default block theme, and a classic theme.
- [ ] Test with `WP_DEBUG` and `SCRIPT_DEBUG` enabled.
- [ ] Capture real screenshots from the tested build and add them to the WordPress.org `/assets` directory.
- [ ] Verify the version is `2.1.0` in the main plugin header, constant, readme stable tag, changelog, SVN tag, and release ZIP.
- [ ] Inspect the final ZIP and confirm it contains one root folder and no development-only files.

## WordPress.org SVN layout

```text
/assets
/tags/2.1.0
/trunk
```

Runtime plugin files and `readme.txt` belong directly in `/trunk` and `/tags/2.1.0`. Directory icons, banners, and screenshots belong in repository-level `/assets`. Do not commit release ZIP files to SVN.
