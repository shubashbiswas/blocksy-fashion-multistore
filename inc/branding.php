<?php
/**
 * Per-site branding configuration and CSS custom property bridge.
 *
 * Allows each Multisite store to customize its brand name, logos, colors,
 * typography tokens, and button radius independently while defaulting to the
 * Sui Suto contemporary fashion palette and bridging onto --ss-*, --bfm-*, and
 * Blocksy Free's :root palette variables (--theme-palette-color-*).
 *
 * @package BlocksyFashionMultistore
 * @since   0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the canonical Sui Suto default palette & typography tokens.
 *
 * @since 0.5.0
 *
 * @return array<string, string>
 */
function bfm_get_default_design_tokens(): array {
	return array(
		'primary_color'       => '#7B3447',
		'primary_hover_color' => '#642839',
		'secondary_color'     => '#342D2A',
		'accent_color'        => '#7B3447',
		'surface_color'       => '#F7F3EE',
		'surface_alt_color'   => '#E8DDD2',
		'text_color'          => '#342D2A',
		'text_muted_color'    => '#827871',
		'heading_color'       => '#342D2A',
		'border_color'        => '#E5DCD4',
		'white_color'         => '#FFFFFF',
		'font_heading'        => "'Playfair Display', Georgia, 'Times New Roman', serif",
		'font_body'           => "'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
	);
}

/**
 * Retrieve resolved branding configuration for the current site.
 *
 * @since 0.1.0
 *
 * @return array
 */
function bfm_get_branding_config(): array {
	$settings = bfm_get_settings();
	$branding = $settings['branding'] ?? array();
	$store    = $settings['storefront'] ?? array();
	$tokens   = bfm_get_default_design_tokens();

	$fallback_name = get_bloginfo( 'name' );
	if ( '' === trim( (string) $fallback_name ) ) {
		$fallback_name = 'SUI SUTO';
	}

	$config = array(
		'site_id'             => bfm_get_site_id(),
		'site_slug'           => bfm_get_site_slug(),
		'brand_name'          => ! empty( $branding['brand_name'] ) ? (string) $branding['brand_name'] : $fallback_name,
		'tagline'             => ! empty( $branding['tagline'] ) ? (string) $branding['tagline'] : get_bloginfo( 'description' ),
		'logo_id'             => absint( $branding['logo_id'] ?? 0 ),
		'logo_dark_id'        => absint( $branding['logo_dark_id'] ?? 0 ),
		'logo_max_width'      => (string) ( $branding['logo_max_width'] ?? '160px' ),
		'primary_color'       => ! empty( $branding['primary_color'] ) ? (string) $branding['primary_color'] : $tokens['primary_color'],
		'primary_hover_color' => ! empty( $branding['primary_hover_color'] ) ? (string) $branding['primary_hover_color'] : $tokens['primary_hover_color'],
		'secondary_color'     => ! empty( $branding['secondary_color'] ) ? (string) $branding['secondary_color'] : $tokens['secondary_color'],
		'accent_color'        => ! empty( $branding['accent_color'] ) ? (string) $branding['accent_color'] : $tokens['accent_color'],
		'surface_color'       => ! empty( $branding['surface_color'] ) ? (string) $branding['surface_color'] : $tokens['surface_color'],
		'surface_alt_color'   => ! empty( $branding['surface_alt_color'] ) ? (string) $branding['surface_alt_color'] : $tokens['surface_alt_color'],
		'text_color'          => ! empty( $branding['text_color'] ) ? (string) $branding['text_color'] : $tokens['text_color'],
		'text_muted_color'    => $tokens['text_muted_color'],
		'heading_color'       => ! empty( $branding['heading_color'] ) ? (string) $branding['heading_color'] : $tokens['heading_color'],
		'border_color'        => ! empty( $branding['border_color'] ) ? (string) $branding['border_color'] : $tokens['border_color'],
		'white_color'         => $tokens['white_color'],
		'font_heading'        => ! empty( $branding['font_heading'] ) ? (string) $branding['font_heading'] : $tokens['font_heading'],
		'font_body'           => ! empty( $branding['font_body'] ) ? (string) $branding['font_body'] : $tokens['font_body'],
		'button_radius'       => (string) ( $branding['button_radius'] ?? '2px' ),
		'container_max'       => (string) ( $store['container_max'] ?? '1340px' ),
	);

	/**
	 * Filters the resolved branding configuration for the active site.
	 *
	 * @since 0.1.0
	 *
	 * @param array $config  Resolved branding tokens.
	 * @param int   $site_id Current blog ID.
	 */
	return (array) apply_filters( 'bfm/branding/config', $config, bfm_get_site_id() );
}

/**
 * Build the map of CSS custom properties for the current site's branding.
 *
 * Bridges Sui Suto tokens (--ss-*), child tokens (--bfm-*), and Blocksy Free's
 * :root palette variables (--theme-palette-color-*) so native components
 * inherit the Sui Suto fashion identity seamlessly.
 *
 * @since 0.1.0
 *
 * @return array<string, string> Map of CSS custom property name => sanitized value.
 */
function bfm_get_branding_css_variables(): array {
	$config = bfm_get_branding_config();
	$vars   = array();

	$vars['--bfm-logo-max-width'] = bfm_sanitize_css_length( $config['logo_max_width'], '160px' );
	$vars['--bfm-button-radius']  = bfm_sanitize_css_length( $config['button_radius'], '2px' );
	$vars['--bfm-container-max']  = bfm_sanitize_css_length( $config['container_max'], '1340px' );
	$vars['--theme-normal-container-max-width'] = $vars['--bfm-container-max'];
	$vars['--theme-button-border-radius']       = $vars['--bfm-button-radius'];

	$ratio_map = array(
		'3/4'  => '3 / 4',
		'4/5'  => '4 / 5',
		'1/1'  => '1 / 1',
		'auto' => 'auto',
	);
	$ratio_key = (string) bfm_get_setting( 'storefront.product_card_ratio', '3/4' );
	$vars['--bfm-card-ratio'] = $ratio_map[ $ratio_key ] ?? '3 / 4';

	$color_map = array(
		'primary_color'       => array( '--ss-primary', '--bfm-brand-primary', '--bfm-brand-accent', '--bfm-accent', '--theme-palette-color-1', '--theme-button-background-initial-color', '--theme-form-field-border-focus-color', '--theme-link-hover-color' ),
		'primary_hover_color' => array( '--ss-primary-dark', '--bfm-brand-primary-hover', '--theme-palette-color-2', '--theme-button-background-hover-color' ),
		'text_color'          => array( '--ss-text', '--bfm-text', '--bfm-text-primary', '--bfm-dark-brown', '--theme-palette-color-3', '--theme-text-color' ),
		'text_muted_color'    => array( '--ss-muted', '--bfm-text-muted', '--bfm-text-secondary' ),
		'heading_color'       => array( '--bfm-heading', '--theme-palette-color-4', '--theme-headings-color', '--theme-link-initial-color' ),
		'border_color'        => array( '--ss-border', '--bfm-border', '--theme-palette-color-5', '--theme-border-color', '--theme-form-field-border-initial-color' ),
		'surface_alt_color'   => array( '--ss-secondary-background', '--bfm-surface-alt', '--bfm-bg-secondary', '--theme-palette-color-6' ),
		'surface_color'       => array( '--ss-background', '--bfm-surface', '--bfm-bg-primary', '--theme-palette-color-7' ),
		'white_color'         => array( '--ss-white', '--bfm-white', '--bfm-surface-card', '--theme-palette-color-8' ),
		'secondary_color'     => array( '--bfm-brand-secondary' ),
	);

	foreach ( $color_map as $key => $css_names ) {
		$value = bfm_sanitize_color( (string) ( $config[ $key ] ?? '' ), '' );
		if ( '' === $value ) {
			continue;
		}

		foreach ( $css_names as $css_var ) {
			$vars[ $css_var ] = $value;
		}
	}

	if ( '' !== $config['font_heading'] ) {
		$vars['--bfm-font-heading'] = bfm_sanitize_font_stack( $config['font_heading'] );
	}

	if ( '' !== $config['font_body'] ) {
		$font_body                 = bfm_sanitize_font_stack( $config['font_body'] );
		$vars['--bfm-font-body']   = $font_body;
		$vars['--theme-font-family'] = $font_body;
	}

	/**
	 * Filters the :root CSS custom properties emitted for the active site.
	 *
	 * @since 0.1.0
	 *
	 * @param array $vars   Map of CSS variable => value.
	 * @param array $config Resolved branding config.
	 */
	return (array) apply_filters( 'bfm/branding/css_variables', $vars, $config );
}

/**
 * Sanitize a CSS font-family stack string without stripping quotes or commas.
 *
 * @since 0.1.0
 *
 * @param string $font_stack Raw font stack string.
 * @return string
 */
function bfm_sanitize_font_stack( string $font_stack ): string {
	$cleaned = preg_replace( '/[^a-zA-Z0-9,\s"\'-]/', '', $font_stack );
	return trim( (string) $cleaned );
}

/**
 * Compile the :root inline CSS block for the active site's branding overrides.
 *
 * @since 0.1.0
 *
 * @return string
 */
function bfm_build_branding_inline_css(): string {
	$vars = bfm_get_branding_css_variables();

	if ( empty( $vars ) ) {
		return '';
	}

	$declarations = array();

	foreach ( $vars as $property => $value ) {
		if ( '' === $value || 0 !== strpos( $property, '--' ) ) {
			continue;
		}

		$declarations[] = sprintf( '%s:%s;', $property, $value );
	}

	if ( empty( $declarations ) ) {
		return '';
	}

	return ':root{' . implode( '', $declarations ) . '}';
}

/**
 * Print per-site branding CSS variables in wp_head after Blocksy inline styles.
 *
 * @since 0.1.0
 *
 * @return void
 */
function bfm_render_branding_css_vars(): void {
	$css = bfm_build_branding_inline_css();

	if ( '' === $css ) {
		return;
	}

	printf(
		"<style id=\"bfm-branding-vars\">\n%s\n</style>\n",
		wp_strip_all_tags( $css )
	);
}
add_action( 'wp_head', 'bfm_render_branding_css_vars', 20 );

/**
 * Add site-specific body classes for targeted per-store styling hooks.
 *
 * @since 0.1.0
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function bfm_add_branding_body_classes( array $classes ): array {
	$classes[] = 'bfm-store';
	$classes[] = 'bfm-sui-suto';
	$classes[] = 'bfm-site-' . bfm_get_site_id();

	$slug = bfm_get_site_slug();
	if ( '' !== $slug ) {
		$classes[] = 'bfm-site-' . $slug;
	}

	return $classes;
}
add_filter( 'body_class', 'bfm_add_branding_body_classes' );

/**
 * Return HTML for the active site's logo, honoring branding settings first.
 *
 * Falls back to WordPress core custom logo, and finally to a clean uppercase
 * SUI SUTO wordmark link if no media logo is configured.
 *
 * @since 0.1.0
 *
 * @param array $args {
 *     Optional arguments.
 *
 *     @type bool   $dark  Use dark-variant logo if configured. Default false.
 *     @type string $class Additional CSS class for wrapper link.
 * }
 * @return string Escaped logo HTML.
 */
function bfm_get_logo_html( array $args = array() ): string {
	$args = wp_parse_args(
		$args,
		array(
			'dark'  => false,
			'class' => 'bfm-brand-logo',
		)
	);

	$config  = bfm_get_branding_config();
	$logo_id = ( $args['dark'] && $config['logo_dark_id'] > 0 )
		? $config['logo_dark_id']
		: $config['logo_id'];

	if ( $logo_id > 0 ) {
		$img = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'    => 'bfm-brand-logo__img',
				'alt'      => $config['brand_name'],
				'decoding' => 'async',
			)
		);

		if ( '' !== $img ) {
			return sprintf(
				'<a href="%1$s" class="%2$s" rel="home" aria-label="%3$s">%4$s</a>',
				esc_url( home_url( '/' ) ),
				esc_attr( $args['class'] ),
				esc_attr( $config['brand_name'] ),
				$img
			);
		}
	}

	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		return get_custom_logo();
	}

	return sprintf(
		'<a href="%1$s" class="%2$s bfm-brand-logo--text" rel="home">%3$s</a>',
		esc_url( home_url( '/' ) ),
		esc_attr( $args['class'] ),
		esc_html( $config['brand_name'] )
	);
}

/**
 * Sync Storefront Settings media logo into Blocksy's header logo item when set.
 *
 * @since 0.5.0
 *
 * @param int|string $logo_id Current Blocksy logo attachment ID.
 * @return int|string
 */
function bfm_filter_blocksy_header_logo_id( $logo_id ) {
	if ( ! empty( $logo_id ) ) {
		return $logo_id;
	}

	$config = bfm_get_branding_config();
	if ( $config['logo_id'] > 0 ) {
		return $config['logo_id'];
	}

	return $logo_id;
}
add_filter( 'blocksy:header:logo:image-id', 'bfm_filter_blocksy_header_logo_id' );

/**
 * Sync Storefront Settings brand name into Blocksy's header logo wordmark.
 *
 * @since 0.5.0
 *
 * @param array $args Blocksy header item template args.
 * @return array
 */
function bfm_filter_blocksy_header_logo_args( array $args ): array {
	if ( empty( $args['item']['id'] ) || 'logo' !== $args['item']['id'] ) {
		return $args;
	}

	$config = bfm_get_branding_config();

	if ( ! empty( $config['brand_name'] ) && empty( $args['atts']['blogname'] ) ) {
		$args['atts']['blogname'] = $config['brand_name'];
	}

	return $args;
}
add_filter( 'blocksy:header:item-template-args', 'bfm_filter_blocksy_header_logo_args' );

/**
 * Render the store's top promotional announcement bar above Blocksy header.
 *
 * Displays free shipping and seasonal collection notices with subtle styling.
 *
 * @since 0.3.0
 *
 * @return void
 */
function bfm_render_announcement_bar(): void {
	$promo = bfm_get_settings()['promo'] ?? array();

	if ( empty( $promo['announcement_enabled'] ) || empty( $promo['announcement_text'] ) ) {
		return;
	}

	$bg        = bfm_sanitize_color( (string) ( $promo['announcement_bg'] ?? '' ), '' );
	$color     = bfm_sanitize_color( (string) ( $promo['announcement_color'] ?? '' ), '' );
	$url       = (string) ( $promo['announcement_url'] ?? '' );
	$secondary = trim( (string) ( $promo['announcement_secondary'] ?? '' ) );

	$style = '';
	if ( '' !== $bg ) {
		$style .= '--bfm-announce-bg:' . $bg . ';';
	}
	if ( '' !== $color ) {
		$style .= '--bfm-announce-fg:' . $color . ';';
	}
	?>
	<div class="bfm-announcement-bar" role="region" aria-label="<?php esc_attr_e( 'Store promotions', 'blocksy-fashion-multistore' ); ?>" <?php echo '' !== $style ? 'style="' . esc_attr( $style ) . '"' : ''; ?>>
		<div class="bfm-container bfm-announcement-bar__inner">
			<span class="bfm-announcement-bar__item">
				<?php if ( '' !== $url ) : ?>
					<a class="bfm-announcement-bar__link" href="<?php echo esc_url( $url ); ?>">
						<?php echo esc_html( (string) $promo['announcement_text'] ); ?>
					</a>
				<?php else : ?>
					<span class="bfm-announcement-bar__text">
						<?php echo esc_html( (string) $promo['announcement_text'] ); ?>
					</span>
				<?php endif; ?>
			</span>

			<?php if ( '' !== $secondary ) : ?>
				<span class="bfm-announcement-bar__divider" aria-hidden="true">&middot;</span>
				<span class="bfm-announcement-bar__item bfm-announcement-bar__item--secondary">
					<?php echo esc_html( $secondary ); ?>
				</span>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
add_action( 'blocksy:header:before', 'bfm_render_announcement_bar' );
