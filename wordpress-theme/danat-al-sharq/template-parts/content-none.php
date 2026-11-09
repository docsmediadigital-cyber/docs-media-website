<?php
/**
 * No results.
 *
 * @package Sagefield
 */

?>
<section class="sf-entry">
	<h2><?php esc_html_e( 'Nothing found', 'sagefield' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, nothing matched your search. Please try different keywords.', 'sagefield' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing here yet. Try searching instead.', 'sagefield' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</section>
