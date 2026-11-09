<?php
/**
 * Search form.
 *
 * @package Sagefield
 */

$sagefield_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $sagefield_uid ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'sagefield' ); ?></span>
		<input type="search" id="<?php echo esc_attr( $sagefield_uid ); ?>" class="search-field" placeholder="<?php esc_attr_e( 'Search…', 'sagefield' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'sagefield' ); ?></button>
</form>
