<?php
/**
 * Child theme bootstrapper and safe module loader.
 *
 * Verifies the Blocksy parent theme environment, registers textdomain support,
 * and loads child theme modules in deterministic dependency order.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Safely require a child theme PHP file using a theme-relative path.
 *
 * Prevents fatal errors if an optional or staged file is missing or unreadable,
 * and ensures paths remain strictly inside the child theme directory.
 *
 * @since 0.1.0
 *
 * @param string $relative_path Path relative to BFM_DIR (e.g., 'inc/helpers.php').
 * @return bool True when the file was found and loaded, false otherwise.
 */
function bfm_require_file( string $relative_path ): bool {
	$normalized = ltrim( str_replace( '\\', '/', $relative_path ), '/' );

	if ( '' === $normalized || false !== strpos( $normalized, '..' ) ) {
		return false;
	}

	$full_path = BFM_DIR . '/' . $normalized;

	if ( ! is_file( $full_path ) || ! is_readable( $full_path ) ) {
		return false;
	}

	require_once $full_path;
	return true;
}

/**
 * Check whether the Blocksy parent theme is active for the current site.
 *
 * @since 0.1.0
 *
 * @return bool
 */
function bfm_is_parent_theme_valid(): bool {
	return 'blocksy' === get_template();
}

/**
 * Register child theme translations and baseline theme supports.
 *
 * Blocksy already registers core supports (title-tag, custom-logo, html5,
 * post-thumbnails, woocommerce). This hook only adds child-specific domain setup.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_setup_theme(): void {
	load_child_theme_textdomain( BFM_TEXT_DOMAIN, BFM_DIR . '/languages' );

	/**
	 * Fires after the child theme setup hook completes.
	 *
	 * @since 0.1.0
	 */
	do_action( 'bfm/after_setup_theme' );
}
add_action( 'after_setup_theme', 'bfm_setup_theme', 20 );

/**
 * Render an admin notice if the child theme is somehow activated without Blocksy.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_render_missing_parent_notice(): void {
	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__(
			'Blocksy Fashion Multistore requires the Blocksy parent theme to be installed and active.',
			'blocksy-fashion-multistore'
		)
	);
}

/**
 * Load all core, integration, and admin modules safely.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_bootstrap(): void {
	if ( ! bfm_is_parent_theme_valid() ) {
		add_action( 'admin_notices', 'bfm_render_missing_parent_notice' );
		add_action( 'network_admin_notices', 'bfm_render_missing_parent_notice' );
		return;
	}

	$core_modules = array(
		'inc/helpers.php',
		'inc/multisite.php',
		'inc/settings.php',
		'inc/branding.php',
		'inc/assets.php',
		'inc/header-footer.php',
		'inc/customizer.php',
	);

	foreach ( $core_modules as $module ) {
		bfm_require_file( $module );
	}

	// Load WooCommerce bridge modules only when WooCommerce is active on this site.
	if ( function_exists( 'bfm_is_woocommerce_active' ) && bfm_is_woocommerce_active() ) {
		$woo_modules = array(
			'inc/woocommerce/hooks.php',
			'inc/woocommerce/archive.php',
			'inc/woocommerce/product-card.php',
			'inc/woocommerce/product-single.php',
			'inc/woocommerce/checkout-account.php',
			'inc/woocommerce/catalog-architecture.php',
		);

		foreach ( $woo_modules as $module ) {
			bfm_require_file( $module );
		}
	}

	// Load admin dashboard modules only inside wp-admin.
	if ( is_admin() ) {
		$admin_modules = array(
			'admin/settings-fields.php',
			'admin/settings-page.php',
		);

		foreach ( $admin_modules as $module ) {
			bfm_require_file( $module );
		}
	}

	/**
	 * Fires once all Blocksy Fashion Multistore modules have been loaded.
	 *
	 * @since 0.1.0
	 */
	do_action( 'bfm/loaded' );
}

bfm_bootstrap();
