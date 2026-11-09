<?php
/**
 * Page template.
 *
 * Elementor pages render full width without the theme page title so you get a
 * clean canvas. Classic/block-editor pages get a styled page header.
 *
 * @package Sagefield
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) :
	// Rendered by Elementor Pro Theme Builder.
	echo '';
elseif ( sagefield_is_elementor_page() ) :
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
else :
	while ( have_posts() ) :
		the_post();
		sagefield_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
		?>
		<main id="primary" class="sf-main sf-section">
			<div class="sf-container sf-container--narrow">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-entry' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="sf-featured"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div>
					<?php endif; ?>
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'sagefield' ),
							'after'  => '</nav>',
						)
					);
					?>
				</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</main>
		<?php
	endwhile;
endif;

get_footer();
