<?php
/**
 * Server-side render for `polietisur/about-sections`.
 *
 * Supports three variations for the Nosotros page:
 * - hero: split page header with identity card and differentiators list.
 * - manifesto-purpose: dark manifesto quote followed by Misión and Visión cards.
 * - social-card: compact Facebook community card synced with site settings.
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @package polietisur-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant = (string) ( $attributes['variant'] ?? 'hero' );
if ( ! in_array( $variant, array( 'hero', 'manifesto-purpose', 'social-card' ), true ) ) {
	$variant = 'hero';
}

$normalize_lines = static function ( $raw ): array {
	if ( ! is_array( $raw ) ) {
		return array();
	}
	$items = array();
	foreach ( $raw as $entry ) {
		$line = trim( (string) $entry );
		if ( '' !== $line ) {
			$items[] = $line;
		}
	}
	return $items;
};

if ( 'manifesto-purpose' === $variant ) :
	$manifesto_eyebrow = (string) ( $attributes['manifestoEyebrow'] ?? '' );
	$manifesto_quote   = (string) ( $attributes['manifestoQuote'] ?? '' );
	$mission_tag       = (string) ( $attributes['missionTag'] ?? '' );
	$mission_title     = (string) ( $attributes['missionTitle'] ?? '' );
	$mission_text      = (string) ( $attributes['missionText'] ?? '' );
	$vision_tag        = (string) ( $attributes['visionTag'] ?? '' );
	$vision_title      = (string) ( $attributes['visionTitle'] ?? '' );
	$vision_text       = (string) ( $attributes['visionText'] ?? '' );

	$wrapper_attrs = get_block_wrapper_attributes(
		array(
			'class' => 'wp-block-group has-global-padding is-layout-constrained pol-section alignfull',
		)
	);
	?>
	<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="alignwide">
			<?php if ( '' !== trim( $manifesto_eyebrow ) || '' !== trim( $manifesto_quote ) ) : ?>
				<div class="pol-manifesto pol-reveal">
					<?php if ( '' !== trim( $manifesto_eyebrow ) ) : ?>
						<span class="pol-eyebrow pol-eyebrow--dark"><?php echo esc_html( $manifesto_eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $manifesto_quote ) ) : ?>
						<p><?php echo esc_html( $manifesto_quote ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="pol-purpose-grid">
				<article class="pol-purpose-card pol-purpose-card--eco pol-reveal">
					<?php if ( '' !== trim( $mission_tag ) ) : ?>
						<span class="pol-purpose-card__tag"><?php echo esc_html( $mission_tag ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $mission_title ) ) : ?>
						<h2 class="wp-block-heading"><?php echo esc_html( $mission_title ); ?></h2>
					<?php endif; ?>
					<?php if ( '' !== trim( $mission_text ) ) : ?>
						<p><?php echo esc_html( $mission_text ); ?></p>
					<?php endif; ?>
				</article>

				<article class="pol-purpose-card pol-purpose-card--energy pol-reveal">
					<?php if ( '' !== trim( $vision_tag ) ) : ?>
						<span class="pol-purpose-card__tag"><?php echo esc_html( $vision_tag ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $vision_title ) ) : ?>
						<h2 class="wp-block-heading"><?php echo esc_html( $vision_title ); ?></h2>
					<?php endif; ?>
					<?php if ( '' !== trim( $vision_text ) ) : ?>
						<p><?php echo esc_html( $vision_text ); ?></p>
					<?php endif; ?>
				</article>
			</div>
		</div>
	</section>
	<?php
elseif ( 'social-card' === $variant ) :
	$social_eyebrow      = (string) ( $attributes['socialEyebrow'] ?? '' );
	$social_title        = (string) ( $attributes['socialTitle'] ?? '' );
	$social_text         = (string) ( $attributes['socialText'] ?? '' );
	$social_button_label = (string) ( $attributes['socialButtonLabel'] ?? '' );
	$social_url_override = trim( (string) ( $attributes['socialUrlOverride'] ?? '' ) );
	$social_url          = '' !== $social_url_override ? $social_url_override : polietisur_get_setting( 'facebook_url' );

	$wrapper_attrs = get_block_wrapper_attributes(
		array(
			'class' => 'wp-block-group has-global-padding is-layout-constrained pol-section pol-section--compact alignfull',
		)
	);
	?>
	<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="alignwide pol-about-stack">
			<div class="pol-fb-card pol-reveal">
				<div class="pol-fb-card__copy">
					<?php if ( '' !== trim( $social_eyebrow ) ) : ?>
						<span class="pol-eyebrow pol-eyebrow--blue"><?php echo esc_html( $social_eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== trim( $social_title ) ) : ?>
						<h2 class="wp-block-heading"><?php echo esc_html( $social_title ); ?></h2>
					<?php endif; ?>
					<?php if ( '' !== trim( $social_text ) ) : ?>
						<p><?php echo esc_html( $social_text ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( '' !== trim( $social_button_label ) && '' !== trim( $social_url ) ) : ?>
					<div class="wp-block-buttons is-layout-flex">
						<div class="wp-block-button is-style-pol-dark">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $social_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social_button_label ); ?></a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
else :
	$breadcrumb_home    = (string) ( $attributes['breadcrumbHome'] ?? 'Polietisur' );
	$breadcrumb_current = (string) ( $attributes['breadcrumbCurrent'] ?? 'Nosotros' );
	$eyebrow            = (string) ( $attributes['eyebrow'] ?? '' );
	$title              = (string) ( $attributes['title'] ?? '' );
	$lead               = (string) ( $attributes['lead'] ?? '' );
	$meta_pills         = $normalize_lines( $attributes['metaPills'] ?? array() );
	$address_override   = trim( (string) ( $attributes['addressOverride'] ?? '' ) );
	$address_short      = '' !== $address_override ? $address_override : polietisur_get_setting( 'address_short' );
	$differentiators    = $normalize_lines( $attributes['differentiators'] ?? array() );
	$logo_url           = get_theme_file_uri( 'assets/images/logo-polietisur.png' );

	$wrapper_attrs = get_block_wrapper_attributes(
		array(
			'class' => 'wp-block-group has-global-padding is-layout-constrained pol-page-head pol-about-hero alignfull',
		)
	);
	?>
	<section <?php echo $wrapper_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="alignwide pol-about-hero__grid">
			<div class="pol-about-hero__copy">
				<?php if ( '' !== trim( $breadcrumb_home ) || '' !== trim( $breadcrumb_current ) ) : ?>
					<p class="pol-breadcrumb pol-breadcrumb--light"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $breadcrumb_home ); ?></a> / <?php echo esc_html( $breadcrumb_current ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( $eyebrow ) ) : ?>
					<span class="pol-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== trim( $title ) ) : ?>
					<h1 class="wp-block-heading"><?php echo esc_html( $title ); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== trim( $lead ) ) : ?>
					<p class="pol-about-hero__lead"><?php echo esc_html( $lead ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $meta_pills ) ) : ?>
					<ul class="pol-about-meta">
						<?php foreach ( $meta_pills as $pill ) : ?>
							<li><?php echo esc_html( $pill ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="pol-about-card-id">
				<div class="pol-about-card-id__head">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="Polietisur" width="176" height="40" />
					<?php if ( '' !== trim( $address_short ) ) : ?>
						<p class="pol-about-card-id__addr"><?php echo esc_html( $address_short ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $differentiators ) ) : ?>
					<ul class="pol-diff-list">
						<?php foreach ( $differentiators as $diff ) : ?>
							<li><?php echo esc_html( $diff ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endif;
