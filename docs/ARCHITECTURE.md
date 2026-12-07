# Architecture Overview

## Design Philosophy

`blocksy-fashion-multistore` separates **shared storefront structure** (PHP modules, CSS tokens, JS runtime, template parts) from **per-site identity and merchandising** (logos, color overrides, promo banners, WooCommerce catalogs).

```text
functions.php
  └── inc/bootstrap.php
        ├── inc/helpers.php        (environment checks, sanitization, asset version, template parts)
        ├── inc/multisite.php      (blog ID, site slug, cache keys, bfm_with_site)
        ├── inc/settings.php       (per-site bfm_store_settings option schema & cache)
        ├── inc/branding.php       (CSS custom properties, Blocksy palette bridge, logos)
        ├── inc/assets.php         (style/script registration, dependencies, editor vars)
        ├── inc/customizer.php     (reserved Customizer extension hook point)
        ├── inc/woocommerce/*      (loaded only when WooCommerce is active)
        └── admin/*                (loaded only when is_admin() is true)
```

## Module Responsibilities

### 1. Entry Point & Bootstrap (`functions.php`, `inc/bootstrap.php`)
- `functions.php` defines `BFM_VERSION`, `BFM_DIR`, `BFM_URI`, `BFM_TEXT_DOMAIN`, and `BFM_OPTION_KEY`, then loads `inc/bootstrap.php`.
- `bfm_require_file( string $relative_path )` normalizes paths, rejects directory traversal (`..`), verifies `is_file()` + `is_readable()`, and uses `require_once`.
- `bfm_is_parent_theme_valid()` checks `'blocksy' === get_template()`. If false, an admin notice is registered and child modules do not execute.
- `bfm_bootstrap()` loads core modules unconditionally, WooCommerce modules only when `bfm_is_woocommerce_active()` returns `true`, and admin modules only when `is_admin()` returns `true`. Fires `do_action( 'bfm/loaded' )`.

### 2. Helpers (`inc/helpers.php`)
- `bfm_is_blocksy_active()` / `bfm_is_woocommerce_active()` — safe integration guards.
- `bfm_get_file_path()` / `bfm_get_file_uri()` — canonical child-theme path/URI resolution.
- `bfm_asset_version()` — `filemtime()` cache buster with `BFM_VERSION` fallback.
- `bfm_get_template_part()` — safe `locate_template()` + `get_template_part()` wrapper with `bfm/template_part_args` filter.
- `bfm_get_blocksy_mod()` — reads Blocksy theme mods safely.
- `bfm_sanitize_color()` / `bfm_sanitize_css_length()` / `bfm_array_merge_recursive_distinct()` — input validation and nested schema merging.

### 3. Multisite Context (`inc/multisite.php`)
- `bfm_is_multisite()`, `bfm_get_site_id()`, `bfm_get_site_slug()`, `bfm_get_site_cache_key()`, `bfm_with_site()`, `bfm_get_network_sites()`.

### 4. Store Settings (`inc/settings.php`)
- Stores one structured array per site in `bfm_store_settings` via `get_option()` / `update_option()`.
- Provides `bfm_get_default_settings()`, `bfm_get_settings()`, `bfm_get_setting( 'group.key' )`, `bfm_sanitize_settings()`, `bfm_update_settings()`, and `bfm_reset_settings()`.
- Request-level static cache in `_bfm_settings_cache()` is keyed by `bfm_get_site_id()` so `switch_to_blog()` calls never return stale data from another store.

### 5. Branding (`inc/branding.php`)
- Resolves per-site identity (`bfm_get_branding_config()`) and emits `:root` CSS variables at `wp_head` priority `20` (after Blocksy's `#ct-main-styles-inline-css` at priority `10`).
- Adds `bfm-store`, `bfm-site-{id}`, and `bfm-site-{slug}` to `body_class`.
- Provides `bfm_get_logo_html()` with fallback from store media logo to WordPress core custom logo to site title text.

### 6. Assets (`inc/assets.php`)
- Registers and enqueues `bfm-variables`, `bfm-base`, and `bfm-responsive` after `ct-main-styles`.
- Registers `bfm-homepage`, `bfm-shop`, and `bfm-product` (dependent on `ct-woocommerce-styles` when registered) for conditional loading in later tasks.
- Enqueues `bfm-storefront` (`assets/js/storefront.js`) with `strategy => 'defer'` and localized `window.bfmStorefrontConfig`.

### 7. Reserved Foundation Stubs
- `inc/customizer.php` — fires `bfm/customizer/register`.
- `inc/woocommerce/hooks.php`, `product-card.php`, `product-single.php` — reserved for WooCommerce storefront hooks.
- `admin/settings-fields.php`, `settings-page.php` — reserved for the store settings dashboard.
