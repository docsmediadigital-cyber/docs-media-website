<?php
/**
 * Site header.
 *
 * @package Sagefield
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'sagefield' ); ?></a>

<?php
// Elementor Pro Theme Builder header takes over when one is assigned.
// 1) Elementor Pro Theme Builder header, 2) Elementor "Site Part" header (Appearance → Header & Footer), 3) theme header.
$sagefield_pro_header = function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' );
if ( ! $sagefield_pro_header && ! sagefield_render_site_part( 'header' ) ) :
	$phone   = sagefield_mod( 'sagefield_phone' );
	$email   = sagefield_mod( 'sagefield_email' );
	$hours   = sagefield_mod( 'sagefield_hours' );
	$btn     = sagefield_mod( 'sagefield_header_btn_text' );
	$topmsg  = sagefield_mod( 'sagefield_topbar_text' );
	?>
	<?php if ( sagefield_mod( 'sagefield_topbar' ) ) : ?>
		<div class="sf-topbar">
			<div class="sf-container">
				<ul class="sf-topbar__list">
					<?php if ( $phone ) : ?>
						<li><?php sagefield_the_icon( 'phone' ); ?><a href="<?php echo esc_url( sagefield_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<li><?php sagefield_the_icon( 'mail' ); ?><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( $hours ) : ?>
						<li><?php sagefield_the_icon( 'clock' ); ?><span><?php echo esc_html( $hours ); ?></span></li>
					<?php endif; ?>
				</ul>
				<?php if ( $topmsg ) : ?>
					<span class="sf-topbar__msg"><?php sagefield_the_icon( 'leaf' ); ?> <?php echo esc_html( $topmsg ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<header class="sf-header" id="masthead">
		<div class="sf-container sf-header__inner">
			<div class="sf-header__brand">
				<?php sagefield_branding(); ?>
			</div>

			<button class="sf-menu-toggle" type="button" aria-controls="sf-site-nav" aria-expanded="false">
				<span></span><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sagefield' ); ?></span>
			</button>

			<nav class="sf-nav" id="sf-site-nav" aria-label="<?php esc_attr_e( 'Primary', 'sagefield' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'sf-primary-menu',
						'menu_class'     => 'sf-menu',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'sagefield_menu_fallback',
					)
				);
				?>
				<?php if ( $btn ) : ?>
					<a class="sf-btn sf-header__cta" href="<?php echo sagefield_esc_link( sagefield_mod( 'sagefield_header_btn_url' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $btn ); ?></a>
				<?php endif; ?>
			</nav>
		</div>
	</header>
<?php endif; ?>
