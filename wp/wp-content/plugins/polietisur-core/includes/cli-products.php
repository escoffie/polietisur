<?php
/**
 * Idempotent WP-CLI seed command for Polietisur's 3 product lines and 6 official products.
 *
 * Usage:
 *   wp polietisur seed-products [--force]
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WP-CLI product catalog seeder.
 */
class Polietisur_CLI_Products {

	/**
	 * Seed the 3 `polietisur_line` terms and 6 `polietisur_product` entries idempotently.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Overwrite existing product titles, excerpts, metadata, terms, and featured images.
	 *
	 * @param array<int, string>    $args       Positional arguments.
	 * @param array<string, string> $assoc_args Associative flags.
	 */
	public function seed_products( array $args, array $assoc_args ): void {
		$force    = isset( $assoc_args['force'] );
		$term_ids = $this->seed_lines();
		$products = $this->get_product_definitions();

		foreach ( $products as $slug => $data ) {
			$existing_ids = get_posts(
				array(
					'post_type'      => 'polietisur_product',
					'name'           => $slug,
					'post_status'    => 'any',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
				)
			);
			$existing_id  = ! empty( $existing_ids ) ? (int) $existing_ids[0] : 0;

			if ( $existing_id > 0 && ! $force ) {
				WP_CLI::log( sprintf( 'Product "%s" already exists (ID %d); preserved edits.', $slug, $existing_id ) );
				continue;
			}

			$post_args = array(
				'post_type'    => 'polietisur_product',
				'post_name'    => $slug,
				'post_title'   => $data['title'],
				'post_excerpt' => $data['excerpt'],
				'post_content' => $data['content'],
				'post_status'  => 'publish',
				'menu_order'   => $data['menu_order'],
			);

			if ( $existing_id > 0 ) {
				$post_args['ID'] = $existing_id;
				$product_id      = wp_update_post( $post_args, true );
				$verb            = 'Updated';
			} else {
				$product_id = wp_insert_post( $post_args, true );
				$verb       = 'Created';
			}

			if ( is_wp_error( $product_id ) ) {
				WP_CLI::error( sprintf( 'Failed to save product "%s": %s', $slug, $product_id->get_error_message() ) );
			}

			$product_id = (int) $product_id;

			// Hierarchical taxonomies require integer term IDs for wp_set_post_terms().
			if ( isset( $term_ids[ $data['line'] ] ) ) {
				wp_set_post_terms( $product_id, array( (int) $term_ids[ $data['line'] ] ), 'polietisur_line', false );
			}

			foreach ( $data['meta'] as $meta_key => $meta_value ) {
				update_post_meta( $product_id, $meta_key, $meta_value );
			}

			if ( ! empty( $data['image'] ) ) {
				$att_id = $this->ensure_seed_image( $data['image'], $data['image_alt'] );
				if ( $att_id > 0 ) {
					set_post_thumbnail( $product_id, $att_id );
				}
			} elseif ( $force ) {
				delete_post_thumbnail( $product_id );
			}

			WP_CLI::log( sprintf( '%s product "%s" (ID %d).', $verb, $slug, $product_id ) );
		}

		flush_rewrite_rules();
		WP_CLI::success( 'Polietisur product catalog seeded cleanly.' );
	}

	/**
	 * Seed the 3 product line taxonomy terms with deterministic display order.
	 *
	 * @return array<string, int> Map of term slug => term_id.
	 */
	private function seed_lines(): array {
		$lines = array(
			'super-rollito'       => array(
				'name'  => 'Súper Rollito',
				'order' => 10,
			),
			'bolsas-granel'       => array(
				'name'  => 'Bolsas por bulto',
				'order' => 20,
			),
			'pelicula-industrial' => array(
				'name'  => 'Rollo tubular',
				'order' => 30,
			),
		);

		$term_ids = array();

		foreach ( $lines as $slug => $data ) {
			$existing = term_exists( $slug, 'polietisur_line' );
			if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
				$term_id = (int) $existing['term_id'];
			} elseif ( is_int( $existing ) || is_string( $existing ) ) {
				$term_id = (int) $existing;
			} else {
				$inserted = wp_insert_term( $data['name'], 'polietisur_line', array( 'slug' => $slug ) );
				if ( is_wp_error( $inserted ) ) {
					WP_CLI::error( sprintf( 'Failed to create line term "%s": %s', $slug, $inserted->get_error_message() ) );
				}
				$term_id = (int) $inserted['term_id'];
				WP_CLI::log( sprintf( 'Created product line "%s" (term ID %d).', $slug, $term_id ) );
			}

			update_term_meta( $term_id, 'polietisur_line_order', (int) $data['order'] );
			$term_ids[ $slug ] = $term_id;
		}

		return $term_ids;
	}

	/**
	 * Import a bundled seed image into Media Library once (keyed by _wp_attached_file).
	 *
	 * @param string $filename Image basename inside assets/seed-images/.
	 * @param string $alt_text Alt text stored on attachment.
	 * @return int Attachment ID, or 0 on failure.
	 */
	private function ensure_seed_image( string $filename, string $alt_text ): int {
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
						'value'   => $filename,
						'compare' => 'LIKE',
					),
				),
			)
		);

		if ( ! empty( $existing ) ) {
			return (int) $existing[0];
		}

		$source_path = POLIETISUR_CORE_DIR . 'assets/seed-images/' . $filename;
		if ( ! file_exists( $source_path ) ) {
			WP_CLI::warning( 'Seed image missing: ' . $source_path );
			return 0;
		}

		$bits = file_get_contents( $source_path );
		if ( false === $bits ) {
			WP_CLI::warning( 'Could not read seed image: ' . $source_path );
			return 0;
		}

		$upload = wp_upload_bits( $filename, null, $bits );
		if ( ! empty( $upload['error'] ) ) {
			WP_CLI::warning( 'Failed to upload seed image: ' . $upload['error'] );
			return 0;
		}

		$filetype = wp_check_filetype( $upload['file'], null );
		$att_id   = wp_insert_attachment(
			array(
				'post_mime_type' => $filetype['type'] ?: 'image/png',
				'post_title'     => sanitize_text_field( pathinfo( $filename, PATHINFO_FILENAME ) ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			),
			$upload['file']
		);

		if ( is_wp_error( $att_id ) || ! $att_id ) {
			WP_CLI::warning( 'Failed to register attachment for ' . $filename );
			return 0;
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $att_id, $upload['file'] );
		wp_update_attachment_metadata( $att_id, $metadata );
		update_post_meta( $att_id, '_wp_attachment_image_alt', $alt_text );

		return (int) $att_id;
	}

	/**
	 * Official Polietisur 6-product catalog definitions matching wiki/products.md & prototype/productos.html.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	private function get_product_definitions(): array {
		return array(
			'super-rollito-negro'  => array(
				'title'      => 'Bolsa para basura en rollo sello estrella (Súper Rollito)',
				'excerpt'    => 'Contiene, recolecta y traslada residuos con manejo discreto. Sus 6 sellos que forman una estrella hacen que se adapte al fondo del bote, distribuya el peso y ayude a contener líquidos.',
				'content'    => '',
				'menu_order' => 10,
				'line'       => 'super-rollito',
				'image'      => 'rollito-60x90-negro.png',
				'image_alt'  => 'Bolsa para basura en rollo sello estrella Súper Rollito color negro',
				'meta'       => array(
					'_pol_sku'                 => 'SR-NEGRO',
					'_pol_material'            => 'PEBD 100% reciclado, pigmentado negro',
					'_pol_dimensions_label'    => 'Medidas',
					'_pol_dimensions'          => '60×90 cm (20/rollo) · 90×120 cm (10/rollo)',
					'_pol_pack_label'          => 'Presentación',
					'_pol_pack_qty'            => '20 rollos por bulto',
					'_pol_variants_summary'    => '60x90 (20/rollo), 90x120 (10/rollo)',
					'_pol_quote_slug'          => 'super-rollito-negro',
					'_pol_secondary_cta_type'  => 'detail',
					'_pol_secondary_cta_url'   => '/super-rollito/',
					'_pol_secondary_cta_label' => 'Ver detalle',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Súper Rollito negro en rollo sello estrella.',
					'_pol_placeholder_note'    => '',
				),
			),
			'super-rollito-dorado' => array(
				'title'      => 'Bolsa dorada en rollo sello estrella oxo biodegradable (Súper Rollito)',
				'excerpt'    => 'Ideal para hoteles y restaurantes. Permite identificar el contenido a simple vista y facilita la labor de limpieza en habitaciones, baños y áreas comunes. Sus 6 sellos que forman una estrella hacen que se adapte al fondo del bote, distribuya el peso y ayude a contener líquidos.',
				'content'    => '',
				'menu_order' => 20,
				'line'       => 'super-rollito',
				'image'      => 'rollito-60x90-dorado.png',
				'image_alt'  => 'Bolsa dorada en rollo sello estrella oxo biodegradable Súper Rollito',
				'meta'       => array(
					'_pol_sku'                 => 'SR-DORADO',
					'_pol_material'            => 'PEBD 100% reciclado + aditivos oxo-biodegradables*',
					'_pol_dimensions_label'    => 'Medidas',
					'_pol_dimensions'          => '60×90 cm (20/rollo) · 90×120 cm (10/rollo)',
					'_pol_pack_label'          => 'Presentación',
					'_pol_pack_qty'            => '20 rollos por bulto',
					'_pol_variants_summary'    => '60x90 (20/rollo), 90x120 (10/rollo)',
					'_pol_quote_slug'          => 'super-rollito-dorado',
					'_pol_secondary_cta_type'  => 'detail',
					'_pol_secondary_cta_url'   => '/super-rollito/',
					'_pol_secondary_cta_label' => 'Ver detalle',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Súper Rollito dorado oxo biodegradable.',
					'_pol_placeholder_note'    => '',
				),
			),
			'bolsa-negra'          => array(
				'title'      => 'Bolsa negra o azul para basura reciclada',
				'excerpt'    => 'Contención, recolección y traslado de residuos en hogares, comercios, oficinas, jardinería y uso rudo. Disponible en pigmento negro o azul para ocultar el contenido de forma discreta.',
				'content'    => '',
				'menu_order' => 30,
				'line'       => 'bolsas-granel',
				'image'      => '',
				'image_alt'  => '',
				'meta'       => array(
					'_pol_sku'                 => 'BOL-NEG-25',
					'_pol_material'            => 'PEBD 100% reciclado, pigmentada negro o azul',
					'_pol_dimensions_label'    => 'Medidas',
					'_pol_dimensions'          => '60×90 cm · 75×90 cm · 90×120 cm',
					'_pol_pack_label'          => 'Presentación',
					'_pol_pack_qty'            => '25 kg por bulto',
					'_pol_variants_summary'    => '60x90, 75x90, 90x120',
					'_pol_quote_slug'          => 'bolsa-negra',
					'_pol_secondary_cta_type'  => 'whatsapp',
					'_pol_secondary_cta_url'   => '',
					'_pol_secondary_cta_label' => 'WhatsApp',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Bolsa negra o azul para basura reciclada (bulto 25 kg).',
					'_pol_placeholder_note'    => 'Presentación en paquete / bulto de 25 kg · Material por entregar por el cliente',
				),
			),
			'bolsa-dorada'         => array(
				'title'      => 'Bolsa dorada',
				'excerpt'    => 'Recolección y traslado de residuos en hoteles y restaurantes. Permite identificar el contenido a simple vista y agiliza la limpieza en habitaciones y áreas comunes.',
				'content'    => '',
				'menu_order' => 40,
				'line'       => 'bolsas-granel',
				'image'      => '',
				'image_alt'  => '',
				'meta'       => array(
					'_pol_sku'                 => 'BOL-DOR-25',
					'_pol_material'            => 'PEBD 100% reciclado, tono dorado',
					'_pol_dimensions_label'    => 'Medidas',
					'_pol_dimensions'          => '60×90 cm · 75×90 cm · 90×120 cm',
					'_pol_pack_label'          => 'Presentación',
					'_pol_pack_qty'            => '25 kg por bulto',
					'_pol_variants_summary'    => '60x90, 75x90, 90x120',
					'_pol_quote_slug'          => 'bolsa-dorada',
					'_pol_secondary_cta_type'  => 'whatsapp',
					'_pol_secondary_cta_url'   => '',
					'_pol_secondary_cta_label' => 'WhatsApp',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Bolsa dorada (bulto 25 kg).',
					'_pol_placeholder_note'    => 'Presentación en paquete / bulto de 25 kg · Material por entregar por el cliente',
				),
			),
			'bolsa-natural'        => array(
				'title'      => 'Bolsa natural',
				'excerpt'    => 'Empaque grado alimenticio y para la industria textil, agroindustria, lavanderías, hoteles, almacenes y artículos voluminosos, entre otros. Su transparencia permite identificar el contenido que lleva dentro.',
				'content'    => '',
				'menu_order' => 50,
				'line'       => 'bolsas-granel',
				'image'      => '',
				'image_alt'  => '',
				'meta'       => array(
					'_pol_sku'                 => 'BOL-NAT-25',
					'_pol_material'            => 'PEBD virgen 100%, acabado natural',
					'_pol_dimensions_label'    => 'Medidas',
					'_pol_dimensions'          => '60×90 cm · 75×90 cm · 90×120 cm',
					'_pol_pack_label'          => 'Presentación',
					'_pol_pack_qty'            => '25 kg por bulto',
					'_pol_variants_summary'    => '60x90, 75x90, 90x120',
					'_pol_quote_slug'          => 'bolsa-natural',
					'_pol_secondary_cta_type'  => 'whatsapp',
					'_pol_secondary_cta_url'   => '',
					'_pol_secondary_cta_label' => 'WhatsApp',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Bolsa natural virgen (bulto 25 kg).',
					'_pol_placeholder_note'    => 'Presentación en paquete / bulto de 25 kg · Material por entregar por el cliente',
				),
			),
			'rollo-tubular'        => array(
				'title'      => 'Rollo tubular',
				'excerpt'    => 'Película plástica abierta por 1 lado para barrera de humedad en cimientos y pisos, cobertura en obra o pintura, barreras de privacidad, jardinería y fleteras.',
				'content'    => '',
				'menu_order' => 60,
				'line'       => 'pelicula-industrial',
				'image'      => 'producto-rollo-tubular.png',
				'image_alt'  => 'Rollo tubular de película de polietileno negro abierto por un lado para uso industrial y construcción',
				'meta'       => array(
					'_pol_sku'                 => 'ROL-TUB-50',
					'_pol_material'            => 'PEBD 100% reciclado o virgen (negro o transparente)',
					'_pol_dimensions_label'    => 'Anchos',
					'_pol_dimensions'          => 'Desde 75 cm (abre a 150 cm) hasta 300 cm (abre a 600 cm)',
					'_pol_pack_label'          => 'Peso aprox.',
					'_pol_pack_qty'            => '50 kg por rollo',
					'_pol_variants_summary'    => '75-300 cm (abre 150-600 cm)',
					'_pol_quote_slug'          => 'rollo-tubular',
					'_pol_secondary_cta_type'  => 'whatsapp',
					'_pol_secondary_cta_url'   => '',
					'_pol_secondary_cta_label' => 'WhatsApp',
					'_pol_whatsapp_text'       => 'Hola Polietisur, me interesa cotizar Rollo tubular.',
					'_pol_placeholder_note'    => '',
				),
			),
		);
	}
}

WP_CLI::add_command( 'polietisur seed-products', array( new Polietisur_CLI_Products(), 'seed_products' ) );
