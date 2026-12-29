<?php
/**
 * Title: Pie de página Polietisur
 * Slug: polietisur/footer
 * Categories: polietisur-chrome
 * Inserter: no
 */

$nav_refs          = get_option( 'polietisur_nav_refs', array() );
$footer_nav_id     = is_array( $nav_refs ) ? absint( $nav_refs['footer_nav'] ?? 0 ) : 0;
$footer_company_id = is_array( $nav_refs ) ? absint( $nav_refs['footer_company'] ?? 0 ) : 0;
$site_logo_id      = absint( get_option( 'site_logo', 0 ) );
$logo_url          = esc_url( get_theme_file_uri( 'assets/images/logo-polietisur.png' ) );
?>
<!-- wp:group {"tagName":"footer","className":"pol-footer","lock":{"move":true,"remove":true},"layout":{"type":"constrained"}} -->
<footer class="wp-block-group pol-footer">
	<!-- wp:columns {"align":"wide","className":"pol-footer__grid","lock":{"move":true,"remove":true},"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50","top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide pol-footer__grid">
		<!-- wp:column {"width":"40%","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column" style="flex-basis:40%">
			<?php if ( $site_logo_id > 0 ) : ?>
				<!-- wp:site-logo {"width":170,"shouldSyncIcon":false,"className":"pol-footer__logo-plate"} /-->
			<?php else : ?>
				<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","width":"170px","className":"pol-footer__logo-plate"} -->
				<figure class="wp-block-image size-full is-resized pol-footer__logo-plate"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo $logo_url; ?>" alt="Polietisur" style="width:170px"/></a></figure>
				<!-- /wp:image -->
			<?php endif; ?>

			<!-- wp:paragraph {"className":"pol-footer__tagline"} -->
			<p class="pol-footer__tagline">Fabricación mexicana de bolsas, películas plásticas y empaques flexibles desde Yucatán, con aprovechamiento de materiales reciclados y energía limpia.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Navegación</h3>
			<!-- /wp:heading -->

			<?php if ( $footer_nav_id > 0 ) : ?>
				<!-- wp:navigation {"ref":<?php echo $footer_nav_id; ?>,"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->
			<?php else : ?>
				<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
					<!-- wp:navigation-link {"label":"Inicio","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Catálogo de productos","url":"<?php echo esc_url( home_url( '/productos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Súper Rollito (Producto estrella)","url":"<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Sustentabilidad","url":"<?php echo esc_url( home_url( '/sustentabilidad/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Sectores que atendemos","url":"<?php echo esc_url( home_url( '/sectores/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- /wp:navigation -->
			<?php endif; ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"30%","lock":{"move":true,"remove":true}} -->
		<div class="wp-block-column" style="flex-basis:30%">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Atención y canales</h3>
			<!-- /wp:heading -->

			<?php if ( $footer_company_id > 0 ) : ?>
				<!-- wp:navigation {"ref":<?php echo $footer_company_id; ?>,"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /-->
			<?php else : ?>
				<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} -->
					<!-- wp:navigation-link {"label":"Nosotros","url":"<?php echo esc_url( home_url( '/nosotros/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Solicitar cotización","url":"<?php echo esc_url( home_url( '/contacto/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- /wp:navigation -->
			<?php endif; ?>

			<!-- wp:group {"className":"pol-footer__contact-lines","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group pol-footer__contact-lines">
				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"polietisur/site-settings","args":{"key":"facebook_line"}}}}} -->
				<p><a href="https://www.facebook.com/profile.php?id=61596699660494&amp;ref=1" target="_blank" rel="noopener noreferrer">Facebook oficial Polietisur ↗</a></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"polietisur/site-settings","args":{"key":"phone_line"}}}}} -->
				<p>Teléfono / WhatsApp: <a href="tel:+529992183842">999 218 3842</a></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"polietisur/site-settings","args":{"key":"email_line"}}}}} -->
				<p>Correo de ventas: <a href="mailto:ventas@polietisur.com.mx">ventas@polietisur.com.mx</a></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"polietisur/site-settings","args":{"key":"address_short"}}}}} -->
				<p>Calle 29 #240, Kanasín, Yucatán</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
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
