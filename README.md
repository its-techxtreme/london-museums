# London Museums Directory

A WordPress directory site for museums in London, with a custom museum post type, category and borough browsing, search, a map page, and custom theme templates.

| | |
| --- | --- |
| **Live** | [londonmuseums.co.uk](https://londonmuseums.co.uk) |
| **Portfolio** | [techxtreme.me/work/london-museums](https://techxtreme.me/work/london-museums) |

> **Note on version control:** This project was originally built without version control. There is no earlier commit history — this initial commit is the first recorded state of the work. The files were selected for this repository after the fact, so it is a curated snapshot rather than a full server image.

## Screenshot

![London Museums Directory home page](london-museums/app/public/Screenshots/londonmuseums-home.png)

## Repository layout

- `london-museums/` — the final build
  - `app/public/wp-content/themes/dplace/` — the modified dPlace theme: custom London Museums templates, compatibility, SEO, and performance files (`london-museums-*.php`, `page-museums.php`, `front-page.php`, and related headers/footers)
  - `app/public/html website (reference)/project/london-museums-directory/` — a custom WordPress plugin defining the `museum` post type, its fields, templates, search, and importer
  - `conf/` — Nginx, PHP-FPM, and MySQL templates for the local stack
  - `app/public/Screenshots/` — a small selection of screenshots
- `museums/` — an earlier iteration using the `dlist` theme, kept for reference

WordPress core, third-party plugins, bundled themes, uploads, database dumps, backups, logs, and `wp-config.php` are deliberately excluded; see `.gitignore`.

## Features

- Museum listings backed by a custom post type with fields for location, opening hours, pricing, accessibility, exhibitions, media, and SEO
- Browsing by category and borough, free-text search, and a museum map page
- Custom archive and single-museum templates
- Lightweight SEO and memory/performance adjustments in the theme
- Responsive layout with category, visiting guide, and contact pages

## Stack

WordPress · PHP · MySQL · Nginx · PHP-FPM · custom theme and plugin (PHP, CSS, JavaScript)

## Running locally

These files are a snapshot of a working WordPress installation, not a one-command starter. To run the site:

1. Install WordPress and place the `dplace` theme files in `wp-content/themes/dplace/` (or `dlist/` for the earlier iteration).
2. Copy `london-museums-directory` into `wp-content/plugins/` and activate it.
3. Use the `conf/` templates as a reference for the local Nginx, PHP-FPM, and MySQL setup. They contain local defaults and should be adjusted before use.
4. Create your own `wp-config.php` from `wp-config-sample.php`; the original is excluded because it contains database credentials and salts.

## Credits and license

The `dplace` and `dlist` themes are modified versions of themes by [wpWax](https://wpwax.com), distributed under GPL v2 or later. The custom London Museums plugin is GPL v2 or later (see its readme). WordPress core and third-party plugins retain their own licenses.

## Author

Atharva (Techxtreme)
