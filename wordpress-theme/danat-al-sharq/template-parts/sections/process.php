<?php
/**
 * Homepage section: Process.
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_process_show', $args ?? array() ) ) {
	return;
}
?>
<section class="sf-section sf-section--forest" id="process" data-sf-section="process">
	<div class="sf-container">
		<?php sagefield_section_head( 'sagefield_process' ); ?>
		<ol class="sf-grid sf-grid--4 sf-steps" style="list-style:none;padding:0;margin:0">
			<?php
			$i = 0;
			for ( $n = 1; $n <= sagefield_count( 'step', 4 ); $n++ ) :
				$title = sagefield_mod( "sagefield_step{$n}_title" );
				if ( ! $title ) {
					continue;
				}
				++$i;
				?>
				<li class="sf-step sf-reveal" data-delay="<?php echo esc_attr( min( 3, $i - 1 ) ); ?>">
					<div class="sf-step__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) $i, 2, '0', STR_PAD_LEFT ) ); ?></div>
					<h3><?php echo esc_html( $title ); ?></h3>
					<p><?php echo esc_html( sagefield_mod( "sagefield_step{$n}_text" ) ); ?></p>
				</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>
