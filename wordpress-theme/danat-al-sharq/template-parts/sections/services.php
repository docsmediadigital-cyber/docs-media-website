<?php
/**
 * Homepage section: Services.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_services_show', $args ?? array() ) ) {
	return;
}
?>
<section class="sf-section" id="services" data-sf-section="services">
	<div class="sf-container">
		<?php sagefield_section_head( 'sagefield_services', true ); ?>
		<div class="sf-grid sf-grid--3">
			<?php
			$i = 0;
			for ( $n = 1; $n <= sagefield_count( 'service', 6 ); $n++ ) :
				$title = sagefield_mod( "sagefield_service{$n}_title" );
				if ( ! $title ) {
					continue;
				}
				$url = sagefield_mod( "sagefield_service{$n}_url" );
				++$i;
				?>
				<article class="sf-card sf-reveal" data-delay="<?php echo esc_attr( ( $i - 1 ) % 3 ); ?>">
					<span class="sf-card__num"><?php echo esc_html( str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) ); ?></span>
					<div class="sf-card__icon"><?php sagefield_the_icon( sagefield_mod( "sagefield_service{$n}_icon" ) ); ?></div>
					<h3 class="sf-card__title"><?php echo esc_html( $title ); ?></h3>
					<p class="sf-card__text"><?php echo esc_html( sagefield_mod( "sagefield_service{$n}_text" ) ); ?></p>
					<?php if ( $url ) : ?>
						<a class="sf-card__link" href="<?php echo sagefield_esc_link( $url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
							<?php esc_html_e( 'Learn more', 'sagefield' ); ?><span class="screen-reader-text"> <?php echo esc_html( $title ); ?></span> <?php sagefield_the_icon( 'arrow-right' ); ?>
						</a>
					<?php endif; ?>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>
