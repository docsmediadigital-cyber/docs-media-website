<?php
/**
 * Template Name: Contact Page
 *
 * Page header, your page content, contact details, map and the quote form.
 *
 * @package Sagefield
 */

get_header();

while ( have_posts() ) :
	the_post();
	sagefield_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : sagefield_mod( 'sagefield_contact_text' ) );
	?>
	<main id="primary" class="sf-main">
		<section class="sf-section">
			<div class="sf-container sf-contact">
				<div>
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="sf-entry"><?php the_content(); ?></div>
					<?php else : ?>
						<span class="sf-eyebrow"><?php echo esc_html( sagefield_mod( 'sagefield_contact_eyebrow' ) ); ?></span>
						<h2><?php echo sagefield_sanitize_inline_html( sagefield_mod( 'sagefield_contact_title' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>
					<?php sagefield_render_contact_info( array( 'map' => (bool) sagefield_mod( 'sagefield_map' ) ) ); ?>
					<div style="margin-top:24px"><?php sagefield_social_links(); ?></div>
				</div>
				<div>
					<?php echo sagefield_contact_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</section>
		<?php get_template_part( 'template-parts/sections/cta', null, array( 'force' => false ) ); ?>
		<div style="height:var(--sf-section)"></div>
	</main>
	<?php
endwhile;

get_footer();
