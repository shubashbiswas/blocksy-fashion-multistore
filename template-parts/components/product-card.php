<?php
/**
 * Reusable homepage & showcase product card component.
 *
 * Displays product image (+ optional secondary hover image), badges, category,
 * title, star rating, price (regular & sale), and native WooCommerce Add to Cart.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? array(),
	array(
		'product' => null,
	)
);

if ( ! $args['product'] instanceof WC_Product ) {
	return;
}

/** @var WC_Product $product */
$product      = $args['product'];
$permalink    = $product->get_permalink();
$image_id     = (int) $product->get_image_id();
$gallery_ids  = $product->get_gallery_image_ids();
$secondary_id = ( bfm_get_setting( 'storefront.show_hover_image', true ) && ! empty( $gallery_ids ) ) ? (int) $gallery_ids[0] : 0;

$primary_terms = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'number' => 1 ) );
$cat_name      = ( ! is_wp_error( $primary_terms ) && ! empty( $primary_terms ) ) ? $primary_terms[0]->name : '';
$rating_html   = function_exists( 'wc_get_rating_html' ) && $product->get_rating_count() > 0
	? wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() )
	: '';
?>
<article class="bfm-product-card bfm-carousel__item <?php echo $secondary_id > 0 ? 'has-hover-image' : ''; ?>">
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

		<?php if ( '' !== $rating_html ) : ?>
			<div class="bfm-product-card__rating">
				<?php echo wp_kses_post( $rating_html ); ?>
			</div>
		<?php endif; ?>

		<div class="bfm-product-card__price">
			<?php echo wp_kses_post( $product->get_price_html() ); ?>
		</div>

		<div class="bfm-product-card__actions">
			<?php
			$GLOBALS['product'] = $product;
			if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
				woocommerce_template_loop_add_to_cart();
			}
			?>
		</div>
	</div>
</article>
