<?php
/**
 * Bare template used to edit a header/footer part with Elementor.
 *
 * @package Sagefield
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'sf-site-part-preview' ); ?>>
<?php wp_body_open(); ?>
<?php
$sagefield_type = get_post_meta( get_the_ID(), '_sf_part_type', true );
echo 'footer' === $sagefield_type ? '<footer class="sf-footer--elementor">' : '<header class="sf-header sf-header--elementor">';
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
echo 'footer' === $sagefield_type ? '</footer>' : '</header>';
?>
<?php wp_footer(); ?>
</body>
</html>
