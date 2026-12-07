# Homepage System

> **Status:** Implemented in v0.5.0.

## Section Architecture

1. **Announcement Bar** (`inc/branding.php` via `blocksy:header:before`) — Configurable promo strip above the sticky header.
2. **Hero Campaign** (`template-parts/homepage/hero.php`) — Editorial split hero (`"Your Style. Your Story."`) with desktop + optional mobile image and bundled fallback (`assets/images/hero-editorial.webp`).
3. **Shop by Category** (`template-parts/homepage/categories.php`) — Dynamic WooCommerce `product_cat` grid prioritizing `women` subcategories when present, or top active categories.
4. **New Arrivals** (`template-parts/homepage/new-arrivals.php`) — Dynamic latest WooCommerce products rendered via `template-parts/components/product-card.php`.
5. **Trending Collection** (`template-parts/homepage/trending-collection.php`) — Editorial collection split banner (`"Find Your New Favorite Look."`).
6. **Best Sellers** (`template-parts/homepage/best-sellers.php`) — Dynamic best-selling WooCommerce products (`total_sales` with featured fallback).
7. **Fashion Editorial** (`template-parts/homepage/editorial.php`) — Split story & collection CTA (`"Made for Your Everyday Moments."`).
8. **Promotional Banner** (`template-parts/homepage/promotional-banner.php`) — Configurable seasonal campaign banner.
9. **Additional Departments** (`template-parts/homepage/departments.php`) — Reusable product showcases for `men`, `shoes`, `bags`/`handbags`, `jewelry`, and `accessories` that remain hidden automatically when disabled or empty.
10. **Newsletter** (`template-parts/homepage/newsletter.php`) — Integrates with a configured shortcode, auto-detected WPForms newsletter form, or Blocksy Companion newsletter shortcode (never renders a fake form).
11. **Social Fashion Gallery** (`template-parts/homepage/social-gallery.php`) — Uses an Instagram feed shortcode when available or configurable gallery images.
12. **Storefront Footer** (`template-parts/footer/storefront-footer.php`) — Brand identity, shopping & customer service links, contact info, social links, and payment/shipping notes.
