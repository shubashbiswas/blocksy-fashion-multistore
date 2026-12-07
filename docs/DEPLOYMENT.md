# Deployment & Update Workflow

## Safe Parent & Child Update Strategy

1. **Blocksy Parent Updates:** Update Blocksy Free normally through WordPress Admin / Network Admin (`wp-admin/network/themes.php`). Because the child theme never modifies `wp-content/themes/blocksy/`, parent updates preserve all storefront customizations.
2. **Child Theme Updates:** Deploy updates only to `wp-content/themes/blocksy-fashion-multistore/`.
3. **Cache Busting:** `bfm_asset_version()` computes `filemtime()` for every registered CSS and JS file, automatically invalidating browser and CDN caches whenever assets change.

## Network Activation Checklist

1. Ensure **Blocksy** (parent theme) is installed in `wp-content/themes/blocksy/`.
2. In **Network Admin → Themes**, **Network Enable** both `Blocksy` and `Blocksy Fashion Multistore` (or enable per site).
3. Activate **Blocksy Fashion Multistore** on each store sub-site.
4. Confirm **WooCommerce** is activated on each e-commerce sub-site (the child theme will not fatal if WooCommerce is inactive on a non-shop site).

## Pre-Release Verification

```powershell
# PHP syntax check across all child theme files (run from theme root)
Get-ChildItem -Path "." -Filter "*.php" -Recurse | ForEach-Object { php -l $_.FullName }
```
