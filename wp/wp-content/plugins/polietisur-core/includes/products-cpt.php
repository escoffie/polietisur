<?php
/**
 * Product CPT (`polietisur_product`), taxonomy (`polietisur_line`), structured metadata,
 * Gutenberg-compatible meta box, admin list columns, and Block Bindings API source.
 *
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the schema definition for structured product post meta.
 *
 * @return array<string, array<string, string>>
 */
function polietisur_get_product_meta_fields(): array {
	return array(
		'_pol_sku'                 => array(
			'label'   => 'SKU',
			'default' => '',
		),
		'_pol_material'            => array(
			'label'   => 'Material',
			'default' => '',
		),
		'_pol_dimensions_label'    => array(
			'label'   => 'Etiqueta de medidas',
			'default' => 'Medidas',
		),
		'_pol_dimensions'          => array(
			'label'   => 'Medidas / Anchos',
			'default' => '',
		),
		'_pol_pack_label'          => array(
			'label'   => 'Etiqueta de presentación',
			'default' => 'Presentación',
		),
		'_pol_pack_qty'            => array(
			'label'   => 'Presentación / Peso',
			'default' => '',
		),
		'_pol_variants_summary'    => array(
			'label'   => 'Resumen de variantes',
			'default' => '',
		),
		'_pol_quote_slug'          => array(
			'label'   => 'Slug para cotización',
			'default' => '',
		),
		'_pol_secondary_cta_type'  => array(
			'label'   => 'Tipo de acción secundaria',
			'default' => 'whatsapp',
		),
		'_pol_secondary_cta_url'   => array(
			'label'   => 'URL acción secundaria (si aplica)',
			'default' => '',
		),
		'_pol_secondary_cta_label' => array(
			'label'   => 'Texto acción secundaria',
			'default' => 'WhatsApp',
		),
		'_pol_whatsapp_text'       => array(
			'label'   => 'Mensaje de WhatsApp',
			'default' => '',
		),
		'_pol_placeholder_note'    => array(
			'label'   => 'Nota de fotografía pendiente',
			'default' => '',
		),
	);
}

/**
 * Register the `polietisur_product` CPT and `polietisur_line` taxonomy.
 */
function polietisur_register_products_cpt(): void {
	$product_labels = array(
		'name'                  => 'Productos',
		'singular_name'         => 'Producto',
		'menu_name'             => 'Productos',
		'name_admin_bar'        => 'Producto',
		'add_new'               => 'Agregar nuevo',
		'add_new_item'          => 'Agregar nuevo producto',
		'new_item'              => 'Nuevo producto',
		'edit_item'             => 'Editar producto',
		'view_item'             => 'Ver producto',
		'all_items'             => 'Todos los productos',
		'search_items'          => 'Buscar productos',
		'not_found'             => 'No se encontraron productos.',
		'not_found_in_trash'    => 'No hay productos en la papelera.',
		'featured_image'        => 'Fotografía del producto',
		'set_featured_image'    => 'Establecer fotografía del producto',
		'remove_featured_image' => 'Quitar fotografía del producto',
		'use_featured_image'    => 'Usar como fotografía del producto',
	);

	register_post_type(
		'polietisur_product',
		array(
			'labels'       => $product_labels,
			'public'       => true,
			'show_ui'      => true,
			'show_in_rest' => true,
			'rest_base'    => 'polietisur_product',
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'producto',
				'with_front' => false,
			),
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-products',
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields', 'revisions' ),
		)
	);

	$line_labels = array(
		'name'          => 'Líneas de producto',
		'singular_name' => 'Línea de producto',
		'menu_name'     => 'Líneas de producto',
		'search_items'  => 'Buscar líneas',
		'all_items'     => 'Todas las líneas',
		'edit_item'     => 'Editar línea',
		'update_item'   => 'Actualizar línea',
		'add_new_item'  => 'Agregar nueva línea',
		'new_item_name' => 'Nombre de la nueva línea',
	);

	register_taxonomy(
		'polietisur_line',
		array( 'polietisur_product' ),
		array(
			'labels'            => $line_labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'linea-producto',
				'with_front' => false,
			),
		)
	);

	register_term_meta(
		'polietisur_line',
		'polietisur_line_order',
		array(
			'type'         => 'integer',
			'single'       => true,
			'show_in_rest' => true,
			'default'      => 0,
		)
	);
}
add_action( 'init', 'polietisur_register_products_cpt' );

/**
 * Register structured product post meta exposed to Gutenberg and REST API.
 */
function polietisur_register_product_meta(): void {
	foreach ( polietisur_get_product_meta_fields() as $meta_key => $cfg ) {
		$sanitize_cb = 'sanitize_text_field';
		if ( '_pol_secondary_cta_type' === $meta_key ) {
			$sanitize_cb = static function ( $value ): string {
				$clean = sanitize_text_field( (string) $value );
				return in_array( $clean, array( 'whatsapp', 'detail' ), true ) ? $clean : 'whatsapp';
			};
		}

		register_post_meta(
			'polietisur_product',
			$meta_key,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'default'           => $cfg['default'],
				'sanitize_callback' => $sanitize_cb,
				'auth_callback'     => static function ( $allowed, $key, $object_id ): bool {
					$pid = absint( $object_id );
					return $pid > 0 ? current_user_can( 'edit_post', $pid ) : current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'polietisur_register_product_meta' );

/**
 * Return a normalized array of structured specification fields for a product.
 *
 * @param int $post_id Product post ID.
 * @return array<string, string>
 */
function polietisur_get_product_specs( int $post_id ): array {
	$specs = array();
	foreach ( polietisur_get_product_meta_fields() as $meta_key => $cfg ) {
		$value              = (string) get_post_meta( $post_id, $meta_key, true );
		$specs[ $meta_key ] = '' !== $value ? $value : $cfg['default'];
	}

	return $specs;
}

/**
 * Build the Contact page quote URL for a product slug.
 *
 * @param string $quote_slug Optional `?producto=` slug.
 * @return string
 */
function polietisur_get_product_quote_url( string $quote_slug = '' ): string {
	static $cached_base_url = null;

	if ( null === $cached_base_url ) {
		$contact_ids     = get_posts(
			array(
				'post_type'      => 'page',
				'name'           => 'contacto',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		$cached_base_url = ! empty( $contact_ids ) ? (string) get_permalink( (int) $contact_ids[0] ) : home_url( '/contacto/' );
	}

	if ( '' === $quote_slug ) {
		return $cached_base_url;
	}

	return add_query_arg( 'producto', $quote_slug, $cached_base_url );
}

/**
 * Register the Gutenberg-compatible native meta box for product specs.
 */
function polietisur_add_product_meta_box(): void {
	add_meta_box(
		'polietisur_product_specs',
		'Especificaciones del producto',
		'polietisur_render_product_meta_box',
		'polietisur_product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_polietisur_product', 'polietisur_add_product_meta_box' );

/**
 * Render the product specifications meta box.
 *
 * @param \WP_Post $post Current product post.
 */
function polietisur_render_product_meta_box( \WP_Post $post ): void {
	wp_nonce_field( 'polietisur_save_product_specs', 'polietisur_product_specs_nonce' );
	$specs = polietisur_get_product_specs( $post->ID );
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><label for="pol_sku">SKU</label></th>
				<td><input id="pol_sku" name="_pol_sku" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_sku'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_material">Material</label></th>
				<td><input id="pol_material" name="_pol_material" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_material'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_dimensions_label">Etiqueta de medidas</label></th>
				<td><input id="pol_dimensions_label" name="_pol_dimensions_label" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_dimensions_label'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_dimensions">Medidas / Anchos</label></th>
				<td><input id="pol_dimensions" name="_pol_dimensions" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_dimensions'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_pack_label">Etiqueta de presentación</label></th>
				<td><input id="pol_pack_label" name="_pol_pack_label" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_pack_label'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_pack_qty">Presentación / Peso</label></th>
				<td><input id="pol_pack_qty" name="_pol_pack_qty" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_pack_qty'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_variants_summary">Resumen de variantes</label></th>
				<td><input id="pol_variants_summary" name="_pol_variants_summary" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_variants_summary'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_quote_slug">Slug para cotización</label></th>
				<td>
					<input id="pol_quote_slug" name="_pol_quote_slug" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_quote_slug'] ); ?>" />
					<p class="description">Se envía como <code>?producto=...</code> al formulario de Contacto.</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_secondary_cta_type">Acción secundaria</label></th>
				<td>
					<select id="pol_secondary_cta_type" name="_pol_secondary_cta_type">
						<option value="whatsapp" <?php selected( $specs['_pol_secondary_cta_type'], 'whatsapp' ); ?>>WhatsApp directo</option>
						<option value="detail" <?php selected( $specs['_pol_secondary_cta_type'], 'detail' ); ?>>Ver detalle (URL personalizada)</option>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_secondary_cta_label">Texto acción secundaria</label></th>
				<td><input id="pol_secondary_cta_label" name="_pol_secondary_cta_label" type="text" class="regular-text" value="<?php echo esc_attr( $specs['_pol_secondary_cta_label'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_secondary_cta_url">URL acción secundaria</label></th>
				<td><input id="pol_secondary_cta_url" name="_pol_secondary_cta_url" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_secondary_cta_url'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_whatsapp_text">Mensaje de WhatsApp</label></th>
				<td><input id="pol_whatsapp_text" name="_pol_whatsapp_text" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_whatsapp_text'] ); ?>" /></td>
			</tr>
			<tr>
				<th scope="row"><label for="pol_placeholder_note">Nota de fotografía pendiente</label></th>
				<td>
					<input id="pol_placeholder_note" name="_pol_placeholder_note" type="text" class="large-text" value="<?php echo esc_attr( $specs['_pol_placeholder_note'] ); ?>" />
					<p class="description">Se muestra en el catálogo mientras el producto no tenga fotografía destacada.</p>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Persist structured product metadata when saving a `polietisur_product` post.
 *
 * @param int $post_id Post ID being saved.
 */
function polietisur_save_product_meta_box( int $post_id ): void {
	if ( ! isset( $_POST['polietisur_product_specs_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['polietisur_product_specs_nonce'] ) ), 'polietisur_save_product_specs' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( polietisur_get_product_meta_fields() ) as $meta_key ) {
		if ( ! isset( $_POST[ $meta_key ] ) ) {
			continue;
		}
		$raw_value = wp_unslash( $_POST[ $meta_key ] );
		$sanitized = '_pol_secondary_cta_type' === $meta_key
			? ( in_array( $raw_value, array( 'whatsapp', 'detail' ), true ) ? $raw_value : 'whatsapp' )
			: sanitize_text_field( (string) $raw_value );
		update_post_meta( $post_id, $meta_key, $sanitized );
	}
}
add_action( 'save_post_polietisur_product', 'polietisur_save_product_meta_box' );

/**
 * Customize WP-Admin columns for the Products list table.
 *
 * @param array<string, string> $columns Default columns.
 * @return array<string, string>
 */
function polietisur_product_admin_columns( array $columns ): array {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['pol_sku']   = 'SKU';
			$new_columns['pol_pack']  = 'Presentación';
			$new_columns['pol_order'] = 'Orden';
		}
	}
	return $new_columns;
}
add_filter( 'manage_polietisur_product_posts_columns', 'polietisur_product_admin_columns' );

/**
 * Render custom WP-Admin column values for `polietisur_product`.
 *
 * @param string $column  Column key.
 * @param int    $post_id Product post ID.
 */
function polietisur_product_admin_column_content( string $column, int $post_id ): void {
	if ( 'pol_sku' === $column ) {
		$sku = (string) get_post_meta( $post_id, '_pol_sku', true );
		echo $sku ? '<code>' . esc_html( $sku ) . '</code>' : '—';
	} elseif ( 'pol_pack' === $column ) {
		$pack = (string) get_post_meta( $post_id, '_pol_pack_qty', true );
		echo $pack ? esc_html( $pack ) : '—';
	} elseif ( 'pol_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_polietisur_product_posts_custom_column', 'polietisur_product_admin_column_content', 10, 2 );

/**
 * Resolve dynamic values for the `polietisur/product-meta` Block Bindings source.
 *
 * @param array<string, mixed> $source_args    Binding arguments from block markup.
 * @param mixed                $block_instance Block instance containing context.
 * @param string               $attribute_name Bound attribute name.
 * @return string|null
 */
function polietisur_bind_product_meta_value( array $source_args, $block_instance, string $attribute_name ): ?string {
	$post_id = 0;
	if ( is_object( $block_instance ) && isset( $block_instance->context['postId'] ) ) {
		$post_id = (int) $block_instance->context['postId'];
	}
	if ( $post_id <= 0 ) {
		$post_id = (int) get_the_ID();
	}
	if ( $post_id <= 0 ) {
		return null;
	}

	$key   = isset( $source_args['key'] ) ? (string) $source_args['key'] : '';
	$specs = polietisur_get_product_specs( $post_id );

	switch ( $key ) {
		case 'sku':
			return esc_html( $specs['_pol_sku'] );
		case 'material':
			return esc_html( $specs['_pol_material'] );
		case 'dimensions_label':
			return esc_html( $specs['_pol_dimensions_label'] );
		case 'dimensions':
			return esc_html( $specs['_pol_dimensions'] );
		case 'pack_label':
			return esc_html( $specs['_pol_pack_label'] );
		case 'pack_qty':
			return esc_html( $specs['_pol_pack_qty'] );
		case 'variants_summary':
			return esc_html( $specs['_pol_variants_summary'] );
		case 'material_line':
			return '<strong>Material:</strong> ' . esc_html( $specs['_pol_material'] );
		case 'dimensions_line':
			return '<strong>' . esc_html( $specs['_pol_dimensions_label'] ) . ':</strong> ' . esc_html( $specs['_pol_dimensions'] );
		case 'pack_line':
			return '<strong>' . esc_html( $specs['_pol_pack_label'] ) . ':</strong> ' . esc_html( $specs['_pol_pack_qty'] );
		case 'sku_line':
			return '<strong>SKU:</strong> ' . esc_html( $specs['_pol_sku'] );
		case 'quote_url':
			return esc_url_raw( polietisur_get_product_quote_url( $specs['_pol_quote_slug'] ) );
		case 'whatsapp_url':
			return esc_url_raw( polietisur_get_whatsapp_url( $specs['_pol_whatsapp_text'] ) );
		default:
			return null;
	}
}

/**
 * Register the `polietisur/product-meta` Block Bindings API source.
 */
function polietisur_register_product_block_bindings(): void {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		'polietisur/product-meta',
		array(
			'label'              => 'Especificaciones de producto Polietisur',
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => 'polietisur_bind_product_meta_value',
		)
	);
}
add_action( 'init', 'polietisur_register_product_block_bindings' );

/**
 * Default the Meta Boxes panel to expanded on `polietisur_product` without overriding user preferences.
 */
function polietisur_product_default_meta_box_prefs(): void {
	if ( ! function_exists( 'get_current_screen' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'polietisur_product' !== $screen->post_type ) {
		return;
	}

	wp_register_script(
		'polietisur-product-editor-prefs',
		'',
		array( 'wp-data', 'wp-preferences' ),
		POLIETISUR_CORE_VERSION,
		true
	);
	wp_enqueue_script( 'polietisur-product-editor-prefs' );

	$inline_js = <<<'JS'
( function () {
	if ( window.wp && wp.data && wp.data.dispatch ) {
		var prefs = wp.data.dispatch( 'core/preferences' );
		if ( prefs && prefs.setDefaults ) {
			prefs.setDefaults( 'core/edit-post', {
				metaBoxesMainIsOpen: true,
				metaBoxesMainOpenHeight: 420
			} );
		}
	}
} )();
JS;
	wp_add_inline_script( 'polietisur-product-editor-prefs', $inline_js );
}
add_action( 'enqueue_block_editor_assets', 'polietisur_product_default_meta_box_prefs' );
