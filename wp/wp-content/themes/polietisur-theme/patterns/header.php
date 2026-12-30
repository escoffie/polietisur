<?php
/**
 * Title: Encabezado Polietisur
 * Slug: polietisur/header
 * Categories: polietisur-chrome
 * Inserter: no
 */

$nav_refs      = get_option( 'polietisur_nav_refs', array() );
$header_nav_id = is_array( $nav_refs ) ? absint( $nav_refs['header'] ?? 0 ) : 0;
$site_logo_id  = absint( get_option( 'site_logo', 0 ) );
$logo_url      = esc_url( get_theme_file_uri( 'assets/images/logo-polietisur.png' ) );
$home_url      = esc_url( home_url( '/' ) );

$contacto_ids = get_posts(
	array(
		'post_type'      => 'page',
		'name'           => 'contacto',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	)
);
$contacto_url = ! empty( $contacto_ids ) ? get_permalink( (int) $contacto_ids[0] ) : home_url( '/contacto/' );
?>
<!-- wp:group {"className":"pol-header","lock":{"move":true,"remove":true},"layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-header">
	<!-- wp:group {"align":"wide","className":"pol-header__inner","lock":{"move":true,"remove":true},"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"center","flexWrap":"nowrap"}} -->
	<div class="wp-block-group alignwide pol-header__inner">
		<?php if ( $site_logo_id > 0 ) : ?>
			<!-- wp:site-logo {"width":188,"shouldSyncIcon":false,"className":"pol-brand","lock":{"move":true,"remove":true}} /-->
		<?php else : ?>
			<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","width":"188px","className":"pol-brand"} -->
			<figure class="wp-block-image size-full is-resized pol-brand"><a href="<?php echo $home_url; ?>" aria-label="Polietisur, ir al inicio"><img src="<?php echo $logo_url; ?>" alt="Polietisur" style="width:188px"/></a></figure>
			<!-- /wp:image -->
		<?php endif; ?>

		<!-- wp:group {"className":"pol-header__actions","lock":{"move":true,"remove":true},"layout":{"type":"flex","justifyContent":"right","verticalAlignment":"center","flexWrap":"nowrap"}} -->
		<div class="wp-block-group pol-header__actions">
			<?php if ( $header_nav_id > 0 ) : ?>
				<!-- wp:navigation {"ref":<?php echo $header_nav_id; ?>,"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"}} /-->
			<?php else : ?>
				<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"}} -->
					<!-- wp:navigation-link {"label":"Inicio","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Productos","url":"<?php echo esc_url( home_url( '/productos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Súper Rollito","url":"<?php echo esc_url( home_url( '/super-rollito/' ) ); ?>","kind":"custom","className":"pol-nav__link--rollito","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Sustentabilidad","url":"<?php echo esc_url( home_url( '/sustentabilidad/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Sectores","url":"<?php echo esc_url( home_url( '/sectores/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Nosotros","url":"<?php echo esc_url( home_url( '/nosotros/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
					<!-- wp:navigation-link {"label":"Solicita una cotización","url":"<?php echo esc_url( $contacto_url ); ?>","kind":"custom","className":"pol-nav__link--mobile-cta","isTopLevelLink":true} /-->
				<!-- /wp:navigation -->
			<?php endif; ?>

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-pol-primary"} -->
				<div class="wp-block-button is-style-pol-primary"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $contacto_url ); ?>">Solicita una cotización</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
