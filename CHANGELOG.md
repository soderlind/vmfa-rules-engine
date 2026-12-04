# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.8.2] - 2026-12-04

### Changed

- Minimum WordPress version is now 7.0.
- Updated dependencies, including major updates to `@wordpress/scripts` 36, `@wordpress/element` 8, `@wordpress/icons` 15, `@wordpress/components` 43, Vitest 5, jsdom 30 and PHPUnit 12.
- Updated GitHub Actions (`actions/checkout` v7, `actions/setup-node` v7) and the release build now uses Node.js 24.

## [1.8.1] - 2026-12-04

### Fixed

- With Virtual Media Folders 2.3.4+, the Media Library no longer reloads the open folder after each upload. Virtual Media Folders now updates folder counts and removes files that a rule moved elsewhere, and the reload could hide uploads still in progress.

### Changed

- Tested up to WordPress 7.2.

## [1.8.0] - 2026-10-26

### Changed

- Styles use WordPress Design System (`--wpds-*`) tokens, so the UI follows WordPress 7.0+ styling automatically. With Virtual Media Folders 2.2.0+ on WordPress 6.8–6.9, the classic admin palette is used.
- The build adds WP 7 fallback values to every token (`postcss.config.js`), so the add-on still renders correctly with Virtual Media Folders < 2.2.0 on WordPress < 7.
- Accent colors follow the admin color scheme on all supported WordPress versions.

### Removed

- Separate WordPress 7 override stylesheet (`build/wp7-compat.css`).

### Developer

- New `npm run lint:tokens` check.

## [1.7.4] - 2026-08-12

### Fixed

- Prevent a fatal error when the "Virtual Media Folders" parent plugin is missing or older than 2.0.0; show an admin notice instead.

### Changed

- Tested up to WordPress 7.1.

## [1.7.3] - 2026-07-12

### Security

- Resolved the majority of Dependabot alerts by updating build/test dependencies (`npm audit fix`, `@wordpress/scripts` 31 → 32, `@wordpress/components` → 36). Remaining alerts are dev-only transitive dependencies pinned by `@wordpress/scripts`.

### Changed

- Added grouped `.github/dependabot.yml` config (npm/composer/github-actions) to consolidate future dependency update PRs.
- Synced `VMFA_RULES_ENGINE_VERSION` constant with the plugin header version.

## [1.7.2] - 2026-05-04

### Fixed

- Allow both v1 and v2 of composer/installers for broader compatibility

## [1.7.1] - 2026-04-30

### Fixed

- "Between" operator inputs no longer wrap onto a second line in the condition builder — scoped `flex-wrap` to the outer condition row only
- Playground blueprint now installs the plugin from the release ZIP instead of the git directory (fixes missing `vendor/` on activation)

## [1.7.0] - 2026-04-30

### Added

- **9 new EXIF condition matchers**: aperture (f-number), focal length, ISO sensitivity, shutter speed (supports `1/1000` fraction notation), orientation
- **4 new IPTC/XMP condition matchers**: credit, caption, copyright, title — all case-insensitive partial match
- `NumericCompareTrait` — shared `compare_numeric()` for all numeric matchers (gt/gte/lt/lte/eq/between)
- `TextSearchTrait` — shared `text_matches()` for all text partial-match matchers
- Grouped condition type selector in the Rule Editor: `<optgroup>` sections for **General**, **EXIF**, and **IPTC / XMP**
- `group`, `unit`, `step`, `unitPosition` metadata on condition type definitions, used by the React UI

### Changed

- Refactored `DimensionsMatcher`, `FileSizeMatcher`, `ExifCameraMatcher` to use shared traits (no behaviour change)

## [1.6.0] - 2026-03-14

### Changed

- Refactored Plugin class to extend `VirtualMediaFolders\Addon\AbstractPlugin` base class
- Extracted settings tab into new `Admin\SettingsTab` extending `AbstractSettingsTab`
- Removed duplicated singleton boilerplate, textdomain loading, and WP 7 compat CSS

## [1.5.0] - 2026-03-10

### Added

- WP 7.0+ design-token style overrides for rule editor, conditions, and preview panels

## [1.4.4] - 2026-03-08

### Security

- Updated npm and Composer dependencies.

## [1.4.3] - 2026-03-07

### Changed

- Tested up to WordPress 7.0

## [1.4.2] - 2026-02-24

### Changed

- Use `vmfo_upload_folder` filter instead of hooking `wp_generate_attachment_metadata` directly
- New `RuleEvaluator::filter_upload_folder()` receives folder_id, attachment_id, and metadata
- Deprecated `RuleEvaluator::evaluate_on_upload()` (kept for backward compatibility)

## [1.4.1] - 2026-02-13

### Fixed

- Added Node.js build step to GitHub Actions release workflows
- Added `build/` to `.gitignore` (build artifacts should be generated, not committed)

## [1.4.0] - 2026-02-09

### Changed

- Replaced inline plugin updater with shared `class-github-updater.php`

## [1.3.1] - 2025-06-25

### Fixed

- Added `defined( 'ABSPATH' ) || exit` guards to all PHP source files

### Added

- `uninstall.php` for clean plugin removal

## [1.3.0] - 2026-02-07

### Fixed

- Changed `vmfa_rules_engine_skip_if_assigned` filter default from `false` to `true`
- Rules Engine now respects folder assignments made by Editorial Workflow by default
- Prevents race condition where Rules Engine would override Editorial Workflow inbox assignments

### Changed

- Improved hook priority documentation in RuleEvaluator

## [1.2.2] - 2026-01-23

### Changed
- Updated dependencies to latest minor/patch versions

## [1.2.1] - 2026-01-23

### Added
- **Folder Deletion Protection**: Folders with active rules cannot be deleted until rules are removed first

## [1.2.0] - 2026-01-23

### Added
- **Create Folder in Rule Editor**: Added + button next to folder dropdown to create new folders without leaving the rule editor modal
- New folder is automatically selected after creation
- Hierarchical parent folder selection when creating nested folders

### Improved
- Error messages now displayed as proper error elements (red text) instead of help text
- Race condition protections for folder creation and fetching

## [1.1.2] - 2026-01-22

### Fixed
- Fixed folder counts not updating in sidebar after rule-based folder assignment on upload
- Now explicitly calls `vmfRefreshFolders()` after folder assignment to ensure accurate counts

## [1.1.1] - 2026-01-21

### Changed
- Replaced gear icon with settings icon for "Edit rule" button
- Replaced search icon with funnel icon for "Scan with this rule" button

## [1.1.0] - 2026-01-21

### Added
- **Smart Preview Scanning**: Preview now auto-continues scanning until it finds matches (up to safety caps), eliminating empty result screens
- **Glob/Wildcard Filename Matching**: Filename patterns now support glob-style wildcards (`*` and `?`) in addition to regex (e.g., `*06160a12d5c1*.*`)
- **Load More Button with Icon**: Added a visible "Load more" button with down-chevron icon when there are more items to scan

### Improved
- **Server-side Scan Optimization**: New `target_matches` and `max_scan` parameters allow scanning until enough matches are found, reducing round-trips
- **Better UX for Large Libraries**: Auto-loads additional batches when no matches found, with spinner feedback

## [1.0.0] - 2026-01-21

### Added
- **Single Rule Scan**: Scan media using a specific rule with the new search icon button on each rule item
- WordPress Playground blueprint support for easy testing

### Changed
- Blueprint now uses `git:directory` resource for more reliable plugin loading
- Vendor directory now included in repository for Playground compatibility

## [0.4.1] - 2026-01-17

### Changed
- Removed redundant parent plugin dependency checks (now handled by WordPress `Requires Plugins` header)

## [0.4.0] - 2026-01-16

### Added
- **Parent Plugin Tab Integration**: Settings now appear as a tab within Virtual Media Folders "Folder Settings" page
  - Registers via `vmfo_settings_tabs` filter when parent plugin supports tabs
  - URL pattern: `?page=vmfo-settings&tab=rules-engine`

### Changed
- Settings menu no longer appears as separate item under Media when parent supports tabs
- Backwards compatible: falls back to standalone menu if parent plugin is outdated

## [0.3.2] - 2026-01-16

### Fixed

- Fixed WordPress 6.8+ deprecation warnings for TextControl, SelectControl, and ToggleControl components
- Added `__next40pxDefaultSize` and `__nextHasNoMarginBottom` props to all form controls

## [0.3.1] - 2026-01-16

### Fixed

- Fixed namespace reference for GitHubPluginUpdater in main plugin file

## [0.3.0] - 2026-01-16

### Added

- GitHub auto-updater for plugin updates via GitHub releases
- Unit tests for GitHubPluginUpdater class (15 new tests)

## [0.2.1] - 2026-01-16

### Fixed

- Lazy loading pagination offset calculation - now correctly loads all items beyond 300
- Added missing `__nextHasNoMarginBottom` prop to scan options checkbox (WP 6.7 deprecation warning)
- Increased preview table height from 300px to 400px for better scrolling experience

## [0.2.0] - 2026-01-16

### Added

- Lazy loading (infinite scroll) for preview results - loads items automatically as you scroll
- "Scan Options" modal before preview to choose unassigned-only or all media

### Changed

- Renamed "Dry Run (Preview)" button to "Scan Existing Media" for clarity
- Page title changed to "Virtual Media Folders Rules Engine"
- Preview now shows "X of Y" total count with scroll-to-load-more hint
- Default batch size reduced to 50 items per request for better performance

### Fixed

- Button alignment in Rules card header

## [0.1.0] - 2026-01-16

### Added

- Initial release of VMFA Rules Engine add-on for Virtual Media Folders
- Rule-based automatic folder assignment for media uploads
- 8 condition matchers:
  - **Filename Regex**: Match filenames using regular expressions
  - **MIME Type**: Match by file type with wildcard support (e.g., `image/*`)
  - **Dimensions**: Match image width/height with comparison operators
  - **File Size**: Match by file size in KB with range support
  - **EXIF Camera**: Match by camera make/model from EXIF data
  - **EXIF Date**: Match by photo capture date ranges
  - **Author**: Match by WordPress user who uploaded the file
  - **IPTC Keywords**: Match by embedded IPTC keyword metadata
- AND logic for combining multiple conditions within a rule
- Priority-based rule ordering with drag-and-drop reordering
- Stop processing option (first matching rule wins)
- Enable/disable individual rules without deleting them
- Automatic folder assignment on new uploads
- Scan existing media with preview before applying
- REST API endpoints for rule management (`vmfa-rules/v1`)
- React-based admin UI matching vmfa-ai-organizer style
- PHPUnit test suite with Brain Monkey for WordPress mocking (74 tests)

### Requirements

- WordPress 6.8 or higher
- PHP 8.3 or higher
- [Virtual Media Folders](https://developer.developer.developer.developer.developer.developer.developer.developer.developer.developer.developer/) parent plugin

[1.2.1]: https://github.com/soderlind/vmfa-rules-engine/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v1.1.2...v1.2.0
[1.1.2]: https://github.com/soderlind/vmfa-rules-engine/compare/v1.1.1...v1.1.2
[1.1.1]: https://github.com/soderlind/vmfa-rules-engine/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.4.1...v1.0.0
[0.4.1]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.4.0...v0.4.1
[0.4.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.3.3...v0.4.0
[0.3.3]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.3.2...v0.3.3
[0.3.2]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.3.1...v0.3.2
[0.3.1]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.3.0...v0.3.1
[0.3.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.2.1...v0.3.0
[0.2.1]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.2.0...v0.2.1
[0.2.0]: https://github.com/soderlind/vmfa-rules-engine/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/soderlind/vmfa-rules-engine/releases/tag/v0.1.0
