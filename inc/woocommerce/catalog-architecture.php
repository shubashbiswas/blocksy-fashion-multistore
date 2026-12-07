<?php
/**
 * Scalable WooCommerce Category & Global Attribute Architecture.
 *
 * Defines the Sui Suto department taxonomy blueprint (Women, Men, Shoes, Bags,
 * Jewelry, Accessories) and global product attributes (Size, Color, Fabric,
 * Material, Gender, Brand, Occasion, Season, Shoe Size) without hardcoding IDs
 * or mutating catalogs automatically on frontend requests.
 *
 * @package BlocksyFashionMultistore
 * @since   0.5.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the scalable department & category hierarchy blueprint.
 *
 * @since 0.5.0
 *
 * @return array<string, array<int, string>>
 */
function bfm_get_fashion_category_blueprint(): array {
	$blueprint = array(
		'Women'       => array(
			'Dresses',
			'Tops & Shirts',
			'Trousers & Pants',
			'Skirts',
			'Co-ord Sets',
			'Outerwear',
			'Activewear',
		),
		'Men'         => array(
			'Shirts',
			'T-Shirts',
			'Trousers',
			'Jeans',
			'Jackets',
			'Casualwear',
		),
		'Shoes'       => array(
			'Heels',
			'Flats',
			'Sneakers',
			'Boots',
			'Sandals',
		),
		'Bags'        => array(
			'Handbags',
			'Shoulder Bags',
			'Tote Bags',
			'Crossbody Bags',
			'Clutches',
		),
		'Jewelry'     => array(
			'Earrings',
			'Necklaces',
			'Bracelets',
			'Rings',
		),
		'Accessories' => array(
			'Belts',
			'Sunglasses',
			'Scarves',
			'Hair Accessories',
		),
	);

	/**
	 * Filters the fashion category hierarchy blueprint.
	 *
	 * @since 0.5.0
	 *
	 * @param array $blueprint Map of parent category name => child category names.
	 */
	return (array) apply_filters( 'bfm/catalog/category_blueprint', $blueprint );
}

/**
 * Return the global WooCommerce product attribute blueprint.
 *
 * @since 0.5.0
 *
 * @return array<string, array{label: string, terms: array<int, string>}>
 */
function bfm_get_fashion_attribute_blueprint(): array {
	$attributes = array(
		'size'      => array(
			'label' => __( 'Size', 'blocksy-fashion-multistore' ),
			'terms' => array( 'XS', 'S', 'M', 'L', 'XL', 'XXL' ),
		),
		'color'     => array(
			'label' => __( 'Color', 'blocksy-fashion-multistore' ),
			'terms' => array(),
		),
		'fabric'    => array(
			'label' => __( 'Fabric', 'blocksy-fashion-multistore' ),
			'terms' => array(),
		),
		'material'  => array(
			'label' => __( 'Material', 'blocksy-fashion-multistore' ),
			'terms' => array(),
		),
		'gender'    => array(
			'label' => __( 'Gender', 'blocksy-fashion-multistore' ),
			'terms' => array( 'Women', 'Men', 'Unisex' ),
		),
		'brand'     => array(
			'label' => __( 'Brand', 'blocksy-fashion-multistore' ),
			'terms' => array( 'Sui Suto' ),
		),
		'occasion'  => array(
			'label' => __( 'Occasion', 'blocksy-fashion-multistore' ),
			'terms' => array( 'Everyday', 'Workwear', 'Evening', 'Festive' ),
		),
		'season'    => array(
			'label' => __( 'Season', 'blocksy-fashion-multistore' ),
			'terms' => array( 'All Season', 'Summer', 'Winter', 'Festive' ),
		),
		'shoe_size' => array(
			'label' => __( 'Shoe Size', 'blocksy-fashion-multistore' ),
			'terms' => array(),
		),
	);

	/**
	 * Filters the global WooCommerce attribute blueprint.
	 *
	 * @since 0.5.0
	 *
	 * @param array $attributes Map of attribute slug => label and initial terms.
	 */
	return (array) apply_filters( 'bfm/catalog/attribute_blueprint', $attributes );
}

/**
 * Idempotently create missing fashion categories and global attributes
 * for the current Multisite store when triggered by an administrator.
 *
 * @since 0.5.0
 *
 * @return array{categories_created: int, attributes_created: int, terms_created: int}
 */
function bfm_provision_fashion_catalog_structure(): array {
	$summary = array(
		'categories_created' => 0,
		'attributes_created' => 0,
		'terms_created'      => 0,
	);

	if ( ! bfm_is_woocommerce_active() || ! taxonomy_exists( 'product_cat' ) ) {
		return $summary;
	}

	foreach ( bfm_get_fashion_category_blueprint() as $parent_name => $children ) {
		$parent_slug = sanitize_title( $parent_name );
		$parent_term = get_term_by( 'slug', $parent_slug, 'product_cat' );

		if ( ! $parent_term instanceof WP_Term ) {
			$inserted = wp_insert_term(
				$parent_name,
				'product_cat',
				array( 'slug' => $parent_slug )
			);

			if ( is_wp_error( $inserted ) || empty( $inserted['term_id'] ) ) {
				continue;
			}
			$parent_id = (int) $inserted['term_id'];
			++$summary['categories_created'];
		} else {
			$parent_id = (int) $parent_term->term_id;
		}

		foreach ( $children as $child_name ) {
			$child_slug = sanitize_title( $parent_slug . '-' . $child_name );
			$alt_slug   = sanitize_title( $child_name );

			$existing = get_term_by( 'slug', $child_slug, 'product_cat' );
			if ( ! $existing instanceof WP_Term ) {
				$existing = get_term_by( 'slug', $alt_slug, 'product_cat' );
			}

			if ( $existing instanceof WP_Term ) {
				continue;
			}

			$child_insert = wp_insert_term(
				$child_name,
				'product_cat',
				array(
					'parent' => $parent_id,
					'slug'   => $alt_slug,
				)
			);

			if ( ! is_wp_error( $child_insert ) ) {
				++$summary['categories_created'];
			}
		}
	}

	if ( function_exists( 'wc_create_attribute' ) && function_exists( 'wc_attribute_taxonomy_id_by_name' ) ) {
		foreach ( bfm_get_fashion_attribute_blueprint() as $slug => $meta ) {
			$attr_id = wc_attribute_taxonomy_id_by_name( $slug );

			if ( ! $attr_id ) {
				$created = wc_create_attribute(
					array(
						'name'         => $meta['label'],
						'slug'         => $slug,
						'type'         => 'select',
						'order_by'     => 'menu_order',
						'has_archives' => false,
					)
				);

				if ( is_wp_error( $created ) ) {
					continue;
				}
				++$summary['attributes_created'];
			}

			$taxonomy = wc_attribute_taxonomy_name( $slug );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				register_taxonomy(
					$taxonomy,
					array( 'product' ),
					array( 'hierarchical' => false )
				);
			}

			foreach ( $meta['terms'] as $term_name ) {
				if ( ! term_exists( $term_name, $taxonomy ) ) {
					$term_res = wp_insert_term( $term_name, $taxonomy );
					if ( ! is_wp_error( $term_res ) ) {
						++$summary['terms_created'];
					}
				}
			}
		}

		if ( function_exists( 'delete_transient' ) ) {
			delete_transient( 'wc_attribute_taxonomies' );
		}
	}

	return $summary;
}
