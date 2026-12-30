<?php
/**
 * Title: Sustentabilidad y economía circular
 * Slug: polietisur/sustainability-section
 * Categories: polietisur
 */

$solar_img = esc_url( get_theme_file_uri( 'assets/images/planta-paneles-solares.jpg' ) );
?>
<!-- wp:group {"className":"pol-section pol-section\u002d\u002dsurface","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section pol-section--surface">
	<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"className":"wp-block-cover pol-cover-solar pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group wp-block-cover pol-cover-solar pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-cover-solar__img"} -->
			<figure class="wp-block-image size-full pol-cover-solar__img"><img src="<?php echo $solar_img; ?>" alt="Planta industrial de Polietisur equipada con arreglo fotovoltaico de paneles solares"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"pol-cover-solar__scrim","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cover-solar__scrim">
				<!-- wp:group {"className":"pol-cover-solar__content","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-cover-solar__content">
					<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002ddark"} -->
					<p class="pol-eyebrow pol-eyebrow--dark">Energía solar y reciclaje industrial</p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":2} -->
					<h2 class="wp-block-heading">Compromiso ambiental en cada ciclo productivo</h2>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p>Integramos la recuperación de polietileno de baja densidad y la generación solar en planta para ofrecer productos funcionales con menor huella operativa.</p>
					<!-- /wp:paragraph -->

					<!-- wp:list {"className":"pol-cover-solar__list"} -->
					<ul class="wp-block-list pol-cover-solar__list">
						<!-- wp:list-item -->
						<li>Aprovechamiento de residuos plásticos en la fabricación de materia prima y productos.</li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li>Uso de energías limpias en la operación productiva desde Yucatán.</li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li>Mejora continua de procesos y aprovechamiento eficiente de recursos.</li>
						<!-- /wp:list-item -->
						<!-- wp:list-item -->
						<li>Promoción de la economía circular reincorporando materiales a nuevos ciclos productivos.</li>
						<!-- /wp:list-item -->
					</ul>
					<!-- /wp:list -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-cycle-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-cycle-grid">
			<!-- wp:group {"className":"pol-cycle-card pol-reveal","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cycle-card pol-reveal">
				<!-- wp:paragraph {"className":"pol-cycle-card__step"} -->
				<p class="pol-cycle-card__step">01</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Residuo plástico</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Acopio y selección controlada de polietileno aprovechable para su recuperación industrial.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"pol-cycle-card pol-reveal","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cycle-card pol-reveal">
				<!-- wp:paragraph {"className":"pol-cycle-card__step"} -->
				<p class="pol-cycle-card__step">02</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Recuperación y proceso</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Acondicionamiento y transformación de materiales con respaldo de energía solar en planta.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"pol-cycle-card pol-reveal","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cycle-card pol-reveal">
				<!-- wp:paragraph {"className":"pol-cycle-card__step"} -->
				<p class="pol-cycle-card__step">03</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Materia prima</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Conversión en polietileno de baja densidad reciclado listo para líneas de extrusión.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"pol-cycle-card pol-reveal","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-cycle-card pol-reveal">
				<!-- wp:paragraph {"className":"pol-cycle-card__step"} -->
				<p class="pol-cycle-card__step">04</p>
				<!-- /wp:paragraph -->
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading">Producto funcional</h3>
				<!-- /wp:heading -->
				<!-- wp:paragraph -->
				<p>Bolsas, Súper Rollito y películas tubulares listas para operación comercial e industrial.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:polietisur/cta-band {"align":"full","eyebrow":"Abastecimiento responsable","title":"Conoce nuestras líneas fabricadas con PEBD reciclado","text":"Revisa las especificaciones de nuestras bolsas y películas plásticas o solicita una cotización directa para tu empresa.","primaryLabel":"Ver catálogo de productos","primaryUrl":"/productos/","primaryStyle":"pol-primary","secondaryMode":"link","secondaryLabel":"Solicita una cotización","secondaryUrl":"/contacto/","secondaryStyle":"pol-outline-light"} /-->
