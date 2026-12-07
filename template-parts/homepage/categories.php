<?php
/**
 * Homepage Section 3: Shop by Category (Horizontal Swipeable Rail).
 *
 * Dynamically queries WooCommerce product categories. When a "women" parent
 * category exists with subcategories (Dresses, Tops & Shirts, Trousers, Skirts,
 * Co-ord Sets, Outerwear), prioritizes those; otherwise loads top active
 * categories without hardcoding category IDs.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$hp         = bfm_get_settings()['homepage'] ?? array();
$count      = max( 2, min( 12, absint( $hp['categories_count'] ?? 8 ) ) );
$show_count = ! empty( $hp['categories_show_count'] );
$shop_url   = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'shop' )
	: home_url( '/' );

$terms = array();
if ( bfm_is_woocommerce_active() && taxonomy_exists( 'product_cat' ) ) {
	$uncat      = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	$exclude_id = ( $uncat instanceof WP_Term ) ? array( (int) $uncat->term_id ) : array();

	$women_parent = get_term_by( 'slug', 'women', 'product_cat' );
	if ( $women_parent instanceof WP_Term ) {
		$women_children = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => (int) $women_parent->term_id,
				'number'     => $count,
				'exclude'    => $exclude_id,
				'orderby'    => 'menu_order',
				'order'      => 'ASC',
			)
		);

		if ( is_array( $women_children ) && ! empty( $women_children ) ) {
			$terms = $women_children;
		}
	}

	if ( empty( $terms ) ) {
		$result = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'parent'     => 0,
				'number'     => $count,
				'exclude'    => $exclude_id,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);

		if ( is_array( $result ) ) {
			$terms = $result;
		}
	}
}

$carousel_id = 'bfm-carousel-categories';
?>
<section id="bfm-categories" class="bfm-section bfm-categories">
	<div class="bfm-container">
		<?php
		bfm_get_template_part(
			'template-parts/components/section-heading',
			null,
			array(
				'eyebrow'     => (string) ( $hp['categories_eyebrow'] ?? '' ),
				'title'       => (string) ( $hp['categories_title'] ?? '' ),
				'subtitle'    => (string) ( $hp['categories_subtitle'] ?? '' ),
				'cta_label'   => __( 'View All Categories', 'blocksy-fashion-multistore' ),
				'cta_url'     => $shop_url,
				'carousel_id' => ! empty( $terms ) ? $carousel_id : '',
			)
		);
		?>

		<?php if ( ! empty( $terms ) ) : ?>
			<div class="bfm-carousel" data-bfm-carousel="<?php echo esc_attr( $carousel_id ); ?>">
				<div
					id="<?php echo esc_attr( $carousel_id ); ?>"
					class="bfm-carousel__track bfm-carousel__track--categories"
					role="region"
					aria-label="<?php esc_attr_e( 'Shop by category carousel', 'blocksy-fashion-multistore' ); ?>"
					tabindex="0"
				>
					<?php foreach ( $terms as $term ) : ?>
						<?php
						$term_link = get_term_link( $term );
						if ( is_wp_error( $term_link ) ) {
							continue;
						}
						$thumb_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
						?>
						<a class="bfm-category-card bfm-carousel__item" href="<?php echo esc_url( $term_link ); ?>">
							<div class="bfm-category-card__media">
								<?php if ( $thumb_id > 0 ) : ?>
									<?php
									echo wp_get_attachment_image(
										$thumb_id,
										'medium_large',
										false,
										array(
											'class'   => 'bfm-category-card__img',
											'loading' => 'lazy',
										)
									);
									?>
								<?php else : ?>
									<div class="bfm-category-card__monogram" aria-hidden="true">
										<?php echo esc_html( mb_strtoupper( mb_substr( $term->name, 0, 2 ) ) ); ?>
									</div>
								<?php endif; ?>
							</div>
							<div class="bfm-category-card__body">
								<h3 class="bfm-category-card__title"><?php echo esc_html( $term->name ); ?></h3>
								<?php if ( $show_count ) : ?>
									<span class="bfm-category-card__count">
										<?php
										printf(
											/* translators: %d: number of products */
											esc_html( _n( '%d item', '%d items', (int) $term->count, 'blocksy-fashion-multistore' ) ),
											(int) $term->count
										);
										?>
									</span>
								<?php endif; ?>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php else : ?>
			<div class="bfm-empty-state">
				<p><?php esc_html_e( 'Add WooCommerce product categories to display your fashion departments here automatically.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
