<?php
/**
 * Storefront Settings admin page controller.
 *
 * Registers Appearance -> Storefront Settings per Multisite blog so each store
 * manages its own branding, promotional content, homepage copy, footer contact
 * info, size guide, and catalog architecture independently.
 *
 * @package BlocksyFashionMultistore
 * @since   0.2.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Storefront Settings page under Appearance.
 *
 * @since 0.2.0
 *
 * @return void
 */
function bfm_register_settings_page(): void {
	add_theme_page(
		__( 'Storefront Settings', 'blocksy-fashion-multistore' ),
		__( 'Storefront Settings', 'blocksy-fashion-multistore' ),
		'manage_options',
		'bfm-storefront-settings',
		'bfm_render_settings_page'
	);
}
add_action( 'admin_menu', 'bfm_register_settings_page' );

/**
 * Enqueue WP Media Uploader, Color Picker, and page scripts on our screen only.
 *
 * @since 0.2.0
 *
 * @param string $hook_suffix Current admin screen hook suffix.
 * @return void
 */
function bfm_enqueue_admin_settings_assets( string $hook_suffix ): void {
	if ( 'appearance_page_bfm-storefront-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );

	$inline_css = '
		.bfm-admin-wrap .bfm-site-badge { display:inline-block; margin-left:8px; padding:3px 10px; border-radius:3px; background:#7B3447; color:#fff; font-size:12px; vertical-align:middle; }
		.bfm-admin-wrap .bfm-tab-panel { display:none; background:#fff; border:1px solid #c3c4c7; border-top:none; padding:20px 24px; }
		.bfm-admin-wrap .bfm-tab-panel.is-active { display:block; }
		.bfm-media-preview img { max-width:180px; max-height:90px; height:auto; display:block; margin-bottom:8px; border:1px solid #dcdcde; padding:4px; background:#f6f7f7; }
		.bfm-status-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin:16px 0 24px; }
		.bfm-status-card { padding:14px 16px; border:1px solid #dcdcde; background:#f9f8f6; }
		.bfm-status-card strong { display:block; margin-bottom:4px; color:#342D2A; }
	';
	wp_add_inline_style( 'wp-color-picker', $inline_css );

	$inline_js = '
	(function($){
		$(function(){
			$(".bfm-color-field").wpColorPicker();

			var $tabs = $(".bfm-admin-tabs .nav-tab");
			var $panels = $(".bfm-tab-panel");

			$tabs.on("click", function(e){
				e.preventDefault();
				var target = $(this).data("tab");
				$tabs.removeClass("nav-tab-active");
				$(this).addClass("nav-tab-active");
				$panels.removeClass("is-active");
				$("#bfm-panel-" + target).addClass("is-active");
				$("#bfm_active_tab").val(target);
			});

			$(document).on("click", ".bfm-media-select", function(e){
				e.preventDefault();
				var $wrap = $(this).closest(".bfm-media-control");
				var frame = wp.media({
					title: "' . esc_js( __( 'Select Storefront Image', 'blocksy-fashion-multistore' ) ) . '",
					button: { text: "' . esc_js( __( 'Use this image', 'blocksy-fashion-multistore' ) ) . '" },
					multiple: false
				});
				frame.on("select", function(){
					var attachment = frame.state().get("selection").first().toJSON();
					$wrap.find(".bfm-media-id").val(attachment.id);
					var thumb = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
					$wrap.find(".bfm-media-preview").html($("<img>", { src: thumb, alt: "" }));
					$wrap.find(".bfm-media-remove").show();
				});
				frame.open();
			});

			$(document).on("click", ".bfm-media-remove", function(e){
				e.preventDefault();
				var $wrap = $(this).closest(".bfm-media-control");
				$wrap.find(".bfm-media-id").val("0");
				$wrap.find(".bfm-media-preview").empty();
				$(this).hide();
			});
		});
	})(jQuery);
	';
	wp_add_inline_script( 'wp-color-picker', $inline_js );
}
add_action( 'admin_enqueue_scripts', 'bfm_enqueue_admin_settings_assets' );

/**
 * Process POST form submissions for saving, resetting, or provisioning catalog taxonomy.
 *
 * @since 0.2.0
 *
 * @return void
 */
function bfm_handle_settings_form_submission(): void {
	if ( empty( $_POST['bfm_action'] ) || ! is_admin() ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage storefront settings.', 'blocksy-fashion-multistore' ) );
	}

	check_admin_referer( 'bfm_store_settings_action', 'bfm_store_settings_nonce' );

	$action     = sanitize_key( (string) wp_unslash( $_POST['bfm_action'] ) );
	$active_tab = isset( $_POST['bfm_active_tab'] ) ? sanitize_key( (string) wp_unslash( $_POST['bfm_active_tab'] ) ) : 'branding';

	$redirect_args = array(
		'page' => 'bfm-storefront-settings',
		'tab'  => $active_tab,
	);

	if ( 'reset' === $action ) {
		bfm_reset_settings();
		$redirect_args['bfm_status'] = 'reset';
	} elseif ( 'provision_catalog' === $action ) {
		if ( function_exists( 'bfm_provision_fashion_catalog_structure' ) ) {
			$summary                             = bfm_provision_fashion_catalog_structure();
			$redirect_args['bfm_status']         = 'catalog_synced';
			$redirect_args['bfm_cats_created']   = (int) $summary['categories_created'];
			$redirect_args['bfm_attrs_created']  = (int) $summary['attributes_created'];
			$redirect_args['bfm_terms_created']  = (int) $summary['terms_created'];
		}
	} else {
		$raw_payload = isset( $_POST[ BFM_OPTION_KEY ] ) && is_array( $_POST[ BFM_OPTION_KEY ] )
			? wp_unslash( $_POST[ BFM_OPTION_KEY ] ) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized inside bfm_update_settings().
			: array();

		bfm_update_settings( $raw_payload );
		$redirect_args['bfm_status'] = 'saved';
	}

	wp_safe_redirect( add_query_arg( $redirect_args, admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_init', 'bfm_handle_settings_form_submission' );

/**
 * Render the Storefront Settings dashboard page.
 *
 * @since 0.2.0
 *
 * @return void
 */
function bfm_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs       = bfm_get_admin_tabs();
	$fields     = bfm_get_admin_fields();
	$settings   = bfm_get_settings( true );
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( (string) wp_unslash( $_GET['tab'] ) ) : 'branding';

	if ( ! array_key_exists( $active_tab, $tabs ) ) {
		$active_tab = 'branding';
	}

	$status = isset( $_GET['bfm_status'] ) ? sanitize_key( (string) wp_unslash( $_GET['bfm_status'] ) ) : '';
	?>
	<div class="wrap bfm-admin-wrap">
		<h1>
			<?php esc_html_e( 'Sui Suto — Storefront Settings', 'blocksy-fashion-multistore' ); ?>
			<span class="bfm-site-badge">
				<?php
				printf(
					/* translators: 1: site ID, 2: site name */
					esc_html__( 'Site #%1$d — %2$s', 'blocksy-fashion-multistore' ),
					(int) bfm_get_site_id(),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</span>
		</h1>

		<?php if ( 'saved' === $status ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Storefront settings saved for this site.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php elseif ( 'reset' === $status ) : ?>
			<div class="notice notice-info is-dismissible">
				<p><?php esc_html_e( 'Storefront settings reset to defaults for this site.', 'blocksy-fashion-multistore' ); ?></p>
			</div>
		<?php elseif ( 'catalog_synced' === $status ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: 1: categories created, 2: attributes created, 3: attribute terms created */
						esc_html__( 'Fashion catalog structure synced: %1$d categories, %2$d global attributes, and %3$d attribute terms added.', 'blocksy-fashion-multistore' ),
						absint( $_GET['bfm_cats_created'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						absint( $_GET['bfm_attrs_created'] ?? 0 ), // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						absint( $_GET['bfm_terms_created'] ?? 0 ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper bfm-admin-tabs" aria-label="<?php esc_attr_e( 'Storefront sections', 'blocksy-fashion-multistore' ); ?>">
			<?php foreach ( $tabs as $tab_id => $tab_label ) : ?>
				<a
					href="<?php echo esc_url( add_query_arg( array( 'page' => 'bfm-storefront-settings', 'tab' => $tab_id ), admin_url( 'themes.php' ) ) ); ?>"
					class="nav-tab <?php echo $active_tab === $tab_id ? 'nav-tab-active' : ''; ?>"
					data-tab="<?php echo esc_attr( $tab_id ); ?>"
				>
					<?php echo esc_html( $tab_label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="">
			<?php wp_nonce_field( 'bfm_store_settings_action', 'bfm_store_settings_nonce' ); ?>
			<input type="hidden" id="bfm_active_tab" name="bfm_active_tab" value="<?php echo esc_attr( $active_tab ); ?>" />

			<?php foreach ( $tabs as $tab_id => $tab_label ) : ?>
				<div id="bfm-panel-<?php echo esc_attr( $tab_id ); ?>" class="bfm-tab-panel <?php echo $active_tab === $tab_id ? 'is-active' : ''; ?>">
					<?php if ( 'catalog' === $tab_id ) : ?>
						<?php bfm_render_catalog_setup_panel(); ?>
					<?php else : ?>
						<?php
						$sections = $fields[ $tab_id ] ?? array();
						foreach ( $sections as $section ) :
							?>
							<h2><?php echo esc_html( $section['section'] ); ?></h2>
							<?php if ( ! empty( $section['description'] ) ) : ?>
								<p class="description"><?php echo esc_html( $section['description'] ); ?></p>
							<?php endif; ?>
							<table class="form-table" role="presentation">
								<tbody>
									<?php
									foreach ( $section['fields'] as $field ) {
										bfm_render_admin_field( $field, $settings );
									}
									?>
								</tbody>
							</table>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<p class="submit">
				<button type="submit" name="bfm_action" value="save" class="button button-primary">
					<?php esc_html_e( 'Save Storefront Settings', 'blocksy-fashion-multistore' ); ?>
				</button>
				<button
					type="submit"
					name="bfm_action"
					value="reset"
					class="button button-secondary"
					onclick="return confirm('<?php echo esc_js( __( 'Reset all storefront settings for this site to defaults?', 'blocksy-fashion-multistore' ) ); ?>');"
				>
					<?php esc_html_e( 'Reset This Store to Defaults', 'blocksy-fashion-multistore' ); ?>
				</button>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Render the Catalog & Regional Setup status panel inside Storefront Settings.
 *
 * @since 0.5.0
 *
 * @return void
 */
function bfm_render_catalog_setup_panel(): void {
	$is_woo    = bfm_is_woocommerce_active();
	$currency  = $is_woo && function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() . ' (' . get_woocommerce_currency_symbol() . ')' : __( 'WooCommerce Inactive', 'blocksy-fashion-multistore' );
	$zones     = $is_woo && class_exists( 'WC_Shipping_Zones' ) ? count( WC_Shipping_Zones::get_zones() ) : 0;
	$gateways  = $is_woo && function_exists( 'WC' ) && WC()->payment_gateways() ? count( WC()->payment_gateways()->get_available_payment_gateways() ) : 0;
	$blueprint = function_exists( 'bfm_get_fashion_category_blueprint' ) ? bfm_get_fashion_category_blueprint() : array();
	$attrs     = function_exists( 'bfm_get_fashion_attribute_blueprint' ) ? bfm_get_fashion_attribute_blueprint() : array();
	?>
	<h2><?php esc_html_e( 'Bangladesh & International Commerce Readiness', 'blocksy-fashion-multistore' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Currency, shipping zones, and payment gateways are controlled natively by WooCommerce so pricing, taxes, and checkout calculations stay accurate.', 'blocksy-fashion-multistore' ); ?>
	</p>

	<div class="bfm-status-grid">
		<div class="bfm-status-card">
			<strong><?php esc_html_e( 'Store Currency', 'blocksy-fashion-multistore' ); ?></strong>
			<span><?php echo esc_html( $currency ); ?></span>
		</div>
		<div class="bfm-status-card">
			<strong><?php esc_html_e( 'Shipping Zones', 'blocksy-fashion-multistore' ); ?></strong>
			<span>
				<?php
				printf(
					/* translators: %d: number of configured shipping zones */
					esc_html__( '%d configured zone(s)', 'blocksy-fashion-multistore' ),
					(int) $zones
				);
				?>
			</span>
		</div>
		<div class="bfm-status-card">
			<strong><?php esc_html_e( 'Active Payment Gateways', 'blocksy-fashion-multistore' ); ?></strong>
			<span>
				<?php
				printf(
					/* translators: %d: number of enabled payment gateways */
					esc_html__( '%d enabled gateway(s)', 'blocksy-fashion-multistore' ),
					(int) $gateways
				);
				?>
			</span>
		</div>
	</div>

	<h2><?php esc_html_e( 'Scalable Fashion Categories & Global Attributes', 'blocksy-fashion-multistore' ); ?></h2>
	<p class="description">
		<?php esc_html_e( 'Click below to safely create any missing WooCommerce parent/child categories (Women, Men, Shoes, Bags, Jewelry, Accessories) and global product attributes (Size XS–XXL, Color, Fabric, Material, Gender, Brand, Occasion, Season, Shoe Size) on this store. Existing terms are never overwritten.', 'blocksy-fashion-multistore' ); ?>
	</p>

	<?php if ( ! empty( $blueprint ) ) : ?>
		<p>
			<strong><?php esc_html_e( 'Departments:', 'blocksy-fashion-multistore' ); ?></strong>
			<?php echo esc_html( implode( ', ', array_keys( $blueprint ) ) ); ?>
			<br />
			<strong><?php esc_html_e( 'Global Attributes:', 'blocksy-fashion-multistore' ); ?></strong>
			<?php echo esc_html( implode( ', ', wp_list_pluck( $attrs, 'label' ) ) ); ?>
		</p>
	<?php endif; ?>

	<?php if ( $is_woo ) : ?>
		<p>
			<button type="submit" name="bfm_action" value="provision_catalog" class="button button-secondary">
				<?php esc_html_e( 'Create Missing Fashion Categories & Attributes', 'blocksy-fashion-multistore' ); ?>
			</button>
		</p>
	<?php endif; ?>
	<?php
}
