<?php
/**
 * Homepage band: scrolling services ticker (uses the service titles).
 *
 * @package Sagefield
 */

if ( ! sagefield_section_enabled( 'sagefield_marquee_show', $args ?? array() ) ) {
	return;
}
$sagefield_items = array();
for ( $n = 1; $n <= sagefield_count( 'service', 6 ); $n++ ) {
	$t = sagefield_mod( "sagefield_service{$n}_title" );
	if ( $t ) {
		$sagefield_items[] = $t;
	}
}
if ( ! $sagefield_items ) {
	return;
}
?>
<div class="sf-marquee" data-sf-section="marquee">
	<div class="sf-marquee__track">
		<?php for ( $r = 0; $r < 2; $r++ ) : ?>
			<ul class="sf-marquee__list"<?php echo $r ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $sagefield_items as $item ) : ?>
					<li><?php sagefield_the_icon( 'leaf' ); ?><span><?php echo esc_html( $item ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>
