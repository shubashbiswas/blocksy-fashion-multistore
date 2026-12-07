<?php
/**
 * Template Name: Fashion Storefront Homepage
 * Template Post Type: page
 *
 * Optional page template allowing any sub-site to render the shared fashion
 * homepage sections on a dedicated WordPress Page.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

bfm_render_homepage_sections();

get_footer();
