# Changelog

All notable changes to `vm-engine/webms` are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## Unreleased

## 0.4.0 - 2026-12-10

### Added

- Hide from search engines (noindex) and nofollow switches on pages, sections, categories, articles, albums and downloads. Viewers send them as an X-Robots-Tag header, a section's settings also cover its categories and articles (and a category's its articles), and noindex content is left out of the sitemap. Builder pages are not covered.

## 0.3.1 - 2026-12-09

### Fixed

- Custom field text inputs no longer print their own attributes as text under the field (an `@if` inside the `<flux:input>` tag is not compiled by Blade); `step="any"` is now bound only for number fields.

## 0.3.0 - 2026-12-07

**When upgrading:** run `php artisan migrate`, grant `webms.page.publish.update` and `webms.article.publish.update` to your publishers, and update `vm-engine/ui-kit` to ^0.3 (0.3.2 or later for a clean editor status bar).

### Security

- Custom view and layout names are saved only for developers (`webms.access.bypass`); hiding the inputs was the only guard before, and menu items still showed them to everyone.
- A file ID sent by the browser is accepted only for a file the same user uploaded or picked, so another user's (for example private) file cannot be attached.
- Picking from the file manager now requires its read permission on the folder (`fm.read` with the gate authorizer) and refuses trashed files.
- Guests get a 404 instead of the login screen on **private** items, so their addresses no longer reveal that they exist. Protected items still redirect to login; a listed user must log in before opening a private link.
- Tag, menu and menu item actions, and creating a section, album, download or root page, now check the ability on the server; hiding the button was the only guard before.
- `webms.page.publish.update` and `webms.article.publish.update` are enforced: without them a user cannot set Published or Scheduled or change the publication dates. **Grant them to your publishers when upgrading.**

### Added

- `webms.admin.home_route`: the host's dashboard route, shown as the first breadcrumb.
- Tooltips on the admin's icon buttons, and labelled move up/down actions.

### Fixed

- The CMS sidebar group is hidden from users without any CMS ability.
- Validation messages name fields by their label instead of the raw key.
- `/search` no longer returns 404 before `webms:search-reindex` has run: a migration registers the page. Run `php artisan migrate`.
- Empty admin lists say what is missing and offer to add it.
- Article list: category and featured moved into the title cell, so the actions stay on screen.
- Album image buttons are always visible (they never appeared on touch screens).
- Builder canvas height fits the window; the access, field definition and variable cards start collapsed.
- Forms: developer-only options are hidden from editors; clearer parent, inherit and section fields; "Cancel" instead of "Back"; file fields use a drop zone with plain upload errors; the variable card no longer crashes for non-managers.
- Lists: translated status and type labels, slugs shown as paths, section counts link to their categories and articles, one pagination footer, and an optional dashboard breadcrumb (`webms.admin.home_route`).
- Menus: the add form is behind a button, inactive items are marked, the URL is required for URL items.
- Analytics settings: shorter help and clearer card titles.
- Page builder: one publish button that says what it does (unpublish moved to a menu), a warning before publishing an empty layout, required widget choices block Apply, tags are picked from a list, categories follow the chosen section, clearer setting labels, and the custom class field is developer-only.
- A published builder page with no widgets returns 404 and is left out of the sitemap.
- Polish: slug rule on every slug field, plain card names for extra fields and text variables, "Ubah" and "Bagian" in Indonesian, no row-number columns, no empty actions column, a drag hint, drag handles on every menu level, plain builder region names, and wider spacing before Delete on phones.
- Public pages: narrower article text, no numbers in the breadcrumb, and card images are skipped by keyboard and screen readers.
- The rich-text editor and file fields no longer fail with `Unable to find component [filemanager::file-picker]` when `vm-engine/file-manager` is installed but its provider is not registered (composer `dont-discover`). The file manager now counts as available only when its provider is loaded.

### Changed

- The admin renders in your app's `layouts::app` by default (the bundled `webms::layouts.admin` when there is none). Set `webms.admin.layout` to keep another view.
- Requires `vm-engine/ui-kit` ^0.3.
- **Album, article, category, download, page and section lists** use the shared `<x-ui::filter-bar>` in place of the advanced-filter fly-out: a Filter button toggles a panel with the search and the status, type, section, category and visibility filters, plus a reset button. New `WithListFilters` trait. The menu, tag, builder page and search term lists share the same bar and cards.

## 0.2.1 - 2026-12-04

### Changed

- `vm-engine/file-manager` is now only suggested, no longer a dev requirement. The test suite runs without it: the seven tests that need it skip when it isn't installed, and `tests/TestCase.php` registers its service provider only when present. `testbench.yaml` no longer lists the provider and `phpstan.neon` ignores the optional `FmFile` class.

## 0.2.0 - 2026-12-04

### Added

- `<x-webms::admin-scripts />`: the Sortable and `webms-admin.js` script tags, so a host layout can load them with one tag (use it on `webms.admin.*` routes).
- Page Builder (Admin → Page Builder), ported from synmod-cms 2.5.0: standalone pages composed from the eight widgets on a live iframe canvas. Widgets go into the regions a template declares (`full` and `sidebar-right` ship; add more with the new `webms.builder.templates` config key) and can be dragged within and across regions, duplicated and removed (with confirmation). Regions and widgets are styled from a curated Tailwind class palette that ships compiled in `webms-frontend.css` (no host build step), including a full-width `mx-[calc(50%-50vw)]` class, plus free-text custom class names (plain names only, at most 20). Every widget has an optional heading. Edits stay in a draft until published. Builder pages get a public route, can be menu targets (*Builder Page*) and are listed in the sitemap. New abilities: `webms.builder.{create,read,update,delete}`, `webms.builder.publish.{read,update}`.
- `<x-webms::widget.gallery>`: `showAlbumTitle` prints the album name as a linked heading above the grid (off by default; on in the Page Builder).

### Changed

- **Breaking:** the admin is rebuilt on Flux and `vm-engine/ui-kit` (both now required). Custom admin layouts must render `<x-ui::toastr />` and `<x-ui::confirm-dialog />` and drop `webms-admin.css` / `phosphor.css`. The admin Tailwind bundle (`webms-admin.css`) is gone; the host's Tailwind build must scan webms views (`@source`, see README). `AdminNav` icons are Heroicon names.
- **Breaking:** `webms-notify` is now `ui-notify`; the `webms-confirm` closure event is replaced by `<x-ui::confirm-button>` (delete tokens only); Livewire `open-modal-*` / `open-drawer-*` events are now Flux modal events (`Flux::modal('name')->show()`).
- **Breaking:** the `<x-webms::ui.*>` kit is removed except `ui.datepicker`, which the public field-filter bars still use.
- Widget registry `icon` values are Heroicon names (was Phosphor classes); the builder picker and canvas placeholders render them with `<flux:icon>`.
- `<x-webms::admin-sidebar />` renders a `flux:sidebar.group` (was a `flux:sidebar.nav`), so it nests inside a host sidebar. The bundled `webms::layouts.admin` wraps it in a `nav`.
- The admin can render in the host app layout: set `admin.layout` to it (e.g. `layouts::app`), load `<x-webms::admin-scripts />` and `<x-ui::toastr />`, and list `<x-webms::admin-sidebar />` (for example through authman's `nav.items`).
- New shared admin components: `x-webms::card`, `row-link`, `status-badge`, `list-footer`, `save-bar`.
- The page form's parent picker indents sub pages with adv-select `depth` instead of a `— ` label prefix.
- README: the CSP section notes that the demo seeder's picsum.photos images need `csp.img_src` entries outside `local`.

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
