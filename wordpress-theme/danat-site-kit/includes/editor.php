<?php
/**
 * Editing the header/footer templates in Elementor (1.3.3).
 *
 * - The template is previewed on a blank canvas (no theme header, page title or
 *   theme footer around it), so the editor shows exactly what visitors see.
 * - The header's own layout CSS also applies inside the editor.
 * - The Services dropdown opens on hover or while one of its parts is selected;
 *   the phone menu opens as a panel under its button only when clicked.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * header|footer when the current request shows the header/footer template itself.
 *
 * @return string
 */
function danat_kit_part_preview_type() {
	if ( ! is_singular( 'elementor_library' ) ) {
		return '';
	}
	$id = (int) get_queried_object_id();
	foreach ( array( 'header', 'footer' ) as $type ) {
		if ( $id && danat_kit_part_id( $type ) === $id ) {
			return $type;
		}
	}
	return '';
}

// Blank canvas for the header/footer template (editor preview and direct view).
add_filter(
	'template_include',
	function ( $template ) {
		if ( ! danat_kit_part_preview_type() || ! defined( 'ELEMENTOR_PATH' ) ) {
			return $template;
		}
		$canvas = ELEMENTOR_PATH . 'modules/page-templates/templates/canvas.php';
		return file_exists( $canvas ) ? $canvas : $template;
	},
	999
);

// Hello Elementor: never wrap the template in the theme header/footer or page title.
add_filter(
	'hello_elementor_header_footer',
	function ( $show ) {
		return danat_kit_part_preview_type() ? false : $show;
	},
	20
);
add_filter(
	'hello_elementor_page_title',
	function ( $show ) {
		return danat_kit_part_preview_type() ? false : $show;
	},
	20
);

add_filter(
	'body_class',
	function ( $classes ) {
		$type = danat_kit_part_preview_type();
		if ( $type ) {
			$classes[] = 'dk-part-preview';
			$classes[] = 'dk-' . $type . '-preview';
		}
		return $classes;
	}
);

/**
 * Extra CSS for the template preview.
 *
 * @return string
 */
function danat_kit_editor_css() {
	if ( ! danat_kit_part_preview_type() ) {
		return '';
	}
	// Re-use every ".danat-site-header <descendant>" rule for the template preview.
	$header_rules = str_replace( '.danat-site-header ', 'body.dk-header-preview ', danat_kit_parts_css() . danat_kit_services_css() );
	return $header_rules . '
body.dk-part-preview{background:#E8E1D2;min-height:100vh}
body.dk-header-preview{padding-bottom:420px}
/* Dropdown: hover, or while the dropdown / one of its widgets is selected. */
.elementor-editor-active .dk-dropdown>.dk-submenu,.elementor-editor-preview .dk-dropdown>.dk-submenu{opacity:0;visibility:hidden}
.elementor-editor-active .dk-dropdown:hover>.dk-submenu,.elementor-editor-active .dk-dropdown.elementor-element-editable>.dk-submenu,.elementor-editor-active .dk-dropdown:has(.elementor-element-editable)>.dk-submenu,.elementor-editor-active .dk-dropdown:has(.elementor-element-editable)>.e-con-inner>.dk-submenu{opacity:1;visibility:visible;transform:none}
/* Phone menu: a panel under its button, only when opened. */
.elementor-editor-active .dk-mobile-menu{position:relative}
.elementor-editor-active .dk-mobile-menu .elementor-tab-content{position:absolute!important;top:calc(100% + 14px);left:auto!important;right:0!important;width:340px!important;max-width:90vw;max-height:none}
.elementor-editor-active .dk-mobile-menu .elementor-tab-content:not(.elementor-active){display:none!important}
';
}
