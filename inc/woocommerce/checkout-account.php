<?php
/**
 * WooCommerce Cart, Checkout & My Account enhancements.
 *
 * Preserves all native WooCommerce payment gateways, shipping calculations,
 * coupons, taxes, validation, and Cart/Checkout Block compatibility while
 * ensuring Bangladesh and international address/phone fields remain clean.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ensure classic WooCommerce checkout keeps customer phone and postal/city
 * fields accessible for both Bangladesh and international shipping zones.
 *
 * Never strips or overrides payment gateway fields.
 *
 * @since 0.5.0
 *
 * @param array $fields Checkout field groups.
 * @return array
 */
function bfm_refine_classic_checkout_fields( array $fields ): array {
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required']    = true;
		$fields['billing']['billing_phone']['placeholder'] = __( '+880 / International phone', 'blocksy-fashion-multistore' );
	}

	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['required'] = true;
	}

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'bfm_refine_classic_checkout_fields', 20 );

/**
 * Render an optional store delivery notice above classic cart & checkout forms.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_transactional_delivery_notice(): void {
	$notice = trim( (string) bfm_get_setting( 'storefront.free_shipping_notice', '' ) );

	if ( '' === $notice ) {
		return;
	}
	?>
	<div class="bfm-checkout-delivery-banner" role="note">
		<span><?php echo esc_html( $notice ); ?></span>
	</div>
	<?php
}
add_action( 'woocommerce_before_cart', 'bfm_render_transactional_delivery_notice', 12 );
add_action( 'woocommerce_before_checkout_form', 'bfm_render_transactional_delivery_notice', 12 );
