<?php
/**
 * Homepage section: About.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_about_show', $args ?? array() ) ) {
	return;
}
$items = array_filter( array_map( 'trim', explode( "\n", (string) sagefield_mod( 'sagefield_about_list' ) ) ) );
$num   = sagefield_mod( 'sagefield_about_num' );
$btn   = sagefield_mod( 'sagefield_about_btn_text' );
?>
<section class="sf-section sf-section--sand" id="about" data-sf-section="about">
	<div class="sf-container sf-split">
		<div class="sf-split__media sf-reveal">
			<div class="sf-split__img">
				<?php sagefield_image( sagefield_mod( 'sagefield_about_image' ), 'about', 'sagefield-tall' ); ?>
			</div>
			<?php if ( $num ) : ?>
				<div class="sf-split__card">
					<strong><?php echo esc_html( $num ); ?></strong>
					<span><?php echo esc_html( sagefield_mod( 'sagefield_about_num_label' ) ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<div class="sf-split__content sf-reveal" data-delay="1">
			<?php sagefield_section_head( 'sagefield_about', false, false ); ?>
			<p style="color:var(--sf-moss);font-size:1.08rem;margin-top:-1.5em"><?php echo esc_html( sagefield_mod( 'sagefield_about_text' ) ); ?></p>
			<?php if ( $items ) : ?>
				<ul class="sf-checklist">
					<?php foreach ( $items as $item ) : ?>
						<li><?php sagefield_the_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $btn ) : ?>
				<a class="sf-btn" href="<?php echo sagefield_esc_link( sagefield_mod( 'sagefield_about_btn_url' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $btn ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
