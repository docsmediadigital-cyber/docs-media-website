<?php
/**
 * 404 template.
 *
 * @package Sagefield
 */

get_header();
?>
<main id="primary" class="sf-main">
	<div class="sf-container sf-404">
		<div class="sf-404__code" aria-hidden="true">404</div>
		<h1><?php esc_html_e( 'This path is overgrown', 'sagefield' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Try a search or head back home.', 'sagefield' ); ?></p>
		<div class="sf-btn-row" style="justify-content:center">
			<a class="sf-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'sagefield' ); ?></a>
			<a class="sf-btn sf-btn--ghost" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'sagefield' ); ?></a>
		</div>
		<?php get_search_form(); ?>
	</div>
</main>
<?php
get_footer();
