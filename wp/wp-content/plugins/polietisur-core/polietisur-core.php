<?php
/**
 * Plugin Name: Polietisur Core
 * Description: Domain CPTs, structured product metadata, centralized settings with Block Bindings, custom Gutenberg blocks, and environment-based SMTP delivery for Polietisur.
 * Version: 0.4.0
 * Requires at least: 6.6
 * Requires PHP: 8.2
 * Author: Polietisur
 * License: GPL-2.0-or-later
 * Text Domain: polietisur-core
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'POLIETISUR_CORE_VERSION', '0.4.0' );
define( 'POLIETISUR_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'POLIETISUR_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once POLIETISUR_CORE_DIR . 'includes/site-settings.php';
require_once POLIETISUR_CORE_DIR . 'includes/products-cpt.php';
require_once POLIETISUR_CORE_DIR . 'includes/quote-endpoint.php';
require_once POLIETISUR_CORE_DIR . 'includes/blocks.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once POLIETISUR_CORE_DIR . 'includes/cli-bootstrap.php';
	require_once POLIETISUR_CORE_DIR . 'includes/cli-products.php';
}

/**
 * Provide a valid default sender email from environment variables before PHPMailer validates it.
 *
 * WordPress defaults to wordpress@localhost on local dev URLs, which PHPMailer rejects
 * before the phpmailer_init hook fires.
 *
 * @param string $from Default From address.
 * @return string
 */
function polietisur_core_mail_from( string $from ): string {
	$env_from = getenv( 'POLIETISUR_SMTP_FROM' );
	return $env_from && is_email( $env_from ) ? $env_from : $from;
}
add_filter( 'wp_mail_from', 'polietisur_core_mail_from' );

/**
 * Provide a default sender display name from environment variables.
 *
 * @param string $from_name Default From name.
 * @return string
 */
function polietisur_core_mail_from_name( string $from_name ): string {
	$env_from_name = getenv( 'POLIETISUR_SMTP_FROM_NAME' );
	return $env_from_name ? $env_from_name : $from_name;
}
add_filter( 'wp_mail_from_name', 'polietisur_core_mail_from_name' );

/**
 * Configure PHPMailer via environment variables when POLIETISUR_SMTP_HOST is set.
 *
 * Allows local development to route wp_mail() through Mailpit without extra plugins
 * and lets staging/production swap SMTP credentials cleanly via environment.
 *
 * @param \PHPMailer\PHPMailer\PHPMailer $phpmailer PHPMailer instance passed by WordPress.
 */
function polietisur_core_configure_smtp( $phpmailer ): void {
	$host = getenv( 'POLIETISUR_SMTP_HOST' );
	if ( ! $host ) {
		return;
	}

	$port     = (int) ( getenv( 'POLIETISUR_SMTP_PORT' ) ?: 1025 );
	$secure   = getenv( 'POLIETISUR_SMTP_SECURE' );
	$username = getenv( 'POLIETISUR_SMTP_USER' );
	$password = getenv( 'POLIETISUR_SMTP_PASS' );

	$phpmailer->isSMTP();
	$phpmailer->Host = $host;
	$phpmailer->Port = $port;

	if ( $secure ) {
		$phpmailer->SMTPSecure  = $secure;
		$phpmailer->SMTPAutoTLS = true;
	} else {
		// Prevent opportunistic TLS failures against local plain-text relays such as Mailpit.
		$phpmailer->SMTPSecure  = '';
		$phpmailer->SMTPAutoTLS = false;
	}

	if ( $username && false !== $password ) {
		$phpmailer->SMTPAuth = true;
		$phpmailer->Username = $username;
		$phpmailer->Password = $password;
	} else {
		$phpmailer->SMTPAuth = false;
	}
}
add_action( 'phpmailer_init', 'polietisur_core_configure_smtp' );

// Step 3: Register polietisur_product CPT, polietisur_line taxonomy, structured meta, and WP-CLI seed.
// Step 4: Register custom Gutenberg blocks (product-catalog, super-rollito-showcase, quote-form).
