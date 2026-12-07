# Branding System & Logo Asset Guide

## Sui Suto Design Tokens (`--ss-*`, `--bfm-*`, `--theme-*`)

Blocksy Free emits its global palette on `:root` inside `<style id="ct-main-styles-inline-css">` at `wp_head` priority `10`. `assets/css/variables.css` defines the canonical Sui Suto palette and bridges both `--bfm-*` and Blocksy `--theme-*` variables onto it:

- `--ss-primary`: `#7B3447` (Burgundy accents & primary CTAs)
- `--ss-primary-dark`: `#642839` (Button hover / active)
- `--ss-background`: `#F7F3EE` (Warm ivory page ground)
- `--ss-secondary-background`: `#E8DDD2` (Warm sand section surface)
- `--ss-text`: `#342D2A` (Espresso typography)
- `--ss-muted`: `#827871` (Muted metadata & labels)
- `--ss-white`: `#FFFFFF` (Card & header surfaces)
- `--ss-border`: `#E5DCD4` (Subtle dividers & borders)

Typography stacks use **Playfair Display** for headings/editorial titles and **DM Sans** for body text, navigation, and uppercase buttons (`inc/assets.php`).

## Per-Site Multisite Overrides

When a store saves values in `bfm_store_settings['branding']` via **Appearance → Storefront Settings**:

1. `bfm_get_branding_css_variables()` validates each color and length.
2. `bfm_render_branding_css_vars()` emits `<style id="bfm-branding-vars">` at `wp_head` priority `20`, updating `--ss-*`, `--bfm-*`, and `--theme-palette-color-*` for that specific Multisite blog only.
3. `bfm_enqueue_editor_assets()` injects the same tokens into the block editor.

## Logo Resolution & Required Logo Assets

No raster/SVG logo files were invented or hardcoded into the repository. By default, the storefront renders a clean uppercase **SUI SUTO** wordmark (`Playfair Display`, `letter-spacing: 0.24em`).

When you are ready to upload custom logo graphics in **Appearance → Storefront Settings → Branding & Colors**:

| Asset Slot | Recommended Format | Recommended Dimensions | Notes |
| --- | --- | --- | --- |
| **Primary Header Logo** (`branding.logo_id`) | Transparent SVG or PNG (2x) | `320 × 80 px` (aspect ~4:1) | Dark espresso `#342D2A` wordmark/monogram for `#FFFFFF` header |
| **Light / Dark-Background Logo** (`branding.logo_dark_id`) | Transparent SVG or PNG (2x) | `320 × 80 px` | Optional ivory `#F7F3EE` variant for dark banners |
| **Site Icon / Favicon** (`Customizer → Site Identity`) | PNG | `512 × 512 px` | Square `SS` monogram on `#7B3447` or `#F7F3EE` |
