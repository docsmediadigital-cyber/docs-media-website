<?php
/**
 * Homepage section: Contact.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_contact_show', $args ?? array() ) ) {
	return;
}
?>
<section class="sf-section" id="contact" data-sf-section="contact">
	<div class="sf-container sf-contact">
		<div class="sf-reveal">
			<?php sagefield_section_head( 'sagefield_contact' ); ?>
			<?php sagefield_render_contact_info( array( 'map' => (bool) sagefield_mod( 'sagefield_map' ) ) ); ?>
		</div>
		<div class="sf-reveal" data-delay="1">
			<?php echo sagefield_contact_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
