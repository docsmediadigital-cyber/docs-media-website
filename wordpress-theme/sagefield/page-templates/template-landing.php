<?php
/**
 * Template Name: Landscaping Landing (theme sections)
 *
 * Shows the Customizer-driven homepage sections on any page.
 *
 * @package Sagefield
 */

get_header();
?>
<main id="primary" class="sf-main sf-front">
	<?php
	foreach ( array_keys( sagefield_section_choices() ) as $sagefield_section ) {
		get_template_part( 'template-parts/sections/' . $sagefield_section );
	}
	?>
</main>
<?php
get_footer();
