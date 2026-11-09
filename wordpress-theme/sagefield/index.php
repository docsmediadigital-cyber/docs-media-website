<?php
/**
 * Main template (blog index & fallback).
 *
 * @package Sagefield
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	sagefield_page_header( single_post_title( '', false ) );
} elseif ( is_archive() ) {
	sagefield_page_header( get_the_archive_title(), get_the_archive_description() );
} elseif ( is_search() ) {
	/* translators: %s: search query. */
	sagefield_page_header( sprintf( esc_html__( 'Search results for “%s”', 'sagefield' ), '<span>' . esc_html( get_search_query() ) . '</span>' ) );
} else {
	sagefield_page_header( esc_html__( 'Latest News', 'sagefield' ) );
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'archive' ) ) :
	$has_sidebar = is_active_sidebar( 'sidebar-1' );
	?>
	<main id="primary" class="sf-main sf-section">
		<div class="sf-container sf-content-area<?php echo $has_sidebar ? '' : ' sf-content-area--full'; ?>">
			<div>
				<?php if ( have_posts() ) : ?>
					<div class="sf-posts">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', get_post_type() );
						endwhile;
						?>
					</div>
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => '&larr;<span class="screen-reader-text">' . esc_html__( 'Previous page', 'sagefield' ) . '</span>',
							'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'sagefield' ) . '</span>&rarr;',
						)
					);
					?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			</div>
			<?php if ( $has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</main>
	<?php
endif;

get_footer();
