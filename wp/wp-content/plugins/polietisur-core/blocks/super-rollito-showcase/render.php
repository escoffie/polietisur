<?php
/**
 * Server-side render for `polietisur/super-rollito-showcase`.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_base    = POLIETISUR_CORE_URL . 'assets/images/';
$contact_url = polietisur_get_product_quote_url();
$home_url    = home_url( '/' );

$config = array(
	'contactUrl' => $contact_url,
	'presets'    => array(
		'60x90'  => array(
			'label'     => '60 × 90 cm · 20 bolsas por rollo',
			'duoSrc'    => $img_base . 'rollito-60x90-duo.png',
			'duoAlt'    => 'Súper Rollito 60x90 cm con 20 bolsas en versiones dorado y negro',
			'negroSrc'  => $img_base . 'rollito-60x90-negro.png',
			'doradoSrc' => $img_base . 'rollito-60x90-dorado.png',
			'countText' => '60 × 90 cm — 20 bolsas por rollo (20 rollos por bulto)',
		),
		'90x120' => array(
			'label'     => '90 × 120 cm · 10 bolsas por rollo',
			'duoSrc'    => $img_base . 'rollito-90x120-duo.png',
			'duoAlt'    => 'Súper Rollito 90x120 cm con 10 bolsas en versiones dorado y negro',
			'negroSrc'  => $img_base . 'rollito-90x120-negro.png',
			'doradoSrc' => $img_base . 'rollito-90x120-dorado.png',
			'countText' => '90 × 120 cm — 10 bolsas por rollo (20 rollos por bulto)',
		),
	),
);

$quote_negro_60  = add_query_arg(
	array(
		'producto' => 'super-rollito-negro',
		'medida'   => '60x90',
	),
	$contact_url
);
$quote_dorado_60 = add_query_arg(
	array(
		'producto' => 'super-rollito-dorado',
		'medida'   => '60x90',
	),
	$contact_url
);
$wa_negro        = polietisur_get_whatsapp_url( 'Hola Polietisur, me interesa cotizar Súper Rollito Negro.' );
$wa_dorado       = polietisur_get_whatsapp_url( 'Hola Polietisur, me interesa cotizar Súper Rollito Dorado.' );

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class'               => 'alignfull',
		'data-pol-block'      => 'super-rollito-showcase',
		'data-rollito-config' => wp_json_encode( $config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
	)
);
?>
<div <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<section class="wp-block-group has-global-padding is-layout-constrained pol-section pol-rollito-band" aria-labelledby="sr-hero-title">
		<div class="alignwide">
			<nav class="pol-breadcrumb" aria-label="Ruta de navegación">
				<a href="<?php echo esc_url( $home_url ); ?>">Polietisur</a>
				<span aria-hidden="true">/</span>
				<span>Súper Rollito</span>
			</nav>

			<div class="pol-rollito-grid">
				<div class="pol-rollito-copy pol-rollito-copy--hero">
					<div class="pol-rollito-brand-lockup">
						<div class="pol-rollito-brand-lockup__badge">
							<img src="<?php echo esc_url( $img_base . 'logo-super-rollito.png' ); ?>" alt="Logotipo oficial Bolsas de Basura Súper Rollito" width="160" height="160">
						</div>
						<div>
							<span class="pol-eyebrow pol-eyebrow--dark"><?php echo esc_html( (string) ( $attributes['heroEyebrow'] ?? '' ) ); ?></span>
						</div>
					</div>

					<h1 id="sr-hero-title"><?php echo esc_html( (string) ( $attributes['heroTitle'] ?? '' ) ); ?></h1>
					<p><?php echo esc_html( (string) ( $attributes['heroLead'] ?? '' ) ); ?></p>

					<div>
						<p style="font-size: var(--wp--preset--font-size--x-small); text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; margin-block-end: 0.5rem; font-weight: 700;">
							<?php echo esc_html( (string) ( $attributes['switcherLabel'] ?? '' ) ); ?>
						</p>
						<div class="pol-size-switcher" role="group" aria-label="Medida del rollo">
							<button class="pol-size-btn" type="button" data-rollito-size="60x90" aria-pressed="true">60 × 90 cm (20 pzs/rollo)</button>
							<button class="pol-size-btn" type="button" data-rollito-size="90x120" aria-pressed="false">90 × 120 cm (10 pzs/rollo)</button>
						</div>
					</div>

					<div class="wp-block-buttons is-layout-flex">
						<div class="wp-block-button is-style-pol-rollito">
							<a class="wp-block-button__link wp-element-button" data-rollito-quote-link="super-rollito-negro" href="<?php echo esc_url( $quote_negro_60 ); ?>">
								<?php echo esc_html( (string) ( $attributes['heroPrimaryCta'] ?? '' ) ); ?>
							</a>
						</div>
						<div class="wp-block-button is-style-pol-outline-light">
							<a class="wp-block-button__link wp-element-button" href="#variantes">
								<?php echo esc_html( (string) ( $attributes['heroSecondaryCta'] ?? '' ) ); ?>
							</a>
						</div>
					</div>
				</div>

				<div class="pol-rollito-stage">
					<img class="pol-rollito-stage__img" data-rollito-hero-img src="<?php echo esc_url( $img_base . 'rollito-60x90-duo.png' ); ?>" alt="Súper Rollito 60x90 cm con 20 bolsas en versiones dorado y negro" width="763" height="900" decoding="async">
					<div class="pol-rollito-stage__meta">
						<span class="pol-spec-pill" data-rollito-hero-badge>60 × 90 cm · 20 bolsas por rollo</span>
						<span class="pol-spec-pill pol-spec-pill--blue">Bulto de 20 rollos</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="variantes" class="wp-block-group has-global-padding is-layout-constrained pol-section" aria-labelledby="variants-title">
		<div class="alignwide">
			<div class="pol-section-head">
				<span class="pol-eyebrow"><?php echo esc_html( (string) ( $attributes['variantsEyebrow'] ?? '' ) ); ?></span>
				<h2 id="variants-title"><?php echo esc_html( (string) ( $attributes['variantsTitle'] ?? '' ) ); ?></h2>
				<p><?php echo esc_html( (string) ( $attributes['variantsLead'] ?? '' ) ); ?></p>
			</div>

			<div class="pol-variant-grid">
				<article class="pol-variant-card pol-reveal" data-product-sku="SR-NEGRO" data-product-category="super-rollito">
					<div class="pol-variant-card__media">
						<img data-rollito-img="negro" src="<?php echo esc_url( $img_base . 'rollito-60x90-negro.png' ); ?>" alt="Súper Rollito Negro 100% polietileno de baja densidad reciclado" width="1000" height="1000" loading="lazy">
					</div>
					<div class="pol-variant-card__body">
						<div>
							<span class="pol-eyebrow"><?php echo esc_html( (string) ( $attributes['negroEyebrow'] ?? '' ) ); ?></span>
							<h3 style="font-size: 1.45rem; margin-block-start: 0.6rem;"><?php echo esc_html( (string) ( $attributes['negroTitle'] ?? '' ) ); ?></h3>
						</div>
						<p style="color: var(--pol-ink-muted); font-size: var(--wp--preset--font-size--small);">
							<?php echo esc_html( (string) ( $attributes['negroDescription'] ?? '' ) ); ?>
						</p>
						<dl class="pol-product-specs">
							<div class="pol-product-specs__row">
								<dt>Material</dt>
								<dd><?php echo esc_html( (string) ( $attributes['negroMaterial'] ?? '' ) ); ?></dd>
							</div>
							<div class="pol-product-specs__row">
								<dt>Presentación</dt>
								<dd data-rollito-count="negro">60 × 90 cm — 20 bolsas por rollo (20 rollos por bulto)</dd>
							</div>
							<div class="pol-product-specs__row">
								<dt>Sello</dt>
								<dd>6 sellos en forma de estrella en el fondo del bote</dd>
							</div>
						</dl>
						<div class="pol-product-card__actions" data-slot="catalog-actions">
							<a class="wp-block-button__link" style="background: var(--pol-primary); color: #fff;" data-rollito-quote-link="super-rollito-negro" href="<?php echo esc_url( $quote_negro_60 ); ?>">
								Solicitar cotización · Negro
							</a>
							<a class="wp-block-button__link" style="background: #f0fdf4; color: #166534; border-color: #86efac;" href="<?php echo esc_url( $wa_negro ); ?>" target="_blank" rel="noopener noreferrer">
								WhatsApp
							</a>
						</div>
					</div>
				</article>

				<article class="pol-variant-card pol-reveal" data-product-sku="SR-DORADO" data-product-category="super-rollito">
					<div class="pol-variant-card__media">
						<img data-rollito-img="dorado" src="<?php echo esc_url( $img_base . 'rollito-60x90-dorado.png' ); ?>" alt="Súper Rollito Dorado oxo-biodegradable para hoteles y restaurantes" width="1000" height="1000" loading="lazy">
					</div>
					<div class="pol-variant-card__body">
						<div>
							<span class="pol-eyebrow pol-eyebrow--blue"><?php echo esc_html( (string) ( $attributes['doradoEyebrow'] ?? '' ) ); ?></span>
							<h3 style="font-size: 1.45rem; margin-block-start: 0.6rem;"><?php echo esc_html( (string) ( $attributes['doradoTitle'] ?? '' ) ); ?></h3>
						</div>
						<p style="color: var(--pol-ink-muted); font-size: var(--wp--preset--font-size--small);">
							<?php echo esc_html( (string) ( $attributes['doradoDescription'] ?? '' ) ); ?>
						</p>
						<dl class="pol-product-specs">
							<div class="pol-product-specs__row">
								<dt>Material</dt>
								<dd><?php echo esc_html( (string) ( $attributes['doradoMaterial'] ?? '' ) ); ?></dd>
							</div>
							<div class="pol-product-specs__row">
								<dt>Presentación</dt>
								<dd data-rollito-count="dorado">60 × 90 cm — 20 bolsas por rollo (20 rollos por bulto)</dd>
							</div>
							<div class="pol-product-specs__row">
								<dt>Sello</dt>
								<dd>6 sellos en forma de estrella en el fondo del bote</dd>
							</div>
						</dl>
						<div class="pol-product-card__actions" data-slot="catalog-actions">
							<a class="wp-block-button__link" style="background: var(--pol-primary); color: #fff;" data-rollito-quote-link="super-rollito-dorado" href="<?php echo esc_url( $quote_dorado_60 ); ?>">
								Solicitar cotización · Dorado
							</a>
							<a class="wp-block-button__link" style="background: #f0fdf4; color: #166534; border-color: #86efac;" href="<?php echo esc_url( $wa_dorado ); ?>" target="_blank" rel="noopener noreferrer">
								WhatsApp
							</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>
</div>
