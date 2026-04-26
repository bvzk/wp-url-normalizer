<?php
/**
 * Plugin Name: URL Normalizer (force lowercase and trailing slash)
 * Description: Ensures all URLs are lowercase and end with a trailing slash (except files). Query string remains unchanged.
 * Version: 1.5
 * Author: Eugene Bevziuk
 * Author URI: https://bvzk.io
 * Plugin URI: https://github.com/bvzk/wp-url-normalizer
 * License: MIT
 */

add_action('init', function () {
	// Allow only GET method
	if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
		return;
	}

	// Skip CLI, AJAX, CRON, XMLRPC, REST, admin
	if (
		php_sapi_name() === 'cli' ||
		(defined('DOING_AJAX') && DOING_AJAX) ||
		(defined('DOING_CRON') && DOING_CRON) ||
		(defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) ||
		(defined('REST_REQUEST') && REST_REQUEST) ||
		is_admin() ||
		str_starts_with($_SERVER['REQUEST_URI'], '/wp-admin/') ||
		str_starts_with($_SERVER['REQUEST_URI'], '/wp-login.php') ||
		str_starts_with($_SERVER['REQUEST_URI'], '/wp-json/') ||
		str_starts_with($_SERVER['REQUEST_URI'], '/wp-content/') ||
		str_starts_with($_SERVER['REQUEST_URI'], '/wp-includes/')
	) {
		return;
	}

	$uri = $_SERVER['REQUEST_URI'] ?? '/';

	// Get canonical host and scheme from WP config
	$canonical_url    = home_url('/');
	$canonical_scheme = parse_url($canonical_url, PHP_URL_SCHEME) ?? 'https';
	$canonical_host   = parse_url($canonical_url, PHP_URL_HOST);
	$canonical_host   = preg_replace('/^www\./', '', $canonical_host);

	$current_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
	$current_host   = sanitize_text_field($_SERVER['HTTP_HOST'] ?? '');
	$current_host   = preg_replace('/^www\./', '', $current_host);

	$parsed = parse_url($uri);
	$path   = $parsed['path'] ?? '/';
	$query  = $parsed['query'] ?? '';

	$normalized_path = preg_replace('#/+#', '/', strtolower($path));

	// Skip static file requests (e.g. .jpg, .css, .js)
	if (preg_match('/\.[a-z0-9]{2,6}$/i', $normalized_path)) {
		return;
	}

	// Ensure trailing slash
	if (substr($normalized_path, -1) !== '/') {
		$normalized_path .= '/';
	}

	$final_url   = $canonical_scheme . '://' . $canonical_host . $normalized_path . ($query ? '?' . $query : '');
	$current_url = $current_scheme . '://' . $current_host . $uri;

	// If already correct — skip
	if ($current_url === $final_url) {
		return;
	}

	wp_safe_redirect($final_url, 301);
	exit;
});