<?php
/**
 * Reusable product badge component (Sale %, New Arrival, Out of Stock, Custom).
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? array(),
	array(
		'product' => null,
		'label'   => '',
		'variant' => 'custom',
	)
);

$badges = array();

if ( '' !== $args['label'] ) {
	$badges[] = array(
		'label'   => (string) $args['label'],
		'variant' => sanitize_html_class( (string) $args['variant'] ),
	);
} elseif ( $args['product'] instanceof WC_Product ) {
	$product = $args['product'];

	if ( ! $product->is_in_stock() ) {
		$badges[] = array(
			'label'   => __( 'Sold Out', 'blocksy-fashion-multistore' ),
			'variant' => 'soldout',
		);
	} else {
		if ( $product->is_on_sale() ) {
			$sale_label = __( 'Sale', 'blocksy-fashion-multistore' );

			if ( bfm_get_setting( 'storefront.show_sale_percentage', true ) ) {
				if ( $product->is_type( 'variable' ) ) {
					$regular = (float) $product->get_variation_regular_price( 'min', true );
					$sale    = (float) $product->get_variation_sale_price( 'min', true );
				} else {
					$regular = (float) $product->get_regular_price();
					$sale    = (float) $product->get_sale_price();
				}

				if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
					$pct        = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
					$sale_label = sprintf( '-%d%%', $pct );
				}
			}

			$badges[] = array(
				'label'   => $sale_label,
				'variant' => 'sale',
			);
		}

		if ( bfm_get_setting( 'storefront.show_new_badge', true ) ) {
			$new_days = (int) bfm_get_setting( 'storefront.new_arrival_days', 30 );
			$created  = $product->get_date_created();

			if ( $new_days > 0 && $created instanceof WC_DateTime ) {
				$age_seconds = time() - $created->getTimestamp();
				if ( $age_seconds >= 0 && $age_seconds <= ( $new_days * DAY_IN_SECONDS ) ) {
					$badges[] = array(
						'label'   => __( 'New', 'blocksy-fashion-multistore' ),
						'variant' => 'new',
					);
				}
			}
		}
	}
}

if ( empty( $badges ) ) {
	return;
}
?>
<div class="bfm-badges">
	<?php foreach ( $badges as $badge ) : ?>
		<span class="bfm-badge bfm-badge--<?php echo esc_attr( $badge['variant'] ); ?>">
			<?php echo esc_html( $badge['label'] ); ?>
		</span>
	<?php endforeach; ?>
</div>
