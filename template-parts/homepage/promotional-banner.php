<?php
/**
 * Homepage Section 8: Configurable Seasonal Promotional Banner.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$hp       = bfm_get_settings()['homepage'] ?? array();
$badge    = (string) ( $hp['promo_badge'] ?? '' );
$eyebrow  = (string) ( $hp['promo_eyebrow'] ?? '' );
$title    = (string) ( $hp['promo_title'] ?? '' );
$desc     = (string) ( $hp['promo_description'] ?? '' );
$cta_lbl  = (string) ( $hp['promo_cta_label'] ?? '' );
$cta_url  = (string) ( $hp['promo_cta_url'] ?? '' );
$image_id = absint( $hp['promo_image_id'] ?? 0 );
$bg_color = bfm_sanitize_color( (string) ( $hp['promo_bg_color'] ?? '' ), '' );
$tx_color = bfm_sanitize_color( (string) ( $hp['promo_text_color'] ?? '' ), '' );

if ( '' === $cta_url ) {
	$cta_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
		? (string) wc_get_page_permalink( 'shop' )
		: home_url( '/' );
}

$inline_style = '';
if ( '' !== $bg_color ) {
	$inline_style .= '--bfm-promo-bg:' . $bg_color . ';';
}
if ( '' !== $tx_color ) {
	$inline_style .= '--bfm-promo-fg:' . $tx_color . ';';
}

$fallback_img = bfm_get_file_uri( 'assets/images/editorial-banner.webp' );
?>
<section class="bfm-section bfm-promo-section">
	<div class="bfm-container">
		<div class="bfm-promo-banner" <?php echo '' !== $inline_style ? 'style="' . esc_attr( $inline_style ) . '"' : ''; ?>>
			<div class="bfm-promo-banner__content">
				<?php if ( '' !== $badge ) : ?>
					<span class="bfm-promo-banner__badge"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== $eyebrow ) : ?>
					<p class="bfm-eyebrow bfm-eyebrow--inverse"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $title ) : ?>
					<h2 class="bfm-promo-banner__title"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $desc ) : ?>
					<p class="bfm-promo-banner__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $cta_lbl && '' !== $cta_url ) : ?>
					<a class="bfm-btn bfm-btn--inverse" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_lbl ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="bfm-promo-banner__media">
				<?php if ( $image_id > 0 ) : ?>
					<?php
					echo wp_get_attachment_image(
						$image_id,
						'large',
						false,
						array(
							'class'   => 'bfm-promo-banner__img',
							'loading' => 'lazy',
						)
					);
					?>
				<?php elseif ( is_file( bfm_get_file_path( 'assets/images/editorial-banner.webp' ) ) ) : ?>
					<img
						src="<?php echo esc_url( $fallback_img ); ?>"
						alt="<?php echo esc_attr( $title ); ?>"
						class="bfm-promo-banner__img"
						loading="lazy"
					/>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
