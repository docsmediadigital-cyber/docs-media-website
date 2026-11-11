<?php
/**
 * Elementor layout integrity guard.
 *
 * Problem seen on this site: a save left a template's _elementor_data with its
 * backslashes stripped (quotes inside HTML no longer escaped), so the JSON could
 * not be read and Elementor rendered the header as empty.
 *
 * This guard, for the header/footer templates and every Elementor page:
 * - checks the stored layout after each Elementor save and before rendering;
 * - repairs the "stripped backslashes" damage while keeping every edit;
 * - otherwise restores the last version that could be read;
 * - keeps a last-known-good copy (_danat_good_elementor_data) of each layout.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Re-escape a JSON document whose backslashes were stripped.
 *
 * Inside a string, a double quote only ends the string when the next
 * non-space character is , : } ] or the end. Any other quote (for example in
 * href="...") is part of the text and is escaped again. Lost "\uXXXX" escapes
 * ("u2192") are restored.
 *
 * @param string $s Damaged JSON.
 * @return string
 */
function danat_kit_json_repair( $s ) {
	$out = '';
	$len = strlen( $s );
	$in  = false;
	for ( $i = 0; $i < $len; $i++ ) {
		$c = $s[ $i ];
		if ( ! $in ) {
			if ( '"' === $c ) {
				$in = true;
			}
			$out .= $c;
			continue;
		}
		if ( '\\' === $c && $i + 1 < $len ) {
			$out .= $c . $s[ ++$i ];
			continue;
		}
		if ( '"' === $c ) {
			$j = $i + 1;
			while ( $j < $len && ctype_space( $s[ $j ] ) ) {
				$j++;
			}
			if ( $j >= $len || false !== strpos( ',:}]', $s[ $j ] ) ) {
				$in   = false;
				$out .= $c;
			} else {
				$out .= '\\"';
			}
			continue;
		}
		if ( "\n" === $c ) {
			$out .= '\\n';
			continue;
		}
		if ( "\r" === $c || "\t" === $c ) {
			$out .= "\r" === $c ? '\\r' : '\\t';
			continue;
		}
		$out .= $c;
	}
	// Restore lost unicode escapes such as "u2192" (→) that follow a space or quote.
	return preg_replace( '/(?<=[\s>"])u([0-9a-fA-F]{4})(?=[\s<"])/', '\\\\u$1', $out );
}

/**
 * Decode stored layout JSON; null when unreadable.
 *
 * @param mixed $raw Raw meta.
 * @return array|null
 */
function danat_kit_decode_layout( $raw ) {
	if ( is_array( $raw ) ) {
		return $raw;
	}
	if ( ! is_string( $raw ) || '' === trim( $raw ) ) {
		return null;
	}
	$data = json_decode( $raw, true );
	return is_array( $data ) ? $data : null;
}

/**
 * Check one post's Elementor layout; repair or restore it when unreadable.
 *
 * @param int $post_id Post ID.
 * @return string ok|repaired|restored|broken|none
 */
function danat_kit_check_layout( $post_id ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'builder' !== get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
		return 'none';
	}
	$raw  = get_post_meta( $post_id, '_elementor_data', true );
	$data = danat_kit_decode_layout( $raw );
	if ( null !== $data ) {
		danat_kit_snapshot( $post_id, $data );
		return 'ok';
	}

	$status = 'broken';
	if ( is_string( $raw ) && '' !== trim( $raw ) ) {
		$fixed = danat_kit_decode_layout( danat_kit_json_repair( $raw ) );
		if ( null !== $fixed ) {
			$data   = $fixed;
			$status = 'repaired';
		}
	}
	if ( 'broken' === $status ) {
		$good = danat_kit_decode_layout( get_post_meta( $post_id, '_danat_good_elementor_data', true ) );
		if ( null !== $good ) {
			$data   = $good;
			$status = 'restored';
		}
	}
	if ( 'broken' === $status ) {
		return $status;
	}

	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $post_id, '_elementor_css' );
	delete_post_meta( $post_id, '_elementor_element_cache' );
	danat_kit_snapshot( $post_id, $data );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	$log   = get_option( 'danat_kit_integrity_log', array() );
	$log[] = array( 'time' => current_time( 'mysql' ), 'post' => $post_id, 'title' => get_the_title( $post_id ), 'status' => $status );
	update_option( 'danat_kit_integrity_log', array_slice( $log, -20 ), false );
	set_transient( 'danat_kit_integrity_notice', end( $log ), DAY_IN_SECONDS );
	return $status;
}

/**
 * Keep a copy of the last readable layout (only written when it changed).
 *
 * @param int   $post_id Post ID.
 * @param array $data    Layout.
 */
function danat_kit_snapshot( $post_id, $data ) {
	if ( ! $data ) {
		return; // Never snapshot an empty layout over a good one.
	}
	$json = wp_json_encode( $data );
	$hash = md5( $json );
	if ( get_post_meta( $post_id, '_danat_good_hash', true ) !== $hash ) {
		update_post_meta( $post_id, '_danat_good_elementor_data', wp_slash( $json ) );
		update_post_meta( $post_id, '_danat_good_hash', $hash );
	}
}

// After every Elementor save (pages, templates, header, footer).
add_action(
	'elementor/document/after_save',
	function ( $document ) {
		if ( is_object( $document ) && method_exists( $document, 'get_main_id' ) ) {
			danat_kit_check_layout( $document->get_main_id() );
		}
	},
	99
);

// Before a page is shown: check the page itself and the header/footer templates.
add_action(
	'wp',
	function () {
		if ( is_admin() ) {
			return;
		}
		static $done = false;
		if ( $done ) {
			return;
		}
		$done = true;
		if ( is_singular() ) {
			danat_kit_check_layout( get_queried_object_id() );
		}
		foreach ( array( 'header', 'footer' ) as $type ) {
			$id = danat_kit_part_id( $type );
			if ( $id ) {
				danat_kit_check_layout( $id );
			}
		}
	},
	1
);

// Tell admins when something was repaired.
add_action(
	'admin_notices',
	function () {
		$n = get_transient( 'danat_kit_integrity_notice' );
		if ( ! $n || ! current_user_can( 'edit_pages' ) ) {
			return;
		}
		delete_transient( 'danat_kit_integrity_notice' );
		$msg = 'repaired' === $n['status']
			? __( 'Danat Al Sharq Site Kit repaired the saved Elementor layout of "%s" (its data had been damaged while saving). Your edits were kept.', 'danat-site-kit' )
			: __( 'Danat Al Sharq Site Kit restored the last working Elementor layout of "%s" because the saved data could not be read. Please re-check your latest change.', 'danat-site-kit' );
		printf( '<div class="notice notice-info is-dismissible"><p>%s</p></div>', esc_html( sprintf( $msg, $n['title'] ) ) );
	}
);
