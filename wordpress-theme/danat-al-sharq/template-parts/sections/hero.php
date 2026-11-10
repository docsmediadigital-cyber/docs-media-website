<?php
/**
 * Homepage section: Hero.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_hero_show', $args ?? array() ) ) {
	return;
}
$eyebrow = sagefield_mod( 'sagefield_hero_eyebrow' );
$b1t     = sagefield_mod( 'sagefield_hero_btn1_text' );
$b2t     = sagefield_mod( 'sagefield_hero_btn2_text' );
$badge   = sagefield_mod( 'sagefield_hero_badge_t' );
?>
<section class="sf-hero" id="top" data-sf-section="hero" aria-labelledby="sf-hero-title">
	<div class="sf-container sf-hero__grid">
		<div class="sf-hero__content">
			<?php if ( $eyebrow ) : ?>
				<span class="sf-eyebrow sf-reveal"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<h1 class="sf-hero__title sf-reveal" id="sf-hero-title" data-delay="1"><?php echo sagefield_sanitize_inline_html( sagefield_mod( 'sagefield_hero_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<p class="sf-hero__text sf-reveal" data-delay="2"><?php echo esc_html( sagefield_mod( 'sagefield_hero_text' ) ); ?></p>
			<div class="sf-btn-row sf-reveal" data-delay="3">
				<?php if ( $b1t ) : ?>
					<a class="sf-btn" href="<?php echo sagefield_esc_link( sagefield_mod( 'sagefield_hero_btn1_url' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $b1t ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
				<?php endif; ?>
				<?php if ( $b2t ) : ?>
					<a class="sf-btn sf-btn--ghost" href="<?php echo sagefield_esc_link( sagefield_mod( 'sagefield_hero_btn2_url' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $b2t ); ?></a>
				<?php endif; ?>
			</div>
			<div class="sf-hero__stats sf-reveal" data-delay="3">
				<?php for ( $n = 1; $n <= sagefield_count( 'stat', 3 ); $n++ ) : ?>
					<?php
					$num = sagefield_mod( "sagefield_stat{$n}_num" );
					if ( ! $num ) {
						continue;
					}
					?>
					<div class="sf-stat">
						<div class="sf-stat__num"><?php echo esc_html( $num ); ?></div>
						<div class="sf-stat__label"><?php echo esc_html( sagefield_mod( "sagefield_stat{$n}_label" ) ); ?></div>
					</div>
				<?php endfor; ?>
			</div>
		</div>
		<div class="sf-hero__media sf-reveal" data-delay="2">
			<?php echo sagefield_leaf_art( 'sf-hero__leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php $seal = sagefield_mod( 'sagefield_hero_seal' ); ?>
			<?php if ( $seal ) : ?>
				<div class="sf-seal" aria-hidden="true">
					<svg viewBox="0 0 120 120" class="sf-seal__ring"><defs><path id="sf-seal-path" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs><text><textPath href="#sf-seal-path" textLength="274" lengthAdjust="spacing"><?php echo esc_html( rtrim( $seal ) . " " ); ?></textPath></text></svg>
					<span class="sf-seal__icon"><?php sagefield_the_icon( 'leaf' ); ?></span>
				</div>
			<?php endif; ?>
			<div class="sf-hero__frame">
				<?php sagefield_image( sagefield_mod( 'sagefield_hero_image' ), 'hero', 'sagefield-tall', true ); ?>
			</div>
			<?php if ( $badge ) : ?>
				<div class="sf-hero__badge">
					<span class="sf-hero__badge-icon"><?php sagefield_the_icon( 'leaf' ); ?></span>
					<div>
						<strong><?php echo esc_html( $badge ); ?></strong>
						<span><?php echo esc_html( sagefield_mod( 'sagefield_hero_badge_s' ) ); ?></span>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
