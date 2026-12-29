<?php
/**
 * Title: Pie de página Polietisur
 * Slug: polietisur/footer
 * Categories: polietisur-chrome
 * Inserter: no
 */

$logo_url = esc_url( get_theme_file_uri( 'assets/images/logo-polietisur.png' ) );
?>
<!-- wp:group {"tagName":"footer","className":"pol-footer","layout":{"type":"constrained"}} -->
<footer class="wp-block-group pol-footer">
	<!-- wp:columns {"align":"wide","className":"pol-footer__grid","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide pol-footer__grid">
		<!-- wp:column {"width":"40%"} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","width":"170px","className":"pol-footer__logo-plate"} -->
			<figure class="wp-block-image size-full is-resized pol-footer__logo-plate"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo $logo_url; ?>" alt="Polietisur" style="width:170px"/></a></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"pol-footer__tagline"} -->
			<p class="pol-footer__tagline">Fabricación mexicana de bolsas, películas plásticas y empaques flexibles desde Yucatán, con aprovechamiento de materiales reciclados y energía limpia.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Navegación</h3>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/productos/' ) ); ?>">Catálogo de productos</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>">Súper Rollito (Producto estrella)</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/sustentabilidad/' ) ); ?>">Sustentabilidad</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/sectores/' ) ); ?>">Sectores que atendemos</a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%"} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Atención y canales</h3>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/nosotros/' ) ); ?>">Nosotros</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>">Solicitar cotización</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="https://www.facebook.com/profile.php?id=61596699660494&amp;ref=1" target="_blank" rel="noopener noreferrer">Facebook oficial Polietisur ↗</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Teléfono / WhatsApp: <a href="tel:+529992183842">999 218 3842</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Correo de ventas: <a href="mailto:ventas@polietisur.com.mx">ventas@polietisur.com.mx</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Calle 29 #240, Kanasín, Yucatán</li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"pol-footer__bottom","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide pol-footer__bottom">
		<!-- wp:paragraph -->
		<p>© Polietisur · Fabricación de bolsas y empaques flexibles</p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph -->
		<p>Yucatán, México</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</footer>
<!-- /wp:group -->
