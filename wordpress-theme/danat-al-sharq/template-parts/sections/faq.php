<?php
/**
 * Homepage section: FAQ accordion.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_faq_show', $args ?? array() ) ) {
	return;
}
$phone = sagefield_mod( 'sagefield_phone' );
?>
<section class="sf-section" id="faq" data-sf-section="faq">
	<div class="sf-container sf-faq">
		<div class="sf-faq__intro sf-reveal">
			<?php sagefield_section_head( 'sagefield_faq' ); ?>
			<?php if ( $phone ) : ?>
				<a class="sf-faq__call" href="<?php echo esc_url( sagefield_tel( $phone ) ); ?>">
					<span class="sf-faq__call-icon"><?php sagefield_the_icon( 'phone' ); ?></span>
					<span><small><?php esc_html_e( 'Prefer to talk?', 'sagefield' ); ?></small><strong><?php echo esc_html( $phone ); ?></strong></span>
				</a>
			<?php endif; ?>
		</div>
		<div class="sf-faq__list sf-reveal" data-delay="1">
			<?php
			$first = true;
			for ( $n = 1; $n <= sagefield_count( 'faq', 5 ); $n++ ) :
				$q = sagefield_mod( "sagefield_faq{$n}_q" );
				if ( ! $q ) {
					continue;
				}
				?>
				<details class="sf-faq__item"<?php echo $first ? ' open' : ''; ?>>
					<summary><span><?php echo esc_html( $q ); ?></span><span class="sf-faq__toggle" aria-hidden="true"></span></summary>
					<div class="sf-faq__answer"><p><?php echo esc_html( sagefield_mod( "sagefield_faq{$n}_a" ) ); ?></p></div>
				</details>
				<?php
				$first = false;
			endfor;
			?>
		</div>
	</div>
</section>
