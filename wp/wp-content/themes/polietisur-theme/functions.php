<?php
/**
 * Polietisur FSE Block Theme setup, assets, block styles, and pattern categories.
 *
 * @package polietisur-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'POLIETISUR_THEME_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Configure theme supports for Full Site Editing.
 */
function polietisur_theme_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'polietisur_theme_setup' );

/**
 * Enqueue Google Fonts and the shared stylesheet on both frontend and block editor canvas.
 */
function polietisur_theme_enqueue_block_assets(): void {
	wp_enqueue_style(
		'polietisur-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	$css_path = get_theme_file_path( 'assets/css/theme.css' );
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : POLIETISUR_THEME_VERSION;

	wp_enqueue_style(
		'polietisur-theme-styles',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'polietisur-fonts' ),
		$css_ver
	);
}
add_action( 'enqueue_block_assets', 'polietisur_theme_enqueue_block_assets' );

/**
 * Enqueue progressive scroll reveal and parallax script on the frontend only.
 */
function polietisur_theme_enqueue_scripts(): void {
	$js_path = get_theme_file_path( 'assets/js/motion.js' );
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : POLIETISUR_THEME_VERSION;

	wp_enqueue_script(
		'polietisur-motion',
		get_theme_file_uri( 'assets/js/motion.js' ),
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'polietisur_theme_enqueue_scripts' );

/**
 * Register Polietisur visual style variations for native Gutenberg blocks.
 */
function polietisur_theme_register_block_styles(): void {
	$button_styles = array(
		array(
			'name'       => 'pol-primary',
			'label'      => 'Primario Polietisur',
			'is_default' => true,
		),
		array(
			'name'  => 'pol-secondary',
			'label' => 'Secundario con borde',
		),
		array(
			'name'  => 'pol-dark',
			'label' => 'Oscuro',
		),
		array(
			'name'  => 'pol-rollito',
			'label' => 'Súper Rollito',
		),
		array(
			'name'  => 'pol-outline-light',
			'label' => 'Contorno claro',
		),
		array(
			'name'  => 'pol-whatsapp',
			'label' => 'WhatsApp',
		),
	);

	foreach ( $button_styles as $style ) {
		register_block_style( 'core/button', $style );
	}

	$group_styles = array(
		array(
			'name'  => 'pol-section',
			'label' => 'Sección Polietisur',
		),
		array(
			'name'  => 'pol-section-surface',
			'label' => 'Sección superficie clara',
		),
		array(
			'name'  => 'pol-section-surface-alt',
			'label' => 'Sección eco suave',
		),
		array(
			'name'  => 'pol-section-dark',
			'label' => 'Sección oscura',
		),
	);

	foreach ( $group_styles as $style ) {
		register_block_style( 'core/group', $style );
	}
}
add_action( 'init', 'polietisur_theme_register_block_styles' );

/**
 * Register dedicated block pattern categories for Polietisur.
 */
function polietisur_theme_register_pattern_categories(): void {
	register_block_pattern_category(
		'polietisur',
		array(
			'label'       => 'Polietisur',
			'description' => 'Secciones editoriales y bloques de marca de Polietisur.',
		)
	);

	register_block_pattern_category(
		'polietisur-chrome',
		array(
			'label'       => 'Polietisur · Encabezado y pie',
			'description' => 'Partes globales del sitio para encabezado y pie de página.',
		)
	);
}
add_action( 'init', 'polietisur_theme_register_pattern_categories' );
