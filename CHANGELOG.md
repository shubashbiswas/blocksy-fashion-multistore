# Changelog

All notable changes to **Blocksy Fashion Multistore** are documented in this file.

## [0.5.0] - 2026-12-07

### Added
- **Sui Suto Brand Design System (`assets/css/variables.css`, `assets/css/base.css`, `inc/branding.php`):** Canonical `--ss-*` palette (`#7B3447`, `#642839`, `#F7F3EE`, `#E8DDD2`, `#342D2A`, `#827871`, `#FFFFFF`, `#E5DCD4`), Playfair Display + DM Sans typography, uppercase `SUI SUTO` wordmark styling, sticky Blocksy Free header defaults (`inc/header-footer.php`), and structured boutique footer (`template-parts/footer/storefront-footer.php`).
- **Complete 12-Section Fashion Homepage (`template-parts/homepage/*`, `template-parts/components/product-card.php`):** Announcement bar, Hero Campaign (desktop + mobile image support), Shop by Category (Women-first dynamic query), New Arrivals, Trending Collection banner, Best Sellers, Fashion Editorial split, Promotional Banner, Scalable Additional Departments (auto-hidden when empty), Plugin-integrated Newsletter (WPForms/Blocksy Companion detection, zero fake forms), Social Fashion Gallery, and Boutique Footer.
- **Shop & Category Archives (`inc/woocommerce/archive.php`, `assets/css/shop.css`):** Editorial archive banner with breadcrumbs/title/description/category image, responsive category pills, native-query global attribute & price filter drawer, secondary hover swap, and simple/variable sale percentage badges.
- **Single Product UX (`inc/woocommerce/product-single.php`, `assets/css/product.css`, `assets/js/storefront.js`):** Progressive variation swatches synced to native WooCommerce `<select>` inputs, configurable Size Guide `<dialog>` modal, stock status badges, and Details & Care / Shipping / Returns accordions.
- **Cart, Checkout & Account (`inc/woocommerce/checkout-account.php`, `assets/css/woo-pages.css`):** Supports both Classic WooCommerce shortcodes and WooCommerce Cart/Checkout Blocks without breaking payment gateways, shipping zones, coupons, or taxes.
- **Scalable Catalog Architecture (`inc/woocommerce/catalog-architecture.php`, `admin/settings-fields.php`, `admin/settings-page.php`):** Idempotent admin provisioning tool for Women, Men, Shoes, Bags, Jewelry, and Accessories categories plus 9 global WooCommerce product attributes, alongside Bangladesh & International readiness diagnostics.

## [0.4.0] - 2026-12-07

### Added
- Admin Settings & Branding Dashboard (`admin/settings-page.php`, `admin/settings-fields.php`) under **Appearance → Storefront Settings** with Media Uploader, WP Color Picker, per-site isolation, and reset-to-defaults.
- Shared Fashion Homepage System (`front-page.php`, `templates/fashion-homepage.php`, `[bfm_fashion_homepage]`, `template-parts/homepage/*`, `template-parts/components/*`, `assets/css/homepage.css`).
- Top announcement bar (`bfm_render_announcement_bar()`) hooked to `blocksy:header:before`.
- WooCommerce integration (`inc/woocommerce/hooks.php`, `product-card.php`, `product-single.php`, `assets/css/shop.css`, `assets/css/product.css`).

## [0.1.0] - 2026-12-07

### Added
- Initial child theme manifest, safe PHP bootstrapper (`inc/bootstrap.php`), helpers, multisite utilities, settings schema, branding bridge, and asset pipeline.
