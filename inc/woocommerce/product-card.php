<?php
/**
 * WooCommerce product card customization hooks.
 *
 * Layers fashion archive enhancements (percentage sale flash for simple and
 * variable products, New Arrival badge, secondary hover swap, and consistent
 * aspect ratio) onto Blocksy Free's product card hooks.
 *
 * @package BlocksyFashionMultistore
 * @since   0.4.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add fashion card classes on WooCommerce archive loops.
 *
 * @since 0.4.0
 *
 * @param array      $classes Post classes.
 * @param WC_Product $product Product object.
 * @return array
 */
function bfm_filter_archive_product_classes( array $classes, $product ): array {
	if ( ! $product instanceof WC_Product ) {
		return $classes;
	}

	if ( is_admin() || ( function_exists( 'is_product' ) && is_product() && doing_filter( 'woocommerce_post_class' ) && get_queried_object_id() === $product->get_id() ) ) {
		return $classes;
	}

	$classes[] = 'bfm-woo-card';

	if ( bfm_get_setting( 'storefront.show_hover_image', true ) ) {
		$classes[] = 'bfm-woo-card--hover';
	}

	return $classes;
}
add_filter( 'woocommerce_post_class', 'bfm_filter_archive_product_classes', 20, 2 );

/**
 * Enable Blocksy's native secondary gallery hover swap on product cards when enabled.
 *
 * @since 0.5.0
 *
 * @param mixed $layout Blocksy woo_card_layout theme mod array.
 * @return mixed
 */
function bfm_enable_card_hover_swap( $layout ) {
	if ( ! is_array( $layout ) || ! bfm_get_setting( 'storefront.show_hover_image', true ) ) {
		return $layout;
	}

	foreach ( $layout as &$layer ) {
		if ( is_array( $layer ) && isset( $layer['id'] ) && 'product_image' === $layer['id'] ) {
			if ( empty( $layer['product_image_hover'] ) || 'none' === $layer['product_image_hover'] ) {
				$layer['product_image_hover'] = 'swap';
			}
		}
	}
	unset( $layer );

	return $layout;
}
add_filter( 'theme_mod_woo_card_layout', 'bfm_enable_card_hover_swap' );

/**
 * Enforce consistent fashion aspect ratio on Blocksy archive product cards.
 *
 * @since 0.5.0
 *
 * @param string $ratio Current Blocksy card ratio.
 * @return string
 */
function bfm_filter_card_thumbnail_ratio( string $ratio ): string {
	$setting = (string) bfm_get_setting( 'storefront.product_card_ratio', '3/4' );

	if ( in_array( $setting, array( '3/4', '4/5', '1/1' ), true ) ) {
		return $setting;
	}

	return $ratio;
}
add_filter( 'blocksy:woocommerce:product-card:thumbnail:ratio', 'bfm_filter_card_thumbnail_ratio' );

/**
 * Enhance Blocksy's product card badge array with a "New" badge when eligible.
 *
 * @since 0.4.0
 *
 * @param array $badges Existing HTML badge strings from Blocksy.
 * @return array
 */
function bfm_append_new_arrival_badge( array $badges ): array {
	global $product;

	if ( ! $product instanceof WC_Product || ! bfm_get_setting( 'storefront.show_new_badge', true ) ) {
		return $badges;
	}

	$new_days = (int) bfm_get_setting( 'storefront.new_arrival_days', 30 );
	$created  = $product->get_date_created();

	if ( $new_days <= 0 || ! $created instanceof WC_DateTime ) {
		return $badges;
	}

	$age_seconds = time() - $created->getTimestamp();
	if ( $age_seconds >= 0 && $age_seconds <= ( $new_days * DAY_IN_SECONDS ) && $product->is_in_stock() ) {
		$badges[] = sprintf(
			'<span class="bfm-woo-badge bfm-woo-badge--new">%s</span>',
			esc_html__( 'New', 'blocksy-fashion-multistore' )
		);
	}

	return $badges;
}
add_filter( 'blocksy:woocommerce:product-card:badges', 'bfm_append_new_arrival_badge' );

/**
 * Display discount percentage on WooCommerce sale badges (simple and variable).
 *
 * @since 0.4.0
 *
 * @param string     $html    Original sale flash HTML.
 * @param WP_Post    $post    Post object.
 * @param WC_Product $product Product object.
 * @return string
 */
function bfm_format_percentage_sale_flash( string $html, $post, $product ): string {
	if ( ! $product instanceof WC_Product || ! bfm_get_setting( 'storefront.show_sale_percentage', true ) ) {
		return $html;
	}

	if ( ! $product->is_on_sale() ) {
		return $html;
	}

	if ( $product->is_type( 'variable' ) ) {
		$regular = (float) $product->get_variation_regular_price( 'min', true );
		$sale    = (float) $product->get_variation_sale_price( 'min', true );
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
	}

	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return $html;
	}

	$pct = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );

	return sprintf(
		'<span class="onsale">-%d%%</span>',
		$pct
	);
}
add_filter( 'woocommerce_sale_flash', 'bfm_format_percentage_sale_flash', 20, 3 );
