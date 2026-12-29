<?php
/**
 * Title: Destacado Súper Rollito
 * Slug: polietisur/super-rollito-spotlight
 * Categories: polietisur
 */

$rollito_logo = esc_url( get_theme_file_uri( 'assets/images/logo-super-rollito.png' ) );
$rollito_duo  = esc_url( get_theme_file_uri( 'assets/images/rollito-60x90-duo.png' ) );
?>
<!-- wp:group {"className":"pol-section pol-rollito-band","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-section pol-rollito-band" id="super-rollito-destacado">
	<!-- wp:group {"align":"wide","className":"pol-rollito-grid","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide pol-rollito-grid">
		<!-- wp:group {"className":"pol-rollito-copy pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-rollito-copy pol-reveal">
			<!-- wp:group {"className":"pol-rollito-brand-lockup","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-rollito-brand-lockup">
				<!-- wp:group {"className":"pol-rollito-brand-lockup__badge","layout":{"type":"default"}} -->
				<div class="wp-block-group pol-rollito-brand-lockup__badge">
					<!-- wp:image {"sizeSlug":"full"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo $rollito_logo; ?>" alt="Súper Rollito Bolsas de Basura"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph {"className":"pol-eyebrow pol-eyebrow\u002d\u002ddark"} -->
				<p class="pol-eyebrow pol-eyebrow--dark">Marca estrella Polietisur</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading">Súper Rollito: bolsa en rollo con sello estrella para comercio, hotelería y hogar</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p>Diseñada para facilitar el manejo diario de residuos con máxima practicidad. Disponible en versión <strong>Negra 100% reciclada</strong> para manejo discreto y <strong>Dorada Oxo-Biodegradable</strong> ideal para cuartos, baños y áreas comunes en hoteles y restaurantes.</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"pol-rollito-highlights","layout":{"type":"default"}} -->
			<div class="wp-block-group pol-rollito-highlights">
				<!-- wp:paragraph {"className":"pol-rollito-highlight"} -->
				<p class="pol-rollito-highlight"><strong>6 sellos en forma de estrella</strong>Hacen que se adapte al fondo del bote, distribuya el peso y ayude a contener líquidos.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"pol-rollito-highlight"} -->
				<p class="pol-rollito-highlight"><strong>2 medidas clave</strong>60×90 cm (20 bolsas/rollo) y 90×120 cm (10 bolsas/rollo).</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"pol-rollito-highlight"} -->
				<p class="pol-rollito-highlight"><strong>Presentación mayoreo</strong>Bultos de 20 rollos listos para distribuidores y operación institucional.</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"pol-rollito-highlight"} -->
				<p class="pol-rollito-highlight"><strong>100% PEBD reciclado</strong>Fabricación responsable con polietileno de baja densidad recuperado.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-pol-rollito"} -->
				<div class="wp-block-button is-style-pol-rollito"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>">Explorar línea Súper Rollito</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-pol-outline-light"} -->
				<div class="wp-block-button is-style-pol-outline-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/?producto=super-rollito-negro' ) ); ?>">Cotizar bultos de 20 rollos</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"pol-rollito-stage pol-reveal","layout":{"type":"default"}} -->
		<div class="wp-block-group pol-rollito-stage pol-reveal">
			<!-- wp:image {"sizeSlug":"full","className":"pol-rollito-stage__img"} -->
			<figure class="wp-block-image size-full pol-rollito-stage__img"><img src="<?php echo $rollito_duo; ?>" alt="Presentaciones Súper Rollito dorado y negro 60x90 cm con 20 piezas por rollo"/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"pol-rollito-stage__meta","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"}} -->
			<div class="wp-block-group pol-rollito-stage__meta">
				<!-- wp:paragraph {"className":"pol-spec-pill"} -->
				<p class="pol-spec-pill">60 × 90 cm · 20 bolsas/rollo</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"pol-spec-pill pol-spec-pill\u002d\u002dblue"} -->
				<p class="pol-spec-pill pol-spec-pill--blue">90 × 120 cm · 10 bolsas/rollo</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
