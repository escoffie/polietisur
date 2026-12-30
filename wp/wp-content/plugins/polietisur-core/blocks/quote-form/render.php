<?php
/**
 * Server-side render for `polietisur/quote-form`.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_panel   = ! isset( $attributes['showContactPanel'] ) || (bool) $attributes['showContactPanel'];
$panel_title  = isset( $attributes['panelTitle'] ) && '' !== trim( (string) $attributes['panelTitle'] ) ? (string) $attributes['panelTitle'] : 'Datos comerciales de Polietisur';
$panel_intro  = isset( $attributes['panelIntro'] ) ? (string) $attributes['panelIntro'] : '';
$submit_label = isset( $attributes['submitLabel'] ) && '' !== trim( (string) $attributes['submitLabel'] ) ? (string) $attributes['submitLabel'] : 'Enviar solicitud de cotización';

$settings = polietisur_get_site_settings();
$tel_url  = polietisur_get_tel_url();
$wa_url   = polietisur_get_whatsapp_url();

$products = get_posts(
	array(
		'post_type'      => 'polietisur_product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'ID'         => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

$options  = array();
$slug_map = array();

foreach ( $products as $product ) {
	$pid        = (int) $product->ID;
	$specs      = polietisur_get_product_specs( $pid );
	$title      = get_the_title( $pid );
	$quote_slug = $specs['_pol_quote_slug'] ?: $product->post_name;
	$spec_hint  = trim( implode( ' — ', array_filter( array( $specs['_pol_dimensions'], $specs['_pol_pack_qty'] ) ) ) );

	$options[]               = array(
		'value' => $title,
		'label' => $title,
	);
	$slug_map[ $quote_slug ] = array(
		'name'  => $title,
		'specs' => $spec_hint,
	);
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class'      => 'wp-block-group has-global-padding is-layout-constrained pol-section alignfull',
		'id'         => 'contacto',
		'aria-label' => 'Formulario de cotización y canales de contacto',
	)
);
$rest_url      = rest_url( 'polietisur/v1/quote' );
$rest_nonce    = wp_create_nonce( 'wp_rest' );
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide" data-pol-block="quote-form" data-rest-url="<?php echo esc_url( $rest_url ); ?>" data-rest-nonce="<?php echo esc_attr( $rest_nonce ); ?>" data-slug-map="<?php echo esc_attr( wp_json_encode( $slug_map, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?>">
		<div class="pol-contact-grid"<?php echo $show_panel ? '' : ' style="grid-template-columns:1fr;"'; ?>>
			<?php if ( $show_panel ) : ?>
				<aside class="pol-contact-panel">
					<div>
						<h2 style="font-size: 1.2rem; margin-block-end: 0.4rem;"><?php echo esc_html( $panel_title ); ?></h2>
						<?php if ( '' !== trim( $panel_intro ) ) : ?>
							<p style="font-size: var(--wp--preset--font-size--small); color: var(--pol-ink-muted);">
								<?php echo esc_html( $panel_intro ); ?>
							</p>
						<?php endif; ?>
					</div>

					<dl class="pol-contact-list">
						<div class="pol-contact-list__item">
							<dt>Empresa</dt>
							<dd>Polietisur</dd>
						</div>
						<div class="pol-contact-list__item">
							<dt>Dirección</dt>
							<dd><?php echo esc_html( $settings['address'] ); ?></dd>
						</div>
						<div class="pol-contact-list__item">
							<dt>Teléfono / WhatsApp</dt>
							<dd style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
								<a href="<?php echo esc_url( $tel_url ); ?>" style="color: var(--pol-ink);"><?php echo esc_html( $settings['phone_display'] ); ?></a>
								<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" style="color: var(--pol-primary-hover);">WhatsApp directo ↗</a>
							</dd>
						</div>
						<div class="pol-contact-list__item">
							<dt>Correo de ventas</dt>
							<dd>
								<a href="<?php echo esc_url( 'mailto:' . $settings['sales_email'] ); ?>" style="color: var(--pol-secondary-hover);"><?php echo esc_html( $settings['sales_email'] ); ?></a>
							</dd>
						</div>
						<div class="pol-contact-list__item">
							<dt>Horario de atención</dt>
							<dd>
								<?php if ( '' !== trim( $settings['business_hours'] ) ) : ?>
									<?php echo esc_html( $settings['business_hours'] ); ?>
								<?php else : ?>
									<span class="pol-tbd">Días y horarios por confirmar</span>
								<?php endif; ?>
							</dd>
						</div>
						<div class="pol-contact-list__item">
							<dt>Facebook oficial</dt>
							<dd>
								<a href="<?php echo esc_url( $settings['facebook_url'] ); ?>" target="_blank" rel="noopener noreferrer" style="color: var(--pol-secondary-hover);">
									Facebook · Polietisur (corporativo y Súper Rollito) ↗
								</a>
							</dd>
						</div>
					</dl>
				</aside>
			<?php endif; ?>

			<form class="pol-quote-form" novalidate>
				<div class="pol-hp-field" aria-hidden="true">
					<label for="quote-website">No llenar este campo</label>
					<input id="quote-website" name="website" type="text" tabindex="-1" autocomplete="off" />
				</div>

				<div class="pol-form-grid">
					<div class="pol-field">
						<label for="quote-name">Nombre completo *</label>
						<input id="quote-name" name="name" type="text" autocomplete="name" required placeholder="Ej. Laura Méndez" />
					</div>

					<div class="pol-field">
						<label for="quote-company">Empresa o negocio</label>
						<input id="quote-company" name="company" type="text" autocomplete="organization" placeholder="Ej. Hotel Costa Sur" />
					</div>

					<div class="pol-field">
						<label for="quote-email">Correo electrónico *</label>
						<input id="quote-email" name="email" type="email" autocomplete="email" required placeholder="compras@empresa.com" />
					</div>

					<div class="pol-field">
						<label for="quote-phone">Teléfono / WhatsApp *</label>
						<input id="quote-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required placeholder="Ej. 999 218 3842" />
					</div>

					<div class="pol-field pol-field--full">
						<label for="quote-product">Producto de interés *</label>
						<select id="quote-product" name="product" required>
							<option value="">Selecciona una línea de producto</option>
							<?php foreach ( $options as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['value'] ); ?>"><?php echo esc_html( $opt['label'] ); ?></option>
							<?php endforeach; ?>
							<option value="Otro / Desarrollo especial">Otro / Desarrollo especial</option>
						</select>
					</div>

					<div class="pol-field pol-field--full">
						<label for="quote-specs">Medidas y especificaciones requeridas</label>
						<input id="quote-specs" name="specs" type="text" placeholder="Ej. 90x120, color dorado o calibre especial" />
					</div>

					<div class="pol-field">
						<label for="quote-qty">Cantidad estimada</label>
						<input id="quote-qty" name="quantity" type="text" placeholder="Ej. 20 bultos" />
					</div>

					<div class="pol-field">
						<label for="quote-frequency">Frecuencia de compra</label>
						<select id="quote-frequency" name="frequency">
							<option value="Por definir">Por definir</option>
							<option value="Compra única">Compra única</option>
							<option value="Semanal">Semanal</option>
							<option value="Quincenal">Quincenal</option>
							<option value="Mensual">Mensual</option>
						</select>
					</div>

					<div class="pol-field pol-field--full">
						<label for="quote-city">Ciudad o estado de entrega</label>
						<input id="quote-city" name="city" type="text" autocomplete="address-level1" placeholder="Ej. Mérida, Yucatán / Cancún, Q. Roo" />
					</div>

					<div class="pol-field pol-field--full">
						<label for="quote-notes">Mensaje adicional o requerimiento técnico</label>
						<textarea id="quote-notes" name="notes" rows="3" placeholder="Indica aplicación, si requieres ficha técnica o especificaciones particulares de entrega."></textarea>
					</div>

					<div class="pol-field pol-field--full">
						<div class="wp-block-buttons is-layout-flex">
							<div class="wp-block-button is-style-pol-primary">
								<button class="wp-block-button__link wp-element-button" type="submit"><?php echo esc_html( $submit_label ); ?></button>
							</div>
						</div>
					</div>
				</div>

				<div class="pol-form-status" role="status" aria-live="polite" hidden></div>
			</form>
		</div>
	</div>
</section>
