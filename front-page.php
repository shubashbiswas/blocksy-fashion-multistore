<?php
/**
 * Shared Fashion Storefront Front Page Template.
 *
 * Renders the standardized 5-section fashion homepage across every Multisite
 * store when enabled in Storefront Settings, while pulling each store's own
 * branding, promo content, and WooCommerce catalog.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! bfm_get_setting( 'homepage.use_shared_front_page', true ) ) {
	if ( is_page() ) {
		get_template_part( 'page' );
	} else {
		get_template_part( 'index' );
	}
	return;
}

get_header();

bfm_render_homepage_sections();

get_footer();
