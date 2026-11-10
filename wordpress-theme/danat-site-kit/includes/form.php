<?php
/**
 * Quote form: [danat_contact_form]. Add it with Elementor's Shortcode widget.
 *
 * Attributes: button="Send Message" services="Landscape Design|General Contracting|…"
 * to="email@example.com" (defaults to the site admin email).
 * Messages are sent with wp_mail(); install an SMTP plugin for reliable delivery.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Current URL without the status parameter.
 */
function danat_kit_current_url() {
	if ( empty( $_SERVER['HTTP_HOST'] ) || ! isset( $_SERVER['REQUEST_URI'] ) ) {
		return home_url( '/' );
	}
	$url = ( is_ssl() ? 'https://' : 'http://' ) . sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) . esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	return remove_query_arg( 'dk_contact', $url );
}

/**
 * Render the form.
 *
 * @param array $atts Attributes.
 * @return string
 */
function danat_kit_form( $atts = array() ) {
	$atts     = shortcode_atts(
		array(
			'button'   => __( 'Send Message', 'danat-site-kit' ),
			'services' => 'Landscape Design|General Contracting|Hardscape & Paving|Softscape & Planting|Irrigation Systems|Maintenance Contract|Other',
			'to'       => '',
		),
		$atts,
		'danat_contact_form'
	);
	$status   = isset( $_GET['dk_contact'] ) ? sanitize_key( wp_unslash( $_GET['dk_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$services = array_filter( array_map( 'trim', explode( '|', $atts['services'] ) ) );
	$uid      = wp_unique_id( 'dk-form-' );
	$to       = is_email( $atts['to'] ) ? $atts['to'] : '';

	ob_start();
	?>
	<form class="dk-form" id="<?php echo esc_attr( $uid ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php if ( 'sent' === $status ) : ?>
			<div class="dk-notice dk-notice--ok" role="status"><?php esc_html_e( 'Thank you! Your message has been sent. We will get back to you shortly.', 'danat-site-kit' ); ?></div>
		<?php elseif ( 'invalid' === $status ) : ?>
			<div class="dk-notice dk-notice--err" role="alert"><?php esc_html_e( 'Please fill in your name, a valid email address and a message.', 'danat-site-kit' ); ?></div>
		<?php elseif ( 'failed' === $status ) : ?>
			<div class="dk-notice dk-notice--err" role="alert"><?php esc_html_e( 'Sorry, the message could not be sent. Please call or email us directly.', 'danat-site-kit' ); ?></div>
		<?php endif; ?>
		<input type="hidden" name="action" value="danat_contact">
		<input type="hidden" name="dk_redirect" value="<?php echo esc_url( danat_kit_current_url() ); ?>">
		<input type="hidden" name="dk_anchor" value="<?php echo esc_attr( $uid ); ?>">
		<input type="hidden" name="dk_time" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="dk_to" value="<?php echo esc_attr( $to ? wp_hash( $to ) . '|' . $to : '' ); ?>">
		<?php wp_nonce_field( 'danat_contact', 'dk_nonce' ); ?>
		<div class="dk-hp" aria-hidden="true"><label><?php esc_html_e( 'Leave empty', 'danat-site-kit' ); ?><input type="text" name="dk_website" tabindex="-1" autocomplete="off"></label></div>
		<p><label for="<?php echo esc_attr( $uid ); ?>-n"><?php esc_html_e( 'Full name', 'danat-site-kit' ); ?> *</label><input id="<?php echo esc_attr( $uid ); ?>-n" type="text" name="dk_name" autocomplete="name" required></p>
		<p><label for="<?php echo esc_attr( $uid ); ?>-e"><?php esc_html_e( 'Email', 'danat-site-kit' ); ?> *</label><input id="<?php echo esc_attr( $uid ); ?>-e" type="email" name="dk_email" autocomplete="email" required></p>
		<p><label for="<?php echo esc_attr( $uid ); ?>-p"><?php esc_html_e( 'Phone', 'danat-site-kit' ); ?></label><input id="<?php echo esc_attr( $uid ); ?>-p" type="tel" name="dk_phone" autocomplete="tel"></p>
		<p><label for="<?php echo esc_attr( $uid ); ?>-s"><?php esc_html_e( 'Service needed', 'danat-site-kit' ); ?></label>
			<select id="<?php echo esc_attr( $uid ); ?>-s" name="dk_service"><option value=""><?php esc_html_e( 'Select a service', 'danat-site-kit' ); ?></option>
				<?php foreach ( $services as $s ) : ?>
					<option value="<?php echo esc_attr( $s ); ?>"><?php echo esc_html( $s ); ?></option>
				<?php endforeach; ?>
			</select></p>
		<p class="dk-full"><label for="<?php echo esc_attr( $uid ); ?>-m"><?php esc_html_e( 'Tell us about your project', 'danat-site-kit' ); ?> *</label><textarea id="<?php echo esc_attr( $uid ); ?>-m" name="dk_message" rows="5" required></textarea></p>
		<p class="dk-full dk-consent"><label><input type="checkbox" name="dk_consent" value="1" required> <?php esc_html_e( 'I agree that my details are used to respond to my enquiry.', 'danat-site-kit' ); ?></label></p>
		<p class="dk-full"><button type="submit" class="dk-submit"><?php echo esc_html( $atts['button'] ); ?> →</button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'danat_contact_form', 'danat_kit_form' );

/**
 * Handle submissions.
 */
function danat_kit_handle_form() {
	$redirect = isset( $_POST['dk_redirect'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['dk_redirect'] ) ), home_url( '/' ) ) : home_url( '/' );
	$anchor   = isset( $_POST['dk_anchor'] ) ? sanitize_html_class( wp_unslash( $_POST['dk_anchor'] ) ) : '';
	$go       = function ( $status ) use ( $redirect, $anchor ) {
		wp_safe_redirect( add_query_arg( 'dk_contact', $status, $redirect ) . ( $anchor ? '#' . $anchor : '' ) );
		exit;
	};
	if ( ! isset( $_POST['dk_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dk_nonce'] ) ), 'danat_contact' ) ) {
		$go( 'failed' );
	}
	$started = isset( $_POST['dk_time'] ) ? absint( $_POST['dk_time'] ) : 0;
	if ( ! empty( $_POST['dk_website'] ) || ( $started && time() - $started < 3 ) ) {
		$go( 'sent' );
	}
	$name    = isset( $_POST['dk_name'] ) ? sanitize_text_field( wp_unslash( $_POST['dk_name'] ) ) : '';
	$email   = isset( $_POST['dk_email'] ) ? sanitize_email( wp_unslash( $_POST['dk_email'] ) ) : '';
	$phone   = isset( $_POST['dk_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['dk_phone'] ) ) : '';
	$service = isset( $_POST['dk_service'] ) ? sanitize_text_field( wp_unslash( $_POST['dk_service'] ) ) : '';
	$message = isset( $_POST['dk_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dk_message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$go( 'invalid' );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'dk_contact_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$go( 'failed' );
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	// Recipient: signed "to" from the shortcode, else the admin email.
	$to = get_option( 'admin_email' );
	if ( ! empty( $_POST['dk_to'] ) ) {
		$parts = explode( '|', sanitize_text_field( wp_unslash( $_POST['dk_to'] ) ), 2 );
		if ( 2 === count( $parts ) && hash_equals( wp_hash( $parts[1] ), $parts[0] ) && is_email( $parts[1] ) ) {
			$to = $parts[1];
		}
	}
	$body = "Name: $name\nEmail: $email\nPhone: " . ( $phone ? $phone : '-' ) . "\nService: " . ( $service ? $service : '-' ) . "\n\nMessage:\n$message\n\n-\nSent from: $redirect";
	$sent = wp_mail(
		$to,
		sprintf( '[%s] New enquiry from %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name ),
		$body,
		array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $email . '>' )
	);
	$go( $sent ? 'sent' : 'failed' );
}
add_action( 'admin_post_danat_contact', 'danat_kit_handle_form' );
add_action( 'admin_post_nopriv_danat_contact', 'danat_kit_handle_form' );

/**
 * Form CSS.
 */
function danat_kit_form_css() {
	return '
.dk-form{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.dk-form p{margin:0}
.dk-form .dk-full{grid-column:1/-1}
.dk-form label{display:block;font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:15px;letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;color:#51483B}
.dk-form input[type=text],.dk-form input[type=email],.dk-form input[type=tel],.dk-form select,.dk-form textarea{width:100%;padding:13px 15px;font:inherit;font-size:16px;color:#51483B;background:#fff;border:1px solid rgba(81,72,59,.3);border-radius:0}
.dk-form input:focus,.dk-form select:focus,.dk-form textarea:focus{outline:none;border-color:#89845F;box-shadow:0 0 0 3px rgba(137,132,95,.25)}
.dk-form .dk-consent label{display:flex;gap:10px;font-weight:400;color:#6F7258}
.dk-form .dk-submit{width:100%;padding:17px 28px;border:0;border-radius:0;background:#51483B;color:#F5F1E8;font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:18px;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:background .3s}
.dk-form .dk-submit:hover{background:#89845F}
.dk-hp{position:absolute!important;left:-9999px}
.dk-notice{grid-column:1/-1;padding:12px 16px;font-weight:600}
.dk-notice--ok{background:#e3ead9;color:#344436}
.dk-notice--err{background:#f4e2d8;color:#7a3a1e}
@media(max-width:560px){.dk-form{grid-template-columns:1fr}}
';
}
