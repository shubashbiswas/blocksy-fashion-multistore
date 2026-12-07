<?php
/**
 * Homepage Section 9: Scalable Additional Departments (Horizontal Swipeable Rail).
 *
 * Renders reusable product showcase carousels for configured future
 * departments (Men, Shoes, Handbags, Jewelry, Accessories). Any department that
 * does not exist or contains zero published products is automatically hidden.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp = bfm_get_settings()['homepage'] ?? array();

if ( empty( $hp['departments_enabled'] ) || ! bfm_is_woocommerce_active() || ! taxonomy_exists( 'product_cat' ) ) {
	return;
}

$raw_slugs = (string) ( $hp['departments_slugs'] ?? 'men,shoes,bags,handbags,jewelry,accessories' );
$slugs     = array_filter( array_unique( array_map( 'sanitize_title', explode( ',', $raw_slugs ) ) ) );

if ( empty( $slugs ) ) {
	return;
}

$departments = array();
foreach ( $slugs as $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term instanceof WP_Term ) {
		continue;
	}

	$products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => 8,
			'category' => array( $term->slug ),
			'orderby'  => 'date',
			'order'    => 'DESC',
		)
	);

	if ( empty( $products ) ) {
		continue;
	}

	$term_link = get_term_link( $term );
	if ( is_wp_error( $term_link ) ) {
		continue;
	}

	$departments[] = array(
		'term'     => $term,
		'link'     => $term_link,
		'products' => $products,
	);
}

if ( empty( $departments ) ) {
	return;
}

foreach ( $departments as $index => $dept ) :
	$is_alt      = ( 1 === $index % 2 );
	$carousel_id = 'bfm-carousel-dept-' . $dept['term']->slug;
	?>
	<section id="bfm-dept-<?php echo esc_attr( $dept['term']->slug ); ?>" class="bfm-section bfm-department <?php echo $is_alt ? 'bfm-section--alt' : ''; ?>">
		<div class="bfm-container">
			<?php
			bfm_get_template_part(
				'template-parts/components/section-heading',
				null,
				array(
					'eyebrow'     => __( 'Department', 'blocksy-fashion-multistore' ),
					'title'       => $dept['term']->name,
					'subtitle'    => ! empty( $dept['term']->description ) ? wp_strip_all_tags( $dept['term']->description ) : '',
					'cta_label'   => sprintf(
						/* translators: %s: department name */
						__( 'Shop %s', 'blocksy-fashion-multistore' ),
						$dept['term']->name
					),
					'cta_url'     => $dept['link'],
					'carousel_id' => $carousel_id,
				)
			);
			?>

			<div class="bfm-carousel" data-bfm-carousel="<?php echo esc_attr( $carousel_id ); ?>">
				<div
					id="<?php echo esc_attr( $carousel_id ); ?>"
					class="bfm-carousel__track"
					role="region"
					aria-label="<?php echo esc_attr( $dept['term']->name ); ?>"
					tabindex="0"
				>
					<?php
					foreach ( $dept['products'] as $product ) {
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
		</div>
	</section>
	<?php
endforeach;
