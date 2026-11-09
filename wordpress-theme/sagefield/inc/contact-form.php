<?php
/**
 * Built-in secure contact form.
 *
 * Use anywhere with the shortcode [sagefield_contact_form] (also available as
 * an Elementor widget). Messages are sent with wp_mail() — install an SMTP plugin
 * for reliable delivery. Works alongside Contact Form 7 / WPForms if preferred.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the contact form.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function sagefield_contact_form( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title'  => sagefield_mod( 'sagefield_form_title' ),
			'text'   => sagefield_mod( 'sagefield_form_text' ),
			'button' => __( 'Send Message', 'sagefield' ),
		),
		$atts,
		'sagefield_contact_form'
	);

	$status   = isset( $_GET['sf_contact'] ) ? sanitize_key( wp_unslash( $_GET['sf_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$services = array_filter( array_map( 'trim', explode( "\n", (string) sagefield_mod( 'sagefield_form_services' ) ) ) );
	$uid      = wp_unique_id( 'sf-form-' );

	ob_start();
	?>
	<div class="sf-form-wrap" id="<?php echo esc_attr( $uid ); ?>">
		<?php if ( $atts['title'] ) : ?>
			<h3><?php echo esc_html( $atts['title'] ); ?></h3>
		<?php endif; ?>
		<?php if ( $atts['text'] ) : ?>
			<p><?php echo esc_html( $atts['text'] ); ?></p>
		<?php endif; ?>

		<form class="sf-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( 'sent' === $status ) : ?>
				<div class="sf-notice sf-notice--success" role="status"><?php esc_html_e( 'Thank you! Your message has been sent. We will get back to you shortly.', 'sagefield' ); ?></div>
			<?php elseif ( 'invalid' === $status ) : ?>
				<div class="sf-notice sf-notice--error" role="alert"><?php esc_html_e( 'Please fill in your name, a valid email address and a message.', 'sagefield' ); ?></div>
			<?php elseif ( 'failed' === $status ) : ?>
				<div class="sf-notice sf-notice--error" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please call or email us directly.', 'sagefield' ); ?></div>
			<?php endif; ?>

			<input type="hidden" name="action" value="sagefield_contact">
			<input type="hidden" name="sf_redirect" value="<?php echo esc_url( sagefield_current_url() ); ?>">
			<input type="hidden" name="sf_anchor" value="<?php echo esc_attr( $uid ); ?>">
			<input type="hidden" name="sf_time" value="<?php echo esc_attr( time() ); ?>">
			<?php wp_nonce_field( 'sagefield_contact', 'sf_nonce' ); ?>

			<div class="sf-form__hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $uid ); ?>-website"><?php esc_html_e( 'Leave this field empty', 'sagefield' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="sf_website" tabindex="-1" autocomplete="off">
			</div>

			<p>
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Full name', 'sagefield' ); ?> <span class="sf-required" aria-hidden="true">*</span></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="sf_name" autocomplete="name" required>
			</p>
			<p>
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email', 'sagefield' ); ?> <span class="sf-required" aria-hidden="true">*</span></label>
				<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="sf_email" autocomplete="email" required>
			</p>
			<p>
				<label for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone', 'sagefield' ); ?></label>
				<input type="tel" id="<?php echo esc_attr( $uid ); ?>-phone" name="sf_phone" autocomplete="tel">
			</p>
			<?php if ( $services ) : ?>
				<p>
					<label for="<?php echo esc_attr( $uid ); ?>-service"><?php esc_html_e( 'Service needed', 'sagefield' ); ?></label>
					<select id="<?php echo esc_attr( $uid ); ?>-service" name="sf_service">
						<option value=""><?php esc_html_e( 'Select a service', 'sagefield' ); ?></option>
						<?php foreach ( $services as $service ) : ?>
							<option value="<?php echo esc_attr( $service ); ?>"><?php echo esc_html( $service ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			<?php else : ?>
				<p></p>
			<?php endif; ?>
			<p class="sf-form__full">
				<label for="<?php echo esc_attr( $uid ); ?>-message"><?php esc_html_e( 'Tell us about your project', 'sagefield' ); ?> <span class="sf-required" aria-hidden="true">*</span></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-message" name="sf_message" rows="5" required></textarea>
			</p>
			<p class="sf-form__full">
				<label class="sf-form__consent">
					<input type="checkbox" name="sf_consent" value="1" required>
					<span><?php esc_html_e( 'I agree that my details are used to respond to my enquiry.', 'sagefield' ); ?></span>
				</label>
			</p>
			<p class="sf-form__full">
				<button type="submit" class="sf-btn"><?php echo esc_html( $atts['button'] ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></button>
			</p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'sagefield_contact_form', 'sagefield_contact_form' );

/**
 * Current request URL without the form status parameter.
 *
 * @return string
 */
function sagefield_current_url() {
	if ( empty( $_SERVER['HTTP_HOST'] ) || ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return home_url( '/' );
	}
	$url = ( is_ssl() ? 'https://' : 'http://' ) . sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) . esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	return remove_query_arg( 'sf_contact', $url );
}

/**
 * Handle submission (logged-in and guest).
 */
function sagefield_handle_contact() {
	$redirect = isset( $_POST['sf_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['sf_redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$anchor   = isset( $_POST['sf_anchor'] ) ? sanitize_html_class( wp_unslash( $_POST['sf_anchor'] ) ) : '';

	$go = function ( $status ) use ( $redirect, $anchor ) {
		$url = add_query_arg( 'sf_contact', $status, $redirect );
		wp_safe_redirect( $url . ( $anchor ? '#' . $anchor : '' ) );
		exit;
	};

	if ( ! isset( $_POST['sf_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['sf_nonce'] ) ), 'sagefield_contact' ) ) {
		$go( 'failed' );
	}

	// Spam traps: honeypot filled, or submitted faster than a human could.
	$started = isset( $_POST['sf_time'] ) ? absint( $_POST['sf_time'] ) : 0;
	if ( ! empty( $_POST['sf_website'] ) || ( $started && ( time() - $started ) < 3 ) ) {
		$go( 'sent' ); // Pretend success to bots.
	}

	$name    = isset( $_POST['sf_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sf_name'] ) ) : '';
	$email   = isset( $_POST['sf_email'] ) ? sanitize_email( wp_unslash( $_POST['sf_email'] ) ) : '';
	$phone   = isset( $_POST['sf_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sf_phone'] ) ) : '';
	$service = isset( $_POST['sf_service'] ) ? sanitize_text_field( wp_unslash( $_POST['sf_service'] ) ) : '';
	$message = isset( $_POST['sf_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sf_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$go( 'invalid' );
	}

	// Basic rate limit: 5 messages per IP per 10 minutes.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'sf_contact_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$go( 'failed' );
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$to = sagefield_mod( 'sagefield_form_email' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	/* translators: 1: site name, 2: sender name. */
	$subject = sprintf( __( '[%1$s] New enquiry from %2$s', 'sagefield' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
	$body    = implode(
		"\n",
		array(
			__( 'Name:', 'sagefield' ) . ' ' . $name,
			__( 'Email:', 'sagefield' ) . ' ' . $email,
			__( 'Phone:', 'sagefield' ) . ' ' . ( $phone ? $phone : '—' ),
			__( 'Service:', 'sagefield' ) . ' ' . ( $service ? $service : '—' ),
			'',
			__( 'Message:', 'sagefield' ),
			$message,
			'',
			'—',
			__( 'Sent from:', 'sagefield' ) . ' ' . $redirect,
		)
	);
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $email . '>' );

	/**
	 * Fires before the contact email is sent (e.g. to store leads in a CRM).
	 */
	do_action( 'sagefield_contact_submitted', compact( 'name', 'email', 'phone', 'service', 'message' ) );

	$sent = wp_mail( $to, $subject, $body, $headers );
	$go( $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_sagefield_contact', 'sagefield_handle_contact' );
add_action( 'admin_post_nopriv_sagefield_contact', 'sagefield_handle_contact' );
