<?php
/**
 * Post card used in archives.
 *
 * @package Sagefield
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="sf-post-card">
		<a class="sf-post-card__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'sagefield-card', array( 'loading' => 'lazy' ) );
			} else {
				echo sagefield_placeholder_art( 'garden' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</a>
		<div class="sf-post-card__body">
			<?php sagefield_posted_on(); ?>
			<h2 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
			<a class="sf-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'sagefield' ); ?><span class="screen-reader-text"> <?php the_title(); ?></span> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
		</div>
	</div>
</article>
