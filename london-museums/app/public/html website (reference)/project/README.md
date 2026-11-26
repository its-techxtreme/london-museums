# London Museums Directory — WordPress plugin

A WordPress plugin that provides a directory of London museums: a custom post type, structured fields, responsive templates, search and filtering, CSV import/export, and view analytics.

## Features

- **Museum post type** with fields for basic information, location and contact details, opening hours, admission, facilities and accessibility, exhibitions and collections, media, reviews, and SEO
- **Templates** — archive grid, single-museum page, and reusable museum card
- **Search and filtering** — text search plus filters for category, borough, entry type, and facilities; includes the `[museum_search]` shortcode
- **CSV import/export** — bulk import with field mapping and validation, sample data included
- **Analytics** — page view tracking, popular museums, daily and monthly statistics, and category distribution
- **Admin tools** — custom columns, bulk actions, and an import dashboard
- **Shortcodes** — `[museum_search]`, `[museum_list category="Art"]`, `[museum_stats]`, `[popular_museums]`
- **Accessibility** — responsive templates following WCAG guidance
- **No extra tables** — data is stored in WordPress custom fields

## Requirements

- WordPress 5.0 or later
- PHP 7.4 or later

## Installation

1. Copy the plugin folder to `/wp-content/plugins/london-museums-directory/`.
2. Activate it from the WordPress admin Plugins screen.
3. Add museums under **Museums → Add New**, or import the bundled sample data from **Museums → Import Data**.
4. To customize a template, copy a file from `templates/` into your active theme.

## License and credits

GPL v2 or later. Analytics charts use Chart.js; icons use Dashicons and custom museum icons; sample images come from Pexels.
