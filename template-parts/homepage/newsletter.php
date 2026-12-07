<?php
/**
 * Homepage Section 10: Newsletter (Plugin-Integrated).
 *
 * Renders an existing newsletter plugin shortcode (configured in Storefront
 * Settings, auto-detected WPForms newsletter form, or Blocksy Companion
 * newsletter extension). Never renders a fake non-functional HTML form.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$hp        = bfm_get_settings()['homepage'] ?? array();
$eyebrow   = (string) ( $hp['newsletter_eyebrow'] ?? '' );
$title     = (string) ( $hp['newsletter_title'] ?? '' );
$subtitle  = (string) ( $hp['newsletter_subtitle'] ?? '' );
$shortcode = trim( (string) ( $hp['newsletter_shortcode'] ?? '' ) );

if ( '' === $shortcode && shortcode_exists( 'wpforms' ) ) {
	$wpforms = get_posts(
		array(
			'post_type'      => 'wpforms',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	foreach ( $wpforms as $form_post ) {
		if ( false !== stripos( $form_post->post_title, 'newsletter' ) ) {
			$shortcode = sprintf( '[wpforms id="%d"]', (int) $form_post->ID );
			break;
		}
	}
}

if ( '' === $shortcode && shortcode_exists( 'blocksy_newsletter_subscribe' ) ) {
	$shortcode = '[blocksy_newsletter_subscribe]';
}

$rendered_form = '' !== $shortcode ? do_shortcode( $shortcode ) : '';

if ( '' === trim( $rendered_form ) && ! current_user_can( 'manage_options' ) ) {
	return;
}
?>
<section class="bfm-section bfm-newsletter">
	<div class="bfm-container bfm-newsletter__inner">
		<div class="bfm-newsletter__copy">
			<?php if ( '' !== $eyebrow ) : ?>
				<p class="bfm-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $title ) : ?>
				<h2 class="bfm-newsletter__title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== $subtitle ) : ?>
				<p class="bfm-newsletter__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>
		</div>

		<div class="bfm-newsletter__form-wrap">
			<?php if ( '' !== trim( $rendered_form ) ) : ?>
				<?php echo $rendered_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by installed newsletter plugin shortcode. ?>
			<?php else : ?>
				<div class="bfm-empty-state">
					<p>
						<?php
						esc_html_e(
							'No active newsletter form shortcode detected. Add your WPForms or newsletter plugin shortcode in Appearance → Storefront Settings → Homepage Content.',
							'blocksy-fashion-multistore'
						);
						?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
