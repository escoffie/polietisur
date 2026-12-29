<?php
/**
 * Title: Hero editorial B2B
 * Slug: polietisur/hero-editorial
 * Categories: polietisur
 */

$solar_img   = esc_url( get_theme_file_uri( 'assets/images/planta-paneles-solares.jpg' ) );
$rollito_img = esc_url( get_theme_file_uri( 'assets/images/logo-super-rollito.png' ) );
?>
<!-- wp:group {"className":"pol-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-hero">
	<!-- wp:group {"align":"wide","className":"pol-hero__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide pol-hero__grid">
		<!-- wp:group {"className":"pol-hero__copy","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-hero__copy">
			<!-- wp:paragraph {"className":"pol-eyebrow"} -->
			<p class="pol-eyebrow">Fabricación hecha en Yucatán, México</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"pol-hero__title"} -->
			<h1 class="wp-block-heading pol-hero__title">Soluciones en empaques <span>para tu negocio y hogar.</span></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"pol-hero__lead"} -->
			<p class="pol-hero__lead">Fabricamos bolsas y empaques flexibles a tu medida, aprovechando materiales 100% reciclados e impulsando procesos productivos con energías limpias.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-pol-primary"} -->
				<div class="wp-block-button is-style-pol-primary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Solicita una cotización</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-pol-secondary"} -->
				<div class="wp-block-button is-style-pol-secondary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/productos/' ) ); ?>">Conoce nuestros productos</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:group {"className":"pol-hero__facts","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-hero__facts">
				<!-- wp:group {"className":"pol-hero__fact","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-hero__fact">
					<!-- wp:paragraph -->
					<p><strong>100% PEBD</strong>Resina reciclada y virgen según aplicación</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"pol-hero__fact","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-hero__fact">
					<!-- wp:paragraph -->
					<p><strong>Energía solar</strong>Planta impulsada con paneles solares</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"pol-hero__fact","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-hero__fact">
					<!-- wp:paragraph -->
					<p><strong>6 líneas base</strong>Bolsas, rollos sello estrella y rollo tubular</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-hero__visual","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-hero__visual">
			<!-- wp:group {"className":"pol-hero__media-frame","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-hero__media-frame">
				<!-- wp:image {"sizeSlug":"full","className":"pol-hero__img"} -->
				<figure class="wp-block-image size-full pol-hero__img"><img src="<?php echo $solar_img; ?>" alt="Planta industrial de Polietisur en Yucatán equipada con arreglo fotovoltaico de paneles solares"/></figure>
				<!-- /wp:image -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"pol-hero__caption","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-hero__caption">
				<!-- wp:paragraph {"className":"pol-hero__caption-text"} -->
				<p class="pol-hero__caption-text"><strong>Energía limpia · Planta Yucatán</strong>Operaciones productivas respaldadas por paneles solares y aprovechamiento de polietileno reciclado.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"pol-hero__rollito-chip","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-hero__rollito-chip">
				<!-- wp:image {"sizeSlug":"full","width":"50px","linkDestination":"custom"} -->
				<figure class="wp-block-image size-full is-resized"><a href="<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>"><img src="<?php echo $rollito_img; ?>" alt="Logotipo Súper Rollito" style="width:50px"/></a></figure>
				<!-- /wp:image -->

				<!-- wp:paragraph -->
				<p><a href="<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>"><strong>Producto estrella</strong>Conoce la línea Súper Rollito →</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
