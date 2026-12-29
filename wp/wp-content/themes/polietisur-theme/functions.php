<?php
/**
 * Polietisur FSE Block Theme setup.
 *
 * @package polietisur-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure baseline theme supports for Full Site Editing.
 *
 * Design tokens, editor/frontend stylesheets, and progressive JS are added in Step 2.
 */
function polietisur_theme_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
}
add_action( 'after_setup_theme', 'polietisur_theme_setup' );
