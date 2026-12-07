<?php
/**
 * Homepage Section 3: Store-Specific Featured WooCommerce Products.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$hp       = bfm_get_settings()['homepage'] ?? array();
$source   = (string) ( $hp['products_source'] ?? 'featured' );
$limit    = max( 2, min( 16, absint( $hp['products_count'] ?? 8 ) ) );
$shop_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'shop' )
	: home_url( '/' );

$products = array();

if ( bfm_is_woocommerce_active() && function_exists( 'wc_get_products' ) ) {
	$query_args = array(
		'status'  => 'publish',
		'limit'   => $limit,
		'orderby' => 'date',
		'order'   => 'DESC',
	);

	if ( 'featured' === $source ) {
		$query_args['featured'] = true;
	} elseif ( 'on_sale' === $source && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$sale_ids              = wc_get_product_ids_on_sale();
		$query_args['include'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
	} elseif ( 'best_selling' === $source ) {
		$query_args['meta_key'] = 'total_sales';
		$query_args['orderby']  = 'meta_value_num';
	}

	$products = wc_get_products( $query_args );

	// Graceful fallback to latest published catalog items if featured/sale is empty.
	if ( empty( $products ) && 'latest' !== $source ) {
		$products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => $limit,
				'orderby' => 'date',
				'order'   => 'DESC',
			)
		);
	}
}
?>
<section id="bfm-featured-products" class="bfm-section bfm-section--alt bfm-featured-products">
	<div class="bfm-container">
		<?php
		bfm_get_template_part(
			'template-parts/components/section-heading',
			null,
			array(
				'eyebrow'   => (string) ( $hp['products_eyebrow'] ?? '' ),
				'title'     => (string) ( $hp['products_title'] ?? '' ),
				'subtitle'  => (string) ( $hp['products_subtitle'] ?? '' ),
				'cta_label' => (string) ( $hp['products_cta_label'] ?? '' ),
				'cta_url'   => $shop_url,
			)
		);
		?>

		<?php if ( ! empty( $products ) ) : ?>
			<div class="bfm-product-grid">
				<?php foreach ( $products as $product ) : ?>
					<?php
					if ( ! $product instanceof WC_Product ) {
						continue;
					}
					$permalink     = $product->get_permalink();
					$image_id      = (int) $product->get_image_id();
					$gallery_ids   = $product->get_gallery_image_ids();
					$secondary_id  = ( bfm_get_setting( 'storefront.show_hover_image', true ) && ! empty( $gallery_ids ) ) ? (int) $gallery_ids[0] : 0;
					$primary_terms = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'number' => 1 ) );
					$cat_name      = ( ! is_wp_error( $primary_terms ) && ! empty( $primary_terms ) ) ? $primary_terms[0]->name : '';
					?>
					<article class="bfm-product-card <?php echo $secondary_id > 0 ? 'has-hover-image' : ''; ?>">
						<div class="bfm-product-card__media">
							<?php
							bfm_get_template_part(
								'template-parts/components/product-badge',
								null,
								array( 'product' => $product )
							);
							?>
							<a class="bfm-product-card__link" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
								<?php if ( $image_id > 0 ) : ?>
									<?php
									echo wp_get_attachment_image(
										$image_id,
										'woocommerce_thumbnail',
										false,
										array(
											'class'   => 'bfm-product-card__img bfm-product-card__img--primary',
											'loading' => 'lazy',
										)
									);
									?>
								<?php else : ?>
									<img
										src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_thumbnail' ) ); ?>"
										alt="<?php echo esc_attr( $product->get_name() ); ?>"
										class="bfm-product-card__img bfm-product-card__img--primary"
										loading="lazy"
									/>
								<?php endif; ?>

								<?php if ( $secondary_id > 0 ) : ?>
									<?php
									echo wp_get_attachment_image(
										$secondary_id,
										'woocommerce_thumbnail',
										false,
										array(
											'class'       => 'bfm-product-card__img bfm-product-card__img--secondary',
											'loading'     => 'lazy',
											'aria-hidden' => 'true',
										)
									);
									?>
								<?php endif; ?>
							</a>
						</div>

						<div class="bfm-product-card__body">
							<?php if ( '' !== $cat_name ) : ?>
								<span class="bfm-product-card__cat"><?php echo esc_html( $cat_name ); ?></span>
							<?php endif; ?>

							<h3 class="bfm-product-card__title">
								<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
							</h3>

							<div class="bfm-product-card__price">
								<?php echo wp_kses_post( $product->get_price_html() ); ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="bfm-empty-state">
				<p><?php esc_html_e( 'No published products found on this store yet. Add products in WooCommerce to populate this collection.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
