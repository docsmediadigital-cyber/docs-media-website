<?php
/**
 * 1.3.7: four more services (Decking Installation, Ceramic Pots, Outdoor Seating
 * Areas, Pergola Design & Installation). Pages are created, and the services are
 * appended to the live header dropdown, phone menu, footer list and Services
 * page, keeping every other edit.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slugs added in 1.3.7.
 */
function dk_new_service_slugs() {
	return array( 'decking-installation', 'ceramic-pots', 'outdoor-seating-areas', 'pergola-design-installation' );
}

/**
 * Save layout + clear caches.
 */
function dk_store_layout( $id, $data ) {
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $id, '_elementor_css' );
	delete_post_meta( $id, '_elementor_element_cache' );
	dk_clear_autosaves( $id );
}

/**
 * Append missing service items to an icon-list's items (copying an existing item's shape).
 *
 * @param array $list  icon_list items.
 * @param array $slugs Slugs to add.
 * @return array|false New list or false when nothing changed.
 */
function dk_append_service_items( $list, $slugs ) {
	$all     = dk_services();
	$urls    = array();
	$tpl     = null;
	foreach ( $list as $it ) {
		if ( isset( $it['link']['url'] ) ) {
			$urls[] = untrailingslashit( $it['link']['url'] );
			if ( false !== strpos( $it['link']['url'], 'water-feature-installation' ) || ! $tpl ) {
				$tpl = $it;
			}
		}
	}
	$changed = false;
	foreach ( $slugs as $slug ) {
		$url = home_url( '/' . $slug . '/' );
		if ( in_array( untrailingslashit( $url ), $urls, true ) ) {
			continue;
		}
		$item         = $tpl ? $tpl : array( 'selected_icon' => array( 'value' => '', 'library' => '' ) );
		$item['_id']  = dk_id();
		$item['text'] = $all[ $slug ][0];
		$item['link'] = dk_link( $url );
		$list[]       = $item;
		$changed      = true;
	}
	return $changed ? $list : false;
}

/**
 * Does an icon list contain a link to an existing service page?
 */
function dk_is_service_list( $el ) {
	if ( ! isset( $el['widgetType'] ) || 'icon-list' !== $el['widgetType'] || empty( $el['settings']['icon_list'] ) ) {
		return false;
	}
	foreach ( $el['settings']['icon_list'] as $it ) {
		if ( isset( $it['link']['url'] ) && false !== strpos( $it['link']['url'], '/garden-maintenance' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Run the 1.3.7 update.
 */
function danat_kit_more_services_migration() {
	danat_kit_create_service_pages(); // Creates only the missing pages.
	$slugs = dk_new_service_slugs();
	$all   = dk_services();

	// Header (dropdown + phone menu) and footer (Services column).
	foreach ( array( 'header', 'footer' ) as $type ) {
		$part = danat_kit_part_id( $type );
		$data = $part ? danat_kit_decode_layout( get_post_meta( $part, '_elementor_data', true ) ) : null;
		if ( ! is_array( $data ) ) {
			continue;
		}
		$changed = false;
		$walk    = function ( &$els ) use ( &$walk, &$changed, $slugs, $all ) {
			foreach ( $els as &$el ) {
				if ( dk_is_service_list( $el ) ) {
					$new = dk_append_service_items( $el['settings']['icon_list'], $slugs );
					if ( $new ) {
						$el['settings']['icon_list'] = $new;
						$changed                     = true;
					}
				}
				if ( isset( $el['widgetType'] ) && 'toggle' === $el['widgetType'] && ! empty( $el['settings']['tabs'][0]['tab_content'] ) ) {
					$html = $el['settings']['tabs'][0]['tab_content'];
					$pos  = strrpos( $html, 'class="dk-sub"' );
					if ( false !== $pos ) {
						$end = strpos( $html, '</a>', $pos );
						$add = '';
						foreach ( $slugs as $slug ) {
							if ( false === strpos( $html, '/' . $slug . '/' ) ) {
								$add .= '<a class="dk-sub" href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $all[ $slug ][0] ) . '</a>';
							}
						}
						if ( $add && false !== $end ) {
							$el['settings']['tabs'][0]['tab_content'] = substr( $html, 0, $end + 4 ) . $add . substr( $html, $end + 4 );
							$changed                                  = true;
						}
					}
				}
				if ( ! empty( $el['elements'] ) ) {
					$walk( $el['elements'] );
				}
			}
		};
		$walk( $data );
		if ( $changed ) {
			dk_store_layout( $part, $data );
		}
	}

	// Services overview page: add cards to the row of service cards.
	$page = get_page_by_path( 'services' );
	$data = $page ? danat_kit_decode_layout( get_post_meta( $page->ID, '_elementor_data', true ) ) : null;
	if ( is_array( $data ) ) {
		$changed = false;
		$walk    = function ( &$els ) use ( &$walk, &$changed, $slugs, $all ) {
			foreach ( $els as &$el ) {
				if ( $changed ) {
					return;
				}
				$is_cards = false;
				$have     = '';
				if ( isset( $el['elType'] ) && 'container' === $el['elType'] && ! empty( $el['elements'] ) ) {
					foreach ( $el['elements'] as $col ) {
						foreach ( isset( $col['elements'] ) ? $col['elements'] : array() as $w ) {
							if ( isset( $w['widgetType'] ) && 'icon-box' === $w['widgetType'] && isset( $w['settings']['link']['url'] ) && false !== strpos( $w['settings']['link']['url'], '/garden-maintenance' ) ) {
								$is_cards = true;
							}
						}
					}
					$have = wp_json_encode( $el['elements'] );
				}
				if ( $is_cards ) {
					foreach ( $slugs as $slug ) {
						if ( false === strpos( $have, $slug ) ) {
							$el['elements'][] = dk_service_card( $slug, $all[ $slug ] );
							$changed          = true;
						}
					}
					return;
				}
				if ( ! empty( $el['elements'] ) ) {
					$walk( $el['elements'] );
				}
			}
		};
		$walk( $data );
		if ( $changed ) {
			dk_store_layout( $page->ID, $data );
		}
	}

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
