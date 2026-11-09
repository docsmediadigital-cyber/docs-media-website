<?php
/**
 * Homepage section: Call to action.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_cta_show', $args ?? array() ) ) {
	return;
}
$btn   = sagefield_mod( 'sagefield_cta_btn_text' );
$phone = sagefield_mod( 'sagefield_phone' );
?>
<section class="sf-section" id="get-started" data-sf-section="cta" style="padding-bottom:0">
	<div class="sf-container">
		<div class="sf-cta sf-reveal">
			<?php echo sagefield_leaf_art( 'sf-cta__leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div>
				<h2><?php echo sagefield_sanitize_inline_html( sagefield_mod( 'sagefield_cta_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<p><?php echo esc_html( sagefield_mod( 'sagefield_cta_text' ) ); ?></p>
			</div>
			<div class="sf-btn-row">
				<?php if ( $btn ) : ?>
					<a class="sf-btn sf-btn--light" href="<?php echo sagefield_esc_link( sagefield_mod( 'sagefield_cta_btn_url' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $btn ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<a class="sf-btn sf-btn--ghost-light" href="<?php echo esc_url( sagefield_tel( $phone ) ); ?>"><?php sagefield_the_icon( 'phone' ); ?> <?php echo esc_html( $phone ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
