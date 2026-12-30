<?php
/**
 * REST endpoint for Polietisur quote request submissions (`POST /wp-json/polietisur/v1/quote`).
 *
 * Includes honeypot spam check, IP-based transient rate limiting, strict validation,
 * header-injection protection, and wp_mail() delivery using centralized sales_email.
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the public quote submission REST route.
 */
function polietisur_register_quote_rest_route(): void {
	register_rest_route(
		'polietisur/v1',
		'/quote',
		array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => 'polietisur_handle_quote_submission',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'polietisur_register_quote_rest_route' );

/**
 * Strip CR/LF characters to prevent email header injection.
 *
 * @param string $value Raw header value.
 * @return string
 */
function polietisur_clean_mail_header_value( string $value ): string {
	return trim( (string) preg_replace( '/[\r\n]+/', ' ', $value ) );
}

/**
 * Sanitize a mail header display name against CR/LF and RFC 5322 delimiters.
 *
 * @param string $value Raw display name.
 * @return string
 */
function polietisur_clean_mail_display_name( string $value ): string {
	$cleaned = (string) preg_replace( '/[\r\n,<>";:\\\\@]+/', ' ', $value );
	return trim( (string) preg_replace( '/\s+/', ' ', $cleaned ) );
}

/**
 * Safely extract a bounded scalar string parameter from a REST request body.
 *
 * @param array<string, mixed> $params     Request parameters.
 * @param string               $key        Parameter name.
 * @param int                  $max_length Maximum character length.
 * @return string
 */
function polietisur_get_string_param( array $params, string $key, int $max_length ): string {
	if ( ! isset( $params[ $key ] ) || ! is_scalar( $params[ $key ] ) ) {
		return '';
	}
	$value = (string) $params[ $key ];
	if ( function_exists( 'mb_substr' ) ) {
		return mb_substr( $value, 0, $max_length, 'UTF-8' );
	}
	return substr( $value, 0, $max_length );
}

/**
 * Handle POST /wp-json/polietisur/v1/quote submissions.
 *
 * @param \WP_REST_Request $request Incoming REST request.
 * @return \WP_REST_Response
 */
function polietisur_handle_quote_submission( \WP_REST_Request $request ): \WP_REST_Response {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) || empty( $params ) ) {
		$params = $request->get_body_params();
	}

	// Silent honeypot success so bots do not retry aggressively.
	$honeypot = trim( polietisur_get_string_param( $params, 'website', 200 ) );
	if ( '' !== $honeypot ) {
		return new \WP_REST_Response(
			array(
				'ok'      => true,
				'message' => 'Solicitud recibida.',
			),
			200
		);
	}

	// Per-IP rate limit: max 5 submissions per 10 minutes.
	$client_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rl_key    = 'polietisur_quote_rl_' . md5( $client_ip );
	$count     = (int) get_transient( $rl_key );
	if ( $count >= 5 ) {
		return new \WP_REST_Response(
			array(
				'ok'      => false,
				'message' => 'Recibimos varias solicitudes seguidas desde tu conexión. Espera unos minutos antes de volver a intentarlo o escríbenos por WhatsApp.',
			),
			429
		);
	}

	$name      = sanitize_text_field( polietisur_get_string_param( $params, 'name', 160 ) );
	$company   = sanitize_text_field( polietisur_get_string_param( $params, 'company', 160 ) );
	$email     = sanitize_email( polietisur_get_string_param( $params, 'email', 254 ) );
	$phone     = sanitize_text_field( polietisur_get_string_param( $params, 'phone', 40 ) );
	$product   = sanitize_text_field( polietisur_get_string_param( $params, 'product', 200 ) );
	$specs     = sanitize_text_field( polietisur_get_string_param( $params, 'specs', 300 ) );
	$quantity  = sanitize_text_field( polietisur_get_string_param( $params, 'quantity', 120 ) );
	$frequency = sanitize_text_field( polietisur_get_string_param( $params, 'frequency', 120 ) );
	$city      = sanitize_text_field( polietisur_get_string_param( $params, 'city', 160 ) );
	$notes     = sanitize_textarea_field( polietisur_get_string_param( $params, 'notes', 3000 ) );

	$phone_digits = preg_replace( '/\D+/', '', $phone ) ?? '';
	$errors       = array();

	if ( '' === $name ) {
		$errors[] = 'nombre completo';
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = 'correo electrónico válido';
	}
	if ( strlen( $phone_digits ) < 7 ) {
		$errors[] = 'teléfono o WhatsApp válido';
	}
	if ( '' === $product ) {
		$errors[] = 'producto de interés';
	}

	if ( ! empty( $errors ) ) {
		return new \WP_REST_Response(
			array(
				'ok'      => false,
				'message' => 'Por favor completa los siguientes campos obligatorios: ' . implode( ', ', $errors ) . '.',
			),
			400
		);
	}

	set_transient( $rl_key, $count + 1, 600 );

	$recipient = polietisur_get_setting( 'sales_email' );
	if ( ! is_email( $recipient ) ) {
		$recipient = (string) get_option( 'admin_email' );
	}

	$subject_identity = '' !== $company ? $company : $name;
	$subject          = polietisur_clean_mail_header_value( sprintf( '[Cotización Web] %s — %s', $product, $subject_identity ) );
	$reply_name       = polietisur_clean_mail_display_name( $name );
	$reply_email      = polietisur_clean_mail_header_value( $email );

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'' !== $reply_name ? sprintf( 'Reply-To: %s <%s>', $reply_name, $reply_email ) : sprintf( 'Reply-To: %s', $reply_email ),
	);

	$lines = array(
		'Nueva solicitud de cotización recibida desde el sitio web de Polietisur.',
		'',
		'Nombre completo: ' . $name,
		'Empresa / Negocio: ' . ( '' !== $company ? $company : 'No especificado' ),
		'Correo electrónico: ' . $email,
		'Teléfono / WhatsApp: ' . $phone,
		'Producto de interés: ' . $product,
		'Medidas y especificaciones: ' . ( '' !== $specs ? $specs : 'No especificado' ),
		'Cantidad estimada: ' . ( '' !== $quantity ? $quantity : 'No especificado' ),
		'Frecuencia de compra: ' . ( '' !== $frequency ? $frequency : 'Por definir' ),
		'Ciudad / Estado de entrega: ' . ( '' !== $city ? $city : 'No especificado' ),
		'',
		'Mensaje adicional:',
		'' !== $notes ? $notes : '(Sin mensaje adicional)',
		'',
		'---',
		'Enviado: ' . wp_date( 'Y-m-d H:i:s T' ),
		'Sitio: ' . home_url( '/' ),
	);

	$sent = wp_mail( $recipient, $subject, implode( "\n", $lines ), $headers );

	if ( ! $sent ) {
		return new \WP_REST_Response(
			array(
				'ok'      => false,
				'message' => 'No fue posible enviar tu solicitud en este momento. Por favor inténtalo de nuevo o contáctanos por WhatsApp.',
			),
			500
		);
	}

	return new \WP_REST_Response(
		array(
			'ok'      => true,
			'message' => '¡Gracias por contactar a Polietisur! Hemos recibido tu solicitud y nuestro equipo comercial se pondrá en contacto contigo a la brevedad.',
		),
		200
	);
}
