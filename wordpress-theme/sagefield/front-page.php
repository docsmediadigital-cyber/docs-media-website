<?php
/**
 * Front page.
 *
 * - If the static front page is built with Elementor (or Elementor Pro assigns
 *   a single template), that layout is shown, full width.
 * - Otherwise the Customizer-driven landing page is rendered, followed by any
 *   content written in the front page itself.
 *
 * @package Sagefield
 */

get_header();

if ( 'page' === get_option( 'show_on_front' ) && sagefield_is_elementor_page() ) :
	?>
	<main id="primary" class="sf-main sf-main--elementor">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
elseif ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) :
	// Rendered by Elementor Pro.
	echo '';
else :
	?>
	<main id="primary" class="sf-main sf-front">
		<?php
		foreach ( array_keys( sagefield_section_choices() ) as $sagefield_section ) {
			get_template_part( 'template-parts/sections/' . $sagefield_section );

			// Show the front page's own editor content right after the About section.
			if ( 'about' === $sagefield_section && 'page' === get_option( 'show_on_front' ) ) {
				while ( have_posts() ) {
					the_post();
					if ( '' !== trim( get_the_content() ) ) {
						echo '<section class="sf-section"><div class="sf-container sf-container--narrow sf-entry">';
						the_content();
						echo '</div></section>';
					}
				}
			}
		}
		?>
	</main>
	<?php
endif;

get_footer();
