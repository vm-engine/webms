# Changelog

All notable changes to `vm-engine/webms` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [Unreleased]

### Fixed

- Admin dark mode: the selected value in a single-select `adv-select` was dark text on a dark background and almost unreadable.

## [0.1.0] - 2026-10-27

### Added

- First standalone release, ported from Synapse's `synmod-cms`: pages, sections, categories, articles, tags, albums and banners, downloads, menus, media galleries, custom variables and custom fields, multi-language content, search, sitemap, RSS feeds, Google Analytics / Search Console, per-item access lists, and the full admin and public viewers.
- `config/webms.php` holds every setting (no setup command, no JSON config).
- A built-in route registry (`webms_routes`) behind `Route::fallback()`, replacing synapps-fallback; app routes always win.
- Gate-based abilities (`webms.*`), the `webms.can` middleware and the `@webmsCan` / `@webmsDev` Blade directives.
- Pluggable access-list principals: `users`, `spatie`, or a custom `PrincipalResolver`.
- A `webms_settings` table for CMS settings and the `WebmsActivity` event for audit logging.
- A Content Security Policy middleware with nonces (`csp_nonce()`), configurable under `webms.csp`.
- A self-hosted Jodit editor. With vm-engine/file-manager it browses the file manager; without it, the editor and file fields upload directly (`webms.uploads`).
- A `webms_files` table for files attached to albums, downloads and media galleries.
- A prebuilt admin UI kit (`<x-webms::ui.*>`) and frontend styles (Tailwind 4, no preflight), Phosphor icons, flatpickr and SortableJS, served from `/webms-assets`.
- `webms:search-reindex`, `webms:sanitize-content` and `webms:prune-media-galleries` commands.

### Security

- Direct uploads (editor and file fields without file-manager) are checked by content type as well as file name, so a renamed HTML file can't be stored on the public disk. `svg` is not in the default `uploads.allowed_extensions`, as SVG can carry script.
- Rich text is sanitised with HTMLPurifier on every write; delete actions use signed tokens; the admin and public routes send a nonce-based Content Security Policy.

[0.1.0]: https://github.com/vm-engine/webms/releases/tag/v0.1.0
