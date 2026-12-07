# AGENTS.md — Blocksy Fashion Multistore Engineering Rules

## Purpose

`blocksy-fashion-multistore` is a reusable WordPress Multisite fashion storefront child theme built on **Blocksy Free** (`2.1.64+`) and **WooCommerce**. Every store in the network shares one codebase and layout architecture while maintaining independent branding, promotional content, and WooCommerce catalogs.

## Non-Negotiable Boundaries

1. **Never edit parent or core files:** Do not modify `wp-content/themes/blocksy/`, WordPress core, or `wp-content/plugins/woocommerce/`.
2. **No Blocksy Pro dependencies:** All features must work with **Blocksy Free** only. Never require Blocksy Pro extensions or Freemius pro checks.
3. **Do not duplicate Blocksy Free:** Reuse Blocksy's header/footer builder, `ct-main-styles`, `ct-woocommerce-styles`, Customizer typography/layout infrastructure, and `:root` palette variables (`--theme-palette-color-1..8`).
4. **Multisite isolation:** Never use `get_site_option()` / `update_site_option()` for store-specific branding, promo content, or catalog settings. Always use per-site `get_option()` (`BFM_OPTION_KEY`) or `get_theme_mod()`, and prefix shared cache keys with `bfm_get_site_cache_key()`.
5. **Safe PHP loading:** All module includes go through `bfm_require_file()` inside `inc/bootstrap.php` with `ABSPATH` guards at the top of every PHP file.
6. **PHP compatibility:** Target PHP `7.4+` and verify clean execution on PHP `8.5` (explicit `?Type` nullable hints, strict types where appropriate, no deprecated dynamic properties).
7. **Asset loading discipline:** Enqueue child CSS after `ct-main-styles` via `bfm_filter_registered_style_deps()`. Register feature-specific stylesheets (`bfm-homepage`, `bfm-shop`, `bfm-product`) and enqueue them only on matching views.

## Naming & Code Conventions

- **Function prefix:** `bfm_` (internal cache helpers prefixed `_bfm_`).
- **Constants prefix:** `BFM_` (`BFM_VERSION`, `BFM_DIR`, `BFM_URI`, `BFM_TEXT_DOMAIN`, `BFM_OPTION_KEY`).
- **Hook prefix:** `bfm/` (e.g., `bfm/loaded`, `bfm/settings`, `bfm/branding/css_variables`).
- **CSS custom properties:** `--bfm-*` in `assets/css/variables.css`, bridged onto Blocksy `--theme-palette-color-*` in `inc/branding.php`.
- **CSS classes:** `.bfm-*` using BEM-style naming (`.bfm-brand-logo__img`, `.bfm-section--compact`).
- **JavaScript namespace:** `window.BFMStorefront` in `assets/js/storefront.js`.

## Verification Checklist

After any PHP edit, run syntax checks on all PHP files in the child theme before reporting completion:

```powershell
Get-ChildItem -Path "c:\laragon\www\wpm\wp-content\themes\blocksy-fashion-multistore" -Filter "*.php" -Recurse | ForEach-Object { php -l $_.FullName }
```
