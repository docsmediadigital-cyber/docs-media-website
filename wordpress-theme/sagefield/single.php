<?php
/**
 * Single post.
 *
 * @package Sagefield
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) :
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
		ob_start();
		sagefield_posted_on();
		$sagefield_meta = ob_get_clean();
		sagefield_page_header( get_the_title(), $sagefield_meta );
		$has_sidebar = is_active_sidebar( 'sidebar-1' ) && 'post' === get_post_type();
		?>
		<main id="primary" class="sf-main sf-section">
			<div class="sf-container sf-content-area<?php echo $has_sidebar ? '' : ' sf-content-area--full sf-container--narrow'; ?>">
				<div>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-entry' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="sf-featured"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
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
						<?php if ( has_tag() ) : ?>
							<div class="sf-tags"><?php the_tags( '', '' ); ?></div>
						<?php endif; ?>
					</article>

					<?php
					$prev = get_previous_post();
					$next = get_next_post();
					if ( $prev || $next ) :
						?>
						<nav class="sf-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'sagefield' ); ?>">
							<div>
								<?php if ( $prev ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span><?php esc_html_e( 'Previous', 'sagefield' ); ?></span><strong><?php echo esc_html( get_the_title( $prev ) ); ?></strong></a>
								<?php endif; ?>
							</div>
							<div class="sf-post-nav__next">
								<?php if ( $next ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span><?php esc_html_e( 'Next', 'sagefield' ); ?></span><strong><?php echo esc_html( get_the_title( $next ) ); ?></strong></a>
								<?php endif; ?>
							</div>
						</nav>
					<?php endif; ?>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
				<?php if ( $has_sidebar ) : ?>
					<?php get_sidebar(); ?>
				<?php endif; ?>
			</div>
		</main>
		<?php
	endwhile;
endif;

get_footer();
