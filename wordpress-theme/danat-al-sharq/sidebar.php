<?php
/**
 * Sidebar.
 *
 * @package Sagefield
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="sf-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'sagefield' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
