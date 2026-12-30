<?php
/**
 * Custom Gutenberg block category and block registration for Polietisur Core.
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prepend the Polietisur block category in the Gutenberg inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
function polietisur_register_block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'polietisur',
			'title' => 'Polietisur',
			'icon'  => 'products',
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'polietisur_register_block_category' );

/**
 * Register all custom Polietisur dynamic Gutenberg blocks.
 */
function polietisur_register_custom_blocks(): void {
	$blocks = array(
		'hero-editorial',
		'super-rollito-spotlight',
		'card-grid',
		'media-benefits',
		'solar-cover',
		'sectors-grid',
		'about-sections',
		'cta-band',
		'product-catalog',
		'super-rollito-showcase',
		'quote-form',
	);

	foreach ( $blocks as $slug ) {
		$path = POLIETISUR_CORE_DIR . 'blocks/' . $slug;
		if ( file_exists( $path . '/block.json' ) ) {
			register_block_type( $path );
		}
	}
}
add_action( 'init', 'polietisur_register_custom_blocks' );
