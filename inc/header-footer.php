<?php
/**
 * Header & Footer integration for Sui Suto / Blocksy Fashion Multistore.
 *
 * Configures Blocksy Free's native header builder defaults (logo, menu, search,
 * account, cart + mobile offcanvas), registers footer menu locations, and
 * renders the structured Sui Suto boutique footer without duplicating parent
 * theme builders.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register child-specific footer menu locations.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_register_footer_menus(): void {
	register_nav_menus(
		array(
			'bfm_footer_shop'    => __( 'Footer — Shopping Links', 'blocksy-fashion-multistore' ),
			'bfm_footer_service' => __( 'Footer — Customer Service', 'blocksy-fashion-multistore' ),
		)
	);
}
add_action( 'after_setup_theme', 'bfm_register_footer_menus', 25 );

/**
 * Filter Blocksy Free's default header layout to include navigation, search,
 * account, and live WooCommerce shopping bag when header_placements is unset.
 *
 * @since 0.5.0
 *
 * @param array                 $default Default header structure.
 * @param Blocksy_Header_Builder $builder Header builder instance.
 * @return array
 */
function bfm_filter_blocksy_header_defaults( array $default, $builder ): array {
	if ( ! is_object( $builder ) || ! method_exists( $builder, 'get_structure_for' ) ) {
		return $default;
	}

	$registered_ids = array();
	if ( function_exists( 'blocksy_manager' ) && isset( blocksy_manager()->builder ) ) {
		$items = blocksy_manager()->builder->get_registered_items_by( 'header' );
		if ( is_array( $items ) ) {
			foreach ( $items as $item ) {
				if ( ! empty( $item['id'] ) ) {
					$registered_ids[] = $item['id'];
				}
			}
		}
	}

	$desktop_end = array( 'search' );
	$mobile_end  = array( 'search' );
	$offcanvas   = array( 'mobile-menu' );

	if ( in_array( 'account', $registered_ids, true ) ) {
		$desktop_end[] = 'account';
		$offcanvas[]   = 'account';
	}

	if ( bfm_is_woocommerce_active() && in_array( 'cart', $registered_ids, true ) ) {
		$desktop_end[] = 'cart';
		$mobile_end[]  = 'cart';
	}

	$mobile_end[] = 'trigger';

	$default['sections'] = array(
		$builder->get_structure_for(
			array(
				'id'    => 'type-1',
				'mode'  => 'placements',
				'items' => array(
					'desktop' => array(
						'middle-row' => array(
							'start'  => array( 'logo' ),
							'middle' => array( 'menu' ),
							'end'    => $desktop_end,
						),
					),
					'mobile'  => array(
						'middle-row' => array(
							'start' => array( 'logo' ),
							'end'   => $mobile_end,
						),
						'offcanvas'  => array(
							'start' => $offcanvas,
						),
					),
				),
			)
		),
	);

	return $default;
}
add_filter( 'blocksy:header:default_value', 'bfm_filter_blocksy_header_defaults', 20, 2 );

/**
 * Render the structured Sui Suto boutique footer above Blocksy's bottom bar.
 *
 * Skips output if disabled in Storefront Settings or if the site has already
 * populated Blocksy's native middle/top footer widget columns.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_storefront_footer(): void {
	if ( ! bfm_get_setting( 'footer.footer_enabled', true ) ) {
		return;
	}

	bfm_get_template_part( 'template-parts/footer/storefront-footer' );
}
add_action( 'blocksy:footer:before', 'bfm_render_storefront_footer', 15 );

/**
 * Filter Blocksy's footer copyright text to reflect the active site's brand
 * name and Storefront Settings copyright text when configured.
 *
 * @since 0.5.0
 *
 * @param string $value Rendered copyright value.
 * @return string
 */
function bfm_filter_footer_copyright( string $value ): string {
	$custom = trim( (string) bfm_get_setting( 'footer.copyright_text', '' ) );
	$brand  = bfm_get_branding_config()['brand_name'];

	if ( '' !== $custom ) {
		return str_replace(
			array( '{year}', '{brand}' ),
			array( wp_date( 'Y' ), esc_html( $brand ) ),
			$custom
		);
	}

	if ( false !== strpos( $value, 'Blocksy' ) || false !== strpos( $value, 'WordPress' ) ) {
		return sprintf(
			/* translators: 1: current year, 2: brand name, 3: tagline */
			esc_html__( '© %1$s %2$s. All rights reserved. %3$s', 'blocksy-fashion-multistore' ),
			wp_date( 'Y' ),
			esc_html( $brand ),
			esc_html( bfm_get_branding_config()['tagline'] )
		);
	}

	return $value;
}
add_filter( 'theme_mod_copyright_text', 'bfm_filter_footer_copyright' );
