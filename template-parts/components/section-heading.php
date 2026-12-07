<?php
/**
 * Reusable section heading component with optional carousel navigation controls.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? array(),
	array(
		'eyebrow'     => '',
		'title'       => '',
		'subtitle'    => '',
		'cta_label'   => '',
		'cta_url'     => '',
		'align'       => 'left',
		'carousel_id' => '',
	)
);

if ( '' === $args['title'] && '' === $args['eyebrow'] ) {
	return;
}

$align_class = 'center' === $args['align'] ? 'bfm-section-head--center' : 'bfm-section-head--split';
$carousel_id = sanitize_html_class( (string) $args['carousel_id'] );
?>
<header class="bfm-section-head <?php echo esc_attr( $align_class ); ?>">
	<div class="bfm-section-head__copy">
		<?php if ( '' !== $args['eyebrow'] ) : ?>
			<p class="bfm-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== $args['title'] ) : ?>
			<h2 class="bfm-section-head__title"><?php echo esc_html( $args['title'] ); ?></h2>
		<?php endif; ?>

		<?php if ( '' !== $args['subtitle'] ) : ?>
			<p class="bfm-section-head__subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( ( '' !== $args['cta_label'] && '' !== $args['cta_url'] ) || '' !== $carousel_id ) : ?>
		<div class="bfm-section-head__action">
			<?php if ( '' !== $carousel_id ) : ?>
				<div class="bfm-carousel-controls" data-bfm-carousel-controls="<?php echo esc_attr( $carousel_id ); ?>">
					<button
						type="button"
						class="bfm-carousel-btn"
						data-bfm-carousel-prev="<?php echo esc_attr( $carousel_id ); ?>"
						aria-label="<?php esc_attr_e( 'Scroll left', 'blocksy-fashion-multistore' ); ?>"
					>
						<span aria-hidden="true">&lsaquo;</span>
					</button>
					<button
						type="button"
						class="bfm-carousel-btn"
						data-bfm-carousel-next="<?php echo esc_attr( $carousel_id ); ?>"
						aria-label="<?php esc_attr_e( 'Scroll right', 'blocksy-fashion-multistore' ); ?>"
					>
						<span aria-hidden="true">&rsaquo;</span>
					</button>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $args['cta_label'] && '' !== $args['cta_url'] ) : ?>
				<a class="bfm-link-arrow" href="<?php echo esc_url( $args['cta_url'] ); ?>">
					<span><?php echo esc_html( $args['cta_label'] ); ?></span>
					<span aria-hidden="true">&rarr;</span>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</header>
