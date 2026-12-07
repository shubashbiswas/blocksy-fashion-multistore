<?php
/**
 * Stylesheet, font, and JavaScript asset registration and loading.
 *
 * Enqueues Google Fonts (Playfair Display + DM Sans) with preconnect hints,
 * layers child theme stylesheets after Blocksy Free's ct-main-styles and
 * ct-woocommerce-styles, and loads view-specific styles only where needed.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the Google Fonts stylesheet URL for Playfair Display and DM Sans.
 *
 * @since 0.5.0
 *
 * @return string
 */
function bfm_get_google_fonts_url(): string {
	$url = 'https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..500&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap';

	/**
	 * Filters the Google Fonts stylesheet URL enqueued by the child theme.
	 *
	 * Return an empty string to disable external Google Fonts when serving
	 * self-hosted fonts on a specific site.
	 *
	 * @since 0.5.0
	 *
	 * @param string $url Google Fonts CSS URL.
	 */
	return (string) apply_filters( 'bfm/assets/google_fonts_url', $url );
}

/**
 * Add preconnect resource hints for Google Fonts when enabled.
 *
 * @since 0.5.0
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Hint type (preconnect, dns-prefetch, etc.).
 * @return array
 */
function bfm_add_font_resource_hints( array $urls, string $relation_type ): array {
	if ( 'preconnect' !== $relation_type || '' === bfm_get_google_fonts_url() ) {
		return $urls;
	}

	$urls[] = array(
		'href' => 'https://fonts.googleapis.com',
	);
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $urls;
}
add_filter( 'wp_resource_hints', 'bfm_add_font_resource_hints', 10, 2 );

/**
 * Build an array of valid registered stylesheet dependencies.
 *
 * Prevents WordPress from silently dropping a child stylesheet if a parent or
 * plugin handle is not registered in the current context.
 *
 * @since 0.1.0
 *
 * @param array<int, string> $candidates Preferred dependency handles.
 * @return array<int, string>
 */
function bfm_filter_registered_style_deps( array $candidates ): array {
	$deps = array();

	foreach ( $candidates as $handle ) {
		if ( wp_style_is( $handle, 'registered' ) || wp_style_is( $handle, 'enqueued' ) ) {
			$deps[] = $handle;
		}
	}

	return $deps;
}

/**
 * Register and enqueue child theme stylesheets.
 *
 * Runs at priority 20 on wp_enqueue_scripts so Blocksy's parent styles
 * (registered/enqueued at priority 10) are already available as dependencies.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_enqueue_styles(): void {
	$fonts_url = bfm_get_google_fonts_url();
	if ( '' !== $fonts_url ) {
		wp_enqueue_style(
			'bfm-fonts',
			$fonts_url,
			array(),
			null
		);
	}

	$parent_deps = bfm_filter_registered_style_deps( array( 'ct-main-styles', 'bfm-fonts' ) );

	wp_register_style(
		'bfm-variables',
		bfm_get_file_uri( 'assets/css/variables.css' ),
		$parent_deps,
		bfm_asset_version( 'assets/css/variables.css' )
	);

	wp_register_style(
		'bfm-base',
		bfm_get_file_uri( 'assets/css/base.css' ),
		array( 'bfm-variables' ),
		bfm_asset_version( 'assets/css/base.css' )
	);

	wp_register_style(
		'bfm-responsive',
		bfm_get_file_uri( 'assets/css/responsive.css' ),
		array( 'bfm-base' ),
		bfm_asset_version( 'assets/css/responsive.css' )
	);

	wp_register_style(
		'bfm-homepage',
		bfm_get_file_uri( 'assets/css/homepage.css' ),
		array( 'bfm-base' ),
		bfm_asset_version( 'assets/css/homepage.css' )
	);

	$woo_deps = bfm_filter_registered_style_deps( array( 'bfm-base', 'ct-woocommerce-styles' ) );

	wp_register_style(
		'bfm-shop',
		bfm_get_file_uri( 'assets/css/shop.css' ),
		$woo_deps,
		bfm_asset_version( 'assets/css/shop.css' )
	);

	wp_register_style(
		'bfm-product',
		bfm_get_file_uri( 'assets/css/product.css' ),
		$woo_deps,
		bfm_asset_version( 'assets/css/product.css' )
	);

	wp_register_style(
		'bfm-woo-pages',
		bfm_get_file_uri( 'assets/css/woo-pages.css' ),
		$woo_deps,
		bfm_asset_version( 'assets/css/woo-pages.css' )
	);

	wp_enqueue_style( 'bfm-variables' );
	wp_enqueue_style( 'bfm-base' );
	wp_enqueue_style( 'bfm-responsive' );

	if ( function_exists( 'bfm_should_enqueue_homepage_assets' ) && bfm_should_enqueue_homepage_assets() ) {
		wp_enqueue_style( 'bfm-homepage' );
	}

	/**
	 * Fires after core child theme styles are enqueued.
	 *
	 * Feature modules can enqueue 'bfm-homepage', 'bfm-shop', 'bfm-product',
	 * or 'bfm-woo-pages' here.
	 *
	 * @since 0.1.0
	 */
	do_action( 'bfm/assets/styles_enqueued' );
}
add_action( 'wp_enqueue_scripts', 'bfm_enqueue_styles', 20 );

/**
 * Register and enqueue child theme frontend scripts.
 *
 * Uses deferred loading in the footer with zero jQuery dependency.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_enqueue_scripts(): void {
	wp_register_script(
		'bfm-storefront',
		bfm_get_file_uri( 'assets/js/storefront.js' ),
		array(),
		bfm_asset_version( 'assets/js/storefront.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$shop_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
		? (string) wc_get_page_permalink( 'shop' )
		: home_url( '/' );

	$frontend_config = array(
		'siteId'      => bfm_get_site_id(),
		'siteSlug'    => bfm_get_site_slug(),
		'isMultisite' => bfm_is_multisite(),
		'isWooActive' => bfm_is_woocommerce_active(),
		'shopUrl'     => esc_url_raw( $shop_url ),
		'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
		'restUrl'     => esc_url_raw( rest_url() ),
		'i18n'        => array(
			'addingToBag'    => __( 'Adding…', 'blocksy-fashion-multistore' ),
			'addedToBag'     => __( 'Added to Bag', 'blocksy-fashion-multistore' ),
			'decreaseQty'    => __( 'Decrease quantity', 'blocksy-fashion-multistore' ),
			'increaseQty'    => __( 'Increase quantity', 'blocksy-fashion-multistore' ),
			'chooseOption'   => __( 'Choose an option', 'blocksy-fashion-multistore' ),
			'filtersLabel'   => __( 'Filters', 'blocksy-fashion-multistore' ),
			'closeFilters'   => __( 'Close filters', 'blocksy-fashion-multistore' ),
		),
	);

	/**
	 * Filters frontend configuration localized to window.bfmStorefrontConfig.
	 *
	 * @since 0.1.0
	 *
	 * @param array $frontend_config Localized data array.
	 */
	$frontend_config = (array) apply_filters( 'bfm/assets/frontend_config', $frontend_config );

	wp_localize_script( 'bfm-storefront', 'bfmStorefrontConfig', $frontend_config );
	wp_enqueue_script( 'bfm-storefront' );

	/**
	 * Fires after child theme frontend scripts are enqueued.
	 *
	 * @since 0.1.0
	 */
	do_action( 'bfm/assets/scripts_enqueued' );
}
add_action( 'wp_enqueue_scripts', 'bfm_enqueue_scripts', 20 );

/**
 * Enqueue branding variables and fonts inside the block editor.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_enqueue_editor_assets(): void {
	$fonts_url = bfm_get_google_fonts_url();
	if ( '' !== $fonts_url ) {
		wp_enqueue_style( 'bfm-editor-fonts', $fonts_url, array(), null );
	}

	wp_enqueue_style(
		'bfm-editor-variables',
		bfm_get_file_uri( 'assets/css/variables.css' ),
		array(),
		bfm_asset_version( 'assets/css/variables.css' )
	);

	$branding_css = bfm_build_branding_inline_css();
	if ( '' !== $branding_css ) {
		wp_add_inline_style( 'bfm-editor-variables', wp_strip_all_tags( $branding_css ) );
	}
}
add_action( 'enqueue_block_editor_assets', 'bfm_enqueue_editor_assets', 20 );
