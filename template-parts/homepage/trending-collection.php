<?php
/**
 * Homepage Section 5: Trending Collection Banner.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp        = bfm_get_settings()['homepage'] ?? array();
$eyebrow   = (string) ( $hp['trending_eyebrow'] ?? '' );
$title     = (string) ( $hp['trending_title'] ?? '' );
$subtitle  = (string) ( $hp['trending_subtitle'] ?? '' );
$cta_label = (string) ( $hp['trending_cta_label'] ?? '' );
$cta_url   = (string) ( $hp['trending_cta_url'] ?? '' );
$image_id  = absint( $hp['trending_image_id'] ?? 0 );

if ( '' === $cta_url ) {
	$cta_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
		? (string) wc_get_page_permalink( 'shop' )
		: home_url( '/' );
}

$fallback_img = bfm_get_file_uri( 'assets/images/featured-collection.webp' );
?>
<section class="bfm-section bfm-trending">
	<div class="bfm-container">
		<div class="bfm-trending-banner">
			<div class="bfm-trending-banner__media">
				<?php if ( $image_id > 0 ) : ?>
					<?php
					echo wp_get_attachment_image(
						$image_id,
						'large',
						false,
						array(
							'class'   => 'bfm-trending-banner__img',
							'loading' => 'lazy',
						)
					);
					?>
				<?php elseif ( is_file( bfm_get_file_path( 'assets/images/featured-collection.webp' ) ) ) : ?>
					<img
						src="<?php echo esc_url( $fallback_img ); ?>"
						alt="<?php echo esc_attr( $title ); ?>"
						class="bfm-trending-banner__img"
						loading="lazy"
					/>
				<?php endif; ?>
			</div>

			<div class="bfm-trending-banner__content">
				<?php if ( '' !== $eyebrow ) : ?>
					<p class="bfm-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $title ) : ?>
					<h2 class="bfm-trending-banner__title"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $subtitle ) : ?>
					<p class="bfm-trending-banner__desc"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
					<a class="bfm-btn bfm-btn--primary" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
