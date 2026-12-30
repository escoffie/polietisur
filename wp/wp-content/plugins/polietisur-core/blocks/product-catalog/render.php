<?php
/**
 * Server-side render for `polietisur/product-catalog`.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$show_filter         = ! isset( $attributes['showFilter'] ) || (bool) $attributes['showFilter'];
$filter_all_label    = isset( $attributes['filterAllLabel'] ) && '' !== trim( (string) $attributes['filterAllLabel'] ) ? (string) $attributes['filterAllLabel'] : 'Todos';
$show_technical_note = ! isset( $attributes['showTechnicalNote'] ) || (bool) $attributes['showTechnicalNote'];
$technical_note      = isset( $attributes['technicalNote'] ) ? (string) $attributes['technicalNote'] : '';

$products = get_posts(
	array(
		'post_type'      => 'polietisur_product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'ID'         => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

$terms = get_terms(
	array(
		'taxonomy'   => 'polietisur_line',
		'hide_empty' => true,
	)
);
if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
	$terms = array();
}

usort(
	$terms,
	static function ( \WP_Term $a, \WP_Term $b ): int {
		$order_a = (int) get_term_meta( $a->term_id, 'polietisur_line_order', true );
		$order_b = (int) get_term_meta( $b->term_id, 'polietisur_line_order', true );
		if ( $order_a === $order_b ) {
			return strcmp( $a->name, $b->name );
		}
		return $order_a <=> $order_b;
	}
);

$total_products = count( $products );
$wrapper_attrs  = get_block_wrapper_attributes(
	array(
		'class'      => 'wp-block-group has-global-padding is-layout-constrained pol-section alignfull',
		'aria-label' => 'Listado de líneas de producto',
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide" data-pol-block="product-catalog">
		<?php if ( $show_filter && ! empty( $terms ) ) : ?>
			<div class="pol-filter-bar" role="region" aria-label="Filtrar catálogo por línea">
				<div class="pol-filter-pills">
					<button class="pol-filter-btn" type="button" data-filter="all" aria-pressed="true">
						<?php echo esc_html( $filter_all_label ); ?> (<?php echo (int) $total_products; ?>)
					</button>
					<?php foreach ( $terms as $term ) : ?>
						<button class="pol-filter-btn" type="button" data-filter="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false">
							<?php echo esc_html( $term->name ); ?> (<?php echo (int) $term->count; ?>)
						</button>
					<?php endforeach; ?>
				</div>
				<span class="pol-filter-count" data-catalog-count aria-live="polite">
					Mostrando <?php echo (int) $total_products; ?> de <?php echo (int) $total_products; ?> líneas de producto
				</span>
			</div>
		<?php endif; ?>

		<div class="pol-catalog-grid">
			<?php
			foreach ( $products as $product ) :
				$product_id   = (int) $product->ID;
				$specs        = polietisur_get_product_specs( $product_id );
				$product_slug = $product->post_name;
				$line_terms   = wp_get_post_terms( $product_id, 'polietisur_line' );
				$line_slugs   = ( ! is_wp_error( $line_terms ) && ! empty( $line_terms ) )
					? array_values( array_filter( array_map( 'strval', wp_list_pluck( $line_terms, 'slug' ) ) ) )
					: array( 'general' );
				$line_attr    = implode( ' ', $line_slugs );
				$has_thumb    = has_post_thumbnail( $product_id );
				$quote_url    = polietisur_get_product_quote_url( $specs['_pol_quote_slug'] ?: $product_slug );
				$sec_type     = $specs['_pol_secondary_cta_type'];
				$sec_label    = $specs['_pol_secondary_cta_label'] ?: ( 'detail' === $sec_type ? 'Ver detalle' : 'WhatsApp' );
				$raw_sec_url  = trim( (string) $specs['_pol_secondary_cta_url'] );
				if ( 'detail' === $sec_type ) {
					if ( '' === $raw_sec_url ) {
						$sec_url = get_permalink( $product_id );
					} elseif ( '#' === $raw_sec_url[0] || preg_match( '#^(https?://|mailto:|tel:)#i', $raw_sec_url ) ) {
						$sec_url = $raw_sec_url;
					} else {
						$sec_url = home_url( $raw_sec_url );
					}
					$is_external = (bool) preg_match( '#^https?://#i', $raw_sec_url );
				} else {
					$sec_url     = polietisur_get_whatsapp_url( $specs['_pol_whatsapp_text'] );
					$is_external = true;
				}
				$desc         = has_excerpt( $product_id ) ? get_the_excerpt( $product_id ) : wp_trim_words( wp_strip_all_tags( $product->post_content ), 32 );
				?>
				<article
					class="pol-product-card pol-reveal"
					data-product-sku="<?php echo esc_attr( $specs['_pol_sku'] ); ?>"
					data-product-category="<?php echo esc_attr( $line_attr ); ?>"
					data-product-variants="<?php echo esc_attr( $specs['_pol_variants_summary'] ); ?>"
				>
					<div class="pol-product-card__media<?php echo $has_thumb ? '' : ' pol-product-card__media--placeholder'; ?>">
						<?php if ( $has_thumb ) : ?>
							<?php echo get_the_post_thumbnail( $product_id, 'large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php else : ?>
							<div class="pol-media-placeholder" role="img" aria-label="<?php echo esc_attr( 'Fotografía pendiente de entrega para ' . get_the_title( $product_id ) ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
									<path d="m3.3 7 8.7 5 8.7-5"></path>
									<path d="M12 22V12"></path>
								</svg>
								<span class="pol-media-placeholder__title">Fotografía pendiente de entrega</span>
								<span class="pol-media-placeholder__note">
									<?php echo esc_html( $specs['_pol_placeholder_note'] ?: 'Material gráfico pendiente de entrega por el cliente' ); ?>
								</span>
							</div>
						<?php endif; ?>
					</div>

					<div class="pol-product-card__body">
						<h2 class="pol-product-card__title"><?php echo esc_html( get_the_title( $product_id ) ); ?></h2>
						<?php if ( '' !== $desc ) : ?>
							<p class="pol-product-card__desc"><?php echo esc_html( $desc ); ?></p>
						<?php endif; ?>

						<dl class="pol-product-specs">
							<?php if ( '' !== $specs['_pol_material'] ) : ?>
								<div class="pol-product-specs__row">
									<dt>Material</dt>
									<dd><?php echo esc_html( $specs['_pol_material'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $specs['_pol_dimensions'] ) : ?>
								<div class="pol-product-specs__row">
									<dt><?php echo esc_html( $specs['_pol_dimensions_label'] ); ?></dt>
									<dd><?php echo esc_html( $specs['_pol_dimensions'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $specs['_pol_pack_qty'] ) : ?>
								<div class="pol-product-specs__row">
									<dt><?php echo esc_html( $specs['_pol_pack_label'] ); ?></dt>
									<dd><?php echo esc_html( $specs['_pol_pack_qty'] ); ?></dd>
								</div>
							<?php endif; ?>
						</dl>

						<div class="pol-product-card__actions" data-slot="catalog-actions">
							<a class="wp-block-button__link" style="background: var(--pol-primary); color: #fff;" href="<?php echo esc_url( $quote_url ); ?>">
								Solicitar cotización
							</a>
							<?php if ( $is_external ) : ?>
								<a class="wp-block-button__link" style="background: #f0fdf4; color: #166534; border-color: #86efac;" href="<?php echo esc_url( $sec_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $sec_label ); ?>
								</a>
							<?php else : ?>
								<a class="wp-block-button__link" style="background: var(--pol-surface); color: var(--pol-ink); border-color: var(--pol-border);" href="<?php echo esc_url( $sec_url ); ?>">
									<?php echo esc_html( $sec_label ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $show_technical_note && '' !== trim( $technical_note ) ) : ?>
			<p class="pol-catalog-note">
				<strong>Nota técnica:</strong> <?php echo esc_html( $technical_note ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
