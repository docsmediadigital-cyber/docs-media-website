<?php
/**
 * Plugin Name: Danat Al Sharq Site Kit
 * Description: Shows the Elementor templates "Danat Al Sharq Header" and "Danat Al Sharq Footer" (Templates > Saved Templates) on every page, so the header and footer are edited once in Elementor and all pages update. Adds the quote form shortcode [danat_contact_form] (use it in an Elementor Shortcode widget) and the [danat_year] shortcode. On first activation it sets Elementor's Global Colors and Fonts to the Danat Al Sharq palette and builds the header, footer and the Home, Landscaping, Contracting and Contact pages from Elementor containers and standard widgets, keeping a backup of each page's previous layout. If a template is missing, logged-in admins see a message explaining why.
 * Version: 1.0.2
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

define( 'DANAT_KIT_VERSION', '1.0.2' );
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
body{background:#F5F1E8}
.danat-site-header{position:sticky;top:0;z-index:999}
.admin-bar .danat-site-header{top:32px}
@media(max-width:782px){.admin-bar .danat-site-header{top:0}}
.danat-site-header .e-con,.danat-site-header .elementor-section{transition:box-shadow .3s}
.danat-site-header.is-scrolled>.elementor>.e-con:first-child{box-shadow:0 8px 30px -22px rgba(52,68,54,.5)}
.dk-menu .elementor-icon-list-item a{transition:color .25s}
.dk-mobile-menu .elementor-tab-title{cursor:pointer}
.dk-mobile-menu .elementor-tab-content a{display:block;padding:10px 0;border-bottom:1px solid rgba(81,72,59,.12);color:#344436;text-decoration:none;font-weight:600}
.dk-mobile-menu .elementor-tab-content{position:absolute;left:0;right:0;background:#F5F1E8;padding:8px 20px 20px;box-shadow:0 20px 40px -24px rgba(52,68,54,.5);z-index:50}
.dk-eyebrow .elementor-heading-title::before{content:"";display:inline-block;width:28px;height:1px;background:currentColor;vertical-align:middle;margin-right:12px}
.dk-title .elementor-heading-title em{font-style:italic;color:#89845F}
.dk-title .elementor-heading-title{text-wrap:balance}
.dk-arch img{width:100%;aspect-ratio:4/5;object-fit:cover;border-radius:240px 240px 18px 18px!important;box-shadow:0 24px 60px -28px rgba(52,68,54,.35)}
.dk-tall img{width:100%;aspect-ratio:5/6;object-fit:cover;box-shadow:0 24px 60px -28px rgba(52,68,54,.35)}
.dk-project img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:12px}
.dk-card{transition:transform .4s cubic-bezier(.22,1,.36,1),box-shadow .4s cubic-bezier(.22,1,.36,1)}
.dk-card:hover{transform:translateY(-6px);box-shadow:0 24px 60px -28px rgba(52,68,54,.35)}
.dk-wordmark{overflow:hidden}
.dk-wordmark .elementor-heading-title{line-height:1;letter-spacing:-.04em;white-space:nowrap;color:transparent!important;-webkit-text-stroke:1px rgba(232,225,210,.22)}
.elementor-widget-button .elementor-button{transition:transform .3s,background .3s,color .3s}
.elementor-widget-button .elementor-button:hover{transform:translateY(-2px)}
.dk-faq .elementor-accordion-item{border-left:0!important;border-right:0!important}
.dk-faq .elementor-tab-title{border-top:0!important}
@media(max-width:767px){
 .dk-arch img{aspect-ratio:1/1;border-radius:160px 160px 18px 18px!important}
 .dk-tall img{aspect-ratio:16/11}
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

add_shortcode(
	'danat_year',
	function () {
		return esc_html( wp_date( 'Y' ) );
	}
);
