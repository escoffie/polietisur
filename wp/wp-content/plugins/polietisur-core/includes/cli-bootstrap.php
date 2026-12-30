<?php
/**
 * Idempotent WP-CLI bootstrap command for Polietisur FSE base site structure.
 *
 * Usage:
 *   wp polietisur bootstrap-site [--force-content] [--force-menus]
 *
 * Creates the 7 starter pages, sets static front page, removes default WP sample
 * content, imports logo-polietisur.png as native site_logo, creates 3 real
 * `wp_navigation` menus in DB, and seeds default contact settings.
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WP-CLI commands for Polietisur site provisioning.
 */
class Polietisur_CLI_Bootstrap {

	/**
	 * Provision base pages, front page, site logo, wp_navigation menus, and settings.
	 *
	 * @subcommand bootstrap-site
	 *
	 * ## OPTIONS
	 *
	 * [--force-content]
	 * : Overwrite existing page content for the 7 starter pages.
	 *
	 * [--force-menus]
	 * : Overwrite existing wp_navigation menu items.
	 *
	 * @param array<int, string>    $args       Positional arguments.
	 * @param array<string, string> $assoc_args Associative flags.
	 */
	public function bootstrap_site( array $args, array $assoc_args ): void {
		$force_content = isset( $assoc_args['force-content'] );
		$force_menus   = isset( $assoc_args['force-menus'] );

		$page_ids = $this->seed_pages( $force_content );

		if ( ! empty( $page_ids['inicio'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_ids['inicio'] );
			WP_CLI::log( sprintf( 'Front page set to "Inicio" (ID %d).', $page_ids['inicio'] ) );
		}

		$this->cleanup_sample_content();

		$logo_id = $this->ensure_site_logo();
		if ( $logo_id > 0 ) {
			WP_CLI::log( sprintf( 'Site logo configured (attachment ID %d).', $logo_id ) );
		}

		$nav_refs = $this->seed_navigation_menus( $page_ids, $force_menus );
		update_option( 'polietisur_nav_refs', $nav_refs );
		WP_CLI::log( 'Navigation menu refs stored in option `polietisur_nav_refs`.' );

		if ( false === get_option( 'polietisur_site_settings', false ) ) {
			update_option( 'polietisur_site_settings', polietisur_get_site_settings_defaults() );
			WP_CLI::log( 'Default `polietisur_site_settings` option initialized.' );
		}

		flush_rewrite_rules();
		WP_CLI::success( 'Polietisur base FSE site bootstrapped cleanly.' );
	}

	/**
	 * Load a theme pattern PHP file and return its rendered Gutenberg block markup.
	 *
	 * @param string $slug Pattern filename without extension inside patterns/.
	 * @return string
	 */
	private function load_theme_pattern( string $slug ): string {
		$path = get_theme_file_path( 'patterns/' . $slug . '.php' );
		if ( ! file_exists( $path ) ) {
			WP_CLI::warning( sprintf( 'Theme pattern not found: %s', $path ) );
			return '';
		}

		ob_start();
		include $path;
		return trim( (string) ob_get_clean() );
	}

	/**
	 * Build valid native Gutenberg starter markup for an inner page header.
	 *
	 * @param string $eyebrow     Section eyebrow label.
	 * @param string $heading     H1 heading text.
	 * @param string $lead        Introductory paragraph.
	 * @param string $crumb_label Optional breadcrumb current-page label.
	 * @return string
	 */
	private function build_page_head_blocks( string $eyebrow, string $heading, string $lead, string $crumb_label = '' ): string {
		$eyebrow_esc = esc_html( $eyebrow );
		$heading_esc = esc_html( $heading );
		$lead_esc    = esc_html( $lead );
		$home_url    = esc_url( home_url( '/' ) );
		$crumb_block = '';

		if ( '' !== $crumb_label ) {
			$crumb_esc   = esc_html( $crumb_label );
			$crumb_block = <<<HTML
		<!-- wp:paragraph {"className":"pol-breadcrumb pol-breadcrumb\u002d\u002dlight"} -->
		<p class="pol-breadcrumb pol-breadcrumb--light"><a href="{$home_url}">Polietisur</a> / {$crumb_esc}</p>
		<!-- /wp:paragraph -->

HTML;
		}

		return <<<HTML
<!-- wp:group {"className":"pol-page-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group pol-page-head">
	<!-- wp:group {"align":"wide","className":"pol-page-head__inner","layout":{"type":"flex","orientation":"vertical","alignItems":"flex-start"}} -->
	<div class="wp-block-group alignwide pol-page-head__inner">
{$crumb_block}		<!-- wp:paragraph {"className":"pol-eyebrow"} -->
		<p class="pol-eyebrow">{$eyebrow_esc}</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading">{$heading_esc}</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p>{$lead_esc}</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
HTML;
	}

	/**
	 * Find a post ID strictly by post_type and post_name (avoids get_page_by_path() attachment collisions).
	 *
	 * @param string $post_type Post type slug.
	 * @param string $slug      Exact post_name.
	 * @return int
	 */
	private function find_post_id_by_slug( string $post_type, string $slug ): int {
		$ids = get_posts(
			array(
				'post_type'      => $post_type,
				'name'           => $slug,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		return ! empty( $ids ) ? (int) $ids[0] : 0;
	}

	/**
	 * Seed the 7 approved Polietisur site pages idempotently.
	 *
	 * @param bool $force_content Overwrite post_content when true.
	 * @return array<string, int>
	 */
	private function seed_pages( bool $force_content ): array {
		$pages = array(
			'inicio'          => array(
				'title'   => 'Inicio',
				'order'   => 1,
				'content' => implode(
					"\n\n",
					array_filter(
						array(
							$this->load_theme_pattern( 'hero-editorial' ),
							$this->load_theme_pattern( 'super-rollito-spotlight' ),
							$this->load_theme_pattern( 'home-overview' ),
							$this->load_theme_pattern( 'cta-band' ),
						)
					)
				),
			),
			'productos'       => array(
				'title'   => 'Productos',
				'order'   => 2,
				'crumb'   => 'Productos',
				'eyebrow' => 'Catálogo informativo',
				'heading' => 'Nuestros productos',
				'lead'    => 'Fabricamos bolsas y películas plásticas para distintas necesidades de almacenamiento, manejo y protección de materiales. Consulta especificaciones, medidas y presentaciones por bulto o rollo.',
				'append'  => "\n\n<!-- wp:polietisur/product-catalog /-->",
			),
			'super-rollito'   => array(
				'title'   => 'Súper Rollito',
				'order'   => 3,
				'content' => implode(
					"\n\n",
					array_filter(
						array(
							'<!-- wp:polietisur/super-rollito-showcase {"align":"full"} /-->',
							$this->load_theme_pattern( 'super-rollito-starseal' ),
						)
					)
				),
			),
			'sustentabilidad' => array(
				'title'   => 'Sustentabilidad',
				'order'   => 4,
				'crumb'   => 'Sustentabilidad',
				'eyebrow' => 'Sustentabilidad y economía circular',
				'heading' => 'Producción con una visión responsable',
				'lead'    => 'Aprovechamos residuos plásticos como materia prima para elaborar productos de utilidad industrial y comercial, e impulsamos nuestras operaciones en Yucatán con energías limpias para reducir el impacto ambiental.',
				'append'  => "\n\n" . $this->load_theme_pattern( 'sustainability-section' ),
			),
			'sectores'        => array(
				'title'   => 'Sectores',
				'order'   => 5,
				'crumb'   => 'Sectores',
				'eyebrow' => 'Aplicaciones B2B',
				'heading' => 'Sectores que atendemos',
				'lead'    => 'Nuestras bolsas y películas plásticas se adaptan a distintas actividades comerciales, turísticas e industriales de acuerdo con las especificaciones requeridas.',
				'append'  => "\n\n" . $this->load_theme_pattern( 'sectors-grid' ),
			),
			'nosotros'        => array(
				'title'   => 'Nosotros',
				'order'   => 6,
				'content' => $this->load_theme_pattern( 'nosotros-sections' ),
			),
			'contacto'        => array(
				'title'   => 'Contacto',
				'order'   => 7,
				'crumb'   => 'Contacto',
				'eyebrow' => 'Atención comercial',
				'heading' => '¿Buscas un proveedor de bolsas o películas plásticas?',
				'lead'    => 'Estamos listos para conocer las necesidades de tu empresa. Compártenos medidas, calibre aproximado, presentación y cantidades para cotizar con precisión.',
				'append'  => "\n\n<!-- wp:polietisur/quote-form /-->",
			),
		);

		$page_ids = array();

		foreach ( $pages as $slug => $data ) {
			$existing_id = $this->find_post_id_by_slug( 'page', $slug );
			$content     = isset( $data['content'] )
				? (string) $data['content']
				: $this->build_page_head_blocks( $data['eyebrow'], $data['heading'], $data['lead'], $data['crumb'] ?? '' ) . ( $data['append'] ?? '' );

			if ( $existing_id > 0 ) {
				$page_ids[ $slug ] = $existing_id;
				if ( $force_content ) {
					wp_update_post(
						array(
							'ID'           => $existing_id,
							'post_title'   => $data['title'],
							'post_content' => $content,
							'post_status'  => 'publish',
							'menu_order'   => $data['order'],
						)
					);
					WP_CLI::log( sprintf( 'Updated starter content for page "%s" (ID %d).', $slug, $existing_id ) );
				} else {
					WP_CLI::log( sprintf( 'Page "%s" already exists (ID %d); preserved content.', $slug, $existing_id ) );
				}
				continue;
			}

			$new_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_name'    => $slug,
					'post_title'   => $data['title'],
					'post_content' => $content,
					'post_status'  => 'publish',
					'menu_order'   => $data['order'],
				),
				true
			);

			if ( is_wp_error( $new_id ) ) {
				WP_CLI::error( sprintf( 'Failed to create page "%s": %s', $slug, $new_id->get_error_message() ) );
			}

			$page_ids[ $slug ] = (int) $new_id;
			WP_CLI::log( sprintf( 'Created page "%s" (ID %d).', $slug, $new_id ) );
		}

		return $page_ids;
	}

	/**
	 * Remove default WordPress sample page, hello-world post, and auto-created orphan navigation menu if present.
	 */
	private function cleanup_sample_content(): void {
		foreach ( array( 'sample-page', 'pagina-de-ejemplo' ) as $page_slug ) {
			$id = $this->find_post_id_by_slug( 'page', $page_slug );
			if ( $id > 0 ) {
				wp_delete_post( $id, true );
				WP_CLI::log( sprintf( 'Deleted default sample page "%s" (ID %d).', $page_slug, $id ) );
			}
		}

		foreach ( array( 'hello-world', 'hola-mundo' ) as $post_slug ) {
			$id = $this->find_post_id_by_slug( 'post', $post_slug );
			if ( $id > 0 ) {
				wp_delete_post( $id, true );
				WP_CLI::log( sprintf( 'Deleted default sample post "%s" (ID %d).', $post_slug, $id ) );
			}
		}

		$orphan_nav_id = $this->find_post_id_by_slug( 'wp_navigation', 'navigation' );
		if ( $orphan_nav_id > 0 ) {
			wp_delete_post( $orphan_nav_id, true );
			WP_CLI::log( sprintf( 'Deleted orphan auto-generated menu "navigation" (ID %d).', $orphan_nav_id ) );
		}
	}

	/**
	 * Import logo-polietisur.png into the Media Library once and assign it as site_logo.
	 *
	 * @return int Attachment ID, or 0 on failure.
	 */
	private function ensure_site_logo(): int {
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array(
					array(
						'key'     => '_wp_attached_file',
						'value'   => 'logo-polietisur.png',
						'compare' => 'LIKE',
					),
				),
			)
		);

		if ( ! empty( $existing ) ) {
			$attachment_id = (int) $existing[0];
			update_option( 'site_logo', $attachment_id );
			return $attachment_id;
		}

		$source_path = get_theme_file_path( 'assets/images/logo-polietisur.png' );
		if ( ! file_exists( $source_path ) ) {
			WP_CLI::warning( 'Theme logo not found at: ' . $source_path );
			return 0;
		}

		$bits = file_get_contents( $source_path );
		if ( false === $bits ) {
			WP_CLI::warning( 'Could not read logo file: ' . $source_path );
			return 0;
		}

		$upload = wp_upload_bits( 'logo-polietisur.png', null, $bits );
		if ( ! empty( $upload['error'] ) ) {
			WP_CLI::warning( 'Failed to upload logo: ' . $upload['error'] );
			return 0;
		}

		$filetype = wp_check_filetype( $upload['file'], null );
		$att_id   = wp_insert_attachment(
			array(
				'post_mime_type' => $filetype['type'] ?: 'image/png',
				'post_title'     => 'Logo Polietisur',
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$upload['file']
		);

		if ( is_wp_error( $att_id ) || ! $att_id ) {
			WP_CLI::warning( 'Failed to register logo attachment.' );
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $att_id, $upload['file'] );
		wp_update_attachment_metadata( $att_id, $metadata );
		update_post_meta( $att_id, '_wp_attachment_image_alt', 'Polietisur' );
		update_option( 'site_logo', (int) $att_id );

		return (int) $att_id;
	}

	/**
	 * Build a `wp:navigation-link` block linked to a real page ID.
	 *
	 * @param string $label      Display text.
	 * @param int    $page_id    Target page ID.
	 * @param string $class_name Optional CSS class name.
	 * @return string
	 */
	private function build_nav_link_block( string $label, int $page_id, string $class_name = '' ): string {
		$attrs = array(
			'label'          => $label,
			'type'           => 'page',
			'id'             => $page_id,
			'url'            => get_permalink( $page_id ),
			'kind'           => 'post-type',
			'isTopLevelLink' => true,
		);

		if ( '' !== $class_name ) {
			$attrs['className'] = $class_name;
		}

		return '<!-- wp:navigation-link ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->';
	}

	/**
	 * Create or preserve the 3 editable `wp_navigation` menus in database.
	 *
	 * @param array<string, int> $page_ids    Map of page slug => post ID.
	 * @param bool               $force_menus Overwrite existing menu content when true.
	 * @return array<string, int>
	 */
	private function seed_navigation_menus( array $page_ids, bool $force_menus ): array {
		$menus = array(
			'header'         => array(
				'slug'  => 'menu-principal',
				'title' => 'Menú Principal',
				'items' => array(
					array( 'label' => 'Inicio', 'slug' => 'inicio' ),
					array( 'label' => 'Productos', 'slug' => 'productos' ),
					array( 'label' => 'Súper Rollito', 'slug' => 'super-rollito', 'className' => 'pol-nav__link--rollito' ),
					array( 'label' => 'Sustentabilidad', 'slug' => 'sustentabilidad' ),
					array( 'label' => 'Sectores', 'slug' => 'sectores' ),
					array( 'label' => 'Nosotros', 'slug' => 'nosotros' ),
					array( 'label' => 'Solicita una cotización', 'slug' => 'contacto', 'className' => 'pol-nav__link--mobile-cta' ),
				),
			),
			'footer_nav'     => array(
				'slug'  => 'menu-pie-navegacion',
				'title' => 'Pie · Navegación',
				'items' => array(
					array( 'label' => 'Inicio', 'slug' => 'inicio' ),
					array( 'label' => 'Catálogo de productos', 'slug' => 'productos' ),
					array( 'label' => 'Súper Rollito (Producto estrella)', 'slug' => 'super-rollito' ),
					array( 'label' => 'Sustentabilidad', 'slug' => 'sustentabilidad' ),
					array( 'label' => 'Sectores que atendemos', 'slug' => 'sectores' ),
				),
			),
			'footer_company' => array(
				'slug'  => 'menu-pie-empresa',
				'title' => 'Pie · Empresa',
				'items' => array(
					array( 'label' => 'Nosotros', 'slug' => 'nosotros' ),
					array( 'label' => 'Solicitar cotización', 'slug' => 'contacto' ),
				),
			),
		);

		$refs = array();

		foreach ( $menus as $ref_key => $menu ) {
			$lines = array();
			foreach ( $menu['items'] as $item ) {
				$pid = $page_ids[ $item['slug'] ] ?? 0;
				if ( $pid > 0 ) {
					$lines[] = $this->build_nav_link_block( $item['label'], $pid, $item['className'] ?? '' );
				}
			}
			$content = implode( "\n", $lines );

			$existing_id = $this->find_post_id_by_slug( 'wp_navigation', $menu['slug'] );
			if ( $existing_id > 0 ) {
				$refs[ $ref_key ] = $existing_id;
				$existing_content = trim( (string) get_post_field( 'post_content', $existing_id ) );
				if ( $force_menus || '' === $existing_content ) {
					wp_update_post(
						array(
							'ID'           => $existing_id,
							'post_title'   => $menu['title'],
							'post_content' => $content,
							'post_status'  => 'publish',
						)
					);
					WP_CLI::log( sprintf( 'Updated menu "%s" (ID %d).', $menu['slug'], $existing_id ) );
				} else {
					WP_CLI::log( sprintf( 'Menu "%s" already exists (ID %d); preserved edits.', $menu['slug'], $existing_id ) );
				}
				continue;
			}

			$new_id = wp_insert_post(
				array(
					'post_type'    => 'wp_navigation',
					'post_name'    => $menu['slug'],
					'post_title'   => $menu['title'],
					'post_content' => $content,
					'post_status'  => 'publish',
				),
				true
			);

			if ( is_wp_error( $new_id ) ) {
				WP_CLI::error( sprintf( 'Failed to create menu "%s": %s', $menu['slug'], $new_id->get_error_message() ) );
			}

			$refs[ $ref_key ] = (int) $new_id;
			WP_CLI::log( sprintf( 'Created menu "%s" (ID %d).', $menu['slug'], $new_id ) );
		}

		return $refs;
	}
}

WP_CLI::add_command( 'polietisur', 'Polietisur_CLI_Bootstrap' );
