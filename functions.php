<?php
/**
 * Blocksy Fashion Multistore entry point.
 *
 * Defines theme constants and hands execution off to the module bootstrapper.
 * Keep business logic out of this file; add modules via inc/bootstrap.php.
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'BFM_VERSION' ) ) {
	define( 'BFM_VERSION', '0.5.0' );
}

if ( ! defined( 'BFM_DIR' ) ) {
	define( 'BFM_DIR', untrailingslashit( get_stylesheet_directory() ) );
}

if ( ! defined( 'BFM_URI' ) ) {
	define( 'BFM_URI', untrailingslashit( get_stylesheet_directory_uri() ) );
}

if ( ! defined( 'BFM_TEXT_DOMAIN' ) ) {
	define( 'BFM_TEXT_DOMAIN', 'blocksy-fashion-multistore' );
}

if ( ! defined( 'BFM_OPTION_KEY' ) ) {
	define( 'BFM_OPTION_KEY', 'bfm_store_settings' );
}

$bfm_bootstrap = BFM_DIR . '/inc/bootstrap.php';

if ( is_readable( $bfm_bootstrap ) ) {
	require_once $bfm_bootstrap;
}
