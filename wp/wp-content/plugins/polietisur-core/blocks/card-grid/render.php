<?php
/**
 * Server-side render for `polietisur/card-grid`.
 *
 * Supports three visual variants using existing theme CSS:
 * - overview: 2-column editorial overview cards with eyebrow badge and bottom link.
 * - cycle: 4-column eco-tinted circular-economy step cards.
 * - values: sticky editorial intro beside a 2-column numbered values list.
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

$variant = (string) ( $attributes['variant'] ?? 'overview' );
if ( ! in_array( $variant, array( 'overview', 'cycle', 'values' ), true ) ) {
	$variant = 'overview';
}

$surface = (string) ( $attributes['surface'] ?? 'surface' );
if ( ! in_array( $surface, array( 'surface', 'none', 'surface-alt' ), true ) ) {
	$surface = 'surface';
}

$compact_top = ! empty( $attributes['compactTop'] );
$show_header = array_key_exists( 'showHeader', $attributes ) ? (bool) $attributes['showHeader'] : true;
$eyebrow     = (string) ( $attributes['eyebrow'] ?? '' );
$title       = (string) ( $attributes['title'] ?? '' );
$lead        = (string) ( $attributes['lead'] ?? '' );
$cta_label   = (string) ( $attributes['ctaLabel'] ?? '' );
$cta_url     = $resolve_url( (string) ( $attributes['ctaUrl'] ?? '/productos/' ) );
$raw_items   = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();

$section_classes = array( 'wp-block-group', 'has-global-padding', 'is-layout-constrained', 'pol-section', 'alignfull' );
if ( 'surface' === $surface ) {
	$section_classes[] = 'pol-section--surface';
} elseif ( 'surface-alt' === $surface ) {
	$section_classes[] = 'pol-section--surface-alt';
}
if ( $compact_top ) {
	$section_classes[] = 'pol-section--flush-top';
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
		<?php if ( 'values' === $variant ) : ?>
			<div class="pol-values-layout">
				<?php if ( $show_header && ( $has_header_copy || '' !== trim( $cta_label ) ) ) : ?>
					<div class="pol-values-intro pol-reveal">
						<?php if ( '' !== trim( $eyebrow ) ) : ?>
							<p class="pol-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
						<?php endif; ?>

						<?php if ( '' !== trim( $title ) ) : ?>
							<h2 class="wp-block-heading"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>

						<?php if ( '' !== trim( $lead ) ) : ?>
							<p><?php echo esc_html( $lead ); ?></p>
						<?php endif; ?>

						<?php if ( '' !== trim( $cta_label ) ) : ?>
							<div class="wp-block-buttons is-layout-flex">
								<div class="wp-block-button is-style-pol-secondary">
									<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $raw_items ) ) : ?>
					<ol class="pol-values-editorial">
						<?php foreach ( array_values( $raw_items ) as $idx => $item ) : ?>
							<?php
							if ( ! is_array( $item ) ) {
								continue;
							}
							$item_badge = trim( (string) ( $item['badge'] ?? '' ) );
							if ( '' === $item_badge ) {
								$item_badge = sprintf( '%02d', $idx + 1 );
							}
							$item_title = (string) ( $item['title'] ?? '' );
							$item_text  = (string) ( $item['text'] ?? '' );
							?>
							<li class="pol-values-editorial__item pol-reveal">
								<p class="pol-values-editorial__num"><?php echo esc_html( $item_badge ); ?></p>
								<?php if ( '' !== trim( $item_title ) ) : ?>
									<h3 class="wp-block-heading"><?php echo esc_html( $item_title ); ?></h3>
								<?php endif; ?>
								<?php if ( '' !== trim( $item_text ) ) : ?>
									<p><?php echo esc_html( $item_text ); ?></p>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
		<?php else : ?>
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

			<?php if ( 'cycle' === $variant ) : ?>
				<?php if ( ! empty( $raw_items ) ) : ?>
					<div class="pol-cycle-grid">
						<?php foreach ( array_values( $raw_items ) as $idx => $item ) : ?>
							<?php
							if ( ! is_array( $item ) ) {
								continue;
							}
							$item_badge = trim( (string) ( $item['badge'] ?? '' ) );
							if ( '' === $item_badge ) {
								$item_badge = sprintf( '%02d', $idx + 1 );
							}
							$item_title = (string) ( $item['title'] ?? '' );
							$item_text  = (string) ( $item['text'] ?? '' );
							?>
							<article class="pol-cycle-card pol-reveal">
								<p class="pol-cycle-card__step"><?php echo esc_html( $item_badge ); ?></p>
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
			<?php else : ?>
				<?php if ( ! empty( $raw_items ) ) : ?>
					<div class="pol-overview-grid">
						<?php foreach ( array_values( $raw_items ) as $item ) : ?>
							<?php
							if ( ! is_array( $item ) ) {
								continue;
							}
							$item_badge      = (string) ( $item['badge'] ?? '' );
							$item_badge_tone = (string) ( $item['badgeTone'] ?? 'green' );
							$badge_class     = 'blue' === $item_badge_tone ? 'pol-eyebrow pol-eyebrow--blue' : 'pol-eyebrow';
							$item_title      = (string) ( $item['title'] ?? '' );
							$item_text       = (string) ( $item['text'] ?? '' );
							$item_link_label = (string) ( $item['linkLabel'] ?? '' );
							$item_link_url   = $resolve_url( (string) ( $item['linkUrl'] ?? '#' ) );
							$is_external     = (bool) preg_match( '#^https?://#i', (string) ( $item['linkUrl'] ?? '' ) );
							?>
							<article class="pol-overview-card pol-reveal">
								<?php if ( '' !== trim( $item_badge ) ) : ?>
									<p class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $item_badge ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== trim( $item_title ) ) : ?>
									<h3 class="wp-block-heading"><?php echo esc_html( $item_title ); ?></h3>
								<?php endif; ?>
								<?php if ( '' !== trim( $item_text ) ) : ?>
									<p><?php echo esc_html( $item_text ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== trim( $item_link_label ) ) : ?>
									<p class="pol-overview-card__link">
										<?php if ( $is_external ) : ?>
											<a href="<?php echo esc_url( $item_link_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $item_link_label ); ?></a>
										<?php else : ?>
											<a href="<?php echo esc_url( $item_link_url ); ?>"><?php echo esc_html( $item_link_label ); ?></a>
										<?php endif; ?>
									</p>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
