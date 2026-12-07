<?php
/**
 * Homepage Section 11: Instagram-Style Social Fashion Gallery.
 *
 * Uses an installed social feed shortcode when configured, or renders
 * configurable gallery image blocks with bundled lookbook fallbacks.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$hp = bfm_get_settings()['homepage'] ?? array();

if ( empty( $hp['social_enabled'] ) ) {
	return;
}

$eyebrow    = (string) ( $hp['social_eyebrow'] ?? '@suisuto' );
$title      = (string) ( $hp['social_title'] ?? '' );
$subtitle   = (string) ( $hp['social_subtitle'] ?? '' );
$handle_url = (string) ( $hp['social_handle_url'] ?? '' );
$shortcode  = trim( (string) ( $hp['social_shortcode'] ?? '' ) );

if ( '' === $shortcode && shortcode_exists( 'instagram-feed' ) ) {
	$shortcode = '[instagram-feed]';
}

$fallback_files = array(
	'assets/images/lookbook-1.webp',
	'assets/images/lookbook-2.webp',
	'assets/images/featured-collection.webp',
	'assets/images/hero-editorial.webp',
);

$gallery_items = array();
for ( $i = 1; $i <= 4; $i++ ) {
	$media_id      = absint( $hp[ 'social_image_' . $i ] ?? 0 );
	$fallback_file = $fallback_files[ $i - 1 ];

	if ( $media_id > 0 ) {
		$gallery_items[] = array(
			'type' => 'attachment',
			'id'   => $media_id,
		);
	} elseif ( is_file( bfm_get_file_path( $fallback_file ) ) ) {
		$gallery_items[] = array(
			'type' => 'uri',
			'uri'  => bfm_get_file_uri( $fallback_file ),
		);
	}
}
?>
<section class="bfm-section bfm-social-gallery">
	<div class="bfm-container">
		<?php
		bfm_get_template_part(
			'template-parts/components/section-heading',
			null,
			array(
				'eyebrow'   => $eyebrow,
				'title'     => $title,
				'subtitle'  => $subtitle,
				'cta_label' => '' !== $handle_url ? __( 'Follow @suisuto', 'blocksy-fashion-multistore' ) : '',
				'cta_url'   => $handle_url,
			)
		);
		?>

		<?php if ( '' !== $shortcode ) : ?>
			<div class="bfm-social-gallery__embed">
				<?php echo do_shortcode( $shortcode ); ?>
			</div>
		<?php elseif ( ! empty( $gallery_items ) ) : ?>
			<div class="bfm-social-grid">
				<?php foreach ( $gallery_items as $index => $item ) : ?>
					<div class="bfm-social-card">
						<?php if ( '' !== $handle_url ) : ?>
							<a class="bfm-social-card__link" href="<?php echo esc_url( $handle_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php endif; ?>

						<?php if ( 'attachment' === $item['type'] ) : ?>
							<?php
							echo wp_get_attachment_image(
								$item['id'],
								'medium_large',
								false,
								array(
									'class'   => 'bfm-social-card__img',
									'loading' => 'lazy',
								)
							);
							?>
						<?php else : ?>
							<img
								src="<?php echo esc_url( $item['uri'] ); ?>"
								alt="<?php echo esc_attr( sprintf( __( 'Sui Suto lookbook %d', 'blocksy-fashion-multistore' ), $index + 1 ) ); ?>"
								class="bfm-social-card__img"
								loading="lazy"
							/>
						<?php endif; ?>

						<?php if ( '' !== $handle_url ) : ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
