<?php
/**
 * Homepage Section 6: Best Sellers (Horizontal Swipeable Rail).
 *
 * Dynamically queries best-selling WooCommerce products by total_sales,
 * falling back cleanly to featured/popular products if no orders exist yet.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp       = bfm_get_settings()['homepage'] ?? array();
$limit    = max( 2, min( 12, absint( $hp['bestsellers_count'] ?? 8 ) ) );
$shop_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? add_query_arg( 'orderby', 'popularity', (string) wc_get_page_permalink( 'shop' ) )
	: home_url( '/' );

$products = array();
if ( bfm_is_woocommerce_active() && function_exists( 'wc_get_products' ) ) {
	$products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => $limit,
			'meta_key' => 'total_sales',
			'orderby'  => 'meta_value_num',
			'order'    => 'DESC',
		)
	);

	if ( empty( $products ) ) {
		$products = wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => $limit,
				'featured' => true,
			)
		);
	}
}

$carousel_id = 'bfm-carousel-best-sellers';
?>
<section id="bfm-best-sellers" class="bfm-section bfm-section--alt bfm-best-sellers">
	<div class="bfm-container">
		<?php
		bfm_get_template_part(
			'template-parts/components/section-heading',
			null,
			array(
				'eyebrow'     => (string) ( $hp['bestsellers_eyebrow'] ?? '' ),
				'title'       => (string) ( $hp['bestsellers_title'] ?? '' ),
				'subtitle'    => (string) ( $hp['bestsellers_subtitle'] ?? '' ),
				'cta_label'   => __( 'Shop Best Sellers', 'blocksy-fashion-multistore' ),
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
					aria-label="<?php esc_attr_e( 'Best sellers carousel', 'blocksy-fashion-multistore' ); ?>"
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
				<p><?php esc_html_e( 'Best-selling products will appear here automatically as orders are placed.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
