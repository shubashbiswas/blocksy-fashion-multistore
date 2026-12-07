<?php
/**
 * Customizer extension hook point (Foundation stub).
 *
 * Blocksy Free already provides full Customizer panels for header, footer,
 * typography, colors, and WooCommerce archives/single pages. This file
 * reserves the child integration point for lightweight store-specific controls
 * without duplicating parent Customizer panels.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Initialize child theme Customizer integrations.
 *
 * @since 0.1.0
 *
 * @param WP_Customize_Manager $wp_customize WordPress Customizer instance.
 * @return void
 */
function bfm_customize_register( WP_Customize_Manager $wp_customize ): void {
	/**
	 * Fires when child theme Customizer controls may be registered.
	 *
	 * @since 0.1.0
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	do_action( 'bfm/customizer/register', $wp_customize );
}
add_action( 'customize_register', 'bfm_customize_register', 30 );
