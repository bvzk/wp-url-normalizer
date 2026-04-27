# wp-url-normalizer

A lightweight WordPress plugin that enforces lowercase URLs and trailing slashes via 301 redirects. Zero dependencies, no settings page — just drop it in and it works.

## What it does

- Lowercases all URL paths (`/About-Us/` → `/about-us/`)
- Enforces trailing slashes (`/about-us` → `/about-us/`)
- Collapses double slashes (`/about//us/` → `/about/us/`)
- 301-redirects anything that doesn't match canonical format
- Preserves query strings (`?utm_source=...` passes through untouched)

## What it skips

The plugin does nothing for:

- Non-GET requests (POST, PUT, DELETE — untouched)
- WordPress admin (`/wp-admin/`)
- REST API (`/wp-json/`)
- AJAX, CRON, XMLRPC, CLI
- Static files (`.jpg`, `.css`, `.js`, `.png`, etc.)
- `/wp-content/` and `/wp-includes/`

## Installation

1. Download `url-normalizer.php`
2. Upload to `/wp-content/plugins/`
3. Activate in **Plugins → Installed Plugins**

That's it. No configuration needed.

## Why this exists

WordPress doesn't normalise URLs by default. The same page is accessible at:

```
/About-Us/
/about-us/
/about-us
```

Google treats these as separate URLs, splits your backlink value, and wastes crawl budget on duplicates. This plugin fixes that with a single 301 redirect at the `init` hook — before WordPress does anything else.

## Requirements

- WordPress 5.9+
- PHP 8.0+ (`str_starts_with` is used)

## Compatibility

Tested with WooCommerce, Yoast SEO, and Rank Math. The skip list covers the common integration points — if you find a conflict, open an issue.

## Author

Eugene Bevziuk — [bvzk.io](https://bvzk.io?utm_source=github&utm_medium=referral&utm_campaign=social_traffic)

## License

MIT
