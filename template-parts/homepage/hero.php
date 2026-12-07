<?php
/**
 * Homepage Section 2: Sui Suto Editorial Hero Campaign.
 *
 * Supports desktop and optional mobile-specific imagery, falling back cleanly
 * to the bundled contemporary fashion editorial asset.
 *
 * @package BlocksyFashionMultistore
 * @since   0.3.0
 */

defined( 'ABSPATH' ) || exit;

$settings = bfm_get_settings();
$hp       = $settings['homepage'] ?? array();
$branding = bfm_get_branding_config();

$eyebrow         = (string) ( $hp['hero_eyebrow'] ?? '' );
$title           = (string) ( $hp['hero_title'] ?? '' );
$subtitle        = (string) ( $hp['hero_subtitle'] ?? '' );
$cta_label       = (string) ( $hp['hero_cta_label'] ?? '' );
$cta_url         = (string) ( $hp['hero_cta_url'] ?? '' );
$sec_label       = (string) ( $hp['hero_secondary_label'] ?? '' );
$sec_url         = (string) ( $hp['hero_secondary_url'] ?? '' );
$image_id        = absint( $hp['hero_image_id'] ?? 0 );
$mobile_image_id = absint( $hp['hero_mobile_image_id'] ?? 0 );

if ( '' === $cta_url ) {
	if ( bfm_is_woocommerce_active() && taxonomy_exists( 'product_cat' ) ) {
		$women_term = get_term_by( 'slug', 'women', 'product_cat' );
		if ( $women_term instanceof WP_Term ) {
			$women_link = get_term_link( $women_term );
			if ( ! is_wp_error( $women_link ) ) {
				$cta_url = $women_link;
			}
		}
	}

	if ( '' === $cta_url ) {
		$cta_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
			? (string) wc_get_page_permalink( 'shop' )
			: home_url( '/' );
	}
}

$fallback_hero_uri = bfm_get_file_uri( 'assets/images/hero-editorial.webp' );
?>
<section class="bfm-hero" aria-label="<?php esc_attr_e( 'Featured Storefront Hero', 'blocksy-fashion-multistore' ); ?>">
	<div class="bfm-container bfm-hero__grid">
		<div class="bfm-hero__content">
			<?php if ( '' !== $eyebrow ) : ?>
				<p class="bfm-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $title ) : ?>
				<h1 class="bfm-hero__title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( '' !== $subtitle ) : ?>
				<p class="bfm-hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<div class="bfm-hero__actions">
				<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
					<a class="bfm-btn bfm-btn--primary" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $sec_label && '' !== $sec_url ) : ?>
					<a class="bfm-btn bfm-btn--ghost" href="<?php echo esc_url( $sec_url ); ?>">
						<?php echo esc_html( $sec_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="bfm-hero__media <?php echo $mobile_image_id > 0 ? 'has-mobile-image' : ''; ?>">
			<?php if ( $image_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'full',
					false,
					array(
						'class'         => 'bfm-hero__img bfm-hero__img--desktop',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
					)
				);
				?>
			<?php elseif ( is_file( bfm_get_file_path( 'assets/images/hero-editorial.webp' ) ) ) : ?>
				<img
					src="<?php echo esc_url( $fallback_hero_uri ); ?>"
					alt="<?php echo esc_attr( $branding['brand_name'] ); ?>"
					class="bfm-hero__img bfm-hero__img--desktop"
					loading="eager"
					fetchpriority="high"
				/>
			<?php endif; ?>

			<?php if ( $mobile_image_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$mobile_image_id,
					'large',
					false,
					array(
						'class'   => 'bfm-hero__img bfm-hero__img--mobile',
						'loading' => 'eager',
					)
				);
				?>
			<?php endif; ?>
		</div>
	</div>
</section>
