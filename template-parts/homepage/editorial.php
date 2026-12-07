<?php
/**
 * Homepage Section 7: Fashion Editorial Split Feature.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp        = bfm_get_settings()['homepage'] ?? array();
$eyebrow   = (string) ( $hp['editorial_eyebrow'] ?? '' );
$title     = (string) ( $hp['editorial_title'] ?? '' );
$body      = (string) ( $hp['editorial_body'] ?? '' );
$cta_label = (string) ( $hp['editorial_cta_label'] ?? '' );
$cta_url   = (string) ( $hp['editorial_cta_url'] ?? '' );
$image_id  = absint( $hp['editorial_image_id'] ?? 0 );

if ( '' === $cta_url ) {
	$cta_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
		? (string) wc_get_page_permalink( 'shop' )
		: home_url( '/' );
}

$fallback_img = bfm_get_file_uri( 'assets/images/brand-story.webp' );
?>
<section class="bfm-section bfm-editorial">
	<div class="bfm-container bfm-editorial__grid">
		<div class="bfm-editorial__content">
			<?php if ( '' !== $eyebrow ) : ?>
				<p class="bfm-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $title ) : ?>
				<h2 class="bfm-editorial__title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== $body ) : ?>
				<p class="bfm-editorial__body"><?php echo esc_html( $body ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
				<a class="bfm-link-arrow" href="<?php echo esc_url( $cta_url ); ?>">
					<span><?php echo esc_html( $cta_label ); ?></span>
					<span aria-hidden="true">&rarr;</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="bfm-editorial__media">
			<?php if ( $image_id > 0 ) : ?>
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'large',
					false,
					array(
						'class'   => 'bfm-editorial__img',
						'loading' => 'lazy',
					)
				);
				?>
			<?php elseif ( is_file( bfm_get_file_path( 'assets/images/brand-story.webp' ) ) ) : ?>
				<img
					src="<?php echo esc_url( $fallback_img ); ?>"
					alt="<?php echo esc_attr( $title ); ?>"
					class="bfm-editorial__img"
					loading="lazy"
				/>
			<?php endif; ?>
		</div>
	</div>
</section>
