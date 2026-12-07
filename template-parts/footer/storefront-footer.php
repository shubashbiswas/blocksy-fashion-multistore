<?php
/**
 * Sui Suto Storefront Footer Template Part.
 *
 * Renders brand identity, shopping links, customer service links, contact
 * details, social links, and payment/shipping information.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

$settings = bfm_get_settings();
$footer   = $settings['footer'] ?? array();
$branding = bfm_get_branding_config();

$shop_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'shop' )
	: home_url( '/' );
$cart_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'cart' )
	: home_url( '/' );
$acct_url = bfm_is_woocommerce_active() && function_exists( 'wc_get_page_permalink' )
	? (string) wc_get_page_permalink( 'myaccount' )
	: wp_login_url();

$socials = array_filter(
	array(
		'Instagram' => (string) ( $footer['social_instagram'] ?? '' ),
		'Facebook'  => (string) ( $footer['social_facebook'] ?? '' ),
		'TikTok'    => (string) ( $footer['social_tiktok'] ?? '' ),
		'Pinterest' => (string) ( $footer['social_pinterest'] ?? '' ),
	)
);

$payment_pills = apply_filters(
	'bfm/footer/payment_labels',
	array(
		__( 'Cash on Delivery (BD)', 'blocksy-fashion-multistore' ),
		__( 'Mobile Banking', 'blocksy-fashion-multistore' ),
		__( 'Cards', 'blocksy-fashion-multistore' ),
		__( 'Worldwide Shipping', 'blocksy-fashion-multistore' ),
	)
);
?>
<section class="bfm-site-footer" aria-label="<?php esc_attr_e( 'Storefront Footer', 'blocksy-fashion-multistore' ); ?>">
	<div class="bfm-container">
		<div class="bfm-footer-grid">
			<div class="bfm-footer-col bfm-footer-brand">
				<div class="bfm-footer-brand__logo">
					<?php echo bfm_get_logo_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside bfm_get_logo_html(). ?>
				</div>

				<?php if ( ! empty( $footer['footer_description'] ) ) : ?>
					<p class="bfm-footer-brand__desc">
						<?php echo esc_html( (string) $footer['footer_description'] ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $socials ) ) : ?>
					<div class="bfm-footer-socials" aria-label="<?php esc_attr_e( 'Social Media', 'blocksy-fashion-multistore' ); ?>">
						<?php foreach ( $socials as $label => $url ) : ?>
							<a class="bfm-footer-social-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php echo esc_html( $label ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="bfm-footer-col">
				<h3 class="bfm-footer-col__title"><?php esc_html_e( 'Shopping', 'blocksy-fashion-multistore' ); ?></h3>
				<?php
				if ( has_nav_menu( 'bfm_footer_shop' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'bfm_footer_shop',
							'container'      => false,
							'menu_class'     => 'bfm-footer-menu',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="bfm-footer-menu">
						<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shop All', 'blocksy-fashion-multistore' ); ?></a></li>
						<?php
						if ( bfm_is_woocommerce_active() && taxonomy_exists( 'product_cat' ) ) :
							$footer_cats = get_terms(
								array(
									'taxonomy'   => 'product_cat',
									'hide_empty' => true,
									'parent'     => 0,
									'number'     => 4,
									'orderby'    => 'count',
									'order'      => 'DESC',
								)
							);
							if ( is_array( $footer_cats ) ) :
								foreach ( $footer_cats as $cat ) :
									if ( 'uncategorized' === $cat->slug ) {
										continue;
									}
									$link = get_term_link( $cat );
									if ( is_wp_error( $link ) ) {
										continue;
									}
									?>
									<li><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $cat->name ); ?></a></li>
									<?php
								endforeach;
							endif;
						endif;
						?>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="bfm-footer-col">
				<h3 class="bfm-footer-col__title"><?php esc_html_e( 'Customer Service', 'blocksy-fashion-multistore' ); ?></h3>
				<?php
				if ( has_nav_menu( 'bfm_footer_service' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'bfm_footer_service',
							'container'      => false,
							'menu_class'     => 'bfm-footer-menu',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="bfm-footer-menu">
						<li><a href="<?php echo esc_url( $acct_url ); ?>"><?php esc_html_e( 'My Account', 'blocksy-fashion-multistore' ); ?></a></li>
						<li><a href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Shopping Bag', 'blocksy-fashion-multistore' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#bfm-new-arrivals' ) ); ?>"><?php esc_html_e( 'New Arrivals', 'blocksy-fashion-multistore' ); ?></a></li>
						<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Shipping & Returns', 'blocksy-fashion-multistore' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="bfm-footer-col">
				<h3 class="bfm-footer-col__title"><?php esc_html_e( 'Contact', 'blocksy-fashion-multistore' ); ?></h3>
				<ul class="bfm-footer-contact">
					<?php if ( ! empty( $footer['contact_email'] ) ) : ?>
						<li>
							<a href="mailto:<?php echo esc_attr( (string) $footer['contact_email'] ); ?>">
								<?php echo esc_html( (string) $footer['contact_email'] ); ?>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $footer['contact_phone'] ) ) : ?>
						<li>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', (string) $footer['contact_phone'] ) ); ?>">
								<?php echo esc_html( (string) $footer['contact_phone'] ); ?>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( ! empty( $footer['contact_address'] ) ) : ?>
						<li><?php echo esc_html( (string) $footer['contact_address'] ); ?></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="bfm-footer-bottom">
			<div class="bfm-footer-payment" aria-label="<?php esc_attr_e( 'Payment & Delivery Information', 'blocksy-fashion-multistore' ); ?>">
				<?php if ( ! empty( $footer['payment_note'] ) ) : ?>
					<span class="bfm-footer-payment__note"><?php echo esc_html( (string) $footer['payment_note'] ); ?></span>
				<?php endif; ?>
				<div class="bfm-footer-payment__pills">
					<?php foreach ( (array) $payment_pills as $pill ) : ?>
						<span class="bfm-footer-payment__pill"><?php echo esc_html( (string) $pill ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
