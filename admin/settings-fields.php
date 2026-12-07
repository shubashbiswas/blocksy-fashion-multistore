<?php
/**
 * Admin settings field schema and form controls.
 *
 * Defines the tabbed settings fields for per-site branding, promotional banner,
 * homepage sections, footer & contact details, and WooCommerce storefront
 * behavior, plus secure WordPress Media Uploader and Color Picker controls.
 *
 * @package BlocksyFashionMultistore
 * @since   0.2.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the ordered tab definitions for the Storefront Settings screen.
 *
 * @since 0.2.0
 *
 * @return array<string, string>
 */
function bfm_get_admin_tabs(): array {
	return array(
		'branding'   => __( 'Branding & Colors', 'blocksy-fashion-multistore' ),
		'promo'      => __( 'Announcement Bar', 'blocksy-fashion-multistore' ),
		'homepage'   => __( 'Homepage Content', 'blocksy-fashion-multistore' ),
		'footer'     => __( 'Footer & Contact', 'blocksy-fashion-multistore' ),
		'storefront' => __( 'WooCommerce & Size Guide', 'blocksy-fashion-multistore' ),
		'catalog'    => __( 'Catalog & Regional Setup', 'blocksy-fashion-multistore' ),
	);
}

/**
 * Return the structured field schema grouped by tab and section.
 *
 * @since 0.2.0
 *
 * @return array
 */
function bfm_get_admin_fields(): array {
	return array(
		'branding'   => array(
			array(
				'section'     => __( 'Store Identity', 'blocksy-fashion-multistore' ),
				'description' => __( 'Overrides apply only to the current Multisite store.', 'blocksy-fashion-multistore' ),
				'fields'      => array(
					array(
						'group'       => 'branding',
						'key'         => 'brand_name',
						'label'       => __( 'Brand Name', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => 'SUI SUTO',
					),
					array(
						'group'       => 'branding',
						'key'         => 'tagline',
						'label'       => __( 'Brand Tagline', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => __( 'Fashion for Every You.', 'blocksy-fashion-multistore' ),
					),
					array(
						'group'       => 'branding',
						'key'         => 'logo_id',
						'label'       => __( 'Primary Logo', 'blocksy-fashion-multistore' ),
						'type'        => 'media',
						'description' => __( 'Synced with Blocksy header logo and storefront branding slots. Leave empty to display the uppercase SUI SUTO wordmark.', 'blocksy-fashion-multistore' ),
					),
					array(
						'group' => 'branding',
						'key'   => 'logo_dark_id',
						'label' => __( 'Light / Dark-Background Logo', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group'       => 'branding',
						'key'         => 'logo_max_width',
						'label'       => __( 'Logo Max Width', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => '160px',
					),
				),
			),
			array(
				'section'     => __( 'Color Palette & Typography Overrides', 'blocksy-fashion-multistore' ),
				'description' => __( 'Leave a color blank to use the default Sui Suto palette (#7B3447 burgundy, #F7F3EE ivory, #E8DDD2 warm sand, #342D2A espresso).', 'blocksy-fashion-multistore' ),
				'fields'      => array(
					array(
						'group' => 'branding',
						'key'   => 'primary_color',
						'label' => __( 'Primary Brand Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'primary_hover_color',
						'label' => __( 'Primary Dark / Hover Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'surface_color',
						'label' => __( 'Background Color (Ivory)', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'surface_alt_color',
						'label' => __( 'Secondary Background (Warm Sand)', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'text_color',
						'label' => __( 'Typography Color (Espresso)', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'heading_color',
						'label' => __( 'Heading Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'branding',
						'key'   => 'border_color',
						'label' => __( 'Border / Hairline Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group'       => 'branding',
						'key'         => 'font_heading',
						'label'       => __( 'Heading Font Stack', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => "'Playfair Display', Georgia, serif",
					),
					array(
						'group'       => 'branding',
						'key'         => 'font_body',
						'label'       => __( 'Body Font Stack', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => "'DM Sans', sans-serif",
					),
					array(
						'group'       => 'branding',
						'key'         => 'button_radius',
						'label'       => __( 'Button Border Radius', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => '2px',
					),
				),
			),
		),
		'promo'      => array(
			array(
				'section'     => __( 'Top Announcement Bar', 'blocksy-fashion-multistore' ),
				'description' => __( 'Displays directly above the sticky navigation header.', 'blocksy-fashion-multistore' ),
				'fields'      => array(
					array(
						'group' => 'promo',
						'key'   => 'announcement_enabled',
						'label' => __( 'Enable Announcement Bar', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'promo',
						'key'   => 'announcement_text',
						'label' => __( 'Primary Announcement Message', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'promo',
						'key'   => 'announcement_secondary',
						'label' => __( 'Secondary Message (Desktop)', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'promo',
						'key'   => 'announcement_url',
						'label' => __( 'Optional Link URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'promo',
						'key'   => 'announcement_bg',
						'label' => __( 'Bar Background Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'promo',
						'key'   => 'announcement_color',
						'label' => __( 'Bar Text Color', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
				),
			),
		),
		'homepage'   => array(
			array(
				'section'     => __( 'Hero Campaign', 'blocksy-fashion-multistore' ),
				'description' => __( 'Controls the front-page layout activation and editorial hero section.', 'blocksy-fashion-multistore' ),
				'fields'      => array(
					array(
						'group'       => 'homepage',
						'key'         => 'use_shared_front_page',
						'label'       => __( 'Use Sui Suto Fashion Homepage on Front Page', 'blocksy-fashion-multistore' ),
						'type'        => 'checkbox',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_eyebrow',
						'label' => __( 'Hero Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_title',
						'label' => __( 'Hero Headline', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_subtitle',
						'label' => __( 'Hero Supporting Copy', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_cta_label',
						'label' => __( 'Primary Button Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group'       => 'homepage',
						'key'         => 'hero_cta_url',
						'label'       => __( 'Primary Button URL (defaults to Women / Shop)', 'blocksy-fashion-multistore' ),
						'type'        => 'url',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_secondary_label',
						'label' => __( 'Secondary Button Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_secondary_url',
						'label' => __( 'Secondary Button URL', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_image_id',
						'label' => __( 'Hero Desktop Image', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'hero_mobile_image_id',
						'label' => __( 'Hero Mobile Image (Optional)', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
				),
			),
			array(
				'section' => __( 'Categories, New Arrivals & Best Sellers', 'blocksy-fashion-multistore' ),
				'fields'  => array(
					array(
						'group' => 'homepage',
						'key'   => 'categories_eyebrow',
						'label' => __( 'Categories Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'categories_title',
						'label' => __( 'Categories Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'categories_subtitle',
						'label' => __( 'Categories Subtitle', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'categories_count',
						'label' => __( 'Max Categories Shown', 'blocksy-fashion-multistore' ),
						'type'  => 'number',
						'min'   => 2,
						'max'   => 12,
					),
					array(
						'group' => 'homepage',
						'key'   => 'categories_show_count',
						'label' => __( 'Show Product Counts on Category Cards', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'homepage',
						'key'   => 'new_arrivals_eyebrow',
						'label' => __( 'New Arrivals Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'new_arrivals_title',
						'label' => __( 'New Arrivals Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'new_arrivals_subtitle',
						'label' => __( 'New Arrivals Subtitle', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'new_arrivals_count',
						'label' => __( 'New Arrivals Count', 'blocksy-fashion-multistore' ),
						'type'  => 'number',
						'min'   => 2,
						'max'   => 12,
					),
					array(
						'group' => 'homepage',
						'key'   => 'bestsellers_eyebrow',
						'label' => __( 'Best Sellers Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'bestsellers_title',
						'label' => __( 'Best Sellers Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'bestsellers_subtitle',
						'label' => __( 'Best Sellers Subtitle', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'bestsellers_count',
						'label' => __( 'Best Sellers Count', 'blocksy-fashion-multistore' ),
						'type'  => 'number',
						'min'   => 2,
						'max'   => 12,
					),
				),
			),
			array(
				'section' => __( 'Trending Collection, Editorial & Promotional Banners', 'blocksy-fashion-multistore' ),
				'fields'  => array(
					array(
						'group' => 'homepage',
						'key'   => 'trending_eyebrow',
						'label' => __( 'Trending Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'trending_title',
						'label' => __( 'Trending Headline', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'trending_subtitle',
						'label' => __( 'Trending Description', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'trending_cta_label',
						'label' => __( 'Trending Button Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'trending_cta_url',
						'label' => __( 'Trending Button URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'homepage',
						'key'   => 'trending_image_id',
						'label' => __( 'Trending Collection Image', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_eyebrow',
						'label' => __( 'Editorial Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_title',
						'label' => __( 'Editorial Headline', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_body',
						'label' => __( 'Editorial Story Copy', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_cta_label',
						'label' => __( 'Editorial CTA Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_cta_url',
						'label' => __( 'Editorial CTA URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'homepage',
						'key'   => 'editorial_image_id',
						'label' => __( 'Editorial Image', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_badge',
						'label' => __( 'Promo Badge Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_eyebrow',
						'label' => __( 'Promo Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_title',
						'label' => __( 'Promo Headline', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_description',
						'label' => __( 'Promo Description', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_cta_label',
						'label' => __( 'Promo CTA Label', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_cta_url',
						'label' => __( 'Promo CTA URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_image_id',
						'label' => __( 'Promo Banner Image', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_bg_color',
						'label' => __( 'Promo Background Override', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
					array(
						'group' => 'homepage',
						'key'   => 'promo_text_color',
						'label' => __( 'Promo Text Override', 'blocksy-fashion-multistore' ),
						'type'  => 'color',
					),
				),
			),
			array(
				'section' => __( 'Future Departments, Newsletter & Social Gallery', 'blocksy-fashion-multistore' ),
				'fields'  => array(
					array(
						'group' => 'homepage',
						'key'   => 'departments_enabled',
						'label' => __( 'Show Active Additional Departments', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
						'description' => __( 'Automatically stays hidden for any department that has zero published products.', 'blocksy-fashion-multistore' ),
					),
					array(
						'group' => 'homepage',
						'key'   => 'departments_slugs',
						'label' => __( 'Department Slugs (comma-separated)', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'newsletter_eyebrow',
						'label' => __( 'Newsletter Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'newsletter_title',
						'label' => __( 'Newsletter Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'newsletter_subtitle',
						'label' => __( 'Newsletter Subtitle', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group'       => 'homepage',
						'key'         => 'newsletter_shortcode',
						'label'       => __( 'Newsletter Plugin Shortcode', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => '[wpforms id="157"]',
						'description' => __( 'Leave blank to auto-detect an active WPForms Newsletter Signup Form or Blocksy Companion newsletter shortcode.', 'blocksy-fashion-multistore' ),
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_enabled',
						'label' => __( 'Enable Social Gallery Section', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_eyebrow',
						'label' => __( 'Social Handle / Eyebrow', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_title',
						'label' => __( 'Social Gallery Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_subtitle',
						'label' => __( 'Social Gallery Subtitle', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_handle_url',
						'label' => __( 'Instagram Profile URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_shortcode',
						'label' => __( 'Optional Instagram Feed Shortcode', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
						'placeholder' => '[instagram-feed]',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_image_1',
						'label' => __( 'Gallery Image 1', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_image_2',
						'label' => __( 'Gallery Image 2', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_image_3',
						'label' => __( 'Gallery Image 3', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
					array(
						'group' => 'homepage',
						'key'   => 'social_image_4',
						'label' => __( 'Gallery Image 4', 'blocksy-fashion-multistore' ),
						'type'  => 'media',
					),
				),
			),
		),
		'footer'     => array(
			array(
				'section'     => __( 'Boutique Footer & Contact Details', 'blocksy-fashion-multistore' ),
				'description' => __( 'Manage the storefront footer columns, contact channels, social profiles, and payment note.', 'blocksy-fashion-multistore' ),
				'fields'      => array(
					array(
						'group' => 'footer',
						'key'   => 'footer_enabled',
						'label' => __( 'Enable Sui Suto Storefront Footer', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'footer',
						'key'   => 'footer_description',
						'label' => __( 'Brand Description', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'footer',
						'key'   => 'contact_email',
						'label' => __( 'Contact Email', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'footer',
						'key'   => 'contact_phone',
						'label' => __( 'Phone / WhatsApp', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'footer',
						'key'   => 'contact_address',
						'label' => __( 'Studio / Region Info', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'footer',
						'key'   => 'social_instagram',
						'label' => __( 'Instagram URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'footer',
						'key'   => 'social_facebook',
						'label' => __( 'Facebook URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'footer',
						'key'   => 'social_tiktok',
						'label' => __( 'TikTok URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'footer',
						'key'   => 'social_pinterest',
						'label' => __( 'Pinterest URL', 'blocksy-fashion-multistore' ),
						'type'  => 'url',
					),
					array(
						'group' => 'footer',
						'key'   => 'payment_note',
						'label' => __( 'Payment & Delivery Note', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group'       => 'footer',
						'key'         => 'copyright_text',
						'label'       => __( 'Copyright Text Override', 'blocksy-fashion-multistore' ),
						'type'        => 'text',
						'placeholder' => '© {year} {brand}. All rights reserved.',
					),
				),
			),
		),
		'storefront' => array(
			array(
				'section' => __( 'WooCommerce Catalog, Product Page & Size Guide', 'blocksy-fashion-multistore' ),
				'fields'  => array(
					array(
						'group' => 'storefront',
						'key'   => 'container_max',
						'label' => __( 'Max Container Width', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group'   => 'storefront',
						'key'     => 'product_card_ratio',
						'label'   => __( 'Product Card Aspect Ratio', 'blocksy-fashion-multistore' ),
						'type'    => 'select',
						'options' => array(
							'3/4'  => __( '3:4 Portrait (Classic Fashion)', 'blocksy-fashion-multistore' ),
							'4/5'  => __( '4:5 Editorial Portrait', 'blocksy-fashion-multistore' ),
							'1/1'  => __( '1:1 Square', 'blocksy-fashion-multistore' ),
							'auto' => __( 'Natural Image Aspect Ratio', 'blocksy-fashion-multistore' ),
						),
					),
					array(
						'group' => 'storefront',
						'key'   => 'new_arrival_days',
						'label' => __( 'New Arrival Badge Window (Days)', 'blocksy-fashion-multistore' ),
						'type'  => 'number',
						'min'   => 0,
						'max'   => 365,
					),
					array(
						'group' => 'storefront',
						'key'   => 'show_new_badge',
						'label' => __( 'Display "New" Badge on Recent Products', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'storefront',
						'key'   => 'show_sale_percentage',
						'label' => __( 'Display Discount Percentage on Sale Badge', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'storefront',
						'key'   => 'show_hover_image',
						'label' => __( 'Enable Secondary Gallery Image on Hover', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'storefront',
						'key'   => 'free_shipping_notice',
						'label' => __( 'Product & Checkout Delivery Highlight', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'storefront',
						'key'   => 'size_guide_enabled',
						'label' => __( 'Enable Product Size Guide Modal', 'blocksy-fashion-multistore' ),
						'type'  => 'checkbox',
					),
					array(
						'group' => 'storefront',
						'key'   => 'size_guide_title',
						'label' => __( 'Size Guide Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group'       => 'storefront',
						'key'         => 'size_guide_content',
						'label'       => __( 'Size Guide Table Rows (Format: SIZE: Measurements)', 'blocksy-fashion-multistore' ),
						'type'        => 'textarea',
						'description' => __( 'One size per line, e.g. "M: Bust 35-36 in | Waist 28-29 in | Hip 38-39 in".', 'blocksy-fashion-multistore' ),
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_care_title',
						'label' => __( 'Product Details & Care Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_care_text',
						'label' => __( 'Product Details & Care Body', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_shipping_title',
						'label' => __( 'Shipping Information Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_shipping_text',
						'label' => __( 'Shipping Information Body', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_returns_title',
						'label' => __( 'Returns & Exchanges Heading', 'blocksy-fashion-multistore' ),
						'type'  => 'text',
					),
					array(
						'group' => 'storefront',
						'key'   => 'single_product_returns_text',
						'label' => __( 'Returns & Exchanges Body', 'blocksy-fashion-multistore' ),
						'type'  => 'textarea',
					),
				),
			),
		),
	);
}

/**
 * Render a single admin field input row inside the settings table.
 *
 * @since 0.2.0
 *
 * @param array $field    Field descriptor.
 * @param array $settings Current site settings array.
 * @return void
 */
function bfm_render_admin_field( array $field, array $settings ): void {
	$group  = $field['group'];
	$key    = $field['key'];
	$type   = $field['type'] ?? 'text';
	$id     = 'bfm_' . $group . '_' . $key;
	$name   = sprintf( '%s[%s][%s]', BFM_OPTION_KEY, $group, $key );
	$value  = $settings[ $group ][ $key ] ?? '';
	$desc   = $field['description'] ?? '';
	$placeh = $field['placeholder'] ?? '';
	?>
	<tr>
		<th scope="row">
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
		</th>
		<td>
			<?php
			switch ( $type ) {
				case 'checkbox':
					?>
					<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0" />
					<label for="<?php echo esc_attr( $id ); ?>">
						<input
							type="checkbox"
							id="<?php echo esc_attr( $id ); ?>"
							name="<?php echo esc_attr( $name ); ?>"
							value="1"
							<?php checked( ! empty( $value ) ); ?>
						/>
						<?php esc_html_e( 'Enabled', 'blocksy-fashion-multistore' ); ?>
					</label>
					<?php
					break;

				case 'textarea':
					?>
					<textarea
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $name ); ?>"
						rows="4"
						class="large-text"
						placeholder="<?php echo esc_attr( $placeh ); ?>"
					><?php echo esc_textarea( (string) $value ); ?></textarea>
					<?php
					break;

				case 'select':
					$options = $field['options'] ?? array();
					?>
					<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
						<?php foreach ( $options as $opt_val => $opt_label ) : ?>
							<option value="<?php echo esc_attr( (string) $opt_val ); ?>" <?php selected( (string) $value, (string) $opt_val ); ?>>
								<?php echo esc_html( (string) $opt_label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php
					break;

				case 'color':
					?>
					<input
						type="text"
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $name ); ?>"
						value="<?php echo esc_attr( (string) $value ); ?>"
						class="bfm-color-field"
					/>
					<?php
					break;

				case 'media':
					$attachment_id = absint( $value );
					$preview_url   = $attachment_id > 0 ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
					?>
					<div class="bfm-media-control">
						<input
							type="hidden"
							id="<?php echo esc_attr( $id ); ?>"
							name="<?php echo esc_attr( $name ); ?>"
							value="<?php echo esc_attr( (string) $attachment_id ); ?>"
							class="bfm-media-id"
						/>
						<div class="bfm-media-preview">
							<?php if ( $preview_url ) : ?>
								<img src="<?php echo esc_url( $preview_url ); ?>" alt="" />
							<?php endif; ?>
						</div>
						<p>
							<button type="button" class="button bfm-media-select">
								<?php esc_html_e( 'Select Image', 'blocksy-fashion-multistore' ); ?>
							</button>
							<button type="button" class="button bfm-media-remove" <?php echo $attachment_id ? '' : 'style="display:none;"'; ?>>
								<?php esc_html_e( 'Remove', 'blocksy-fashion-multistore' ); ?>
							</button>
						</p>
					</div>
					<?php
					break;

				case 'number':
					?>
					<input
						type="number"
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $name ); ?>"
						value="<?php echo esc_attr( (string) $value ); ?>"
						min="<?php echo esc_attr( (string) ( $field['min'] ?? 0 ) ); ?>"
						max="<?php echo esc_attr( (string) ( $field['max'] ?? 999 ) ); ?>"
						class="small-text"
					/>
					<?php
					break;

				case 'url':
					?>
					<input
						type="url"
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $name ); ?>"
						value="<?php echo esc_attr( (string) $value ); ?>"
						placeholder="<?php echo esc_attr( $placeh ); ?>"
						class="regular-text code"
					/>
					<?php
					break;

				default:
					?>
					<input
						type="text"
						id="<?php echo esc_attr( $id ); ?>"
						name="<?php echo esc_attr( $name ); ?>"
						value="<?php echo esc_attr( (string) $value ); ?>"
						placeholder="<?php echo esc_attr( $placeh ); ?>"
						class="regular-text"
					/>
					<?php
					break;
			}

			if ( '' !== $desc ) :
				?>
				<p class="description"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}
