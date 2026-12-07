# Sui Suto — Blocksy Fashion Multistore Child Theme

A contemporary, affordable fashion eCommerce child theme for **Sui Suto** (*"Fashion for Every You."*), built on **Blocksy Free** (`2.1.64+`) and **WooCommerce** with full WordPress Multisite isolation.

## Key Features

- **Sui Suto Visual Identity:** Burgundy (`#7B3447`), ivory (`#F7F3EE`), warm sand (`#E8DDD2`), and espresso (`#342D2A`) design tokens (`--ss-*`, `--bfm-*`, and Blocksy `--theme-*`) paired with **Playfair Display** and **DM Sans**.
- **Blocksy Free Native Header & Boutique Footer:** Configurable announcement bar, sticky header (`logo`, `menu`, `search`, `account`, `cart`), mobile offcanvas navigation, and structured 4-column storefront footer.
- **Editorial Fashion Homepage:** Hero campaign (desktop + mobile imagery), horizontal left/right swipeable carousels for **Shop by Category**, **New Arrivals**, **Best Sellers**, and **Scalable Departments** (Men, Shoes, Handbags, Jewelry, Accessories—auto-hidden when empty), **Trending Collection**, **Fashion Editorial**, **Promotional Banner**, plugin-integrated **Newsletter** (WPForms / Blocksy Companion), and **Social Fashion Gallery**.
- **Redesigned WooCommerce Shop & Product UX:** Archive banner with breadcrumbs and category imagery, responsive attribute & price filter drawer, `3/4` aspect ratio cards with hover image swap and `-X%` sale badges, progressive variation swatches, configurable **Size Guide** modal, and **Care / Shipping / Returns** accordions.
- **Cart, Checkout & Account Compatibility:** Supports both Classic WooCommerce shortcodes and WooCommerce Cart/Checkout Blocks without overriding payment gateways, tax rules, or shipping calculations.
- **WordPress Admin Control:** Non-developer settings panel under **Appearance → Storefront Settings** plus one-click provisioning for fashion categories and global attributes.

## Requirements

- WordPress `6.7+` (single-site or Multisite)
- PHP `7.4+` (tested on PHP `8.5`)
- Parent Theme: **Blocksy** (Free, `2.1.64+`)
- Plugin: **WooCommerce** (`8.0+`, tested on `11.3.1`)

## Installation

1. Ensure the **Blocksy** parent theme is installed in `wp-content/themes/blocksy/`.
2. Place this repository inside `wp-content/themes/blocksy-fashion-multistore/`.
3. Activate **Blocksy Fashion Multistore** (or Network Enable in Multisite and activate per sub-site).
4. Open **Appearance → Storefront Settings** to configure branding, homepage content, footer contact details, size guide, and sync fashion categories/attributes.

## Documentation

- [AGENTS.md](AGENTS.md) — Engineering rules and conventions
- [CHANGELOG.md](CHANGELOG.md) — Version history (`v0.5.0`)
- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — Module loading and directory structure
- [docs/BRANDING-SYSTEM.md](docs/BRANDING-SYSTEM.md) — Design tokens, Blocksy palette bridge, and logo asset specs
- [docs/HOMEPAGE.md](docs/HOMEPAGE.md) — Homepage sections and carousel architecture
- [docs/WOOCOMMERCE.md](docs/WOOCOMMERCE.md) — Shop, single product, checkout, and catalog architecture
- [docs/MULTISITE.md](docs/MULTISITE.md) — Per-site isolation and cache safety
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — Updates, network activation, and pre-release checks
