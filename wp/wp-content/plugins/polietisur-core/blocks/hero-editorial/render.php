<?php
/**
 * Server-side render for `polietisur/hero-editorial`.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$resolve_url = static function ( string $raw_url ): string {
	$url = trim( $raw_url );
	if ( '' === $url ) {
		return '#';
	}
	if ( '#' === $url[0] || preg_match( '#^(https?://|mailto:|tel:)#i', $url ) ) {
		return $url;
	}
	return home_url( $url );
};

$eyebrow         = (string) ( $attributes['eyebrow'] ?? '' );
$title_main      = (string) ( $attributes['titleMain'] ?? '' );
$title_accent    = (string) ( $attributes['titleAccent'] ?? '' );
$lead            = (string) ( $attributes['lead'] ?? '' );
$primary_label   = (string) ( $attributes['primaryCtaLabel'] ?? '' );
$primary_url     = $resolve_url( (string) ( $attributes['primaryCtaUrl'] ?? '/contacto/' ) );
$secondary_label = (string) ( $attributes['secondaryCtaLabel'] ?? '' );
$secondary_url   = $resolve_url( (string) ( $attributes['secondaryCtaUrl'] ?? '/productos/' ) );
$facts           = isset( $attributes['facts'] ) && is_array( $attributes['facts'] ) ? $attributes['facts'] : array();

$hero_image_id  = absint( $attributes['heroImageId'] ?? 0 );
$hero_image_url = trim( (string) ( $attributes['heroImageUrl'] ?? '' ) );
$hero_image_alt = (string) ( $attributes['heroImageAlt'] ?? '' );

if ( $hero_image_id > 0 ) {
	$resolved_img = wp_get_attachment_image_url( $hero_image_id, 'full' );
	if ( $resolved_img ) {
		$hero_image_url = $resolved_img;
	}
}
if ( '' === $hero_image_url ) {
	$hero_image_url = get_theme_file_uri( 'assets/images/planta-paneles-solares.jpg' );
}

$caption_title     = (string) ( $attributes['captionTitle'] ?? '' );
$caption_text      = (string) ( $attributes['captionText'] ?? '' );
$show_rollito_chip = ! isset( $attributes['showRollitoChip'] ) || (bool) $attributes['showRollitoChip'];
$rollito_title     = (string) ( $attributes['rollitoChipTitle'] ?? '' );
$rollito_text      = (string) ( $attributes['rollitoChipText'] ?? '' );
$rollito_url       = $resolve_url( (string) ( $attributes['rollitoChipUrl'] ?? '/super-rollito/' ) );
$rollito_logo_url  = POLIETISUR_CORE_URL . 'assets/images/logo-super-rollito.png';

$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class'      => 'wp-block-group has-global-padding is-layout-constrained pol-hero alignfull',
		'aria-label' => 'Presentación principal de Polietisur',
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide pol-hero__grid">
		<div class="pol-hero__copy">
			<?php if ( '' !== trim( $eyebrow ) ) : ?>
				<span class="pol-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>

			<h1 class="pol-hero__title">
				<?php echo esc_html( $title_main ); ?>
				<?php if ( '' !== trim( $title_accent ) ) : ?>
					<span><?php echo esc_html( $title_accent ); ?></span>
				<?php endif; ?>
			</h1>

			<?php if ( '' !== trim( $lead ) ) : ?>
				<p class="pol-hero__lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== trim( $primary_label ) || '' !== trim( $secondary_label ) ) : ?>
				<div class="wp-block-buttons is-layout-flex">
					<?php if ( '' !== trim( $primary_label ) ) : ?>
						<div class="wp-block-button is-style-pol-primary">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( '' !== trim( $secondary_label ) ) : ?>
						<div class="wp-block-button is-style-pol-secondary">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $facts ) ) : ?>
				<div class="pol-hero__facts" aria-label="Pilares de operación">
					<?php foreach ( $facts as $fact ) : ?>
						<?php
						if ( ! is_array( $fact ) ) {
							continue;
						}
						$fact_title = (string) ( $fact['title'] ?? '' );
						$fact_text  = (string) ( $fact['text'] ?? '' );
						?>
						<div class="pol-hero__fact">
							<?php if ( '' !== trim( $fact_title ) ) : ?>
								<strong><?php echo esc_html( $fact_title ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== trim( $fact_text ) ) : ?>
								<span><?php echo esc_html( $fact_text ); ?></span>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="pol-hero__visual">
			<div class="pol-hero__media-frame">
				<img class="pol-hero__img" src="<?php echo esc_url( $hero_image_url ); ?>" alt="<?php echo esc_attr( $hero_image_alt ); ?>" decoding="async" />
			</div>

			<?php if ( '' !== trim( $caption_title ) || '' !== trim( $caption_text ) ) : ?>
				<div class="pol-hero__caption">
					<div class="pol-hero__caption-text">
						<?php if ( '' !== trim( $caption_title ) ) : ?>
							<strong><?php echo esc_html( $caption_title ); ?></strong>
						<?php endif; ?>
						<?php if ( '' !== trim( $caption_text ) ) : ?>
							<span><?php echo esc_html( $caption_text ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $show_rollito_chip ) : ?>
				<a class="pol-hero__rollito-chip" href="<?php echo esc_url( $rollito_url ); ?>">
					<img src="<?php echo esc_url( $rollito_logo_url ); ?>" alt="Logotipo Súper Rollito" width="100" height="100" />
					<span>
						<?php if ( '' !== trim( $rollito_title ) ) : ?>
							<strong><?php echo esc_html( $rollito_title ); ?></strong>
						<?php endif; ?>
						<?php echo esc_html( $rollito_text ); ?>
					</span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
