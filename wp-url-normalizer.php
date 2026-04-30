<?php
/**
 * Plugin Name: URL Normalizer (force lowercase and trailing slash)
 * Description: Ensures all URLs are lowercase and end with a trailing slash (except files). Query string remains unchanged.
 * Version: 1.6
 * Author: Eugene Bevziuk
 * Author URI: https://bvzk.io
 * Plugin URI: https://github.com/bvzk/wp-url-normalizer
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 8.0
 */

add_action('init', function () {
	if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
		return;
	}

	if (
		php_sapi_name() === 'cli' ||
		(defined('DOING_AJAX') && DOING_AJAX) ||
		(defined('DOING_CRON') && DOING_CRON) ||
		(defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) ||
		(defined('REST_REQUEST') && REST_REQUEST) ||
		is_admin()
	) {
		return;
	}

	$uri = $_SERVER['REQUEST_URI'] ?? '/';

	if (isset($_GET['debug_uri']) && current_user_can('administrator')) {
    wp_die('<pre>' . esc_html($uri) . '</pre>');
}

	$skip_prefixes = apply_filters('url_normalizer_skip_prefixes', [
		'/wp-admin/',
		'/wp-login.php',
		'/wp-json/',
		'/wp-content/',
		'/wp-includes/',
	]);

	foreach ($skip_prefixes as $prefix) {
		if (str_starts_with($uri, $prefix)) {
			return;
		}
	}

	$canonical_url    = home_url('/');
	$canonical_scheme = parse_url($canonical_url, PHP_URL_SCHEME) ?? 'https';
	$canonical_host   = parse_url($canonical_url, PHP_URL_HOST);

	$current_scheme = is_ssl() ? 'https' : 'http';
	$current_host   = sanitize_text_field($_SERVER['HTTP_HOST'] ?? '');

	if ($current_host !== $canonical_host) {
		return;
	}

	$parsed = parse_url($uri);
	$path   = $parsed['path'] ?? '/';
	$query  = $parsed['query'] ?? '';

	$lowercase_path  = apply_filters('url_normalizer_lowercase_path', true);
	$normalized_path = preg_replace('#/+#', '/', $lowercase_path ? strtolower($path) : $path);

	if (preg_match('/\.[a-z0-9]{2,6}$/i', $normalized_path)) {
		return;
	}

	$normalized_path = user_trailingslashit($normalized_path);

	$final_url   = $canonical_scheme . '://' . $canonical_host . $normalized_path . ($query ? '?' . $query : '');
	$current_url = $current_scheme . '://' . $current_host . $uri;

	if ($current_url === $final_url) {
		return;
	}

	wp_safe_redirect($final_url, 301);
	exit;
});