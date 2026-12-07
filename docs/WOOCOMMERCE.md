# WooCommerce Integration

> **Status:** Implemented in v0.5.0 (`inc/woocommerce/`).

## Modules

- **`inc/woocommerce/hooks.php`:** Conditionally enqueues `bfm-shop` on catalog archives, `bfm-product` on single products, and `bfm-woo-pages` on Cart, Checkout (both Classic shortcodes and WooCommerce Blocks), and My Account.
- **`inc/woocommerce/archive.php`:** Renders the editorial archive banner (breadcrumbs, heading, description, category thumbnail) and the responsive filter bar (`product_cat` pills, dynamic global attribute chips, and price range form using native `WC_Query` params).
- **`inc/woocommerce/product-card.php`:** Enables Blocksy's secondary gallery hover image swap, consistent `3/4` fashion aspect ratio, `New` arrival badge, and `-X%` sale badges for simple and variable products.
- **`inc/woocommerce/product-single.php`:** Adds per-store delivery highlight, configurable Size Guide modal (`<dialog>`), progressive variation swatches (`assets/js/storefront.js`), and Care / Shipping / Returns accordions.
- **`inc/woocommerce/checkout-account.php`:** Preserves all native payment gateways, taxes, coupons, shipping calculations, and Cart/Checkout Blocks while ensuring billing phone/email readiness for Bangladesh and international orders.
- **`inc/woocommerce/catalog-architecture.php`:** Defines the scalable department & attribute blueprints and provides the idempotent admin provisioning button under **Appearance → Storefront Settings → Catalog & Regional Setup**.
