<?php
/**
 * Template Name: Full Width (no title)
 * Template Post Type: page, post
 *
 * Edge-to-edge canvas with the theme header & footer. Ideal for Elementor.
 *
 * @package Sagefield
 */

get_header();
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
get_footer();
