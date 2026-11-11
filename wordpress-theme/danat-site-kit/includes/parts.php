<?php
/**
 * Shared header & footer: global assignment that survives editing.
 *
 * - Templates are assigned by ID (Appearance > Header & Footer), so renaming,
 *   saving as draft or re-saving a template in Elementor never detaches it.
 * - If an assigned template is deleted, trashed or saved empty, a built-in
 *   header/footer in the same design is shown instead: the site is never left
 *   without a header, on any page or device.
 * - Shown on every front-end page, including Elementor Canvas pages, 404,
 *   search and archives.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Statuses that still count as "assigned" (not trash / auto-draft).
 *
 * @return array
 */
function danat_kit_live_statuses() {
	return array( 'publish', 'private', 'draft', 'pending', 'future' );
}

/**
 * Is $id a usable Elementor template?
 *
 * @param int $id Post ID.
 * @return bool
 */
function danat_kit_valid_template( $id ) {
	$p = $id ? get_post( $id ) : null;
	return $p && 'elementor_library' === $p->post_type && in_array( $p->post_status, danat_kit_live_statuses(), true );
}

/**
 * Template ID for a part ("header" or "footer"), resolved by:
 * 1. the assigned ID (option), 2. the original title, any live status.
 * The result is remembered so later renames do not matter.
 *
 * @param string $type header|footer.
 * @return int
 */
function danat_kit_part_id( $type ) {
	$opt = 'danat_kit_' . $type . '_id';
	$id  = (int) get_option( $opt );
	if ( danat_kit_valid_template( $id ) ) {
		return $id;
	}
	$title = 'footer' === $type ? DANAT_KIT_FOOTER : DANAT_KIT_HEADER;
	$q     = get_posts(
		array(
			'post_type'      => 'elementor_library',
			'post_status'    => danat_kit_live_statuses(),
			'title'          => $title,
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		)
	);
	$id = $q ? (int) $q[0] : 0;
	if ( $id ) {
		update_option( $opt, $id, true );
	}
	return $id;
}

/**
 * Backwards-compatible lookup by title (used by older code paths).
 *
 * @param string $title Template title.
 * @return int
 */
function danat_kit_template_id( $title ) {
	if ( DANAT_KIT_HEADER === $title ) {
		return danat_kit_part_id( 'header' );
	}
	if ( DANAT_KIT_FOOTER === $title ) {
		return danat_kit_part_id( 'footer' );
	}
	$q = get_posts( array( 'post_type' => 'elementor_library', 'post_status' => danat_kit_live_statuses(), 'title' => $title, 'posts_per_page' => 1, 'fields' => 'ids' ) );
	return $q ? (int) $q[0] : 0;
}

/**
 * Should the shared header/footer be shown on this request?
 *
 * @return bool
 */
function danat_kit_show_parts() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return false;
	}
	if ( is_singular( 'elementor_library' ) ) {
		return false; // The template itself is being edited/previewed.
	}
	return (bool) apply_filters( 'danat_kit_show_parts', true );
}

/**
 * Elementor HTML for a part, or '' when it has nothing visible.
 *
 * @param string $type header|footer.
 * @return string
 */
function danat_kit_part_html( $type ) {
	static $cache = array();
	if ( isset( $cache[ $type ] ) ) {
		return $cache[ $type ];
	}
	$html = '';
	$id   = did_action( 'elementor/loaded' ) ? danat_kit_part_id( $type ) : 0;
	if ( $id && class_exists( '\Elementor\Plugin' ) ) {
		$html = (string) \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );
		// Treat a template with no visible content (all widgets deleted) as empty.
		$visible = trim( wp_strip_all_tags( preg_replace( '#<(style|script)[^>]*>.*?</\1>#is', '', $html ) ) );
		if ( '' === $visible && false === stripos( $html, '<img' ) && false === stripos( $html, '<svg' ) ) {
			$html = '';
		}
	}
	$cache[ $type ] = $html;
	return $html;
}

// Hello Elementor: our header/footer (or the built-in backup) always replaces the theme's.
add_filter(
	'hello_elementor_header_footer',
	function ( $show ) {
		return danat_kit_show_parts() ? false : $show;
	}
);

add_action(
	'wp_body_open',
	function () {
		if ( ! danat_kit_show_parts() || did_action( 'danat_kit_header_printed' ) ) {
			return;
		}
		do_action( 'danat_kit_header_printed' );
		$html = danat_kit_part_html( 'header' );
		echo '<div class="danat-site-header" id="danat-site-header">';
		if ( '' !== $html ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
		} else {
			danat_kit_fallback_header();
		}
		echo '</div>';
	},
	5
);

add_action(
	'wp_footer',
	function () {
		if ( ! danat_kit_show_parts() || did_action( 'danat_kit_footer_printed' ) ) {
			return;
		}
		do_action( 'danat_kit_footer_printed' );
		$html = danat_kit_part_html( 'footer' );
		echo '<div class="danat-site-footer">';
		if ( '' !== $html ) {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
		} else {
			danat_kit_fallback_footer();
		}
		echo '</div>';
	},
	1
);

/**
 * Built-in backup header (same design), used only if the template is missing
 * or empty. Admins also see a one-line notice explaining how to restore it.
 */
function danat_kit_fallback_header() {
	$items = function_exists( 'dk_menu_items' ) ? dk_menu_items() : array( array( 'Home', home_url( '/' ) ) );
	if ( current_user_can( 'edit_pages' ) ) {
		printf(
			'<div class="dk-fb-notice">%s <a href="%s">%s</a></div>',
			esc_html__( 'Only admins see this: the Elementor header template is missing or empty, so the built-in header is shown.', 'danat-site-kit' ),
			esc_url( admin_url( 'themes.php?page=danat-header-footer' ) ),
			esc_html__( 'Fix in Appearance → Header & Footer', 'danat-site-kit' )
		);
	}
	?>
	<header class="dk-fb-header">
		<a class="dk-fb-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( DANAT_KIT_URL . 'assets/logo-horizontal.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="220" height="51"></a>
		<nav class="dk-fb-nav" aria-label="<?php esc_attr_e( 'Main menu', 'danat-site-kit' ); ?>">
			<?php foreach ( $items as $m ) : ?>
				<a href="<?php echo esc_url( $m[1] ); ?>"><?php echo esc_html( $m[0] ); ?></a>
			<?php endforeach; ?>
			<a class="dk-fb-cta" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Get a Quotation', 'danat-site-kit' ); ?></a>
		</nav>
		<details class="dk-fb-mobile">
			<summary><?php esc_html_e( 'Menu', 'danat-site-kit' ); ?> ☰</summary>
			<div>
				<?php foreach ( $items as $m ) : ?>
					<a href="<?php echo esc_url( $m[1] ); ?>"><?php echo esc_html( $m[0] ); ?></a>
				<?php endforeach; ?>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Get a Quotation', 'danat-site-kit' ); ?> →</a>
			</div>
		</details>
	</header>
	<?php
}

/**
 * Built-in backup footer.
 */
function danat_kit_fallback_footer() {
	?>
	<footer class="dk-fb-footer">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact us', 'danat-site-kit' ); ?></a>
	</footer>
	<?php
}

/**
 * CSS for the header wrapper (sticky, always visible) and the backup parts.
 *
 * @return string
 */
function danat_kit_parts_css() {
	return '
.danat-site-header{position:sticky;top:0;z-index:999;display:block!important}
.admin-bar .danat-site-header{top:32px}
@media(max-width:782px){.admin-bar .danat-site-header{top:0}}
/* The header bar itself can never be hidden by a device visibility setting. */
@media(min-width:1025px){.danat-site-header>.elementor>.elementor-element.elementor-hidden-desktop{display:flex!important}}
@media(min-width:768px) and (max-width:1024px){.danat-site-header>.elementor>.elementor-element.elementor-hidden-tablet{display:flex!important}}
@media(max-width:767px){.danat-site-header>.elementor>.elementor-element.elementor-hidden-mobile{display:flex!important}}
/* Header layout: one line, menu then button. */
.danat-site-header .dk-menu .elementor-icon-list-items{flex-wrap:nowrap!important}
.danat-site-header .dk-menu .elementor-icon-list-item,.danat-site-header .elementor-button-text{white-space:nowrap}
.danat-site-header .e-con-inner,.danat-site-header>.elementor>.e-con{flex-wrap:nowrap}
@media(min-width:1025px) and (max-width:1300px){
 .danat-site-header .dk-menu .elementor-icon-list-items.elementor-inline-items .elementor-icon-list-item{margin-left:9px!important;margin-right:9px!important}
 .danat-site-header .dk-menu .elementor-icon-list-text{font-size:16px!important;letter-spacing:.6px!important}
 .danat-site-header .elementor-widget-button .elementor-button{padding:12px 16px!important;font-size:15px!important}
 .danat-site-header .elementor-widget-image img{max-width:190px}
}
.dk-fb-notice{background:#b32d2e;color:#fff;font:14px/1.5 sans-serif;padding:8px 16px;text-align:center}
.dk-fb-notice a{color:#fff;text-decoration:underline}
.dk-fb-header{display:flex;align-items:center;justify-content:space-between;gap:24px;padding:14px 24px;background:#fff;border-bottom:3px solid #51483B;font-family:"Barlow Condensed",sans-serif}
.dk-fb-logo img{display:block;height:auto;max-width:200px}
.dk-fb-nav{display:flex;align-items:center;gap:28px}
.dk-fb-nav a,.dk-fb-mobile a{color:#51483B;text-decoration:none;text-transform:uppercase;font-weight:600;font-size:18px;letter-spacing:1px}
.dk-fb-nav a:hover{color:#89845F}
.dk-fb-nav .dk-fb-cta{background:#89845F;color:#fff;padding:12px 20px}
.dk-fb-mobile{display:none;position:relative}
.dk-fb-mobile summary{list-style:none;cursor:pointer;background:#51483B;color:#F5F1E8;padding:10px 16px;text-transform:uppercase;font-weight:600;letter-spacing:1px}
.dk-fb-mobile summary::-webkit-details-marker{display:none}
.dk-fb-mobile div{position:absolute;right:0;top:100%;width:min(80vw,320px);background:#fff;border-bottom:3px solid #51483B;padding:6px 18px 14px}
.dk-fb-mobile div a{display:block;padding:11px 0;border-bottom:1px solid rgba(81,72,59,.15)}
@media(max-width:1024px){.dk-fb-nav{display:none}.dk-fb-mobile{display:block}.dk-fb-logo img{max-width:170px}}
.dk-fb-footer{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:20px 24px;background:#51483B;color:#F5F1E8;font-family:"Barlow",sans-serif}
.dk-fb-footer a{color:#F5F1E8}
';
}

/* -------------------------------------------------------------------------
 * Admin: Appearance > Header & Footer (assignment + restore)
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Header & Footer', 'danat-site-kit' ), __( 'Header & Footer', 'danat-site-kit' ), 'edit_theme_options', 'danat-header-footer', 'danat_kit_parts_screen' );
	}
);

/**
 * Settings screen.
 */
function danat_kit_parts_screen() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$templates = get_posts( array( 'post_type' => 'elementor_library', 'post_status' => danat_kit_live_statuses(), 'posts_per_page' => 200, 'orderby' => 'title', 'order' => 'ASC' ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Header & Footer', 'danat-site-kit' ); ?></h1>
		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Saved.', 'danat-site-kit' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'The selected Elementor templates are shown at the top and bottom of every page on desktop, tablet and mobile. Edit them with Elementor; renaming or re-saving a template does not detach it. If a template is deleted or emptied, a built-in header/footer in the same design is shown until you restore or choose another one.', 'danat-site-kit' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="danat_kit_parts">
			<?php wp_nonce_field( 'danat_kit_parts' ); ?>
			<table class="form-table" role="presentation">
				<?php
				foreach ( array( 'header' => __( 'Site header', 'danat-site-kit' ), 'footer' => __( 'Site footer', 'danat-site-kit' ) ) as $type => $label ) :
					$current = danat_kit_part_id( $type );
					?>
					<tr>
						<th scope="row"><label for="dk-<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<select id="dk-<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $type ); ?>">
								<option value="0"><?php esc_html_e( '— None (use built-in) —', 'danat-site-kit' ); ?></option>
								<?php foreach ( $templates as $t ) : ?>
									<option value="<?php echo esc_attr( $t->ID ); ?>" <?php selected( $current, $t->ID ); ?>><?php echo esc_html( $t->post_title . ( 'publish' !== $t->post_status ? ' (' . $t->post_status . ')' : '' ) ); ?></option>
								<?php endforeach; ?>
							</select>
							<?php if ( $current ) : ?>
								<a class="button" href="<?php echo esc_url( add_query_arg( array( 'post' => $current, 'action' => 'elementor' ), admin_url( 'post.php' ) ) ); ?>"><?php esc_html_e( 'Edit with Elementor', 'danat-site-kit' ); ?></a>
							<?php else : ?>
								<span style="color:#b32d2e"><?php esc_html_e( 'Not assigned: the built-in version is shown.', 'danat-site-kit' ); ?></span>
							<?php endif; ?>
							<p><label><input type="checkbox" name="restore_<?php echo esc_attr( $type ); ?>" value="1"> <?php esc_html_e( 'Create a fresh copy of the original Danat Al Sharq design and assign it', 'danat-site-kit' ); ?></label></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_danat_kit_parts',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'danat-site-kit' ) );
		}
		check_admin_referer( 'danat_kit_parts' );
		foreach ( array( 'header', 'footer' ) as $type ) {
			if ( ! empty( $_POST[ 'restore_' . $type ] ) ) {
				$id = danat_kit_create_part( $type );
			} else {
				$id = isset( $_POST[ $type ] ) ? absint( $_POST[ $type ] ) : 0;
			}
			update_option( 'danat_kit_' . $type . '_id', danat_kit_valid_template( $id ) ? $id : 0, true );
		}
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		wp_safe_redirect( admin_url( 'themes.php?page=danat-header-footer&updated=1' ) );
		exit;
	}
);

/**
 * Create a new header/footer template from the original design.
 *
 * @param string $type header|footer.
 * @return int
 */
function danat_kit_create_part( $type ) {
	if ( ! function_exists( 'dk_header_data' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
		return 0;
	}
	$title = 'footer' === $type ? DANAT_KIT_FOOTER : DANAT_KIT_HEADER;
	$id    = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'post_title' => $title ) );
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	dk_save( $id, 'footer' === $type ? dk_footer_data() : dk_header_data(), 'container' );
	wp_set_object_terms( $id, 'container', 'elementor_library_type' );
	return (int) $id;
}

/**
 * Admin notice when the header or footer is not assigned.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$missing = array();
		foreach ( array( 'header' => __( 'header', 'danat-site-kit' ), 'footer' => __( 'footer', 'danat-site-kit' ) ) as $type => $label ) {
			if ( ! danat_kit_part_id( $type ) ) {
				$missing[] = $label;
			}
		}
		if ( $missing ) {
			printf(
				'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
				esc_html( sprintf( /* translators: %s: header and/or footer. */ __( 'Danat Al Sharq: no Elementor template is assigned for the site %s, so the built-in version is shown.', 'danat-site-kit' ), implode( ' & ', $missing ) ) ),
				esc_url( admin_url( 'themes.php?page=danat-header-footer' ) ),
				esc_html__( 'Assign or restore it', 'danat-site-kit' )
			);
		}
	}
);
