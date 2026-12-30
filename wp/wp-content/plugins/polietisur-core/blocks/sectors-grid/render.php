<?php
/**
 * Server-side render for `polietisur/sectors-grid`.
 *
 * Renders a 2-column grid of B2B sector cards with right-faded background photography.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$surface = (string) ( $attributes['surface'] ?? 'surface-alt' );
if ( ! in_array( $surface, array( 'surface-alt', 'surface', 'none' ), true ) ) {
	$surface = 'surface-alt';
}

$show_header = ! empty( $attributes['showHeader'] );
$eyebrow     = (string) ( $attributes['eyebrow'] ?? '' );
$title       = (string) ( $attributes['title'] ?? '' );
$lead        = (string) ( $attributes['lead'] ?? '' );
$raw_items   = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

$has_header_copy  = '' !== trim( $eyebrow ) || '' !== trim( $title ) || '' !== trim( $lead );
$card_heading_tag = ( $show_header && '' !== trim( $title ) ) ? 'h3' : 'h2';

$section_classes = array( 'wp-block-group', 'has-global-padding', 'is-layout-constrained', 'pol-section', 'alignfull' );
if ( 'surface-alt' === $surface ) {
	$section_classes[] = 'pol-section--surface-alt';
} elseif ( 'surface' === $surface ) {
	$section_classes[] = 'pol-section--surface';
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $section_classes ),
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide">
		<?php if ( $show_header && $has_header_copy ) : ?>
			<div class="pol-section-head">
				<?php if ( '' !== trim( $eyebrow ) ) : ?>
					<p class="pol-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( $title ) ) : ?>
					<h2 class="wp-block-heading"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== trim( $lead ) ) : ?>
					<p><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $raw_items ) ) : ?>
			<div class="pol-sector-grid">
				<?php foreach ( array_values( $raw_items ) as $item ) : ?>
					<?php
					if ( ! is_array( $item ) ) {
						continue;
					}
					$item_eyebrow = (string) ( $item['eyebrow'] ?? '' );
					$eyebrow_tone = (string) ( $item['eyebrowTone'] ?? 'green' );
					$eyebrow_cls  = 'blue' === $eyebrow_tone ? 'pol-eyebrow pol-eyebrow--blue' : 'pol-eyebrow';
					$item_title   = (string) ( $item['title'] ?? '' );
					$item_text    = (string) ( $item['text'] ?? '' );
					$image_id     = absint( $item['imageId'] ?? 0 );
					$image_url    = trim( (string) ( $item['imageUrl'] ?? '' ) );
					$default_img  = trim( (string) ( $item['defaultImage'] ?? '' ) );

					$img_src = '';
					if ( $image_id > 0 ) {
						$resolved = wp_get_attachment_image_url( $image_id, 'large' );
						if ( $resolved ) {
							$img_src = $resolved;
						}
					}
					if ( '' === $img_src && '' !== $image_url ) {
						$img_src = $image_url;
					}
					if ( '' === $img_src && '' !== $default_img && preg_match( '/^[a-z0-9._-]+\.(jpg|jpeg|png|webp)$/i', $default_img ) ) {
						$img_src = get_theme_file_uri( 'assets/images/' . $default_img );
					}
					?>
					<article class="pol-sector-card pol-reveal">
						<?php if ( '' !== $img_src ) : ?>
							<img class="pol-sector-card__bg" src="<?php echo esc_url( $img_src ); ?>" alt="" aria-hidden="true" loading="lazy" decoding="async" />
						<?php endif; ?>
						<?php if ( '' !== trim( $item_eyebrow ) ) : ?>
							<p class="<?php echo esc_attr( $eyebrow_cls ); ?>"><?php echo esc_html( $item_eyebrow ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== trim( $item_title ) ) : ?>
							<<?php echo $card_heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="wp-block-heading"><?php echo esc_html( $item_title ); ?></<?php echo $card_heading_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php endif; ?>
						<?php if ( '' !== trim( $item_text ) ) : ?>
							<p><?php echo esc_html( $item_text ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
