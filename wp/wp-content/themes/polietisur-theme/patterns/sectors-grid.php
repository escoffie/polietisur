<?php
/**
 * Title: Sectores que atendemos
 * Slug: polietisur/sectors-grid
 * Categories: polietisur
 */

$img_hoteleria      = esc_url( get_theme_file_uri( 'assets/images/sector-hoteleria.jpg' ) );
$img_comercios      = esc_url( get_theme_file_uri( 'assets/images/sector-comercios.jpg' ) );
$img_industria      = esc_url( get_theme_file_uri( 'assets/images/sector-industria.jpg' ) );
$img_distribuidores = esc_url( get_theme_file_uri( 'assets/images/sector-distribuidores.jpg' ) );
?>
<!-- wp:group {"className":"pol-section pol-section\u002d\u002dsurface-alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section pol-section--surface-alt">
	<!-- wp:group {"align":"wide","className":"pol-sector-grid","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide pol-sector-grid">
		<!-- wp:group {"className":"pol-sector-card pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-sector-card pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-sector-card__bg"} -->
			<figure class="wp-block-image size-full pol-sector-card__bg"><img src="<?php echo $img_hoteleria; ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"pol-eyebrow"} -->
			<p class="pol-eyebrow">Hospitalidad</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Hotelería y servicios</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Opciones doradas, naturales y en rollo sello estrella para limpieza, habitaciones, lavanderías y manejo de residuos.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-sector-card pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-sector-card pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-sector-card__bg"} -->
			<figure class="wp-block-image size-full pol-sector-card__bg"><img src="<?php echo $img_comercios; ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"pol-eyebrow"} -->
			<p class="pol-eyebrow">Retail y oficinas</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Comercios y empresas</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Productos confiables para operaciones cotidianas de almacenamiento, agrupación, protección y manejo de materiales.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-sector-card pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-sector-card pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-sector-card__bg"} -->
			<figure class="wp-block-image size-full pol-sector-card__bg"><img src="<?php echo $img_industria; ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002dblue"} -->
			<p class="pol-eyebrow pol-eyebrow--blue">Obra y planta</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Industria y construcción</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Película en rollo tubular de 75 hasta 300 cm (abre hasta 600 cm) para barrera de humedad, cobertura y operación industrial.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-sector-card pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-sector-card pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-sector-card__bg"} -->
			<figure class="wp-block-image size-full pol-sector-card__bg"><img src="<?php echo $img_distribuidores; ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002dblue"} -->
			<p class="pol-eyebrow pol-eyebrow--blue">Mayoreo</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Distribuidores y mayoristas</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Abastecimiento directo de fábrica en bultos de 25 kg y bultos de 20 rollos Súper Rollito listos para comercialización.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"pol-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section">
	<!-- wp:group {"align":"wide","className":"pol-cta-band pol-reveal","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide pol-cta-band pol-reveal">
		<!-- wp:group {"className":"pol-cta-band__copy","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-cta-band__copy">
			<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002ddark"} -->
			<p class="pol-eyebrow pol-eyebrow--dark">Surtido B2B</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">¿Necesitas suministro periódico para tu sector?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Consulta nuestro catálogo completo o indícanos tu frecuencia de compra y volumen estimado para enviarte una cotización.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-pol-primary"} -->
			<div class="wp-block-button is-style-pol-primary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/productos/' ) ); ?>">Ver catálogo de productos</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-pol-outline-light"} -->
			<div class="wp-block-button is-style-pol-outline-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Solicita una cotización</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
