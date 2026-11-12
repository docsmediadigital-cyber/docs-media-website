<?php
/**
 * 1.3.6: replace the placeholder phone (tel:+000000000000) in buttons and links
 * with the real number the owner entered in the footer's contact list.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The real phone link from the footer (e.g. "tel:+971501234567"), or ''.
 *
 * @return string
 */
function danat_kit_real_phone() {
	$footer = danat_kit_part_id( 'footer' );
	$data   = $footer ? danat_kit_decode_layout( get_post_meta( $footer, '_elementor_data', true ) ) : null;
	if ( ! is_array( $data ) ) {
		return '';
	}
	$found = '';
	$walk  = function ( $v ) use ( &$walk, &$found ) {
		if ( $found || ! is_array( $v ) ) {
			return;
		}
		if ( isset( $v['url'] ) && is_string( $v['url'] ) && 0 === strpos( $v['url'], 'tel:' ) ) {
			$num = preg_replace( '/[^0-9+]/', '', substr( $v['url'], 4 ) );
			if ( strlen( preg_replace( '/\D/', '', $num ) ) >= 7 && ! preg_match( '/^\+?0+$/', $num ) ) {
				$found = 'tel:' . $num;
				return;
			}
		}
		foreach ( $v as $x ) {
			$walk( $x );
		}
	};
	$walk( $data );
	return $found;
}

/**
 * Swap the placeholder phone link on every Elementor page and template.
 *
 * @return int Number of posts changed.
 */
function danat_kit_phone_migration() {
	$real = danat_kit_real_phone();
	if ( ! $real ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => array( 'page', 'elementor_library' ),
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'meta_key'       => '_elementor_edit_mode',
			'meta_value'     => 'builder',
		)
	);
	$count = 0;
	foreach ( $ids as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( ! is_string( $raw ) || false === strpos( $raw, '+000000000000' ) ) {
			continue;
		}
		$data = danat_kit_decode_layout( $raw );
		if ( ! is_array( $data ) ) {
			continue;
		}
		array_walk_recursive(
			$data,
			function ( &$v ) use ( $real ) {
				if ( is_string( $v ) && false !== strpos( $v, 'tel:+000000000000' ) ) {
					$v = str_replace( 'tel:+000000000000', $real, $v );
				}
			}
		);
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		delete_post_meta( $id, '_elementor_css' );
		delete_post_meta( $id, '_elementor_element_cache' );
		dk_clear_autosaves( $id );
		$count++;
	}
	if ( $count && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return $count;
}
