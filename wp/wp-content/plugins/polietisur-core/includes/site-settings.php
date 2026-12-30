<?php
/**
 * Centralized Polietisur site contact settings and Block Bindings API source.
 *
 * Exposes an admin settings page under Settings -> Polietisur and registers the
 * `polietisur/site-settings` Block Bindings source so footer, Contact page, and
 * WhatsApp CTAs stay synchronized from a single source of truth.
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return default Polietisur company contact settings.
 *
 * @return array<string, string>
 */
function polietisur_get_site_settings_defaults(): array {
	return array(
		'phone_display'         => '999 218 3842',
		'phone_raw'             => '529992183842',
		'whatsapp_default_text' => 'Hola Polietisur, me gustaría solicitar una cotización.',
		'sales_email'           => 'ventas@polietisur.com.mx',
		'address'               => 'Calle 29 #240, Kanasín, Yucatán, C.P. 97370',
		'address_short'         => 'Calle 29 #240, Kanasín, Yucatán',
		'facebook_url'          => 'https://www.facebook.com/profile.php?id=61596699660494&ref=1',
		'business_hours'        => '',
	);
}

/**
 * Fetch saved site settings merged with defaults.
 *
 * @return array<string, string>
 */
function polietisur_get_site_settings(): array {
	$saved    = get_option( 'polietisur_site_settings', array() );
	$defaults = polietisur_get_site_settings_defaults();

	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Fetch a single trimmed setting value.
 *
 * @param string $key Setting key.
 * @return string
 */
function polietisur_get_setting( string $key ): string {
	$settings = polietisur_get_site_settings();
	return isset( $settings[ $key ] ) ? trim( (string) $settings[ $key ] ) : '';
}

/**
 * Normalize a phone number to digits-only format with Mexico country code fallback.
 *
 * @param string $raw Raw phone or WhatsApp number input.
 * @return string
 */
function polietisur_normalize_phone_digits( string $raw ): string {
	$digits = preg_replace( '/\D+/', '', $raw ) ?? '';
	if ( 10 === strlen( $digits ) ) {
		$digits = '52' . $digits;
	}
	return $digits;
}

/**
 * Build the tel: URI for the configured phone number.
 *
 * @return string
 */
function polietisur_get_tel_url(): string {
	$digits = polietisur_normalize_phone_digits( polietisur_get_setting( 'phone_raw' ) );
	return $digits ? 'tel:+' . $digits : '';
}

/**
 * Build the WhatsApp deep link for the configured number and optional message.
 *
 * @param string $message Optional pre-filled message.
 * @return string
 */
function polietisur_get_whatsapp_url( string $message = '' ): string {
	$digits = polietisur_normalize_phone_digits( polietisur_get_setting( 'phone_raw' ) );
	if ( ! $digits ) {
		return '';
	}

	$text = '' !== $message ? $message : polietisur_get_setting( 'whatsapp_default_text' );
	return 'https://wa.me/' . $digits . ( '' !== $text ? '?text=' . rawurlencode( $text ) : '' );
}

/**
 * Sanitize Polietisur site settings on save.
 *
 * @param mixed $input Raw submitted option array.
 * @return array<string, string>
 */
function polietisur_sanitize_site_settings( $input ): array {
	$defaults = polietisur_get_site_settings_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$phone_display = sanitize_text_field( (string) ( $input['phone_display'] ?? $defaults['phone_display'] ) );
	$phone_raw_in  = (string) ( $input['phone_raw'] ?? $phone_display );
	$phone_raw     = polietisur_normalize_phone_digits( $phone_raw_in );
	$sales_email   = sanitize_email( (string) ( $input['sales_email'] ?? '' ) );
	$facebook_url  = esc_url_raw( (string) ( $input['facebook_url'] ?? '' ) );

	return array(
		'phone_display'         => '' !== $phone_display ? $phone_display : $defaults['phone_display'],
		'phone_raw'             => '' !== $phone_raw ? $phone_raw : $defaults['phone_raw'],
		'whatsapp_default_text' => sanitize_text_field( (string) ( $input['whatsapp_default_text'] ?? $defaults['whatsapp_default_text'] ) ),
		'sales_email'           => '' !== $sales_email ? $sales_email : $defaults['sales_email'],
		'address'               => sanitize_text_field( (string) ( $input['address'] ?? $defaults['address'] ) ),
		'address_short'         => sanitize_text_field( (string) ( $input['address_short'] ?? $defaults['address_short'] ) ),
		'facebook_url'          => '' !== $facebook_url ? $facebook_url : $defaults['facebook_url'],
		'business_hours'        => sanitize_text_field( (string) ( $input['business_hours'] ?? '' ) ),
	);
}

/**
 * Register option group and fields via the WordPress Settings API.
 */
function polietisur_register_site_settings(): void {
	register_setting(
		'polietisur_site_settings_group',
		'polietisur_site_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'polietisur_sanitize_site_settings',
			'default'           => polietisur_get_site_settings_defaults(),
		)
	);
}
add_action( 'admin_init', 'polietisur_register_site_settings' );

/**
 * Add Settings -> Polietisur admin menu page.
 */
function polietisur_add_settings_page(): void {
	add_options_page(
		'Datos de Polietisur',
		'Polietisur',
		'manage_options',
		'polietisur-settings',
		'polietisur_render_settings_page'
	);
}
add_action( 'admin_menu', 'polietisur_add_settings_page' );

/**
 * Render the Settings -> Polietisur administration screen.
 */
function polietisur_render_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = polietisur_get_site_settings();
	$fields   = array(
		'phone_display'         => array(
			'label'       => 'Teléfono / WhatsApp visible',
			'type'        => 'text',
			'description' => 'Formato legible mostrado en el sitio (ej. 999 218 3842).',
		),
		'phone_raw'             => array(
			'label'       => 'Número para enlaces (tel / WhatsApp)',
			'type'        => 'text',
			'description' => 'Solo dígitos. Si ingresas 10 dígitos, se agrega el prefijo 52 automáticamente.',
		),
		'whatsapp_default_text' => array(
			'label'       => 'Mensaje inicial de WhatsApp',
			'type'        => 'text',
			'class'       => 'large-text',
			'description' => 'Texto precargado cuando el visitante abre WhatsApp desde el sitio.',
		),
		'sales_email'           => array(
			'label'       => 'Correo de ventas',
			'type'        => 'email',
			'description' => 'Se muestra en el pie de página y en la sección de Contacto.',
		),
		'address'               => array(
			'label'       => 'Dirección completa',
			'type'        => 'text',
			'class'       => 'large-text',
			'description' => 'Dirección completa para la página de Contacto.',
		),
		'address_short'         => array(
			'label'       => 'Dirección corta (pie de página)',
			'type'        => 'text',
			'description' => 'Versión compacta mostrada en el pie de página.',
		),
		'facebook_url'          => array(
			'label'       => 'URL de Facebook oficial',
			'type'        => 'url',
			'class'       => 'large-text',
			'description' => 'Enlace a la página oficial de Polietisur en Facebook.',
		),
		'business_hours'        => array(
			'label'       => 'Horario de atención',
			'type'        => 'text',
			'description' => 'Opcional. Si queda vacío se muestra "Por confirmar".',
		),
	);
	?>
	<div class="wrap">
		<h1>Datos de Polietisur</h1>
		<p>Estos datos se sincronizan automáticamente en todo el sitio (pie de página, Contacto y botones de WhatsApp) mediante la <strong>Block Bindings API</strong> de WordPress.</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'polietisur_site_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
					<?php foreach ( $fields as $key => $field ) : ?>
						<tr>
							<th scope="row">
								<label for="polietisur_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
							</th>
							<td>
								<input
									id="polietisur_<?php echo esc_attr( $key ); ?>"
									name="polietisur_site_settings[<?php echo esc_attr( $key ); ?>]"
									type="<?php echo esc_attr( $field['type'] ); ?>"
									value="<?php echo esc_attr( $settings[ $key ] ); ?>"
									class="<?php echo esc_attr( $field['class'] ?? 'regular-text' ); ?>"
								/>
								<p class="description"><?php echo esc_html( $field['description'] ); ?></p>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<?php submit_button( 'Guardar datos' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Resolve dynamic values for the `polietisur/site-settings` Block Bindings source.
 *
 * @param array<string, mixed> $source_args    Binding arguments from block markup.
 * @param mixed                $block_instance Block instance.
 * @param string               $attribute_name Bound block attribute name.
 * @return string|null
 */
function polietisur_bind_site_settings_value( array $source_args, $block_instance, string $attribute_name ): ?string {
	$key      = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
	$settings = polietisur_get_site_settings();

	switch ( $key ) {
		case 'phone_display':
			return esc_html( $settings['phone_display'] );

		case 'phone_line':
			return 'Teléfono / WhatsApp: <a href="' . esc_url( polietisur_get_tel_url() ) . '">' . esc_html( $settings['phone_display'] ) . '</a>';

		case 'email_display':
			return esc_html( $settings['sales_email'] );

		case 'email_line':
			return 'Correo de ventas: <a href="' . esc_url( 'mailto:' . $settings['sales_email'] ) . '">' . esc_html( $settings['sales_email'] ) . '</a>';

		case 'address':
			return esc_html( $settings['address'] );

		case 'address_short':
			return esc_html( $settings['address_short'] );

		case 'facebook_url':
			return esc_url_raw( $settings['facebook_url'] );

		case 'facebook_line':
			return '<a href="' . esc_url( $settings['facebook_url'] ) . '" target="_blank" rel="noopener noreferrer">Facebook oficial Polietisur ↗</a>';

		case 'whatsapp_url':
			return esc_url_raw( polietisur_get_whatsapp_url() );

		case 'business_hours':
			return '' !== trim( $settings['business_hours'] ) ? esc_html( $settings['business_hours'] ) : 'Por confirmar';

		default:
			return null;
	}
}

/**
 * Register the `polietisur/site-settings` Block Bindings API source.
 */
function polietisur_register_block_bindings(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'polietisur/site-settings',
		array(
			'label'              => 'Datos de Polietisur',
			'get_value_callback' => 'polietisur_bind_site_settings_value',
		)
	);
}
add_action( 'init', 'polietisur_register_block_bindings' );
