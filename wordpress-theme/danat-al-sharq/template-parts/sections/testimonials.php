<?php
/**
 * Homepage section: Testimonials.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_testi_show', $args ?? array() ) ) {
	return;
}
?>
<section class="sf-section sf-section--sand" id="testimonials" data-sf-section="testimonials">
	<div class="sf-container">
		<header class="sf-section-head sf-section-head--center sf-reveal">
			<?php if ( sagefield_mod( 'sagefield_testi_eyebrow' ) ) : ?>
				<span class="sf-eyebrow"><?php echo esc_html( sagefield_mod( 'sagefield_testi_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<h2><?php echo sagefield_sanitize_inline_html( sagefield_mod( 'sagefield_testi_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		</header>
		<div class="sf-grid sf-grid--3">
			<?php
			$i = 0;
			for ( $n = 1; $n <= sagefield_count( 'testi', 3 ); $n++ ) :
				$quote = sagefield_mod( "sagefield_testi{$n}_quote" );
				if ( ! $quote ) {
					continue;
				}
				?>
				<div class="sf-reveal" data-delay="<?php echo esc_attr( $i++ ); ?>">
					<?php sagefield_render_testimonial( $quote, sagefield_mod( "sagefield_testi{$n}_name" ), sagefield_mod( "sagefield_testi{$n}_role" ) ); ?>
				</div>
			<?php endfor; ?>
		</div>
		<p class="sf-swipe-hint" aria-hidden="true"><?php esc_html_e( 'Swipe to see more', 'sagefield' ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></p>
	</div>
</section>
