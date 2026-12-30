<?php
/**
 * Server-side render for `polietisur/super-rollito-spotlight`.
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
$title           = (string) ( $attributes['title'] ?? '' );
$description     = (string) ( $attributes['description'] ?? '' );
$highlights      = isset( $attributes['highlights'] ) && is_array( $attributes['highlights'] ) ? $attributes['highlights'] : array();
$primary_label   = (string) ( $attributes['primaryLabel'] ?? '' );
$primary_url     = $resolve_url( (string) ( $attributes['primaryUrl'] ?? '/super-rollito/' ) );
$secondary_label = (string) ( $attributes['secondaryLabel'] ?? '' );
$secondary_url   = $resolve_url( (string) ( $attributes['secondaryUrl'] ?? '/contacto/?producto=super-rollito-negro' ) );
$pill_primary    = (string) ( $attributes['pillPrimary'] ?? '' );
$pill_secondary  = (string) ( $attributes['pillSecondary'] ?? '' );

$stage_image_id  = absint( $attributes['stageImageId'] ?? 0 );
$stage_image_url = trim( (string) ( $attributes['stageImageUrl'] ?? '' ) );
$stage_image_alt = (string) ( $attributes['stageImageAlt'] ?? '' );

if ( $stage_image_id > 0 ) {
	$resolved_img = wp_get_attachment_image_url( $stage_image_id, 'large' );
	if ( $resolved_img ) {
		$stage_image_url = $resolved_img;
	}
}
if ( '' === $stage_image_url ) {
	$stage_image_url = POLIETISUR_CORE_URL . 'assets/images/rollito-60x90-duo.png';
}

$badge_logo_url = POLIETISUR_CORE_URL . 'assets/images/logo-super-rollito.png';
$wrapper_attrs  = get_block_wrapper_attributes(
	array(
		'class' => 'wp-block-group has-global-padding is-layout-constrained pol-section pol-rollito-band alignfull',
		'id'    => 'super-rollito-destacado',
	)
);
?>
<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="alignwide pol-rollito-grid">
		<div class="pol-rollito-copy pol-reveal">
			<div class="pol-rollito-brand-lockup">
				<div class="pol-rollito-brand-lockup__badge">
					<img src="<?php echo esc_url( $badge_logo_url ); ?>" alt="Súper Rollito Bolsas de Basura" width="160" height="160" />
				</div>
				<?php if ( '' !== trim( $eyebrow ) ) : ?>
					<div>
						<span class="pol-eyebrow pol-eyebrow--dark"><?php echo esc_html( $eyebrow ); ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( '' !== trim( $title ) ) : ?>
				<h2><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== trim( $description ) ) : ?>
				<p><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $highlights ) ) : ?>
				<ul class="pol-rollito-highlights">
					<?php foreach ( $highlights as $item ) : ?>
						<?php
						if ( ! is_array( $item ) ) {
							continue;
						}
						$item_title = (string) ( $item['title'] ?? '' );
						$item_text  = (string) ( $item['text'] ?? '' );
						?>
						<li>
							<?php if ( '' !== trim( $item_title ) ) : ?>
								<strong><?php echo esc_html( $item_title ); ?></strong>
							<?php endif; ?>
							<?php echo esc_html( $item_text ); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== trim( $primary_label ) || '' !== trim( $secondary_label ) ) : ?>
				<div class="wp-block-buttons is-layout-flex">
					<?php if ( '' !== trim( $primary_label ) ) : ?>
						<div class="wp-block-button is-style-pol-rollito">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $primary_url ); ?>"><?php echo esc_html( $primary_label ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( '' !== trim( $secondary_label ) ) : ?>
						<div class="wp-block-button is-style-pol-outline-light">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="pol-rollito-stage pol-reveal">
			<img class="pol-rollito-stage__img" src="<?php echo esc_url( $stage_image_url ); ?>" alt="<?php echo esc_attr( $stage_image_alt ); ?>" width="763" height="900" loading="lazy" decoding="async" />
			<?php if ( '' !== trim( $pill_primary ) || '' !== trim( $pill_secondary ) ) : ?>
				<div class="pol-rollito-stage__meta">
					<?php if ( '' !== trim( $pill_primary ) ) : ?>
						<span class="pol-spec-pill"><?php echo esc_html( $pill_primary ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $pill_secondary ) ) : ?>
						<span class="pol-spec-pill pol-spec-pill--blue"><?php echo esc_html( $pill_secondary ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
