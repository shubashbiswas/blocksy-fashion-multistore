<?php
/**
 * Per-site store settings storage and schema management.
 *
 * All settings are stored per blog via get_option() / update_option() under
 * BFM_OPTION_KEY so every site in the Multisite network remains isolated while
 * sharing the same theme codebase.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the default settings schema for a store.
 *
 * Defaults align with the Sui Suto contemporary fashion identity while allowing
 * every site in a Multisite network to customize branding, promotions, and
 * storefront details independently.
 *
 * @since 0.1.0
 *
 * @return array
 */
function bfm_get_default_settings(): array {
	$defaults = array(
		'branding'   => array(
			'brand_name'          => 'SUI SUTO',
			'tagline'             => __( 'Fashion for Every You.', 'blocksy-fashion-multistore' ),
			'logo_id'             => 0,
			'logo_dark_id'        => 0,
			'logo_max_width'      => '160px',
			'primary_color'       => '',
			'primary_hover_color' => '',
			'secondary_color'     => '',
			'accent_color'        => '',
			'surface_color'       => '',
			'surface_alt_color'   => '',
			'text_color'          => '',
			'heading_color'       => '',
			'border_color'        => '',
			'font_heading'        => '',
			'font_body'           => '',
			'button_radius'       => '2px',
		),
		'promo'      => array(
			'announcement_enabled'   => true,
			'announcement_text'      => __( 'Discover Your Everyday Style | Shop the Latest Collection', 'blocksy-fashion-multistore' ),
			'announcement_secondary' => __( 'Style Your Everyday', 'blocksy-fashion-multistore' ),
			'announcement_url'       => '',
			'announcement_bg'        => '',
			'announcement_color'     => '',
		),
		'homepage'   => array(
			'use_shared_front_page'  => true,
			'hero_eyebrow'           => __( 'Sui Suto — Women’s Collection', 'blocksy-fashion-multistore' ),
			'hero_title'             => __( 'Your Style. Your Story.', 'blocksy-fashion-multistore' ),
			'hero_subtitle'          => __( 'Discover the latest fashion trends and everyday essentials, made for your unique style.', 'blocksy-fashion-multistore' ),
			'hero_cta_label'         => __( 'Shop Women', 'blocksy-fashion-multistore' ),
			'hero_cta_url'           => '',
			'hero_secondary_label'   => __( 'Explore New Arrivals', 'blocksy-fashion-multistore' ),
			'hero_secondary_url'     => '#bfm-new-arrivals',
			'hero_image_id'          => 0,
			'hero_mobile_image_id'   => 0,
			'categories_eyebrow'     => __( 'Curated Wardrobe', 'blocksy-fashion-multistore' ),
			'categories_title'       => __( 'Shop by Category', 'blocksy-fashion-multistore' ),
			'categories_subtitle'    => __( 'Contemporary silhouettes designed for effortless everyday dressing.', 'blocksy-fashion-multistore' ),
			'categories_count'       => 8,
			'categories_show_count'  => true,
			'new_arrivals_eyebrow'   => __( 'Just Landed', 'blocksy-fashion-multistore' ),
			'new_arrivals_title'     => __( 'New Arrivals', 'blocksy-fashion-multistore' ),
			'new_arrivals_subtitle'  => __( 'Fresh seasonal pieces curated for modern wardrobes.', 'blocksy-fashion-multistore' ),
			'new_arrivals_count'     => 8,
			'trending_eyebrow'       => __( 'Trending Collection', 'blocksy-fashion-multistore' ),
			'trending_title'         => __( 'Find Your New Favorite Look.', 'blocksy-fashion-multistore' ),
			'trending_subtitle'      => __( 'Effortless cuts, breathable fabrics, and versatile tones made to wear on repeat.', 'blocksy-fashion-multistore' ),
			'trending_cta_label'     => __( 'Shop the Collection', 'blocksy-fashion-multistore' ),
			'trending_cta_url'       => '',
			'trending_image_id'      => 0,
			'bestsellers_eyebrow'    => __( 'Most Loved', 'blocksy-fashion-multistore' ),
			'bestsellers_title'      => __( 'Best Sellers', 'blocksy-fashion-multistore' ),
			'bestsellers_subtitle'   => __( 'Customer favorites across dresses, tops, and everyday essentials.', 'blocksy-fashion-multistore' ),
			'bestsellers_count'      => 8,
			'editorial_eyebrow'      => __( 'Style Your Everyday', 'blocksy-fashion-multistore' ),
			'editorial_title'        => __( 'Made for Your Everyday Moments.', 'blocksy-fashion-multistore' ),
			'editorial_body'         => __( 'Sui Suto creates contemporary, accessible fashion built around real life. From morning commutes to evening gatherings, every piece pairs clean tailoring with comfortable fabrics.', 'blocksy-fashion-multistore' ),
			'editorial_cta_label'    => __( 'Explore the Collection', 'blocksy-fashion-multistore' ),
			'editorial_cta_url'      => '',
			'editorial_image_id'     => 0,
			'promo_eyebrow'          => __( 'Seasonal Edit', 'blocksy-fashion-multistore' ),
			'promo_title'            => __( 'New Season Collection — Limited-Time Offers', 'blocksy-fashion-multistore' ),
			'promo_description'      => __( 'Enjoy special seasonal pricing on select dresses, co-ord sets, and everyday staples while stocks last.', 'blocksy-fashion-multistore' ),
			'promo_badge'            => __( 'Limited Offer', 'blocksy-fashion-multistore' ),
			'promo_cta_label'        => __( 'Shop Offers', 'blocksy-fashion-multistore' ),
			'promo_cta_url'          => '',
			'promo_image_id'         => 0,
			'promo_bg_color'         => '',
			'promo_text_color'       => '',
			'departments_enabled'    => true,
			'departments_slugs'      => 'men,shoes,bags,handbags,jewelry,accessories',
			'newsletter_eyebrow'     => __( 'Fashion Dispatch', 'blocksy-fashion-multistore' ),
			'newsletter_title'       => __( 'Stay in the Know', 'blocksy-fashion-multistore' ),
			'newsletter_subtitle'    => __( 'Receive early access to new drops, restock alerts, and seasonal promotions.', 'blocksy-fashion-multistore' ),
			'newsletter_shortcode'   => '',
			'social_enabled'         => true,
			'social_eyebrow'         => '@suisuto',
			'social_title'           => __( 'Style Your Everyday With Us', 'blocksy-fashion-multistore' ),
			'social_subtitle'        => __( 'Tag your everyday looks and discover how our community wears Sui Suto.', 'blocksy-fashion-multistore' ),
			'social_handle_url'      => '',
			'social_shortcode'       => '',
			'social_image_1'         => 0,
			'social_image_2'         => 0,
			'social_image_3'         => 0,
			'social_image_4'         => 0,
			// Legacy keys retained for backwards filter compatibility.
			'products_eyebrow'       => __( 'Featured Selection', 'blocksy-fashion-multistore' ),
			'products_title'         => __( 'Signature Arrivals', 'blocksy-fashion-multistore' ),
			'products_subtitle'      => __( 'Handpicked pieces from our latest fashion drop.', 'blocksy-fashion-multistore' ),
			'products_source'        => 'featured',
			'products_count'         => 8,
			'products_cta_label'     => __( 'View All Products', 'blocksy-fashion-multistore' ),
		),
		'footer'     => array(
			'footer_enabled'     => true,
			'footer_description' => __( 'Fashion for Every You. Contemporary, affordable clothing and accessories designed for everyday confidence in Bangladesh and worldwide.', 'blocksy-fashion-multistore' ),
			'contact_email'      => 'hello@suisuto.com',
			'contact_phone'      => '+880 1700-000000',
			'contact_address'    => __( 'Dhaka, Bangladesh · Worldwide Shipping', 'blocksy-fashion-multistore' ),
			'social_instagram'   => '',
			'social_facebook'    => '',
			'social_tiktok'      => '',
			'social_pinterest'   => '',
			'payment_note'       => __( 'Secure checkout powered by WooCommerce. Supports local & international payment methods enabled at checkout.', 'blocksy-fashion-multistore' ),
			'copyright_text'     => '',
		),
		'storefront' => array(
			'new_arrival_days'              => 30,
			'container_max'                 => '1340px',
			'show_sale_percentage'          => true,
			'show_new_badge'                => true,
			'show_hover_image'              => true,
			'product_card_ratio'            => '3/4',
			'free_shipping_notice'          => __( 'Nationwide delivery across Bangladesh & tracked international shipping available at checkout.', 'blocksy-fashion-multistore' ),
			'size_guide_enabled'            => true,
			'size_guide_title'              => __( 'Size Guide', 'blocksy-fashion-multistore' ),
			'size_guide_content'            => "XS: Bust 31-32 in (79-81 cm) | Waist 24-25 in (61-64 cm) | Hip 34-35 in (86-89 cm)\nS: Bust 33-34 in (84-86 cm) | Waist 26-27 in (66-69 cm) | Hip 36-37 in (91-94 cm)\nM: Bust 35-36 in (89-91 cm) | Waist 28-29 in (71-74 cm) | Hip 38-39 in (97-99 cm)\nL: Bust 37-39 in (94-99 cm) | Waist 30-32 in (76-81 cm) | Hip 40-42 in (102-107 cm)\nXL: Bust 40-42 in (102-107 cm) | Waist 33-35 in (84-89 cm) | Hip 43-45 in (109-114 cm)\nXXL: Bust 43-45 in (109-114 cm) | Waist 36-38 in (91-97 cm) | Hip 46-48 in (117-122 cm)",
			'single_product_care_title'     => __( 'Product Details & Care', 'blocksy-fashion-multistore' ),
			'single_product_care_text'      => __( 'Designed for everyday comfort and lasting drape. Gentle machine wash or hand wash cold; steam lightly on low heat.', 'blocksy-fashion-multistore' ),
			'single_product_shipping_title' => __( 'Shipping Information', 'blocksy-fashion-multistore' ),
			'single_product_shipping_text'  => __( 'Bangladesh: Estimated 2–4 business days. International: Tracked courier delivery in 5–10 business days. Live shipping rates calculate at checkout.', 'blocksy-fashion-multistore' ),
			'single_product_returns_title'  => __( 'Returns & Exchanges', 'blocksy-fashion-multistore' ),
			'single_product_returns_text'   => __( 'Easy 14-day size exchanges and returns on unworn items with original tags attached.', 'blocksy-fashion-multistore' ),
		),
	);

	/**
	 * Filters the default settings schema for a store.
	 *
	 * @since 0.1.0
	 *
	 * @param array $defaults Default settings structure.
	 */
	return (array) apply_filters( 'bfm/settings/defaults', $defaults );
}

/**
 * Internal per-request cache keyed by blog ID so switch_to_blog() never leaks.
 *
 * @since 0.1.0
 *
 * @param bool   $reset Optional. When true, clears cache for current site.
 * @param ?array $set   Optional. When provided, stores settings in cache.
 * @return ?array
 */
function _bfm_settings_cache( bool $reset = false, ?array $set = null ): ?array {
	static $cache = array();

	$site_id = bfm_get_site_id();

	if ( $reset ) {
		unset( $cache[ $site_id ] );
		return null;
	}

	if ( null !== $set ) {
		$cache[ $site_id ] = $set;
	}

	return $cache[ $site_id ] ?? null;
}

/**
 * Retrieve all merged settings for the current site.
 *
 * @since 0.1.0
 *
 * @param bool $force_refresh Bypass the in-memory request cache.
 * @return array
 */
function bfm_get_settings( bool $force_refresh = false ): array {
	if ( ! $force_refresh ) {
		$cached = _bfm_settings_cache();
		if ( null !== $cached ) {
			return $cached;
		}
	}

	$defaults = bfm_get_default_settings();
	$saved    = get_option( BFM_OPTION_KEY, array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$merged = bfm_array_merge_recursive_distinct( $defaults, $saved );

	/**
	 * Filters the resolved settings for the current site.
	 *
	 * @since 0.1.0
	 *
	 * @param array $merged  Merged site settings.
	 * @param int   $site_id Current blog ID.
	 */
	$resolved = (array) apply_filters( 'bfm/settings', $merged, bfm_get_site_id() );

	_bfm_settings_cache( false, $resolved );

	return $resolved;
}

/**
 * Retrieve a single setting using dot notation (e.g. 'branding.primary_color').
 *
 * @since 0.1.0
 *
 * @param string $path    Dot-separated setting path.
 * @param mixed  $default Fallback if the path does not exist.
 * @return mixed
 */
function bfm_get_setting( string $path, $default = null ) {
	if ( '' === $path ) {
		return $default;
	}

	$value = bfm_get_settings();
	$parts = explode( '.', $path );

	foreach ( $parts as $segment ) {
		if ( ! is_array( $value ) || ! array_key_exists( $segment, $value ) ) {
			return $default;
		}
		$value = $value[ $segment ];
	}

	return $value;
}

/**
 * Sanitize store settings against the canonical schema.
 *
 * @since 0.1.0
 *
 * @param array $input Raw settings payload.
 * @return array Sanitized settings ready for update_option().
 */
function bfm_sanitize_settings( array $input ): array {
	$defaults = bfm_get_default_settings();
	$merged   = bfm_array_merge_recursive_distinct( $defaults, $input );

	$b = $merged['branding'];
	$p = $merged['promo'];
	$h = $merged['homepage'];
	$f = $merged['footer'];
	$s = $merged['storefront'];

	$allowed_sources = array( 'featured', 'latest', 'on_sale', 'best_selling' );
	$allowed_ratios  = array( '3/4', '4/5', '1/1', 'auto' );

	$sanitized = array(
		'branding'   => array(
			'brand_name'          => sanitize_text_field( (string) $b['brand_name'] ),
			'tagline'             => sanitize_text_field( (string) $b['tagline'] ),
			'logo_id'             => absint( $b['logo_id'] ),
			'logo_dark_id'        => absint( $b['logo_dark_id'] ),
			'logo_max_width'      => bfm_sanitize_css_length( (string) $b['logo_max_width'], '160px' ),
			'primary_color'       => bfm_sanitize_color( (string) $b['primary_color'], '' ),
			'primary_hover_color' => bfm_sanitize_color( (string) $b['primary_hover_color'], '' ),
			'secondary_color'     => bfm_sanitize_color( (string) $b['secondary_color'], '' ),
			'accent_color'        => bfm_sanitize_color( (string) $b['accent_color'], '' ),
			'surface_color'       => bfm_sanitize_color( (string) $b['surface_color'], '' ),
			'surface_alt_color'   => bfm_sanitize_color( (string) $b['surface_alt_color'], '' ),
			'text_color'          => bfm_sanitize_color( (string) $b['text_color'], '' ),
			'heading_color'       => bfm_sanitize_color( (string) $b['heading_color'], '' ),
			'border_color'        => bfm_sanitize_color( (string) $b['border_color'], '' ),
			'font_heading'        => sanitize_text_field( (string) $b['font_heading'] ),
			'font_body'           => sanitize_text_field( (string) $b['font_body'] ),
			'button_radius'       => bfm_sanitize_css_length( (string) $b['button_radius'], '2px' ),
		),
		'promo'      => array(
			'announcement_enabled'   => ! empty( $p['announcement_enabled'] ),
			'announcement_text'      => sanitize_text_field( (string) $p['announcement_text'] ),
			'announcement_secondary' => sanitize_text_field( (string) $p['announcement_secondary'] ),
			'announcement_url'       => esc_url_raw( (string) $p['announcement_url'] ),
			'announcement_bg'        => bfm_sanitize_color( (string) $p['announcement_bg'], '' ),
			'announcement_color'     => bfm_sanitize_color( (string) $p['announcement_color'], '' ),
		),
		'homepage'   => array(
			'use_shared_front_page'  => ! empty( $h['use_shared_front_page'] ),
			'hero_eyebrow'           => sanitize_text_field( (string) $h['hero_eyebrow'] ),
			'hero_title'             => sanitize_text_field( (string) $h['hero_title'] ),
			'hero_subtitle'          => sanitize_textarea_field( (string) $h['hero_subtitle'] ),
			'hero_cta_label'         => sanitize_text_field( (string) $h['hero_cta_label'] ),
			'hero_cta_url'           => esc_url_raw( (string) $h['hero_cta_url'] ),
			'hero_secondary_label'   => sanitize_text_field( (string) $h['hero_secondary_label'] ),
			'hero_secondary_url'     => sanitize_text_field( (string) $h['hero_secondary_url'] ),
			'hero_image_id'          => absint( $h['hero_image_id'] ),
			'hero_mobile_image_id'   => absint( $h['hero_mobile_image_id'] ),
			'categories_eyebrow'     => sanitize_text_field( (string) $h['categories_eyebrow'] ),
			'categories_title'       => sanitize_text_field( (string) $h['categories_title'] ),
			'categories_subtitle'    => sanitize_textarea_field( (string) $h['categories_subtitle'] ),
			'categories_count'       => max( 2, min( 12, absint( $h['categories_count'] ) ) ),
			'categories_show_count'  => ! empty( $h['categories_show_count'] ),
			'new_arrivals_eyebrow'   => sanitize_text_field( (string) $h['new_arrivals_eyebrow'] ),
			'new_arrivals_title'     => sanitize_text_field( (string) $h['new_arrivals_title'] ),
			'new_arrivals_subtitle'  => sanitize_textarea_field( (string) $h['new_arrivals_subtitle'] ),
			'new_arrivals_count'     => max( 2, min( 12, absint( $h['new_arrivals_count'] ) ) ),
			'trending_eyebrow'       => sanitize_text_field( (string) $h['trending_eyebrow'] ),
			'trending_title'         => sanitize_text_field( (string) $h['trending_title'] ),
			'trending_subtitle'      => sanitize_textarea_field( (string) $h['trending_subtitle'] ),
			'trending_cta_label'     => sanitize_text_field( (string) $h['trending_cta_label'] ),
			'trending_cta_url'       => esc_url_raw( (string) $h['trending_cta_url'] ),
			'trending_image_id'      => absint( $h['trending_image_id'] ),
			'bestsellers_eyebrow'    => sanitize_text_field( (string) $h['bestsellers_eyebrow'] ),
			'bestsellers_title'      => sanitize_text_field( (string) $h['bestsellers_title'] ),
			'bestsellers_subtitle'   => sanitize_textarea_field( (string) $h['bestsellers_subtitle'] ),
			'bestsellers_count'      => max( 2, min( 12, absint( $h['bestsellers_count'] ) ) ),
			'editorial_eyebrow'      => sanitize_text_field( (string) $h['editorial_eyebrow'] ),
			'editorial_title'        => sanitize_text_field( (string) $h['editorial_title'] ),
			'editorial_body'         => sanitize_textarea_field( (string) $h['editorial_body'] ),
			'editorial_cta_label'    => sanitize_text_field( (string) $h['editorial_cta_label'] ),
			'editorial_cta_url'      => esc_url_raw( (string) $h['editorial_cta_url'] ),
			'editorial_image_id'     => absint( $h['editorial_image_id'] ),
			'promo_eyebrow'          => sanitize_text_field( (string) $h['promo_eyebrow'] ),
			'promo_title'            => sanitize_text_field( (string) $h['promo_title'] ),
			'promo_description'      => sanitize_textarea_field( (string) $h['promo_description'] ),
			'promo_badge'            => sanitize_text_field( (string) $h['promo_badge'] ),
			'promo_cta_label'        => sanitize_text_field( (string) $h['promo_cta_label'] ),
			'promo_cta_url'          => esc_url_raw( (string) $h['promo_cta_url'] ),
			'promo_image_id'         => absint( $h['promo_image_id'] ),
			'promo_bg_color'         => bfm_sanitize_color( (string) $h['promo_bg_color'], '' ),
			'promo_text_color'       => bfm_sanitize_color( (string) $h['promo_text_color'], '' ),
			'departments_enabled'    => ! empty( $h['departments_enabled'] ),
			'departments_slugs'      => sanitize_text_field( (string) $h['departments_slugs'] ),
			'newsletter_eyebrow'     => sanitize_text_field( (string) $h['newsletter_eyebrow'] ),
			'newsletter_title'       => sanitize_text_field( (string) $h['newsletter_title'] ),
			'newsletter_subtitle'    => sanitize_textarea_field( (string) $h['newsletter_subtitle'] ),
			'newsletter_shortcode'   => sanitize_text_field( (string) $h['newsletter_shortcode'] ),
			'social_enabled'         => ! empty( $h['social_enabled'] ),
			'social_eyebrow'         => sanitize_text_field( (string) $h['social_eyebrow'] ),
			'social_title'           => sanitize_text_field( (string) $h['social_title'] ),
			'social_subtitle'        => sanitize_textarea_field( (string) $h['social_subtitle'] ),
			'social_handle_url'      => esc_url_raw( (string) $h['social_handle_url'] ),
			'social_shortcode'       => sanitize_text_field( (string) $h['social_shortcode'] ),
			'social_image_1'         => absint( $h['social_image_1'] ),
			'social_image_2'         => absint( $h['social_image_2'] ),
			'social_image_3'         => absint( $h['social_image_3'] ),
			'social_image_4'         => absint( $h['social_image_4'] ),
			'products_eyebrow'       => sanitize_text_field( (string) $h['products_eyebrow'] ),
			'products_title'         => sanitize_text_field( (string) $h['products_title'] ),
			'products_subtitle'      => sanitize_textarea_field( (string) $h['products_subtitle'] ),
			'products_source'        => in_array( $h['products_source'], $allowed_sources, true ) ? $h['products_source'] : 'featured',
			'products_count'         => max( 2, min( 16, absint( $h['products_count'] ) ) ),
			'products_cta_label'     => sanitize_text_field( (string) $h['products_cta_label'] ),
		),
		'footer'     => array(
			'footer_enabled'     => ! empty( $f['footer_enabled'] ),
			'footer_description' => sanitize_textarea_field( (string) $f['footer_description'] ),
			'contact_email'      => sanitize_email( (string) $f['contact_email'] ),
			'contact_phone'      => sanitize_text_field( (string) $f['contact_phone'] ),
			'contact_address'    => sanitize_text_field( (string) $f['contact_address'] ),
			'social_instagram'   => esc_url_raw( (string) $f['social_instagram'] ),
			'social_facebook'    => esc_url_raw( (string) $f['social_facebook'] ),
			'social_tiktok'      => esc_url_raw( (string) $f['social_tiktok'] ),
			'social_pinterest'   => esc_url_raw( (string) $f['social_pinterest'] ),
			'payment_note'       => sanitize_text_field( (string) $f['payment_note'] ),
			'copyright_text'     => sanitize_text_field( (string) $f['copyright_text'] ),
		),
		'storefront' => array(
			'new_arrival_days'              => max( 0, min( 365, absint( $s['new_arrival_days'] ) ) ),
			'container_max'                 => bfm_sanitize_css_length( (string) $s['container_max'], '1340px' ),
			'show_sale_percentage'          => ! empty( $s['show_sale_percentage'] ),
			'show_new_badge'                => ! empty( $s['show_new_badge'] ),
			'show_hover_image'              => ! empty( $s['show_hover_image'] ),
			'product_card_ratio'            => in_array( $s['product_card_ratio'], $allowed_ratios, true ) ? $s['product_card_ratio'] : '3/4',
			'free_shipping_notice'          => sanitize_text_field( (string) $s['free_shipping_notice'] ),
			'size_guide_enabled'            => ! empty( $s['size_guide_enabled'] ),
			'size_guide_title'              => sanitize_text_field( (string) $s['size_guide_title'] ),
			'size_guide_content'            => sanitize_textarea_field( (string) $s['size_guide_content'] ),
			'single_product_care_title'     => sanitize_text_field( (string) $s['single_product_care_title'] ),
			'single_product_care_text'      => sanitize_textarea_field( (string) $s['single_product_care_text'] ),
			'single_product_shipping_title' => sanitize_text_field( (string) $s['single_product_shipping_title'] ),
			'single_product_shipping_text'  => sanitize_textarea_field( (string) $s['single_product_shipping_text'] ),
			'single_product_returns_title'  => sanitize_text_field( (string) $s['single_product_returns_title'] ),
			'single_product_returns_text'   => sanitize_textarea_field( (string) $s['single_product_returns_text'] ),
		),
	);

	/**
	 * Filters sanitized settings prior to database persistence.
	 *
	 * @since 0.1.0
	 *
	 * @param array $sanitized Sanitized settings array.
	 * @param array $input     Original raw input array.
	 */
	return (array) apply_filters( 'bfm/settings/sanitize', $sanitized, $input );
}

/**
 * Persist updated settings for the current site and clear the request cache.
 *
 * @since 0.1.0
 *
 * @param array $settings Partial or full settings array.
 * @return bool True if updated, false if unchanged or invalid.
 */
function bfm_update_settings( array $settings ): bool {
	$current   = bfm_get_settings( true );
	$combined  = bfm_array_merge_recursive_distinct( $current, $settings );
	$sanitized = bfm_sanitize_settings( $combined );

	$updated = update_option( BFM_OPTION_KEY, $sanitized, true );
	_bfm_settings_cache( true );

	return (bool) $updated;
}

/**
 * Reset the current site's store settings back to defaults.
 *
 * @since 0.1.0
 *
 * @return bool
 */
function bfm_reset_settings(): bool {
	$deleted = delete_option( BFM_OPTION_KEY );
	_bfm_settings_cache( true );

	return (bool) $deleted;
}
