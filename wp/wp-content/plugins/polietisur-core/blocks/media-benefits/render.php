<?php
/**
 * Server-side render for `polietisur/media-benefits`.
 *
 * Renders an editorial section with an optional header, a media figure
 * (with optional caption), and a vertical stack of benefit cards.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$surface = (string) ( $attributes['surface'] ?? 'surface' );
if ( ! in_array( $surface, array( 'surface', 'surface-alt', 'none' ), true ) ) {
	$surface = 'surface';
}

$media_position = (string) ( $attributes['mediaPosition'] ?? 'left' );
if ( ! in_array( $media_position, array( 'left', 'right' ), true ) ) {
	$media_position = 'left';
}

$eyebrow       = (string) ( $attributes['eyebrow'] ?? '' );
$title         = (string) ( $attributes['title'] ?? '' );
$lead          = (string) ( $attributes['lead'] ?? '' );
$image_id      = absint( $attributes['imageId'] ?? 0 );
$image_url     = trim( (string) ( $attributes['imageUrl'] ?? '' ) );
$image_alt     = (string) ( $attributes['imageAlt'] ?? '' );
$image_caption = (string) ( $attributes['imageCaption'] ?? '' );
$raw_items     = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

if ( $image_id > 0 ) {
	$resolved_img = wp_get_attachment_image_url( $image_id, 'large' );
	if ( $resolved_img ) {
		$image_url = $resolved_img;
	}
}
if ( '' === $image_url ) {
	$image_url = get_theme_file_uri( 'assets/images/super-rollito-sello-estrella.jpg' );
}

$section_classes = array( 'wp-block-group', 'has-global-padding', 'is-layout-constrained', 'pol-section', 'alignfull' );
if ( 'surface' === $surface ) {
	$section_classes[] = 'pol-section--surface';
} elseif ( 'surface-alt' === $surface ) {
	$section_classes[] = 'pol-section--surface-alt';
}

$showcase_classes = 'pol-starseal-showcase pol-reveal';
if ( 'right' === $media_position ) {
	$showcase_classes .= ' pol-starseal-showcase--media-right';
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $section_classes ),
	)
);

$has_header_copy = '' !== trim( $eyebrow ) || '' !== trim( $title ) || '' !== trim( $lead );
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide">
		<?php if ( $has_header_copy ) : ?>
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

		<div class="<?php echo esc_attr( $showcase_classes ); ?>">
			<figure class="pol-starseal-showcase__media">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy" decoding="async" />
				<?php if ( '' !== trim( $image_caption ) ) : ?>
					<figcaption><?php echo esc_html( $image_caption ); ?></figcaption>
				<?php endif; ?>
			</figure>

			<?php if ( ! empty( $raw_items ) ) : ?>
				<div class="pol-starseal-showcase__benefits">
					<?php foreach ( array_values( $raw_items ) as $item ) : ?>
						<?php
						if ( ! is_array( $item ) ) {
							continue;
						}
						$item_title = (string) ( $item['title'] ?? '' );
						$item_text  = (string) ( $item['text'] ?? '' );
						?>
						<article class="pol-about-box">
							<?php if ( '' !== trim( $item_title ) ) : ?>
								<h3 class="wp-block-heading"><?php echo esc_html( $item_title ); ?></h3>
							<?php endif; ?>
							<?php if ( '' !== trim( $item_text ) ) : ?>
								<p><?php echo esc_html( $item_text ); ?></p>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
