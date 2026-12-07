# WordPress Multisite Architecture

## Isolation Model

All sub-sites in the WordPress Multisite network run the single `blocksy-fashion-multistore` child theme directory (`wp-content/themes/blocksy-fashion-multistore/`). Isolation is enforced at the data and runtime layers:

| Concern | Storage Mechanism | Scope |
| :--- | :--- | :--- |
| Store branding & colors | `get_option( 'bfm_store_settings' )` + `get_theme_mod()` | Per-site (`wp_{blog_id}_options`) |
| Promotional content | `get_option( 'bfm_store_settings' )` / site pages | Per-site |
| WooCommerce products & categories | Native WooCommerce tables/posts | Per-site |
| Transients / object cache keys | `bfm_get_site_cache_key( $key )` (`bfm_s{id}_{key}`) | Per-site |
| Shared layout, PHP, CSS, JS | Child theme filesystem | Network-wide |

## Rules for Developers

1. **Never write site-specific CSS files to `assets/css/`.** All per-site CSS variables are rendered dynamically in memory via `inc/branding.php`.
2. **Always use `bfm_with_site( $site_id, $callable )`** when temporarily reading data from another blog; it wraps `switch_to_blog()` in `try / finally restore_current_blog()`.
3. **Request cache safety:** `_bfm_settings_cache()` indexes cached settings by `bfm_get_site_id()`, preventing cross-site leakage during `switch_to_blog()`.
4. **Body class targeting:** Every frontend page receives `bfm-store`, `bfm-site-{id}`, and `bfm-site-{slug}` on `<body>` via `bfm_add_branding_body_classes()`.
