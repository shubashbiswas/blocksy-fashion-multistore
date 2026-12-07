<?php
/**
 * WooCommerce global hooks module.
 *
 * Conditionally enqueues shop, product, and cart/checkout/account stylesheets
 * on matching WooCommerce views (including WooCommerce Cart/Checkout Blocks)
 * without duplicating Blocksy Free styles.
 *
 * @package BlocksyFashionMultistore
 * @since   0.4.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Determine whether the current request is a WooCommerce transactional page
 * (Cart, Checkout, My Account, or Order Received), supporting both Classic
 * shortcodes and WooCommerce Blocks.
 *
 * @since 0.5.0
 *
 * @return bool
 */
function bfm_is_woo_transactional_view(): bool {
	if ( ! function_exists( 'is_cart' ) ) {
		return false;
	}

	if ( is_cart() || is_checkout() || is_account_page() ) {
		return true;
	}

	global $post;
	if ( $post instanceof WP_Post && function_exists( 'has_block' ) ) {
		if ( has_block( 'woocommerce/cart', $post ) || has_block( 'woocommerce/checkout', $post ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Enqueue shop archive, single product, and transactional WooCommerce styles.
 *
 * @since 0.4.0
 *
 * @return void
 */
function bfm_enqueue_woocommerce_assets(): void {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}

	if ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) {
		wp_enqueue_style( 'bfm-shop' );
	}

	if ( is_product() ) {
		wp_enqueue_style( 'bfm-product' );
	}

	if ( bfm_is_woo_transactional_view() ) {
		wp_enqueue_style( 'bfm-woo-pages' );
	}
}
add_action( 'bfm/assets/styles_enqueued', 'bfm_enqueue_woocommerce_assets' );

/**
 * Add WooCommerce context body classes for scoped fashion styling.
 *
 * @since 0.4.0
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function bfm_add_woocommerce_body_classes( array $classes ): array {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return $classes;
	}

	if ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) {
		$classes[] = 'bfm-woo-archive';
	} elseif ( is_product() ) {
		$classes[] = 'bfm-woo-single';
	}

	if ( function_exists( 'is_cart' ) && is_cart() ) {
		$classes[] = 'bfm-woo-cart';
	}

	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$classes[] = 'bfm-woo-checkout';
	}

	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$classes[] = 'bfm-woo-account';
	}

	global $post;
	if ( $post instanceof WP_Post && function_exists( 'has_block' ) ) {
		if ( has_block( 'woocommerce/cart', $post ) || has_block( 'woocommerce/checkout', $post ) ) {
			$classes[] = 'bfm-woo-blocks';
		}
	}

	return $classes;
}
add_filter( 'body_class', 'bfm_add_woocommerce_body_classes' );

/**
 * Fires after WooCommerce integration hooks are initialized.
 *
 * @since 0.1.0
 */
do_action( 'bfm/woocommerce/init' );
