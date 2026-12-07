<?php
/**
 * Homepage Section 4: New Arrivals (Horizontal Swipeable Rail).
 *
 * Dynamically loads the newest published WooCommerce products inside a smooth
 * left/right swipeable carousel.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp       = bfm_get_settings()['homepage'] ?? array();
$limit    = max( 2, min( 12, absint( $hp['new_arrivals_count'] ?? 8 ) ) );
$shop_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? add_query_arg( 'orderby', 'date', (string) wc_get_page_permalink( 'shop' ) )
	: home_url( '/' );

$products = array();
if ( bfm_is_woocommerce_active() && function_exists( 'wc_get_products' ) ) {
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => $limit,
			'orderby' => 'date',
			'order'   => 'DESC',
		)
	);
}

$carousel_id = 'bfm-carousel-new-arrivals';
?>
<section id="bfm-new-arrivals" class="bfm-section bfm-section--alt bfm-new-arrivals">
	<div class="bfm-container">
		<?php
		bfm_get_template_part(
			'template-parts/components/section-heading',
			null,
			array(
				'eyebrow'     => (string) ( $hp['new_arrivals_eyebrow'] ?? '' ),
				'title'       => (string) ( $hp['new_arrivals_title'] ?? '' ),
				'subtitle'    => (string) ( $hp['new_arrivals_subtitle'] ?? '' ),
				'cta_label'   => __( 'Shop New Arrivals', 'blocksy-fashion-multistore' ),
				'cta_url'     => $shop_url,
				'carousel_id' => ! empty( $products ) ? $carousel_id : '',
			)
		);
		?>

		<?php if ( ! empty( $products ) ) : ?>
			<div class="bfm-carousel" data-bfm-carousel="<?php echo esc_attr( $carousel_id ); ?>">
				<div
					id="<?php echo esc_attr( $carousel_id ); ?>"
					class="bfm-carousel__track"
					role="region"
					aria-label="<?php esc_attr_e( 'New arrivals carousel', 'blocksy-fashion-multistore' ); ?>"
					tabindex="0"
				>
					<?php
					foreach ( $products as $product ) {
						bfm_get_template_part(
							'template-parts/components/product-card',
							null,
							array( 'product' => $product )
						);
					}
					if ( function_exists( 'wc_reset_loop' ) ) {
						wc_reset_loop();
					}
					?>
				</div>
			</div>
		<?php else : ?>
			<div class="bfm-empty-state">
				<p><?php esc_html_e( 'Publish products in WooCommerce to showcase your latest arrivals here automatically.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
