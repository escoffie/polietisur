<?php
/**
 * Title: Sello estrella y cierre mayoreo Súper Rollito
 * Slug: polietisur/super-rollito-starseal
 * Categories: polietisur
 */

$starseal_img = esc_url( get_theme_file_uri( 'assets/images/super-rollito-sello-estrella.jpg' ) );
?>
<!-- wp:group {"className":"pol-section pol-section\u002d\u002dsurface","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section pol-section--surface">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"pol-section-head","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-section-head">
			<!-- wp:paragraph {"className":"pol-eyebrow"} -->
			<p class="pol-eyebrow">Desempeño operativo</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">¿Por qué elegir rollo con sello estrella?</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Pensado para optimizar el trabajo diario de personal de limpieza, comercios y distribuidores que buscan un producto práctico y fácil de almacenar.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-starseal-showcase pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-starseal-showcase pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-starseal-showcase__media"} -->
			<figure class="wp-block-image size-full pol-starseal-showcase__media"><img src="<?php echo $starseal_img; ?>" alt="Detalle inferior de bolsa negra Súper Rollito mostrando los 6 sellos en forma de estrella"/><figcaption class="wp-element-caption">Fondo con 6 sellos en forma de estrella · Distribución uniforme de carga y contención de líquidos</figcaption></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"pol-starseal-showcase__benefits","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-starseal-showcase__benefits">
				<!-- wp:group {"className":"pol-about-box","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-about-box">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Se adapta al fondo del bote</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>Sus 6 sellos que forman una estrella permiten que la bolsa se adapte al fondo del bote de manera uniforme, sin desperdiciar volumen útil dentro del contenedor.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"pol-about-box","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-about-box">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Distribuye mejor el peso</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>Al eliminar esquinas débiles de sellado plano, la tensión de la carga se reparte de forma más equilibrada al levantar y trasladar la bolsa.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"pol-about-box","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-about-box">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading">Ayuda a contener y no derramar líquidos</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph -->
					<p>Su cierre central compacto reduce filtraciones accidentales en cocinas, baños, habitaciones de hotel y áreas de servicio.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"pol-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"pol-cta-band pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-cta-band pol-reveal">
			<!-- wp:group {"className":"pol-cta-band__copy","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cta-band__copy">
				<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002ddark"} -->
				<p class="pol-eyebrow pol-eyebrow--dark">Abastecimiento mayoreo</p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":2} -->
				<h2 class="wp-block-heading">Cotiza Súper Rollito por bulto de 20 rollos</h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p>Surtido directo de fábrica desde Yucatán en presentaciones de 60×90 cm (20 bolsas/rollo) y 90×120 cm (10 bolsas/rollo), en versión negra 100% reciclada o dorada oxo-biodegradable.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-pol-rollito"} -->
				<div class="wp-block-button is-style-pol-rollito"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/?producto=super-rollito-negro&medida=60x90' ) ); ?>">Cotizar mayoreo</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-pol-whatsapp","metadata":{"bindings":{"url":{"source":"polietisur/site-settings","args":{"key":"whatsapp_url"}}}}} -->
				<div class="wp-block-button is-style-pol-whatsapp"><a class="wp-block-button__link wp-element-button" href="https://wa.me/529992183842" target="_blank" rel="noreferrer noopener">WhatsApp directo ↗</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"pol-catalog-note"} -->
		<p class="pol-catalog-note">*Nota técnica: Las afirmaciones sobre aditivos oxo-biodegradables y materiales reciclados se respaldan con ficha técnica del fabricante en la entrega final de producción.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
