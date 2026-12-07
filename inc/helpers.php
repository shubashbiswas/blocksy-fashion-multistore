<?php
/**
 * Reusable helper functions for Blocksy Fashion Multistore.
 *
 * Provides environment checks, safe asset versioning, template-part wrappers,
 * sanitization utilities, and Blocksy Free integration helpers.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether Blocksy parent helper functions are loaded.
 *
 * @since 0.1.0
 *
 * @return bool
 */
function bfm_is_blocksy_active(): bool {
	return 'blocksy' === get_template() && function_exists( 'blocksy_get_theme_mod' );
}

/**
 * Determine whether WooCommerce is active for the current site.
 *
 * @since 0.1.0
 *
 * @return bool
 */
function bfm_is_woocommerce_active(): bool {
	return class_exists( 'WooCommerce' );
}

/**
 * Resolve an absolute filesystem path inside the child theme directory.
 *
 * @since 0.1.0
 *
 * @param string $relative_path Path relative to BFM_DIR.
 * @return string
 */
function bfm_get_file_path( string $relative_path ): string {
	$normalized = ltrim( str_replace( '\\', '/', $relative_path ), '/' );
	return BFM_DIR . '/' . $normalized;
}

/**
 * Resolve a public URL inside the child theme directory.
 *
 * @since 0.1.0
 *
 * @param string $relative_path Path relative to BFM_URI.
 * @return string
 */
function bfm_get_file_uri( string $relative_path ): string {
	$normalized = ltrim( str_replace( '\\', '/', $relative_path ), '/' );
	return BFM_URI . '/' . $normalized;
}

/**
 * Return a cache-busting version string using file modification time.
 *
 * Falls back to BFM_VERSION if the file does not exist on disk.
 *
 * @since 0.1.0
 *
 * @param string $relative_path Asset path relative to BFM_DIR.
 * @return string
 */
function bfm_asset_version( string $relative_path ): string {
	$full_path = bfm_get_file_path( $relative_path );

	if ( is_file( $full_path ) ) {
		$mtime = filemtime( $full_path );
		if ( false !== $mtime ) {
			return (string) $mtime;
		}
	}

	return BFM_VERSION;
}

/**
 * Safely render a child theme template part with filterable arguments.
 *
 * Mirrors WordPress core get_template_part() while ensuring missing partials
 * do not trigger unexpected output and arguments remain filterable per site.
 *
 * @since 0.1.0
 *
 * @param string      $slug Template slug relative to theme root (without .php).
 * @param string|null $name Optional specialized template name.
 * @param array       $args Optional variables passed to the template part.
 * @return bool True if a matching template was located, false otherwise.
 */
function bfm_get_template_part( string $slug, ?string $name = null, array $args = array() ): bool {
	$slug = ltrim( str_replace( '\\', '/', $slug ), '/' );

	if ( '' === $slug || false !== strpos( $slug, '..' ) ) {
		return false;
	}

	$candidates = array();

	if ( null !== $name && '' !== $name ) {
		$candidates[] = $slug . '-' . $name . '.php';
	}

	$candidates[] = $slug . '.php';

	$located = locate_template( $candidates, false, false );

	if ( '' === $located ) {
		return false;
	}

	/**
	 * Filters arguments passed into a child theme template part.
	 *
	 * @since 0.1.0
	 *
	 * @param array       $args Template arguments.
	 * @param string      $slug Template slug.
	 * @param string|null $name Template specialization name.
	 */
	$filtered_args = apply_filters( 'bfm/template_part_args', $args, $slug, $name );

	get_template_part( $slug, $name, is_array( $filtered_args ) ? $filtered_args : array() );
	return true;
}

/**
 * Read a Blocksy Customizer theme_mod safely even if Blocksy helpers are unavailable.
 *
 * @since 0.1.0
 *
 * @param string $key     Theme mod key.
 * @param mixed  $default Default fallback value.
 * @return mixed
 */
function bfm_get_blocksy_mod( string $key, $default = null ) {
	if ( function_exists( 'blocksy_get_theme_mod' ) ) {
		return blocksy_get_theme_mod( $key, $default );
	}

	return get_theme_mod( $key, $default );
}

/**
 * Sanitize a CSS color value (hex, rgb/rgba, hsl/hsla, or CSS variable reference).
 *
 * @since 0.1.0
 *
 * @param string $color    Raw color input.
 * @param string $fallback Value returned when input is invalid or empty.
 * @return string
 */
function bfm_sanitize_color( string $color, string $fallback = '' ): string {
	$color = trim( $color );

	if ( '' === $color ) {
		return $fallback;
	}

	// Hex colors (#RGB, #RGBA, #RRGGBB, #RRGGBBAA).
	if ( preg_match( '/^#([a-fA-F0-9]{3}|[a-fA-F0-9]{4}|[a-fA-F0-9]{6}|[a-fA-F0-9]{8})$/', $color ) ) {
		return strtolower( $color );
	}

	// Functional rgb/rgba/hsl/hsla notations.
	if ( preg_match( '/^(rgba?|hsla?)\(\s*[0-9.%\s,\/]+\)$/i', $color ) ) {
		return $color;
	}

	// Safe CSS custom property reference: var(--token) or var(--token, fallback).
	if ( preg_match( '/^var\(\s*--[a-zA-Z0-9_-]+(\s*,\s*[a-zA-Z0-9#%.,()\s-]+)?\s*\)$/', $color ) ) {
		return $color;
	}

	return $fallback;
}

/**
 * Sanitize a CSS length/dimension token (px, rem, em, %, vw, vh, or 0).
 *
 * @since 0.1.0
 *
 * @param string $value    Raw CSS length.
 * @param string $fallback Fallback CSS length.
 * @return string
 */
function bfm_sanitize_css_length( string $value, string $fallback = '0px' ): string {
	$value = trim( $value );

	if ( '0' === $value ) {
		return '0px';
	}

	if ( preg_match( '/^-?\d+(\.\d+)?(px|rem|em|%|vw|vh)$/', $value ) ) {
		return $value;
	}

	return $fallback;
}

/**
 * Determine whether an array is a sequential 0-indexed list (PHP 7.4+ safe).
 *
 * @since 0.5.0
 *
 * @param array $array Array to inspect.
 * @return bool
 */
function bfm_array_is_list( array $array ): bool {
	if ( function_exists( 'array_is_list' ) ) {
		return array_is_list( $array );
	}

	if ( array() === $array ) {
		return true;
	}

	$expected = 0;
	foreach ( $array as $key => $unused ) {
		if ( $key !== $expected ) {
			return false;
		}
		++$expected;
	}

	return true;
}

/**
 * Recursively merge two associative arrays without converting scalar keys into lists.
 *
 * @since 0.1.0
 *
 * @param array $defaults  Base defaults array.
 * @param array $overrides Override values array.
 * @return array
 */
function bfm_array_merge_recursive_distinct( array $defaults, array $overrides ): array {
	$merged = $defaults;

	foreach ( $overrides as $key => $value ) {
		if ( is_array( $value ) && isset( $merged[ $key ] ) && is_array( $merged[ $key ] ) ) {
			// Sequential lists replace rather than merge by numeric index.
			if ( bfm_array_is_list( $value ) || bfm_array_is_list( $merged[ $key ] ) ) {
				$merged[ $key ] = $value;
			} else {
				$merged[ $key ] = bfm_array_merge_recursive_distinct( $merged[ $key ], $value );
			}
		} else {
			$merged[ $key ] = $value;
		}
	}

	return $merged;
}

/**
 * Determine whether homepage assets should load on the current request.
 *
 * @since 0.3.0
 *
 * @return bool
 */
function bfm_should_enqueue_homepage_assets(): bool {
	if ( is_front_page() && bfm_get_setting( 'homepage.use_shared_front_page', true ) ) {
		return true;
	}

	if ( is_page_template( 'templates/fashion-homepage.php' ) ) {
		return true;
	}

	global $post;
	if ( $post instanceof WP_Post && has_shortcode( $post->post_content, 'bfm_fashion_homepage' ) ) {
		return true;
	}

	return (bool) apply_filters( 'bfm/homepage/should_enqueue_assets', false );
}

/**
 * Render the Sui Suto fashion homepage sections.
 *
 * @since 0.3.0
 *
 * @return void
 */
function bfm_render_homepage_sections(): void {
	$sections = apply_filters(
		'bfm/homepage/sections',
		array(
			'template-parts/homepage/hero',
			'template-parts/homepage/categories',
			'template-parts/homepage/new-arrivals',
			'template-parts/homepage/trending-collection',
			'template-parts/homepage/best-sellers',
			'template-parts/homepage/editorial',
			'template-parts/homepage/promotional-banner',
			'template-parts/homepage/departments',
			'template-parts/homepage/newsletter',
			'template-parts/homepage/social-gallery',
		)
	);

	echo '<div class="bfm-homepage">';

	/**
	 * Fires before the shared homepage sections render.
	 *
	 * @since 0.3.0
	 */
	do_action( 'bfm/homepage/before' );

	foreach ( (array) $sections as $template_slug ) {
		bfm_get_template_part( (string) $template_slug );
	}

	/**
	 * Fires after the shared homepage sections render.
	 *
	 * @since 0.3.0
	 */
	do_action( 'bfm/homepage/after' );

	echo '</div>';
}

/**
 * Shortcode wrapper [bfm_fashion_homepage] for embedding the shared layout.
 *
 * @since 0.3.0
 *
 * @return string
 */
function bfm_fashion_homepage_shortcode(): string {
	wp_enqueue_style( 'bfm-homepage' );
	ob_start();
	bfm_render_homepage_sections();
	return (string) ob_get_clean();
}
add_shortcode( 'bfm_fashion_homepage', 'bfm_fashion_homepage_shortcode' );
