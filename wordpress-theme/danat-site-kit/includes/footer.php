<?php
/**
 * Footer link columns (1.3.2): brand | Company | Services | Contact.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small column label.
 */
function dk_footer_label( $t ) {
	return dk_w(
		'heading',
		array_merge(
			array( 'title' => $t, 'header_size' => 'div', 'title_color' => DK_EARTH, '_margin' => dk_dim( 0, 0, 16, 0 ), '_css_classes' => 'dk-footer-label' ),
			dk_type( 'typography', DK_HEAD, 18, '600', array( 'ls' => 2, 'transform' => 'uppercase' ) )
		)
	);
}

/**
 * Vertical link list without icons.
 */
function dk_footer_links( $items ) {
	$rows = array();
	foreach ( $items as $it ) {
		$rows[] = array( $it[0], '', $it[1] );
	}
	$w                                   = dk_list( $rows, DK_MOSS, DK_OLIVE, 10, 'traditional', 16, '500' );
	$w['settings']['text_color_hover']   = DK_OLIVE;
	$w['settings']['text_indent']        = dk_px( 0 );
	$w['settings']['_css_classes']       = 'dk-footer-links';
	return $w;
}

/**
 * The 4-column footer row. Existing logo / contact widgets can be passed in to keep edits.
 */
function dk_footer_columns_row( $logo = null, $contact = null ) {
	if ( ! $logo ) {
		$logo = dk_w( 'image', array( 'image' => dk_media( 'logo-horizontal.png' ), 'image_size' => 'full', 'align' => 'left', 'width' => dk_px( 200 ), 'link_to' => 'custom', 'link' => dk_link( home_url( '/' ) ) ) );
	}
	if ( ! $contact ) {
		$contact = dk_list(
			array(
				array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
				array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
				array( 'Office address, City, UAE', 'fas fa-map-marker-alt' ),
			),
			DK_EARTH,
			DK_OLIVE,
			10,
			'traditional',
			16,
			'500'
		);
	}
	$company = array();
	foreach ( dk_menu_items() as $m ) {
		if ( 'Services' !== $m[0] ) {
			$company[] = array( $m[0], $m[1] );
		}
	}
	$services = array();
	foreach ( dk_services() as $slug => $s ) {
		$services[] = array( $s[0], home_url( '/' . $slug . '/' ) );
	}
	$col = function ( $w, $tw, $children ) {
		return dk_col( $w, $children, array( 'width_tablet' => dk_px( $tw, '%' ), 'width_mobile' => dk_px( 100, '%' ) ) );
	};
	return dk_row(
		array(
			$col(
				28,
				46,
				array(
					$logo,
					dk_text( '<p>Contracting and landscaping across the UAE: design, build and maintenance by one accountable team.</p>', 'left', DK_MOSS, 15 ),
				)
			),
			$col( 16, 46, array( dk_footer_label( 'Company' ), dk_footer_links( $company ) ) ),
			$col( 26, 46, array( dk_footer_label( 'Services' ), dk_footer_links( $services ) ) ),
			$col( 22, 46, array( dk_footer_label( 'Get in touch' ), $contact ) ),
		),
		array(
			'flex_direction_tablet' => 'row',
			'flex_direction_mobile' => 'column',
			'flex_wrap'             => 'wrap',
			'flex_align_items'      => 'flex-start',
			'flex_gap'              => dk_gap( 24, 36 ),
			'flex_gap_mobile'       => dk_gap( 0, 32 ),
			'_css_classes'          => 'dk-footer-cols',
			'css_classes'           => 'dk-footer-cols',
		)
	);
}

/**
 * Replace the footer's single-line menu row with the 4-column row (keeps logo and contact widgets).
 */
function danat_kit_footer_columns_migration() {
	$footer = danat_kit_part_id( 'footer' );
	if ( ! $footer ) {
		return false;
	}
	$raw  = get_post_meta( $footer, '_elementor_data', true );
	$data = danat_kit_decode_layout( $raw );
	if ( ! is_array( $data ) ) {
		return false;
	}
	$done = false;
	$find = function ( $els, $test ) use ( &$find ) {
		foreach ( $els as $el ) {
			if ( $test( $el ) ) {
				return $el;
			}
			if ( ! empty( $el['elements'] ) ) {
				$r = $find( $el['elements'], $test );
				if ( $r ) {
					return $r;
				}
			}
		}
		return null;
	};
	$is_nav  = function ( $el ) {
		if ( ! isset( $el['widgetType'] ) || 'icon-list' !== $el['widgetType'] || empty( $el['settings']['icon_list'] ) || ( isset( $el['settings']['view'] ) && 'inline' !== $el['settings']['view'] ) ) {
			return false;
		}
		$t = wp_list_pluck( $el['settings']['icon_list'], 'text' );
		return in_array( 'Home', $t, true ) && in_array( 'Contracting', $t, true );
	};
	$walk = function ( &$els ) use ( &$walk, &$done, $find, $is_nav ) {
		foreach ( $els as $i => $el ) {
			if ( $done ) {
				return;
			}
			$is_row = isset( $el['elType'] ) && 'container' === $el['elType'] && ! empty( $el['isInner'] ) && $find( isset( $el['elements'] ) ? $el['elements'] : array(), $is_nav )
				&& count( $el['elements'] ) >= 2 && isset( $el['elements'][0]['elType'] ) && 'container' === $el['elements'][0]['elType'];
			if ( $is_row ) {
				$logo    = $find( $el['elements'], function ( $e ) { return isset( $e['widgetType'] ) && 'image' === $e['widgetType']; } );
				$contact = $find(
					$el['elements'],
					function ( $e ) use ( $is_nav ) {
						return isset( $e['widgetType'] ) && 'icon-list' === $e['widgetType'] && ! $is_nav( $e );
					}
				);
				if ( $contact ) {
					$contact['settings']['space_between'] = dk_px( 10 );
				}
				$els[ $i ] = dk_footer_columns_row( $logo, $contact );
				$done      = true;
				return;
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $els[ $i ]['elements'] );
			}
		}
	};
	$walk( $data );
	if ( ! $done ) {
		return false;
	}
	update_post_meta( $footer, '_danat_backup_v132_elementor_data', is_string( $raw ) ? wp_slash( $raw ) : wp_slash( wp_json_encode( $raw ) ) );
	update_post_meta( $footer, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $footer, '_elementor_css' );
	delete_post_meta( $footer, '_elementor_element_cache' );
	dk_clear_autosaves( $footer );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}

/**
 * Footer column CSS defaults.
 */
function danat_kit_footer_css() {
	return '
.dk-footer-links .elementor-icon-list-icon{display:none!important}
.dk-footer-links .elementor-icon-list-item a,.dk-footer-links .elementor-icon-list-text{white-space:normal}
.dk-footer-cols .elementor-widget-text-editor p{margin:14px 0 0;max-width:300px}
';
}
