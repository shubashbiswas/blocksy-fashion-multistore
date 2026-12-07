<?php
/**
 * WooCommerce single product customization hooks.
 *
 * Adds per-store shipping highlights, configurable size guide modal,
 * progressive variation swatch hints, and Care / Shipping / Returns accordions
 * inside Blocksy Free's single product flow without breaking native purchase
 * behavior.
 *
 * @package BlocksyFashionMultistore
 * @since   0.4.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render an optional store shipping highlight inside the single product summary.
 *
 * @since 0.4.0
 *
 * @return void
 */
function bfm_render_single_product_shipping_notice(): void {
	$notice = trim( (string) bfm_get_setting( 'storefront.free_shipping_notice', '' ) );

	if ( '' === $notice ) {
		return;
	}
	?>
	<div class="bfm-product-shipping-note">
		<span><?php echo esc_html( $notice ); ?></span>
	</div>
	<?php
}
add_action( 'blocksy:woocommerce:product-single:add_to_cart:before', 'bfm_render_single_product_shipping_notice', 15 );

/**
 * Render the Size Guide trigger button near variation / add-to-cart controls.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_size_guide_trigger(): void {
	$storefront = bfm_get_settings()['storefront'] ?? array();

	if ( empty( $storefront['size_guide_enabled'] ) || '' === trim( (string) ( $storefront['size_guide_content'] ?? '' ) ) ) {
		return;
	}

	$title = ! empty( $storefront['size_guide_title'] )
		? (string) $storefront['size_guide_title']
		: __( 'Size Guide', 'blocksy-fashion-multistore' );
	?>
	<div class="bfm-size-guide-bar">
		<button type="button" class="bfm-size-guide-trigger" data-bfm-open-modal="bfm-size-guide-modal" aria-haspopup="dialog">
			<span class="bfm-size-guide-trigger__icon" aria-hidden="true">&#9635;</span>
			<span><?php echo esc_html( $title ); ?></span>
		</button>
	</div>
	<?php
}
add_action( 'woocommerce_before_add_to_cart_button', 'bfm_render_size_guide_trigger', 12 );

/**
 * Render the accessible Size Guide dialog in the footer on single product pages.
 *
 * Parses lines formatted as "SIZE: detail | detail" into a clean structured
 * table, or renders plain paragraphs for freeform text.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_size_guide_modal(): void {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	$storefront = bfm_get_settings()['storefront'] ?? array();
	$content    = trim( (string) ( $storefront['size_guide_content'] ?? '' ) );

	if ( empty( $storefront['size_guide_enabled'] ) || '' === $content ) {
		return;
	}

	$title = ! empty( $storefront['size_guide_title'] )
		? (string) $storefront['size_guide_title']
		: __( 'Size Guide', 'blocksy-fashion-multistore' );

	$lines      = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $content ) ) );
	$table_rows = array();
	foreach ( $lines as $line ) {
		if ( false !== strpos( $line, ':' ) ) {
			list( $size_label, $measurements ) = array_map( 'trim', explode( ':', $line, 2 ) );
			$table_rows[]                      = array(
				'size'         => $size_label,
				'measurements' => $measurements,
			);
		}
	}
	?>
	<dialog id="bfm-size-guide-modal" class="bfm-modal" aria-labelledby="bfm-size-guide-title">
		<div class="bfm-modal__dialog">
			<div class="bfm-modal__header">
				<h2 id="bfm-size-guide-title" class="bfm-modal__title"><?php echo esc_html( $title ); ?></h2>
				<button type="button" class="bfm-modal__close" data-bfm-close-modal aria-label="<?php esc_attr_e( 'Close size guide', 'blocksy-fashion-multistore' ); ?>">
					&times;
				</button>
			</div>
			<div class="bfm-modal__body">
				<?php if ( ! empty( $table_rows ) ) : ?>
					<div class="bfm-size-table-wrap">
						<table class="bfm-size-table">
							<thead>
								<tr>
									<th scope="col"><?php esc_html_e( 'Size', 'blocksy-fashion-multistore' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Garment / Body Measurements', 'blocksy-fashion-multistore' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $table_rows as $row ) : ?>
									<tr>
										<th scope="row"><?php echo esc_html( $row['size'] ); ?></th>
										<td><?php echo esc_html( $row['measurements'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php else : ?>
					<div class="bfm-size-guide-text">
						<?php echo wp_kses_post( wpautop( esc_html( $content ) ) ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'bfm_render_size_guide_modal', 30 );

/**
 * Render per-store Product Details, Shipping Information, and Returns accordions.
 *
 * @since 0.4.0
 *
 * @return void
 */
function bfm_render_single_product_accordions(): void {
	$storefront = bfm_get_settings()['storefront'] ?? array();

	$items = array(
		array(
			'title' => (string) ( $storefront['single_product_care_title'] ?? '' ),
			'body'  => (string) ( $storefront['single_product_care_text'] ?? '' ),
		),
		array(
			'title' => (string) ( $storefront['single_product_shipping_title'] ?? '' ),
			'body'  => (string) ( $storefront['single_product_shipping_text'] ?? '' ),
		),
		array(
			'title' => (string) ( $storefront['single_product_returns_title'] ?? '' ),
			'body'  => (string) ( $storefront['single_product_returns_text'] ?? '' ),
		),
	);

	$items = array_filter(
		$items,
		static function ( array $item ): bool {
			return '' !== trim( $item['title'] ) && '' !== trim( $item['body'] );
		}
	);

	if ( empty( $items ) ) {
		return;
	}
	?>
	<div class="bfm-product-accordions">
		<?php foreach ( $items as $index => $item ) : ?>
			<details class="bfm-accordion" <?php echo 0 === $index ? 'open' : ''; ?>>
				<summary class="bfm-accordion__summary">
					<span><?php echo esc_html( $item['title'] ); ?></span>
					<span class="bfm-accordion__icon" aria-hidden="true">+</span>
				</summary>
				<div class="bfm-accordion__body">
					<p><?php echo wp_kses_post( nl2br( esc_html( $item['body'] ) ) ); ?></p>
				</div>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
}
add_action( 'blocksy:woocommerce:product-single:add_to_cart:after', 'bfm_render_single_product_accordions', 20 );
