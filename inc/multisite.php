<?php
/**
 * WordPress Multisite context helpers.
 *
 * Centralizes blog-ID detection, site-slug generation, cache-key isolation,
 * and safe blog-switching utilities so all stores share one codebase while
 * keeping branding, promo content, and WooCommerce catalogs isolated per site.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Check whether WordPress Multisite is enabled.
 *
 * @since 0.1.0
 *
 * @return bool
 */
function bfm_is_multisite(): bool {
	return function_exists( 'is_multisite' ) && is_multisite();
}

/**
 * Return the current site (blog) ID.
 *
 * Returns 1 on single-site installations.
 *
 * @since 0.1.0
 *
 * @return int
 */
function bfm_get_site_id(): int {
	return function_exists( 'get_current_blog_id' ) ? (int) get_current_blog_id() : 1;
}

/**
 * Return a sanitized slug identifying the current site.
 *
 * Useful for CSS body classes and diagnostics. Uses site path on subdirectory
 * installs or domain host on subdomain/single-site installs.
 *
 * @since 0.1.0
 *
 * @return string
 */
function bfm_get_site_slug(): string {
	$site_id = bfm_get_site_id();

	if ( bfm_is_multisite() && function_exists( 'get_site' ) ) {
		$site = get_site( $site_id );

		if ( $site instanceof WP_Site ) {
			$raw_path = trim( (string) $site->path, '/' );

			if ( defined( 'PATH_CURRENT_SITE' ) ) {
				$root_path = trim( (string) PATH_CURRENT_SITE, '/' );
				if ( '' !== $root_path && 0 === strpos( $raw_path, $root_path ) ) {
					$raw_path = trim( substr( $raw_path, strlen( $root_path ) ), '/' );
				}
			}

			$candidate = '' !== $raw_path ? $raw_path : (string) $site->domain;
			$slug      = sanitize_html_class( str_replace( array( '.', '/' ), '-', strtolower( $candidate ) ) );

			if ( '' !== $slug ) {
				/**
				 * Filters the computed slug for the current multisite store.
				 *
				 * @since 0.1.0
				 *
				 * @param string $slug    Sanitized site slug.
				 * @param int    $site_id Current blog ID.
				 */
				return (string) apply_filters( 'bfm/multisite/site_slug', $slug, $site_id );
			}
		}
	}

	$slug = sanitize_html_class( 'site-' . $site_id );

	return (string) apply_filters( 'bfm/multisite/site_slug', $slug, $site_id );
}

/**
 * Prefix a cache or transient key with the current site ID.
 *
 * Prevents transient/object-cache collisions when sites share a global cache.
 *
 * @since 0.1.0
 *
 * @param string $key Unprefixed key.
 * @return string
 */
function bfm_get_site_cache_key( string $key ): string {
	$clean_key = preg_replace( '/[^a-zA-Z0-9_:-]/', '_', $key );
	return 'bfm_s' . bfm_get_site_id() . '_' . $clean_key;
}

/**
 * Execute a callback safely inside a specific multisite blog context.
 *
 * Automatically restores the previous blog context even if an exception occurs.
 *
 * @since 0.1.0
 *
 * @param int      $site_id  Target blog ID.
 * @param callable $callback Callable to execute while switched.
 * @return mixed Callback return value.
 */
function bfm_with_site( int $site_id, callable $callback ) {
	if ( ! bfm_is_multisite() || $site_id <= 0 || $site_id === bfm_get_site_id() ) {
		return $callback();
	}

	switch_to_blog( $site_id );

	try {
		return $callback();
	} finally {
		restore_current_blog();
	}
}

/**
 * Retrieve network sites cleanly when running under Multisite.
 *
 * @since 0.1.0
 *
 * @param array $args Optional WP_Site_Query arguments.
 * @return array List of WP_Site objects, or empty array on single-site.
 */
function bfm_get_network_sites( array $args = array() ): array {
	if ( ! bfm_is_multisite() || ! function_exists( 'get_sites' ) ) {
		return array();
	}

	$defaults = array(
		'archived' => 0,
		'spam'     => 0,
		'deleted'  => 0,
		'number'   => 100,
	);

	return get_sites( wp_parse_args( $args, $defaults ) );
}
