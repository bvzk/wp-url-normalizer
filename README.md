# wp-url-normalizer

A lightweight WordPress plugin that enforces lowercase URLs and trailing slashes via 301 redirects. Zero dependencies, no settings page — just drop it in and it works.

## What it does

- Lowercases all URL paths (`/About-Us/` → `/about-us/`)
- Enforces trailing slashes (`/about-us` → `/about-us/`)
- Collapses double slashes (`/about//us/` → `/about/us/`)
- 301-redirects anything that doesn't match canonical format
- Preserves query strings (`?utm_source=...` passes through untouched)

## What it skips

- Non-GET requests (POST, PUT, DELETE — untouched)
- WordPress admin (`/wp-admin/`)
- REST API (`/wp-json/`)
- AJAX, CRON, XMLRPC, CLI
- Static files (`.jpg`, `.css`, `.js`, `.png`, etc.)
- `/wp-content/` and `/wp-includes/`

## Installation

1. Download `url-normalizer.php`
2. Upload to `/wp-content/plugins/` or `/wp-content/mu-plugins/`
3. Activate in **Plugins → Installed Plugins** (not needed for mu-plugins)

No configuration needed.

## Extending via filters

Disable path lowercasing (e.g. for OAuth callbacks or case-sensitive slugs):

```php
add_filter('url_normalizer_lowercase_path', '__return_false');
```

Add custom skip prefixes:

```php
add_filter('url_normalizer_skip_prefixes', function ($prefixes) {
    $prefixes[] = '/my-custom-api/';
    return $prefixes;
});
```

## Why this exists

WordPress doesn't normalise URLs by default. The same page is accessible at:

```
/About-Us/
/about-us/
/about-us
```

Google treats these as separate URLs, splits your backlink value, and wastes crawl budget on duplicates. This plugin fixes that with a single 301 redirect at the `init` hook.

## Requirements

- WordPress 5.9+
- PHP 8.0+

## Compatibility

Tested on WordPress 6.9 with Yoast SEO and Cloudflare. The skip list covers common WP integration points — if you find a conflict, open an issue.

## Changelog

### 1.6
- Fixed: scheme now taken from `home_url()` — no longer hardcoded to `https`
- Fixed: www no longer stripped from canonical host — prevents `wp_safe_redirect` mismatch
- Fixed: `is_ssl()` used instead of `$_SERVER['HTTPS']` — works correctly behind reverse proxies
- Added: `apply_filters('url_normalizer_skip_prefixes')` — extensible skip list
- Added: `apply_filters('url_normalizer_lowercase_path')` — opt-out for path lowercasing
- Added: host mismatch guard against Host header injection
- Added: `user_trailingslashit()` — respects WordPress permalink settings

### 1.5
- Initial public release

## Author

Eugene Bevziuk — [bvzk.io](https://bvzk.io?utm_source=github&utm_medium=referral&utm_campaign=social_traffic)

## License

GPL-2.0-or-later — see [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)