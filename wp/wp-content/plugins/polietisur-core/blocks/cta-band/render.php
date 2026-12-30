<?php
/**
 * Server-side render for `polietisur/cta-band`.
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

$eyebrow       = (string) ( $attributes['eyebrow'] ?? '' );
$title         = (string) ( $attributes['title'] ?? '' );
$text          = (string) ( $attributes['text'] ?? '' );
$primary_label = (string) ( $attributes['primaryLabel'] ?? '' );
$primary_url   = $resolve_url( (string) ( $attributes['primaryUrl'] ?? '/contacto/' ) );
$primary_style = (string) ( $attributes['primaryStyle'] ?? 'pol-primary' );
if ( ! in_array( $primary_style, array( 'pol-primary', 'pol-rollito' ), true ) ) {
	$primary_style = 'pol-primary';
}

$secondary_mode  = (string) ( $attributes['secondaryMode'] ?? 'whatsapp' );
$secondary_label = (string) ( $attributes['secondaryLabel'] ?? '' );
$secondary_style = (string) ( $attributes['secondaryStyle'] ?? 'pol-whatsapp' );
if ( ! in_array( $secondary_style, array( 'pol-whatsapp', 'pol-outline-light' ), true ) ) {
	$secondary_style = 'pol-whatsapp';
}

$secondary_url = '';
$is_external   = false;
if ( 'whatsapp' === $secondary_mode ) {
	$wa_msg        = (string) ( $attributes['whatsappMessage'] ?? '' );
	$secondary_url = polietisur_get_whatsapp_url( $wa_msg );
	$is_external   = true;
} elseif ( 'link' === $secondary_mode ) {
	$secondary_url = $resolve_url( (string) ( $attributes['secondaryUrl'] ?? '/contacto/' ) );
	$is_external   = (bool) preg_match( '#^https?://#i', (string) ( $attributes['secondaryUrl'] ?? '' ) );
}

$footnote      = (string) ( $attributes['footnote'] ?? '' );
$wrapper_attrs = get_block_wrapper_attributes(
	array(
		'class' => 'wp-block-group has-global-padding is-layout-constrained pol-section alignfull',
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide">
		<div class="pol-cta-band pol-reveal">
			<div class="pol-cta-band__copy">
				<?php if ( '' !== trim( $eyebrow ) ) : ?>
					<span class="pol-eyebrow pol-eyebrow--dark"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== trim( $title ) ) : ?>
					<h2><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== trim( $text ) ) : ?>
					<p><?php echo esc_html( $text ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( '' !== trim( $primary_label ) || ( 'none' !== $secondary_mode && '' !== trim( $secondary_label ) && '' !== $secondary_url ) ) : ?>
				<div class="wp-block-buttons is-layout-flex">
					<?php if ( '' !== trim( $primary_label ) ) : ?>
						<div class="wp-block-button is-style-<?php echo esc_attr( $primary_style ); ?>">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
						</div>
					<?php endif; ?>

					<?php if ( 'none' !== $secondary_mode && '' !== trim( $secondary_label ) && '' !== $secondary_url ) : ?>
						<div class="wp-block-button is-style-<?php echo esc_attr( $secondary_style ); ?>">
							<?php if ( $is_external ) : ?>
								<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $secondary_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $secondary_label ); ?></a>
							<?php else : ?>
								<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( '' !== trim( $footnote ) ) : ?>
			<p class="pol-catalog-note"><?php echo esc_html( $footnote ); ?></p>
		<?php endif; ?>
	</div>
</section>
