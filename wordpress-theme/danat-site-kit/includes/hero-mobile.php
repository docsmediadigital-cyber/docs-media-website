<?php
/**
 * 1.3.4: mobile/tablet look of the homepage hero image (desktop untouched).
 *
 * Only responsive (_tablet / _mobile) settings are written, so the desktop
 * design stays exactly as edited. Everything remains editable in Elementor
 * (Image widget > Style, with the device switcher on Tablet / Mobile).
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply the mobile hero image settings to the front page.
 *
 * @return bool
 */
function danat_kit_mobile_hero_migration() {
	$page = (int) get_option( 'page_on_front' );
	if ( ! $page ) {
		return false;
	}
	$raw  = get_post_meta( $page, '_elementor_data', true );
	$data = danat_kit_decode_layout( $raw );
	if ( ! is_array( $data ) ) {
		return false;
	}
	// The hero is the section with the "top" anchor, or else the first section.
	$hero_index = 0;
	foreach ( $data as $i => $sec ) {
		if ( isset( $sec['settings']['_element_id'] ) && 'top' === $sec['settings']['_element_id'] ) {
			$hero_index = $i;
			break;
		}
	}
	$done = false;
	$walk = function ( &$els, $depth ) use ( &$walk, &$done ) {
		foreach ( $els as &$el ) {
			if ( $done ) {
				return;
			}
			if ( isset( $el['widgetType'] ) && 'image' === $el['widgetType'] ) {
				$s                              = &$el['settings'];
				$s['height_tablet']             = dk_px( 480 );
				$s['height_mobile']             = dk_px( 340 );
				$s['object-fit_tablet']         = 'cover';
				$s['object-fit_mobile']         = 'cover';
				$s['object-position_mobile']    = 'center center';
				$s['image_border_radius_mobile'] = dk_dim( 14 );
				$cls                            = isset( $s['_css_classes'] ) ? $s['_css_classes'] : '';
				if ( false === strpos( $cls, 'dk-hero-media' ) ) {
					$s['_css_classes'] = trim( $cls . ' dk-hero-media' );
				}
				$done = true;
				return;
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'], $depth + 1 );
			}
		}
	};
	$walk( $data[ $hero_index ]['elements'], 0 );
	if ( ! $done ) {
		return false;
	}
	// Slightly tighter gap between the image and the text on phones.
	foreach ( $data[ $hero_index ]['elements'] as &$row ) {
		if ( isset( $row['elType'] ) && 'container' === $row['elType'] ) {
			$row['settings']['flex_gap_mobile'] = array( 'column' => '0', 'row' => '28', 'isLinked' => false, 'unit' => 'px', 'size' => 0 );
			break;
		}
	}
	unset( $row );
	update_post_meta( $page, '_danat_backup_v134_elementor_data', is_string( $raw ) ? wp_slash( $raw ) : wp_slash( wp_json_encode( $raw ) ) );
	update_post_meta( $page, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $page, '_elementor_css' );
	delete_post_meta( $page, '_elementor_element_cache' );
	dk_clear_autosaves( $page );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}

/**
 * Mobile/tablet frame for the hero image (class dk-hero-media).
 *
 * @return string
 */
function danat_kit_mobile_hero_css() {
	return '
@media(max-width:1024px){
 .dk-hero-media{position:relative;width:100%}
 .dk-hero-media img{display:block;width:100%!important;border:0!important;box-shadow:0 26px 44px -22px rgba(0,0,0,.75)!important}
 .dk-hero-media::before{content:"";position:absolute;top:-10px;right:-10px;bottom:10px;left:10px;border:1px solid rgba(232,225,210,.4);border-radius:18px;pointer-events:none}
 .dk-hero-media::after{content:"";position:absolute;inset:0;border-radius:14px;background:linear-gradient(180deg,rgba(0,0,0,0) 55%,rgba(0,0,0,.38) 100%);pointer-events:none}
}
@media(max-width:767px){
 .dk-hero-media{margin:10px 10px 0 0}
 .dk-hero-media::before{top:-8px;right:-8px;bottom:8px;left:8px;border-radius:16px}
}
';
}
