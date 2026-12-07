<?php
/**
 * WooCommerce Shop & Category Archive enhancements.
 *
 * Renders a fashion-editorial archive banner (breadcrumbs, heading, description,
 * category image) and a responsive native-query filter bar (categories,
 * global product attributes, and price range) without breaking WooCommerce
 * sorting or pagination.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the Sui Suto shop / category archive banner.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_archive_banner(): void {
	if ( ! function_exists( 'is_shop' ) ) {
		return;
	}

	if ( ! ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
		return;
	}

	$term        = get_queried_object();
	$is_tax      = ( $term instanceof WP_Term );
	$title       = woocommerce_page_title( false );
	$description = $is_tax ? term_description( $term ) : '';
	$thumb_id    = $is_tax ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;

	if ( '' === trim( wp_strip_all_tags( (string) $description ) ) && is_shop() ) {
		$shop_id = wc_get_page_id( 'shop' );
		if ( $shop_id > 0 ) {
			$excerpt = get_post_field( 'post_excerpt', $shop_id );
			if ( '' !== trim( (string) $excerpt ) ) {
				$description = wpautop( $excerpt );
			}
		}
	}

	if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
		$description = '<p>' . esc_html__( 'Explore contemporary everyday pieces crafted for effortless style and comfort.', 'blocksy-fashion-multistore' ) . '</p>';
	}
	?>
	<section class="bfm-archive-banner <?php echo $thumb_id > 0 ? 'has-banner-image' : ''; ?>" aria-label="<?php echo esc_attr( $title ); ?>">
		<div class="bfm-container bfm-archive-banner__inner">
			<div class="bfm-archive-banner__copy">
				<?php if ( function_exists( 'woocommerce_breadcrumb' ) ) : ?>
					<div class="bfm-archive-breadcrumbs">
						<?php
						woocommerce_breadcrumb(
							array(
								'delimiter'   => '<span class="bfm-breadcrumb-sep" aria-hidden="true">/</span>',
								'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'blocksy-fashion-multistore' ) . '">',
								'wrap_after'  => '</nav>',
							)
						);
						?>
					</div>
				<?php endif; ?>

				<h1 class="bfm-archive-banner__title"><?php echo esc_html( $title ); ?></h1>

				<div class="bfm-archive-banner__desc">
					<?php echo wp_kses_post( $description ); ?>
				</div>
			</div>

			<?php if ( $thumb_id > 0 ) : ?>
				<div class="bfm-archive-banner__media">
					<?php
					echo wp_get_attachment_image(
						$thumb_id,
						'medium_large',
						false,
						array(
							'class'   => 'bfm-archive-banner__img',
							'loading' => 'eager',
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_before_main_content', 'bfm_render_archive_banner', 15 );

/**
 * Render the responsive WooCommerce catalog filter bar (category, attributes, price).
 *
 * Uses native WooCommerce query parameters (?filter_<attr>, min_price, max_price)
 * so WC_Query sorting and pagination remain 100% intact.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_archive_filter_bar(): void {
	if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() || is_product_tag() || is_product_taxonomy() ) ) {
		return;
	}

	$shop_url    = (string) wc_get_page_permalink( 'shop' );
	$current_obj = get_queried_object();
	$current_cat = ( $current_obj instanceof WP_Term && 'product_cat' === $current_obj->taxonomy ) ? $current_obj : null;

	// Fetch either child categories of current category, or top-level non-empty categories.
	$cat_args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'orderby'    => 'menu_order',
		'order'      => 'ASC',
	);

	if ( $current_cat ) {
		$children = get_terms( array_merge( $cat_args, array( 'parent' => (int) $current_cat->term_id ) ) );
		$cats     = ( is_array( $children ) && ! empty( $children ) )
			? $children
			: get_terms( array_merge( $cat_args, array( 'parent' => (int) $current_cat->parent ) ) );
	} else {
		$cats = get_terms( array_merge( $cat_args, array( 'parent' => 0 ) ) );
	}

	$attributes     = function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array();
	$active_filters = array();

	$min_price = isset( $_GET['min_price'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['min_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$max_price = isset( $_GET['max_price'] ) ? sanitize_text_field( (string) wp_unslash( $_GET['max_price'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$has_price = ( '' !== $min_price || '' !== $max_price );

	if ( is_array( $attributes ) ) {
		foreach ( $attributes as $attr ) {
			$param = 'filter_' . $attr->attribute_name;
			if ( ! empty( $_GET[ $param ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$active_filters[ $param ] = sanitize_text_field( (string) wp_unslash( $_GET[ $param ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
		}
	}

	$has_active_filters = $has_price || ! empty( $active_filters );
	$clear_url          = $current_cat && ! is_wp_error( get_term_link( $current_cat ) ) ? get_term_link( $current_cat ) : $shop_url;
	?>
	<div class="bfm-archive-toolbar" data-bfm-archive-filters>
		<div class="bfm-archive-toolbar__head">
			<button type="button" class="bfm-filter-toggle" aria-expanded="false" aria-controls="bfm-filter-drawer" data-bfm-filter-toggle>
				<span class="bfm-filter-toggle__icon" aria-hidden="true">&#9776;</span>
				<span><?php esc_html_e( 'Filter & Refine', 'blocksy-fashion-multistore' ); ?></span>
				<?php if ( $has_active_filters ) : ?>
					<span class="bfm-filter-toggle__badge"><?php echo esc_html( (string) ( count( $active_filters ) + ( $has_price ? 1 : 0 ) ) ); ?></span>
				<?php endif; ?>
			</button>

			<?php if ( $has_active_filters ) : ?>
				<a class="bfm-filter-clear" href="<?php echo esc_url( $clear_url ); ?>">
					<?php esc_html_e( 'Clear All Filters', 'blocksy-fashion-multistore' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( is_array( $cats ) && ! empty( $cats ) ) : ?>
			<nav class="bfm-cat-pills" aria-label="<?php esc_attr_e( 'Product Categories', 'blocksy-fashion-multistore' ); ?>">
				<a class="bfm-cat-pill <?php echo ! $current_cat ? 'is-active' : ''; ?>" href="<?php echo esc_url( $shop_url ); ?>">
					<?php esc_html_e( 'All', 'blocksy-fashion-multistore' ); ?>
				</a>
				<?php foreach ( $cats as $cat ) : ?>
					<?php
					if ( 'uncategorized' === $cat->slug ) {
						continue;
					}
					$link = get_term_link( $cat );
					if ( is_wp_error( $link ) ) {
						continue;
					}
					$is_current = $current_cat && (int) $current_cat->term_id === (int) $cat->term_id;
					?>
					<a class="bfm-cat-pill <?php echo $is_current ? 'is-active' : ''; ?>" href="<?php echo esc_url( $link ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div id="bfm-filter-drawer" class="bfm-filter-drawer" hidden>
			<div class="bfm-filter-drawer__grid">
				<?php
				if ( is_array( $attributes ) && ! empty( $attributes ) ) :
					foreach ( $attributes as $attr ) :
						$taxonomy = wc_attribute_taxonomy_name( $attr->attribute_name );
						if ( ! taxonomy_exists( $taxonomy ) ) {
							continue;
						}
						$terms = get_terms(
							array(
								'taxonomy'   => $taxonomy,
								'hide_empty' => true,
							)
						);
						if ( ! is_array( $terms ) || empty( $terms ) ) {
							continue;
						}
						$filter_key    = 'filter_' . $attr->attribute_name;
						$selected_vals = isset( $active_filters[ $filter_key ] ) ? explode( ',', $active_filters[ $filter_key ] ) : array();
						?>
						<div class="bfm-filter-group">
							<h3 class="bfm-filter-group__title"><?php echo esc_html( $attr->attribute_label ); ?></h3>
							<ul class="bfm-filter-group__list">
								<?php foreach ( $terms as $term ) : ?>
									<?php
									$is_selected = in_array( $term->slug, $selected_vals, true );
									$next_vals   = $is_selected
										? array_diff( $selected_vals, array( $term->slug ) )
										: array_merge( $selected_vals, array( $term->slug ) );

									$url = ! empty( $next_vals )
										? add_query_arg( $filter_key, implode( ',', $next_vals ) )
										: remove_query_arg( $filter_key );
									$url = remove_query_arg( 'paged', $url );
									?>
									<li>
										<a class="bfm-filter-chip <?php echo $is_selected ? 'is-selected' : ''; ?>" href="<?php echo esc_url( $url ); ?>">
											<?php echo esc_html( $term->name ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
						<?php
					endforeach;
				endif;
				?>

				<div class="bfm-filter-group bfm-filter-group--price">
					<h3 class="bfm-filter-group__title"><?php esc_html_e( 'Price Range', 'blocksy-fashion-multistore' ); ?></h3>
					<form class="bfm-price-filter-form" method="get" action="<?php echo esc_url( $clear_url ); ?>">
						<?php
						foreach ( $active_filters as $k => $v ) {
							printf(
								'<input type="hidden" name="%1$s" value="%2$s" />',
								esc_attr( $k ),
								esc_attr( $v )
							);
						}
						if ( ! empty( $_GET['orderby'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							printf(
								'<input type="hidden" name="orderby" value="%s" />',
								esc_attr( sanitize_text_field( (string) wp_unslash( $_GET['orderby'] ) ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
							);
						}
						?>
						<div class="bfm-price-filter-form__inputs">
							<label class="bfm-visually-hidden" for="bfm_min_price"><?php esc_html_e( 'Minimum price', 'blocksy-fashion-multistore' ); ?></label>
							<input
								type="number"
								id="bfm_min_price"
								name="min_price"
								min="0"
								step="1"
								value="<?php echo esc_attr( $min_price ); ?>"
								placeholder="<?php esc_attr_e( 'Min', 'blocksy-fashion-multistore' ); ?>"
							/>
							<span aria-hidden="true">&ndash;</span>
							<label class="bfm-visually-hidden" for="bfm_max_price"><?php esc_html_e( 'Maximum price', 'blocksy-fashion-multistore' ); ?></label>
							<input
								type="number"
								id="bfm_max_price"
								name="max_price"
								min="0"
								step="1"
								value="<?php echo esc_attr( $max_price ); ?>"
								placeholder="<?php esc_attr_e( 'Max', 'blocksy-fashion-multistore' ); ?>"
							/>
							<button type="submit" class="bfm-btn bfm-btn--primary bfm-price-filter-form__btn">
								<?php esc_html_e( 'Apply', 'blocksy-fashion-multistore' ); ?>
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_before_shop_loop', 'bfm_render_archive_filter_bar', 8 );
