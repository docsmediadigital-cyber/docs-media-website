<?php
/**
 * Plugin Name: Danat Al Sharq Site Kit
 * Description: Shows the Elementor templates "Danat Al Sharq Header" and "Danat Al Sharq Footer" (Templates > Saved Templates) on every page, so the header and footer are edited once in Elementor and all pages update. Adds the quote form shortcode [danat_contact_form] (use it in an Elementor Shortcode widget) and the [danat_year] shortcode. On first activation it sets Elementor's Global Colors and Fonts to the Danat Al Sharq palette and builds the header, footer and the Home, Landscaping, Contracting and Contact pages from Elementor containers and standard widgets, keeping a backup of each page's previous layout. If a template is missing, logged-in admins see a message explaining why.
 * Version: 1.1.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Danat Al Sharq
 * License: GPLv2 or later
 * Text Domain: danat-site-kit
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DANAT_KIT_VERSION', '1.1.1' );
define( 'DANAT_KIT_DIR', plugin_dir_path( __FILE__ ) );
define( 'DANAT_KIT_URL', plugin_dir_url( __FILE__ ) );
define( 'DANAT_KIT_HEADER', 'Danat Al Sharq Header' );
define( 'DANAT_KIT_FOOTER', 'Danat Al Sharq Footer' );

require DANAT_KIT_DIR . 'includes/form.php';
require DANAT_KIT_DIR . 'includes/build.php';

/* -------------------------------------------------------------------------
 * Shared header & footer
 * ---------------------------------------------------------------------- */

/**
 * ID of a published Elementor saved template by title.
 *
 * @param string $title Template title.
 * @return int
 */
function danat_kit_template_id( $title ) {
	$q = get_posts(
		array(
			'post_type'      => 'elementor_library',
			'post_status'    => 'publish',
			'title'          => $title,
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
		)
	);
	return $q ? (int) $q[0] : 0;
}

/**
 * Should the shared header/footer be shown on this request?
 *
 * @return bool
 */
function danat_kit_show_parts() {
	if ( is_admin() || ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	if ( is_singular( 'elementor_library' ) ) {
		return false; // Editing a template itself.
	}
	if ( is_singular() && 'elementor_canvas' === get_page_template_slug( get_queried_object_id() ) ) {
		return false; // Elementor Canvas = blank page by design.
	}
	return (bool) apply_filters( 'danat_kit_show_parts', true );
}

/**
 * Print a template, or an admin-only notice when it is missing.
 *
 * @param string $title Template title.
 * @param string $class Wrapper class.
 */
function danat_kit_render( $title, $class ) {
	$id = danat_kit_template_id( $title );
	if ( ! $id ) {
		if ( current_user_can( 'edit_pages' ) ) {
			printf(
				'<div style="background:#b32d2e;color:#fff;padding:12px 16px;font:14px/1.5 sans-serif;text-align:center">%s</div>',
				esc_html( sprintf( /* translators: %s: template title. */ __( 'Only admins see this: no published Elementor template named "%s" was found in Templates > Saved Templates, so it is not shown here.', 'danat-site-kit' ), $title ) )
			);
		}
		return;
	}
	$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );
	echo '<div class="' . esc_attr( $class ) . '">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
}

// Hello Elementor: hide the theme's own header/footer when ours are shown.
add_filter(
	'hello_elementor_header_footer',
	function ( $show ) {
		return danat_kit_show_parts() ? false : $show;
	}
);

add_action(
	'wp_body_open',
	function () {
		if ( danat_kit_show_parts() ) {
			danat_kit_render( DANAT_KIT_HEADER, 'danat-site-header' );
		}
	},
	5
);

add_action(
	'wp_footer',
	function () {
		if ( danat_kit_show_parts() ) {
			danat_kit_render( DANAT_KIT_FOOTER, 'danat-site-footer' );
		}
	},
	1
);

/**
 * Admin bar: Edit Header / Edit Footer.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( is_admin() || ! current_user_can( 'edit_pages' ) || ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		foreach ( array( DANAT_KIT_HEADER => __( 'Edit Header', 'danat-site-kit' ), DANAT_KIT_FOOTER => __( 'Edit Footer', 'danat-site-kit' ) ) as $title => $label ) {
			$id = danat_kit_template_id( $title );
			if ( $id ) {
				$bar->add_node(
					array(
						'id'     => 'danat-edit-' . sanitize_title( $label ),
						'parent' => 'site-name',
						'title'  => $label . ' (Elementor)',
						'href'   => add_query_arg( array( 'post' => $id, 'action' => 'elementor' ), admin_url( 'post.php' ) ),
					)
				);
			}
		}
	},
	80
);

/* -------------------------------------------------------------------------
 * Front-end styles (small helpers used by CSS classes in the layouts)
 * ---------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_register_style( 'danat-site-kit', false, array(), DANAT_KIT_VERSION );
		wp_enqueue_style( 'danat-site-kit' );
		wp_add_inline_style( 'danat-site-kit', danat_kit_css() );
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( DANAT_KIT_URL . 'assets/favicon.png' ) );
		}
	},
	3
);

/**
 * CSS. Every rule is a default; Elementor's Style tab overrides it.
 *
 * @return string
 */
function danat_kit_css() {
	return '
body{background:#E8E1D2}
.danat-site-header{position:sticky;top:0;z-index:999}
.admin-bar .danat-site-header{top:32px}
@media(max-width:782px){.admin-bar .danat-site-header{top:0}}
.danat-site-header.is-scrolled>.elementor>.e-con:first-child{box-shadow:0 10px 24px -18px rgba(81,72,59,.6)}
.dk-mobile-menu .elementor-tab-title{cursor:pointer}
.dk-mobile-menu .elementor-tab-content{position:absolute;left:0;right:0;background:#fff;padding:6px 20px 18px;border-bottom:3px solid #51483B;z-index:50}
.dk-mobile-menu .elementor-tab-content a{display:block;padding:12px 0;border-bottom:1px solid rgba(81,72,59,.15);color:#51483B;text-decoration:none;font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:20px;text-transform:uppercase;letter-spacing:1px}
.dk-hero-title .elementor-heading-title em{font-style:normal;color:#89845F}
.dk-title .elementor-heading-title{text-wrap:balance}
.dk-frame{position:relative}
.dk-frame img{width:100%;border:2px solid #51483B;box-shadow:14px 14px 0 #89845F}
.dk-frame-dark img{width:100%;border:2px solid #E8E1D2;box-shadow:14px 14px 0 #89845F}
.dk-division-img img{width:100%;aspect-ratio:3/2;object-fit:cover;border-bottom:1px solid rgba(81,72,59,.25)}
.dk-project-big img{width:100%;aspect-ratio:4/3;object-fit:cover}
.dk-project-small img{width:100%;aspect-ratio:3/2;object-fit:cover}
.dk-division{transition:transform .3s,box-shadow .3s}
.dk-division:hover{transform:translateY(-4px);box-shadow:10px 10px 0 #51483B}
.dk-index-row .elementor-heading-title a{color:inherit}
.dk-index-row:hover .elementor-heading-title{color:#89845F!important}
.elementor-widget-button .elementor-button{transition:background .25s,color .25s,border-color .25s}
.dk-faq .elementor-accordion-item{border-left:0!important;border-right:0!important}
.dk-faq .elementor-tab-title{border-top:0!important}
@media(max-width:767px){
 .dk-frame img,.dk-frame-dark img{box-shadow:8px 8px 0 #89845F}
 .dk-btns .elementor-widget-button{width:100%}
 .dk-btns .elementor-widget-button .elementor-button{width:100%;justify-content:center}
}
' . danat_kit_form_css();
}

add_action(
	'wp_footer',
	function () {
		?>
		<script>
		(function(){var h=document.querySelector('.danat-site-header');if(!h){return;}var f=function(){h.classList.toggle('is-scrolled',window.scrollY>10);};window.addEventListener('scroll',f,{passive:true});f();
		document.addEventListener('click',function(e){var a=e.target.closest('.dk-mobile-menu .elementor-tab-content a');if(a){var t=a.closest('.dk-mobile-menu').querySelector('.elementor-tab-title.elementor-active');if(t){t.click();}}});})();
		</script>
		<?php
	},
	99
);

/* -------------------------------------------------------------------------
 * Activation: build once on the next request (Elementor fully loaded).
 * ---------------------------------------------------------------------- */

register_activation_hook(
	__FILE__,
	function () {
		update_option( 'danat_kit_pending_build', 1, false );
	}
);

add_action(
	'wp_loaded',
	function () {
		if ( ! get_option( 'danat_kit_pending_build' ) || ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
			return;
		}
		if ( ! add_option( 'danat_kit_build_lock', time(), '', false ) ) {
			if ( time() - (int) get_option( 'danat_kit_build_lock' ) < 120 ) {
				return;
			}
			update_option( 'danat_kit_build_lock', time(), false );
		}
		danat_kit_build_all();
		delete_option( 'danat_kit_pending_build' );
		delete_option( 'danat_kit_build_lock' );
	},
	30
);

// One-time repair for sites built with 1.0.0.
add_action(
	'wp_loaded',
	function () {
		if ( ! did_action( 'elementor/loaded' ) || version_compare( (string) get_option( 'danat_kit_repaired', '0' ), '1.0.1', '>=' ) ) {
			return;
		}
		update_option( 'danat_kit_repaired', '1.0.1', false );
		danat_kit_repair_autosaves();
	},
	40
);

// 1.0.2: image first, text second on tablets and phones.
add_action(
	'wp_loaded',
	function () {
		if ( ! did_action( 'elementor/loaded' ) || get_option( 'danat_kit_media_first' ) ) {
			return;
		}
		update_option( 'danat_kit_media_first', 1, false );
		danat_kit_media_first_migration();
	},
	45
);

// 1.1.0: Danat Al Sharq's own design (distinct from other sites).
add_action(
	'wp_loaded',
	function () {
		if ( ! did_action( 'elementor/loaded' ) || get_option( 'danat_kit_design' ) === '1.1.0' || get_option( 'danat_kit_pending_build' ) ) {
			return;
		}
		update_option( 'danat_kit_design', '1.1.0', false );
		update_option( 'danat_kit_media_first', 1, false );
		danat_kit_redesign();
	},
	50
);

// 1.1.1: About us section + header link.
add_action(
	'wp_loaded',
	function () {
		if ( ! did_action( 'elementor/loaded' ) || get_option( 'danat_kit_about' ) || get_option( 'danat_kit_design' ) !== '1.1.0' ) {
			return;
		}
		update_option( 'danat_kit_about', 1, false );
		danat_kit_add_about();
	},
	55
);

add_shortcode(
	'danat_year',
	function () {
		return esc_html( wp_date( 'Y' ) );
	}
);
