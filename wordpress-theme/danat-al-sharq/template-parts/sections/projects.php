<?php
/**
 * Homepage section: Projects.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_projects_show', $args ?? array() ) ) {
	return;
}
$defaults = sagefield_defaults();
?>
<section class="sf-section" id="projects" data-sf-section="projects">
	<div class="sf-container">
		<?php sagefield_section_head( 'sagefield_projects', true ); ?>
		<div class="sf-projects">
			<?php
			for ( $n = 1; $n <= sagefield_count( 'project', 5 ); $n++ ) :
				$title = sagefield_mod( "sagefield_project{$n}_title" );
				if ( ! $title ) {
					continue;
				}
				$url  = sagefield_mod( "sagefield_project{$n}_url" );
				$tag  = $url ? 'a' : 'div';
				$href = $url ? ' href="' . sagefield_esc_link( $url ) . '"' : '';
				$art  = isset( $defaults[ "sagefield_project{$n}_art" ] ) ? $defaults[ "sagefield_project{$n}_art" ] : 'garden';
				?>
				<<?php echo esc_attr( $tag ); ?> class="sf-project sf-reveal"<?php echo $href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php sagefield_image( sagefield_mod( "sagefield_project{$n}_image" ), $art, 'large' ); ?>
					<?php if ( $url ) : ?>
						<span class="sf-project__arrow" aria-hidden="true"><?php sagefield_the_icon( 'arrow-right' ); ?></span>
					<?php endif; ?>
					<div class="sf-project__body">
						<span class="sf-project__cat"><?php echo esc_html( sagefield_mod( "sagefield_project{$n}_cat" ) ); ?></span>
						<h3 class="sf-project__title"><?php echo esc_html( $title ); ?></h3>
					</div>
				</<?php echo esc_attr( $tag ); ?>>
			<?php endfor; ?>
		</div>
		<p class="sf-swipe-hint" aria-hidden="true"><?php esc_html_e( 'Swipe to see more', 'sagefield' ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></p>
	</div>
</section>
