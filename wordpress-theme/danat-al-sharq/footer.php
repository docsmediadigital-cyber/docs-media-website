<?php
/**
 * Site footer.
 *
 * @package Sagefield
 */

$sagefield_pro_footer = function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' );
if ( ! $sagefield_pro_footer && ! sagefield_render_site_part( 'footer' ) ) :
	$phone   = sagefield_mod( 'sagefield_phone' );
	$email   = sagefield_mod( 'sagefield_email' );
	$address = sagefield_mod( 'sagefield_address' );
	$hours   = sagefield_mod( 'sagefield_hours' );
	$copy    = str_replace(
		array( '{year}', '{site}' ),
		array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
		sagefield_mod( 'sagefield_copyright' )
	);
	?>
	<footer class="sf-footer" id="colophon">
		<div class="sf-container">
			<div class="sf-footer__grid">
				<div class="sf-footer__col">
					<?php sagefield_footer_logo(); ?>
					<p class="sf-footer__about"><?php echo esc_html( sagefield_mod( 'sagefield_footer_about' ) ); ?></p>
					<?php sagefield_social_links(); ?>
				</div>

				<div class="sf-footer__col">
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php else : ?>
						<h2 class="widget-title"><?php esc_html_e( 'Quick Links', 'sagefield' ); ?></h2>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_class'     => 'sf-footer-menu',
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => 'sagefield_menu_fallback',
							)
						);
						?>
					<?php endif; ?>
				</div>

				<div class="sf-footer__col">
					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<?php dynamic_sidebar( 'footer-2' ); ?>
					<?php else : ?>
						<h2 class="widget-title"><?php esc_html_e( 'Services', 'sagefield' ); ?></h2>
						<ul class="sf-footer-menu">
							<?php
							for ( $n = 1; $n <= 6; $n++ ) {
								$t = sagefield_mod( "sagefield_service{$n}_title" );
								if ( $t ) {
									printf( '<li><a href="%1$s">%2$s</a></li>', sagefield_esc_link( sagefield_mod( "sagefield_service{$n}_url" ) ? sagefield_mod( "sagefield_service{$n}_url" ) : '#services' ), esc_html( $t ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}
							}
							?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="sf-footer__col">
					<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
						<?php dynamic_sidebar( 'footer-3' ); ?>
					<?php else : ?>
						<h2 class="widget-title"><?php esc_html_e( 'Get in Touch', 'sagefield' ); ?></h2>
						<ul class="sf-footer__contact">
							<?php if ( $address ) : ?>
								<li><?php sagefield_the_icon( 'pin' ); ?><span><?php echo nl2br( esc_html( $address ) ); ?></span></li>
							<?php endif; ?>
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
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="sf-footer__wordmark" aria-hidden="true"><?php bloginfo( 'name' ); ?></div>

		<div class="sf-footer__bottom">
			<div class="sf-container">
				<p style="margin:0"><?php echo sagefield_sanitize_inline_html( $copy ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php
				if ( has_nav_menu( 'legal' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'legal',
							'container'      => 'nav',
							'container_aria_label' => __( 'Legal', 'sagefield' ),
							'depth'          => 1,
						)
					);
				} elseif ( get_privacy_policy_url() ) {
					the_privacy_policy_link();
				}
				?>
			</div>
		</div>
	</footer>
<?php endif; ?>

<button class="sf-btn sf-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'sagefield' ); ?>"><?php sagefield_the_icon( 'arrow-up' ); ?></button>

<?php wp_footer(); ?>
</body>
</html>
