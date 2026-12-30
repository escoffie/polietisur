<?php
/**
 * Server-side render for `polietisur/solar-cover`.
 *
 * Renders an editorial cover banner with a background photo (optional parallax),
 * dark horizontal gradient scrim, headline copy, and commitments list.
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

$compact         = ! isset( $attributes['compact'] ) || (bool) $attributes['compact'];
$enable_parallax = ! isset( $attributes['enableParallax'] ) || (bool) $attributes['enableParallax'];
$eyebrow         = (string) ( $attributes['eyebrow'] ?? '' );
$title           = (string) ( $attributes['title'] ?? '' );
$description     = (string) ( $attributes['description'] ?? '' );
$raw_commitments = is_array( $attributes['commitments'] ?? null ) ? $attributes['commitments'] : array();
$image_id        = absint( $attributes['imageId'] ?? 0 );
$image_url       = trim( (string) ( $attributes['imageUrl'] ?? '' ) );
$image_alt       = (string) ( $attributes['imageAlt'] ?? '' );

if ( $image_id > 0 ) {
	$resolved_img = wp_get_attachment_image_url( $image_id, 'full' );
	if ( $resolved_img ) {
		$image_url = $resolved_img;
	}
}
if ( '' === $image_url ) {
	$image_url = get_theme_file_uri( 'assets/images/planta-paneles-solares.jpg' );
}

$commitments = array();
foreach ( $raw_commitments as $entry ) {
	$line = trim( (string) $entry );
	if ( '' !== $line ) {
		$commitments[] = $line;
	}
}

$section_classes = array( 'wp-block-group', 'has-global-padding', 'is-layout-constrained', 'pol-section', 'alignfull' );
if ( 'surface' === $surface ) {
	$section_classes[] = 'pol-section--surface';
} elseif ( 'surface-alt' === $surface ) {
	$section_classes[] = 'pol-section--surface-alt';
}
if ( $compact ) {
	$section_classes[] = 'pol-section--compact';
}

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => implode( ' ', $section_classes ),
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide">
		<div class="wp-block-cover pol-cover-solar pol-reveal">
			<img class="pol-cover-solar__img" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>"<?php echo $enable_parallax ? ' data-parallax' : ''; ?> loading="lazy" decoding="async" />
			<div class="pol-cover-solar__scrim">
				<div class="pol-cover-solar__content">
					<?php if ( '' !== trim( $eyebrow ) ) : ?>
						<p class="pol-eyebrow pol-eyebrow--dark"><?php echo esc_html( $eyebrow ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== trim( $title ) ) : ?>
						<h2 class="wp-block-heading"><?php echo esc_html( $title ); ?></h2>
					<?php endif; ?>

					<?php if ( '' !== trim( $description ) ) : ?>
						<p><?php echo esc_html( $description ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $commitments ) ) : ?>
						<ul class="pol-cover-solar__list">
							<?php foreach ( $commitments as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
