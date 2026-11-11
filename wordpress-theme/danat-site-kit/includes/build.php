<?php
/**
 * One-time builder: Elementor Global Colors/Fonts, header & footer templates,
 * and the Home, Landscaping, Contracting and Contact pages, all made of
 * Elementor Flexbox Containers and standard widgets (no custom widgets).
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DK_SAND   = '#E8E1D2';
const DK_CREAM  = '#F5F1E8';
const DK_OLIVE  = '#89845F';
const DK_FOREST = '#344436';
const DK_MOSS   = '#6F7258';
const DK_EARTH  = '#51483B';

/* -------------------------------------------------------------------------
 * Element helpers
 * ---------------------------------------------------------------------- */

function dk_id() {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

function dk_px( $n, $unit = 'px' ) {
	return array( 'unit' => $unit, 'size' => $n, 'sizes' => array() );
}

function dk_dim( $t, $r = null, $b = null, $l = null, $unit = 'px' ) {
	$r = null === $r ? $t : $r;
	$b = null === $b ? $t : $b;
	$l = null === $l ? $r : $l;
	return array( 'unit' => $unit, 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => ( $t === $r && $r === $b && $b === $l ) );
}

function dk_gap( $col, $row = null ) {
	$row = null === $row ? $col : $row;
	return array( 'column' => (string) $col, 'row' => (string) $row, 'isLinked' => $col === $row, 'unit' => 'px', 'size' => $col );
}

function dk_type( $prefix, $family, $size, $weight = '400', $x = array() ) {
	$t = array(
		$prefix . '_typography'  => 'custom',
		$prefix . '_font_family' => $family,
		$prefix . '_font_size'   => dk_px( $size ),
		$prefix . '_font_weight' => $weight,
	);
	foreach ( array( 'tablet', 'mobile' ) as $d ) {
		if ( isset( $x[ $d ] ) ) {
			$t[ $prefix . '_font_size_' . $d ] = dk_px( $x[ $d ] );
		}
	}
	if ( isset( $x['lh'] ) ) {
		$t[ $prefix . '_line_height' ] = dk_px( $x['lh'], 'em' );
	}
	if ( isset( $x['ls'] ) ) {
		$t[ $prefix . '_letter_spacing' ] = dk_px( $x['ls'] );
	}
	if ( isset( $x['transform'] ) ) {
		$t[ $prefix . '_text_transform' ] = $x['transform'];
	}
	return $t;
}

function dk_icon( $class ) {
	return array( 'value' => $class, 'library' => 0 === strpos( $class, 'fab' ) ? 'fa-brands' : 'fa-solid' );
}

function dk_link( $url, $external = false ) {
	return array( 'url' => $url, 'is_external' => $external ? 'on' : '', 'nofollow' => '' );
}

/**
 * Widget.
 */
function dk_w( $type, $s = array() ) {
	return array( 'id' => dk_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $s, 'elements' => array() );
}

/**
 * Container.
 *
 * @param array $children Children.
 * @param array $s        Settings.
 * @param bool  $inner    Nested container.
 */
function dk_box( $children, $s = array(), $inner = false ) {
	$base = $inner
		? array( 'content_width' => 'full', 'flex_direction' => 'column', 'padding' => dk_dim( 0 ) )
		: array( 'content_width' => 'boxed', 'boxed_width' => dk_px( 1240 ), 'flex_direction' => 'column', 'padding' => dk_dim( 100, 20 ), 'padding_mobile' => dk_dim( 64, 16 ) );
	return array( 'id' => dk_id(), 'elType' => 'container', 'settings' => array_merge( $base, $s ), 'elements' => $children, 'isInner' => $inner );
}

/**
 * Row of nested columns (children are nested containers).
 */
function dk_row( $children, $s = array() ) {
	return dk_box(
		$children,
		array_merge(
			array(
				'flex_direction'         => 'row',
				'flex_direction_tablet'  => 'column',
				'flex_wrap'              => 'wrap',
				'flex_justify_content'   => 'space-between',
				'flex_align_items'       => 'stretch',
				'flex_gap'               => dk_gap( 0, 24 ),
			),
			$s
		),
		true
	);
}

/**
 * Nested column with % width.
 */
function dk_col( $width, $children, $s = array() ) {
	return dk_box(
		$children,
		array_merge(
			array(
				'width'        => dk_px( $width, '%' ),
				'width_tablet' => dk_px( 100, '%' ),
				'width_mobile' => dk_px( 100, '%' ),
				'flex_gap'     => dk_gap( 0, 0 ),
			),
			$s
		),
		true
	);
}

/**
 * Elementor "Order: Start" on tablet and mobile, so image columns show
 * above the text when columns stack.
 */
function dk_media_first() {
	return array( '_flex_order_tablet' => 'start', '_flex_order_mobile' => 'start' );
}

/**
 * Card column.
 */
function dk_card( $width, $children, $bg = '#FFFFFF', $pad = 34, $tablet = 48.5 ) {
	return dk_col(
		$width,
		$children,
		array(
			'width_tablet'          => dk_px( $tablet, '%' ),
			'flex_direction_tablet' => 'column',
			'background_background' => 'classic',
			'background_color'      => $bg,
			'border_border'         => 'solid',
			'border_width'          => dk_dim( 1 ),
			'border_color'          => 'rgba(81,72,59,0.12)',
			'border_radius'         => dk_dim( 18 ),
			'padding'               => dk_dim( $pad ),
			'padding_mobile'        => dk_dim( 24 ),
			'css_classes'           => 'dk-card',
		)
	);
}

/* ---- Widgets (Danat Al Sharq design system: condensed type, sharp corners, ruled lines) ---- */

const DK_HEAD = 'Barlow Condensed';
const DK_BODY = 'Barlow';

/**
 * Small label: "— 01 / CONTRACTING".
 */
function dk_eyebrow( $t, $align = 'left', $color = DK_OLIVE ) {
	return dk_w( 'heading', array_merge( array( 'title' => $t, 'header_size' => 'div', 'align' => $align, 'title_color' => $color, '_css_classes' => 'dk-eyebrow', '_margin' => dk_dim( 0, 0, 14, 0 ) ), dk_type( 'typography', DK_HEAD, 15, '600', array( 'ls' => 3, 'transform' => 'uppercase' ) ) ) );
}

/**
 * Condensed uppercase heading.
 */
function dk_h( $t, $tag = 'h2', $align = 'left', $color = DK_EARTH, $size = 54, $tablet = 44, $mobile = 36 ) {
	return dk_w( 'heading', array_merge( array( 'title' => $t, 'header_size' => $tag, 'align' => $align, 'title_color' => $color, '_css_classes' => 'dk-title', '_margin' => dk_dim( 0, 0, 18, 0 ) ), dk_type( 'typography', DK_HEAD, $size, '600', array( 'tablet' => $tablet, 'mobile' => $mobile, 'lh' => 1.0, 'ls' => 0.5, 'transform' => 'uppercase' ) ) ) );
}

function dk_text( $html, $align = 'left', $color = DK_MOSS, $size = 18 ) {
	return dk_w( 'text-editor', array_merge( array( 'editor' => $html, 'align' => $align, 'text_color' => $color ), dk_type( 'typography', DK_BODY, $size, '400', array( 'mobile' => min( $size, 17 ), 'lh' => 1.6 ) ) ) );
}

/**
 * Square-cornered button. Styles: solid (earth), accent (olive), outline, light, outline-light.
 */
function dk_btn( $t, $url, $style = 'solid' ) {
	$st = array(
		'solid'         => array( DK_EARTH, DK_CREAM, DK_EARTH, DK_OLIVE, DK_CREAM ),
		'accent'        => array( DK_OLIVE, '#FFFFFF', DK_OLIVE, DK_EARTH, DK_CREAM ),
		'outline'       => array( 'rgba(0,0,0,0)', DK_EARTH, DK_EARTH, DK_EARTH, DK_CREAM ),
		'light'         => array( DK_CREAM, DK_EARTH, DK_CREAM, DK_OLIVE, '#FFFFFF' ),
		'outline-light' => array( 'rgba(0,0,0,0)', DK_CREAM, 'rgba(245,241,232,0.6)', DK_CREAM, DK_EARTH ),
	);
	$c  = $st[ $style ];
	return dk_w(
		'button',
		array_merge(
			array(
				'text'                          => $t,
				'link'                          => dk_link( $url ),
				'selected_icon'                 => dk_icon( 'fas fa-arrow-right' ),
				'icon_align'                    => 'row-reverse',
				'icon_indent'                   => dk_px( 10 ),
				'background_color'              => $c[0],
				'button_text_color'             => $c[1],
				'border_border'                 => 'solid',
				'border_width'                  => dk_dim( 2 ),
				'border_color'                  => $c[2],
				'border_radius'                 => dk_dim( 0 ),
				'text_padding'                  => dk_dim( 16, 26 ),
				'button_background_hover_color' => $c[3],
				'hover_color'                   => $c[4],
				'button_hover_border_color'     => $c[3],
			),
			dk_type( 'typography', DK_HEAD, 17, '600', array( 'ls' => 1.5, 'transform' => 'uppercase' ) )
		)
	);
}

function dk_btns( $buttons ) {
	return dk_box(
		$buttons,
		array(
			'flex_direction'          => 'row',
			'flex_direction_mobile'   => 'column',
			'flex_wrap'               => 'wrap',
			'flex_gap'                => dk_gap( 12, 12 ),
			'flex_align_items'        => 'center',
			'flex_align_items_mobile' => 'stretch',
			'css_classes'             => 'dk-btns',
			'margin'                  => dk_dim( 10, 0, 0, 0 ),
		),
		true
	);
}

function dk_img( $media, $class = '', $radius = 0 ) {
	return dk_w( 'image', array( 'image' => $media, 'image_size' => 'large', 'width' => dk_px( 100, '%' ), 'image_border_radius' => dk_dim( $radius ), '_css_classes' => trim( 'dk-img ' . $class ) ) );
}

function dk_list( $items, $text = DK_EARTH, $icon = DK_OLIVE, $gap = 12, $view = 'traditional', $size = 17, $weight = '500' ) {
	$list = array();
	foreach ( $items as $it ) {
		$row                  = array( '_id' => dk_id(), 'text' => $it[0], 'link' => dk_link( isset( $it[2] ) ? $it[2] : '' ) );
		$row['selected_icon'] = isset( $it[1] ) && '' === $it[1] ? array( 'value' => '', 'library' => '' ) : dk_icon( isset( $it[1] ) ? $it[1] : 'fas fa-square' );
		$list[]               = $row;
	}
	return dk_w(
		'icon-list',
		array_merge(
			array(
				'view'          => $view,
				'icon_list'     => $list,
				'space_between' => dk_px( $gap ),
				'icon_color'    => $icon,
				'text_color'    => $text,
				'icon_size'     => dk_px( 9 ),
				'text_indent'   => dk_px( 12 ),
			),
			dk_type( 'icon_typography', DK_BODY, $size, $weight )
		)
	);
}

function dk_head( $eyebrow, $title, $intro = '', $align = 'left', $dark = false ) {
	$w = array( dk_eyebrow( $eyebrow, $align, $dark ? DK_SAND : DK_OLIVE ), dk_h( $title, 'h2', $align, $dark ? DK_CREAM : DK_EARTH ) );
	if ( $intro ) {
		$w[] = dk_text( '<p>' . $intro . '</p>', $align, $dark ? 'rgba(245,241,232,0.8)' : DK_MOSS );
	}
	return $w;
}

/**
 * Thin horizontal rule (Divider widget).
 */
function dk_rule( $color = 'rgba(81,72,59,0.25)', $gap = 8 ) {
	return dk_w( 'divider', array( 'color' => $color, 'weight' => dk_px( 1 ), 'gap' => dk_px( $gap ) ) );
}

/* -------------------------------------------------------------------------
 * Media
 * ---------------------------------------------------------------------- */

/**
 * Media Library image for a bundled file (reuses earlier imports).
 *
 * @param string $file File in assets/.
 */
function dk_media( $file ) {
	$map = get_option( 'danat_kit_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return array( 'id' => (int) $map[ $file ], 'url' => wp_get_attachment_url( $map[ $file ] ), 'source' => 'library' );
	}
	// Reuse images imported earlier by the Danat Al Sharq theme.
	$theme_map = get_option( 'sagefield_media', array() );
	$legacy    = in_array( $file, array( 'hero.jpg', 'garden.jpg', 'patio.jpg', 'lawn.jpg', 'water.jpg', 'about.jpg' ), true ) ? 'placeholders/' . $file : $file;
	if ( ! empty( $theme_map[ $legacy ] ) && get_post( $theme_map[ $legacy ] ) ) {
		$map[ $file ] = (int) $theme_map[ $legacy ];
		update_option( 'danat_kit_media', $map, false );
		return array( 'id' => $map[ $file ], 'url' => wp_get_attachment_url( $map[ $file ] ), 'source' => 'library' );
	}
	$src = DANAT_KIT_DIR . 'assets/' . $file;
	if ( ! file_exists( $src ) ) {
		return array( 'id' => '', 'url' => '' );
	}
	$up = wp_upload_bits( 'danat-' . $file, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $up['error'] ) ) {
		return array( 'id' => '', 'url' => DANAT_KIT_URL . 'assets/' . $file );
	}
	$ft = wp_check_filetype( $up['file'] );
	$id = wp_insert_attachment( array( 'post_mime_type' => $ft['type'], 'post_title' => 'Danat Al Sharq ' . pathinfo( $file, PATHINFO_FILENAME ), 'post_status' => 'inherit', 'guid' => $up['url'] ), $up['file'] );
	if ( ! $id || is_wp_error( $id ) ) {
		return array( 'id' => '', 'url' => $up['url'] );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', 'Danat Al Sharq contracting and landscaping' );
	$map[ $file ] = $id;
	update_option( 'danat_kit_media', $map, false );
	return array( 'id' => $id, 'url' => wp_get_attachment_url( $id ), 'source' => 'library' );
}

/* -------------------------------------------------------------------------
 * Header & footer
 * ---------------------------------------------------------------------- */

function dk_menu_items() {
	return array(
		array( 'Home', home_url( '/' ) ),
		array( 'About', home_url( '/#about' ) ),
		array( 'Contracting', home_url( '/contracting-services/' ) ),
		array( 'Landscaping', home_url( '/landscaping-services/' ) ),
		array( 'Projects', home_url( '/#projects' ) ),
		array( 'Process', home_url( '/#process' ) ),
		array( 'Contact', home_url( '/contact-us/' ) ),
	);
}

function dk_header_data() {
	$items = array();
	$links = '';
	foreach ( dk_menu_items() as $m ) {
		$items[] = array( $m[0], '', $m[1] );
		$links  .= '<a href="' . esc_url( $m[1] ) . '">' . esc_html( $m[0] ) . '</a>';
	}
	$links .= '<a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Get a Quotation →</a>';

	$menu             = dk_list( $items, DK_EARTH, DK_EARTH, 28, 'inline', 18, '600' );
	$menu['settings'] = array_merge(
		$menu['settings'],
		dk_type( 'icon_typography', DK_HEAD, 18, '600', array( 'ls' => 1.2, 'transform' => 'uppercase' ) ),
		array( 'text_color_hover' => DK_OLIVE, '_css_classes' => 'dk-menu', 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' )
	);
	$quote                            = dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'accent' );
	$quote['settings']['hide_tablet'] = 'hidden-tablet';
	$quote['settings']['hide_mobile'] = 'hidden-mobile';

	$mobile = dk_w(
		'toggle',
		array_merge(
			array(
				'tabs'                  => array( array( '_id' => dk_id(), 'tab_title' => 'Menu', 'tab_content' => $links ) ),
				'selected_icon'         => dk_icon( 'fas fa-bars' ),
				'selected_active_icon'  => dk_icon( 'fas fa-times' ),
				'icon_align'            => 'right',
				'border_width'          => dk_px( 0 ),
				'title_background'      => DK_EARTH,
				'title_color'           => DK_CREAM,
				'tab_active_color'      => DK_CREAM,
				'icon_color'            => DK_CREAM,
				'icon_active_color'     => DK_CREAM,
				'title_padding'         => dk_dim( 12, 16 ),
				'_css_classes'          => 'dk-mobile-menu',
				'hide_desktop'          => 'hidden-desktop',
				'_element_width'        => 'initial',
				'_element_custom_width' => dk_px( 120 ),
			),
			dk_type( 'title_typography', DK_HEAD, 17, '600', array( 'ls' => 1.5, 'transform' => 'uppercase' ) )
		)
	);

	return array(
		dk_box(
			array(
				dk_w(
					'image',
					array(
						'image'                        => dk_media( 'logo-horizontal.png' ),
						'image_size'                   => 'full',
						'width'                        => dk_px( 220 ),
						'width_mobile'                 => dk_px( 170 ),
						'link_to'                      => 'custom',
						'link'                         => dk_link( home_url( '/' ) ),
						'_element_width'               => 'initial',
						'_element_custom_width'        => dk_px( 230 ),
						'_element_custom_width_mobile' => dk_px( 175 ),
					)
				),
				dk_box(
					array( $menu, $quote, $mobile ),
					array(
						'flex_direction'       => 'row',
						'flex_justify_content' => 'flex-end',
						'flex_align_items'     => 'center',
						'flex_gap'             => dk_gap( 30, 0 ),
						'width'                => dk_px( 75, '%' ),
						'width_tablet'         => dk_px( 50, '%' ),
						'width_mobile'         => dk_px( 50, '%' ),
					),
					true
				),
			),
			array(
				'flex_direction'        => 'row',
				'flex_direction_tablet' => 'row',
				'flex_direction_mobile' => 'row',
				'flex_justify_content'  => 'space-between',
				'flex_align_items'      => 'center',
				'flex_wrap'             => 'nowrap',
				'padding'               => dk_dim( 14, 24 ),
				'padding_mobile'        => dk_dim( 10, 16 ),
				'background_background' => 'classic',
				'background_color'      => '#FFFFFF',
				'border_border'         => 'solid',
				'border_width'          => dk_dim( 0, 0, 3, 0 ),
				'border_color'          => DK_EARTH,
			)
		),
	);
}

function dk_footer_data() {
	$links = array();
	foreach ( dk_menu_items() as $m ) {
		$links[] = array( $m[0], '', $m[1] );
	}
	$nav             = dk_list( $links, DK_EARTH, DK_EARTH, 28, 'inline', 17, '600' );
	$nav['settings'] = array_merge( $nav['settings'], dk_type( 'icon_typography', DK_HEAD, 17, '600', array( 'ls' => 1.2, 'transform' => 'uppercase' ) ), array( 'text_color_hover' => DK_OLIVE ) );

	$social = array();
	foreach ( array( 'fab fa-facebook-f', 'fab fa-instagram', 'fab fa-linkedin-in', 'fab fa-whatsapp' ) as $ic ) {
		$social[] = array( '_id' => dk_id(), 'social_icon' => dk_icon( $ic ), 'link' => dk_link( '#', true ) );
	}

	return array(
		// Statement + call to action.
		dk_box(
			array(
				dk_row(
					array(
						dk_col(
							62,
							array(
								dk_eyebrow( 'Danat Al Sharq · UAE' ),
								dk_h( 'Contracting & landscaping, one accountable team.', 'div', 'left', DK_EARTH, 46, 38, 30 ),
							)
						),
						dk_col( 34, array( dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'solid' ), dk_btn( 'Call Us', 'tel:+000000000000', 'outline' ) ) ) ), array( 'flex_justify_content' => 'center' ) ),
					),
					array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 20 ) )
				),
				dk_rule( 'rgba(81,72,59,0.3)', 28 ),
				dk_row(
					array(
						dk_col( 26, array( dk_w( 'image', array( 'image' => dk_media( 'logo-horizontal.png' ), 'image_size' => 'full', 'align' => 'left', 'width' => dk_px( 200 ), 'link_to' => 'custom', 'link' => dk_link( home_url( '/' ) ) ) ) ) ),
						dk_col( 44, array( $nav ), array( 'flex_justify_content' => 'center' ) ),
						dk_col(
							26,
							array(
								dk_list(
									array(
										array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
										array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
										array( 'Office address, City, UAE', 'fas fa-map-marker-alt' ),
									),
									DK_EARTH,
									DK_OLIVE,
									8,
									'traditional',
									16,
									'500'
								),
							)
						),
					),
					array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 24 ) )
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_SAND, 'padding' => dk_dim( 72, 24, 48, 24 ), 'padding_mobile' => dk_dim( 48, 16, 32, 16 ) )
		),
		// Bottom bar.
		dk_box(
			array(
				dk_text( '<p>© [danat_year] Danat Al Sharq Contracting &amp; Landscaping. All rights reserved.</p>', 'left', 'rgba(245,241,232,0.8)', 14 ),
				dk_w( 'social-icons', array( 'social_icon_list' => $social, 'align' => 'right', 'shape' => 'square', 'icon_color' => 'custom', 'icon_primary_color' => 'rgba(0,0,0,0)', 'icon_secondary_color' => DK_CREAM, 'icon_size' => dk_px( 15 ), 'icon_padding' => dk_px( 0.4, 'em' ), 'icon_spacing' => dk_px( 6 ) ) ),
			),
			array(
				'flex_direction'        => 'row',
				'flex_direction_mobile' => 'column',
				'flex_justify_content'  => 'space-between',
				'flex_align_items'      => 'center',
				'padding'               => dk_dim( 16, 24 ),
				'background_background' => 'classic',
				'background_color'      => DK_EARTH,
			)
		),
	);
}

/* -------------------------------------------------------------------------
 * Shared blocks
 * ---------------------------------------------------------------------- */

/**
 * Numbered service rows: "01  Title / text" with ruled lines, in two columns.
 *
 * @param array $items array( title, text, url ).
 * @param bool  $dark  Dark background.
 */
function dk_index( $items, $dark = false ) {
	$rows = array();
	foreach ( $items as $i => $it ) {
		$rows[] = dk_box(
			array(
				dk_w( 'heading', array_merge( array( 'title' => sprintf( '%02d', $i + 1 ), 'header_size' => 'div', 'title_color' => DK_OLIVE, '_element_width' => 'initial', '_element_custom_width' => dk_px( 56 ) ), dk_type( 'typography', DK_HEAD, 30, '600', array( 'lh' => 1 ) ) ) ),
				dk_box(
					array(
						dk_w( 'heading', array_merge( array( 'title' => $it[0], 'header_size' => 'h3', 'title_color' => $dark ? DK_CREAM : DK_EARTH, 'link' => dk_link( isset( $it[2] ) ? $it[2] : '' ), '_margin' => dk_dim( 0, 0, 6, 0 ) ), dk_type( 'typography', DK_HEAD, 24, '600', array( 'lh' => 1.1, 'ls' => 0.5, 'transform' => 'uppercase' ) ) ) ),
						dk_text( '<p>' . $it[1] . '</p>', 'left', $dark ? 'rgba(245,241,232,0.75)' : DK_MOSS, 16 ),
					),
					array( 'flex_gap' => dk_gap( 0, 0 ), 'width' => dk_px( 80, '%' ), 'width_mobile' => dk_px( 80, '%' ) ),
					true
				),
			),
			array(
				'flex_direction'        => 'row',
				'flex_direction_tablet' => 'row',
				'flex_direction_mobile' => 'row',
				'flex_align_items'      => 'flex-start',
				'flex_gap'              => dk_gap( 16, 0 ),
				'padding'               => dk_dim( 22, 0 ),
				'border_border'         => 'solid',
				'border_width'          => dk_dim( 1, 0, 0, 0 ),
				'border_color'          => $dark ? 'rgba(245,241,232,0.25)' : 'rgba(81,72,59,0.3)',
				'css_classes'           => 'dk-index-row',
			),
			true
		);
	}
	$half = (int) ceil( count( $rows ) / 2 );
	return dk_row(
		array(
			dk_col( 48, array_slice( $rows, 0, $half ) ),
			dk_col( 48, array_slice( $rows, $half ) ),
		),
		array( 'flex_gap' => dk_gap( 0, 0 ) )
	);
}

/**
 * Horizontal process timeline: numbered square markers on a ruled line.
 *
 * @param array $steps array( title, text ).
 * @param bool  $dark  Dark background.
 */
function dk_timeline( $steps, $dark = false ) {
	$cols  = array();
	$width = round( 100 / count( $steps ) - 1.5, 1 );
	foreach ( $steps as $i => $s ) {
		$cols[] = dk_col(
			$width,
			array(
				dk_w(
					'heading',
					array_merge(
						array(
							'title'                 => sprintf( '%02d', $i + 1 ),
							'header_size'           => 'div',
							'align'                 => 'center',
							'title_color'           => $dark ? DK_EARTH : DK_CREAM,
							'_background_background' => 'classic',
							'_background_color'     => $dark ? DK_CREAM : DK_EARTH,
							'_element_width'        => 'initial',
							'_element_custom_width' => dk_px( 56 ),
							'_padding'              => dk_dim( 12, 0 ),
							'_margin'               => dk_dim( 0, 0, 18, 0 ),
						),
						dk_type( 'typography', DK_HEAD, 22, '600', array( 'lh' => 1 ) )
					)
				),
				dk_h( $s[0], 'h3', 'left', $dark ? DK_CREAM : DK_EARTH, 24, 24, 22 ),
				dk_text( '<p>' . $s[1] . '</p>', 'left', $dark ? 'rgba(245,241,232,0.8)' : DK_MOSS, 16 ),
			),
			array(
				'width_tablet'  => dk_px( 48, '%' ),
				'padding'       => dk_dim( 0, 12, 0, 0 ),
				'border_border' => 'solid',
				'border_width'  => dk_dim( 2, 0, 0, 0 ),
				'border_color'  => $dark ? 'rgba(245,241,232,0.35)' : DK_EARTH,
				'margin'        => dk_dim( 0 ),
				'css_classes'   => 'dk-step',
			)
		);
	}
	return dk_row( $cols, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 32 ), 'margin' => dk_dim( 24, 0, 0, 0 ) ) );
}

/**
 * Quote form block (white panel).
 */
function dk_form_panel( $title = 'Request a quotation' ) {
	return dk_col(
		55,
		array(
			dk_h( $title, 'h3', 'left', DK_EARTH, 32, 30, 26 ),
			dk_text( '<p>Tell us what you are planning. We reply within one working day and arrange a free site visit.</p>', 'left', DK_MOSS, 16 ),
			dk_w( 'shortcode', array( 'shortcode' => '[danat_contact_form button="Send Request"]' ) ),
		),
		array(
			'background_background' => 'classic',
			'background_color'      => '#FFFFFF',
			'padding'               => dk_dim( 40 ),
			'padding_mobile'        => dk_dim( 24, 18 ),
			'border_border'         => 'solid',
			'border_width'          => dk_dim( 0, 0, 0, 6 ),
			'border_color'          => DK_OLIVE,
		)
	);
}

/**
 * Contact section: earth panel with details + map, white form panel.
 */
function dk_contact_box( $eyebrow = '— Start a project', $title = 'Tell us about your site' ) {
	return dk_box(
		array(
			dk_row(
				array(
					dk_col(
						40,
						array(
							dk_eyebrow( $eyebrow, 'left', DK_SAND ),
							dk_h( $title, 'h2', 'left', DK_CREAM, 46, 40, 32 ),
							dk_text( '<p>Villa, compound or commercial site, send us your drawings or just a description. One project manager handles both the contracting and the landscaping.</p>', 'left', 'rgba(245,241,232,0.8)', 17 ),
							dk_list(
								array(
									array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
									array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
									array( 'Office address, City, UAE', 'fas fa-map-marker-alt' ),
									array( 'Sat – Thu, 8:00 am – 6:00 pm', 'fas fa-clock' ),
								),
								DK_CREAM,
								DK_OLIVE,
								14,
								'traditional',
								17,
								'500'
							),
							dk_w( 'google_maps', array( 'address' => 'Dubai, United Arab Emirates', 'zoom' => dk_px( 11 ), 'height' => dk_px( 220 ), '_margin' => dk_dim( 24, 0, 0, 0 ) ) ),
						),
						array( 'background_background' => 'classic', 'background_color' => DK_EARTH, 'padding' => dk_dim( 44 ), 'padding_mobile' => dk_dim( 28, 20 ) )
					),
					dk_form_panel(),
				),
				array( 'flex_align_items' => 'stretch', 'flex_gap' => dk_gap( 0, 0 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, '_element_id' => 'contact' )
	);
}

/**
 * Olive call-to-action band.
 */
function dk_cta_band( $title, $text ) {
	return dk_box(
		array(
			dk_row(
				array(
					dk_col( 60, array( dk_h( $title, 'h2', 'left', '#FFFFFF', 46, 40, 32 ), dk_text( '<p>' . $text . '</p>', 'left', 'rgba(255,255,255,0.88)', 18 ) ) ),
					dk_col( 36, array( dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'light' ), dk_btn( 'Call Us', 'tel:+000000000000', 'outline-light' ) ) ) ), array( 'flex_justify_content' => 'center' ) ),
				),
				array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 16 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_OLIVE, 'padding' => dk_dim( 64, 24 ), 'padding_mobile' => dk_dim( 48, 16 ) )
	);
}

/* -------------------------------------------------------------------------
 * Home
 * ---------------------------------------------------------------------- */

/**
 * About us section: story + values grid + mission / vision strip.
 */
function dk_about_box() {
	$values = array();
	foreach ( array(
		array( 'fas fa-handshake', 'Accountability', 'One project manager and one contract for building and landscaping, so there is never a gap between trades.' ),
		array( 'fas fa-ruler-combined', 'Craft', 'Work to drawings, tidy sites and details finished properly, from boundary walls to planting beds.' ),
		array( 'fas fa-seedling', 'Climate-smart', 'Plants, materials and irrigation chosen for UAE heat, sun and water use.' ),
		array( 'fas fa-hard-hat', 'Safety', 'Site safety plans, protective equipment and supervised crews on every project.' ),
	) as $v ) {
		$values[] = dk_col(
			48,
			array(
				dk_w(
					'icon-box',
					array_merge(
						array( 'selected_icon' => dk_icon( $v[0] ), 'view' => 'default', 'title_text' => $v[1], 'description_text' => $v[2], 'position' => 'left', 'title_size' => 'h3', 'text_align' => 'left', 'primary_color' => DK_OLIVE, 'icon_size' => dk_px( 26 ), 'icon_space' => dk_px( 16 ), 'title_color' => DK_EARTH, 'description_color' => DK_MOSS ),
						dk_type( 'title_typography', DK_HEAD, 24, '600', array( 'lh' => 1.1, 'transform' => 'uppercase', 'ls' => 0.5 ) ),
						dk_type( 'description_typography', DK_BODY, 16, '400', array( 'lh' => 1.55 ) )
					)
				),
			),
			array( 'width_tablet' => dk_px( 48, '%' ), 'width_mobile' => dk_px( 100, '%' ), 'padding' => dk_dim( 24, 0 ), 'border_border' => 'solid', 'border_width' => dk_dim( 2, 0, 0, 0 ), 'border_color' => DK_EARTH )
		);
	}
	$statement = function ( $label, $text ) {
		return dk_col(
			48,
			array(
				dk_eyebrow( $label, 'left', DK_SAND ),
				dk_text( '<p>' . $text . '</p>', 'left', DK_CREAM, 19 ),
			),
			array( 'width_tablet' => dk_px( 48, '%' ), 'width_mobile' => dk_px( 100, '%' ) )
		);
	};
	return dk_box(
		array(
			dk_row(
				array(
					dk_col(
						42,
						array(
							dk_eyebrow( '— About us' ),
							dk_h( 'A UAE company that builds and grows' ),
							dk_text( '<p>Danat Al Sharq Contracting &amp; Landscaping brings civil contractors, landscape designers, irrigation technicians and gardeners into one company. We work on private villas, residential compounds and commercial sites across the UAE.</p><p>Our name means <em>“Pearl of the East”</em>. We take that as a standard: work that is carefully made, holds its value and still looks right years after handover.</p>', 'left', DK_MOSS, 18 ),
							dk_btns( array( dk_btn( 'Talk to Our Team', home_url( '/contact-us/' ), 'solid' ) ) ),
						)
					),
					dk_col(
						54,
						array(
							dk_eyebrow( '— What we stand for' ),
							dk_row( $values, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 0 ) ) ),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 36 ) )
			),
			dk_box(
				array( dk_row( array( $statement( 'Our mission', 'To deliver building and landscape works under one accountable team, on programme and to the agreed quality.' ), $statement( 'Our vision', 'To be the contractor UAE property owners trust for outdoor spaces that last, from the first wall to the last plant.' ) ), array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 24 ) ) ) ),
				array( 'background_background' => 'classic', 'background_color' => DK_EARTH, 'padding' => dk_dim( 36, 40 ), 'padding_mobile' => dk_dim( 28, 20 ), 'margin' => dk_dim( 48, 0, 0, 0 ) ),
				true
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, '_element_id' => 'about' )
	);
}

function dk_home_data() {
	$d = array();

	// 1. Hero: light split with site-plan drawing.
	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col(
						52,
						array(
							dk_eyebrow( '— Contracting · Landscaping · Maintenance' ),
							dk_w( 'heading', array_merge( array( 'title' => 'Built solid.<br><em>Grown green.</em>', 'header_size' => 'h1', 'title_color' => DK_EARTH, '_css_classes' => 'dk-title dk-hero-title', '_margin' => dk_dim( 0, 0, 22, 0 ) ), dk_type( 'typography', DK_HEAD, 104, '700', array( 'tablet' => 80, 'mobile' => 58, 'lh' => 0.92, 'ls' => 0, 'transform' => 'uppercase' ) ) ) ),
							dk_text( '<p>Danat Al Sharq builds the walls, paving and structures, then plants, irrigates and maintains the landscape around them. One UAE company, one contract, one schedule.</p>', 'left', DK_MOSS, 20 ),
							dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'solid' ), dk_btn( 'See Our Work', '#projects', 'outline' ) ) ),
							dk_list( array( array( 'Villas', '' ), array( 'Compounds', '' ), array( 'Commercial', '' ), array( 'Hospitality', '' ) ), DK_MOSS, DK_OLIVE, 22, 'inline', 15, '600' ),
						),
						array( 'flex_justify_content' => 'center', 'css_classes' => 'dk-hero-copy' )
					),
					dk_col( 44, array( dk_img( dk_media( 'plan-site.jpg' ), 'dk-frame' ) ), dk_media_first() ),
				),
				array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 36 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, 'padding' => dk_dim( 72, 24, 88, 24 ), 'padding_mobile' => dk_dim( 32, 16, 48, 16 ), '_element_id' => 'top' )
	);

	// 2. Credentials band with counters.
	$counters = array();
	foreach ( array( array( 250, '+', 'Projects delivered' ), array( 10, '+', 'Years in the UAE' ), array( 2, '', 'Divisions, one team' ), array( 1, '', 'Contract to manage' ) ) as $c ) {
		$counters[] = dk_col(
			23,
			array(
				dk_w(
					'counter',
					array_merge(
						array( 'starting_number' => 0, 'ending_number' => $c[0], 'suffix' => $c[1], 'title' => $c[2], 'number_color' => DK_CREAM, 'title_color' => DK_SAND, 'title_position' => 'after', 'number_alignment' => 'start', 'title_horizontal_alignment' => 'start' ),
						dk_type( 'typography_number', DK_HEAD, 64, '600', array( 'mobile' => 48, 'lh' => 1 ) ),
						dk_type( 'typography_title', DK_BODY, 16, '500', array( 'ls' => 0.5 ) )
					)
				),
			),
			array( 'width_tablet' => dk_px( 48, '%' ), 'width_mobile' => dk_px( 48, '%' ), 'padding' => dk_dim( 0, 0, 0, 20 ), 'border_border' => 'solid', 'border_width' => dk_dim( 0, 0, 0, 2 ), 'border_color' => DK_OLIVE )
		);
	}
	$d[] = dk_box(
		array( dk_row( $counters, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 28 ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_EARTH, 'padding' => dk_dim( 56, 24 ), 'padding_mobile' => dk_dim( 40, 16 ) )
	);

	// About us.
	$d[] = dk_about_box();

	// 3. Two divisions.
	$division = function ( $img, $num, $title, $text, $items, $url ) {
		return dk_col(
			48.5,
			array(
				dk_img( dk_media( $img ), 'dk-division-img' ),
				dk_box(
					array(
						dk_eyebrow( $num ),
						dk_h( $title, 'h3', 'left', DK_EARTH, 40, 36, 30 ),
						dk_text( '<p>' . $text . '</p>', 'left', DK_MOSS, 17 ),
						dk_list( array_map( function ( $t ) { return array( $t ); }, $items ), DK_EARTH, DK_OLIVE, 10 ),
						dk_btns( array( dk_btn( 'Explore ' . $title, $url, 'solid' ) ) ),
					),
					array( 'padding' => dk_dim( 32 ), 'padding_mobile' => dk_dim( 24, 18 ), 'flex_gap' => dk_gap( 0, 0 ) ),
					true
				),
			),
			array( 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'border_border' => 'solid', 'border_width' => dk_dim( 1 ), 'border_color' => 'rgba(81,72,59,0.25)', 'css_classes' => 'dk-division' )
		);
	};
	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 50, array( dk_eyebrow( '— Who we are' ), dk_h( 'Two divisions.<br>One accountable team.' ) ) ),
					dk_col( 45, array( dk_text( '<p>Most projects need both builders and landscapers, and the delays happen between them. Our contracting and landscaping divisions plan together, share one programme and report to one project manager.</p>' ) ), array( 'flex_justify_content' => 'flex-end' ) ),
				),
				array( 'flex_align_items' => 'flex-end', 'flex_gap' => dk_gap( 0, 8 ), 'margin' => dk_dim( 0, 0, 36, 0 ) )
			),
			dk_row(
				array(
					$division( 'division-contracting.jpg', '01 / Contracting', 'Contracting', 'Civil and building works for villas, compounds and commercial sites, built to approved drawings.', array( 'Civil works & foundations', 'Boundary walls & gates', 'Renovation & extensions', 'Pergolas, shades & majlis' ), home_url( '/contracting-services/' ) ),
					$division( 'division-landscaping.jpg', '02 / Landscaping', 'Landscaping', 'Design, planting, paving and irrigation suited to the UAE climate, then cared for under contract.', array( 'Landscape design & planting', 'Hardscape & interlock paving', 'Drip & sprinkler irrigation', 'Maintenance contracts' ), home_url( '/landscaping-services/' ) ),
				),
				array( 'flex_direction_tablet' => 'column', 'flex_gap' => dk_gap( 0, 28 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'divisions' )
	);

	// 4. Services index.
	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 30, array_merge( dk_head( '— Services', 'What we build & maintain', 'Eight services, delivered by our own crews and coordinated by one project manager.' ), array( dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'accent' ) ) ) ) ) ),
					dk_col(
						66,
						array(
							dk_index(
								array(
									array( 'Civil works & foundations', 'Excavation, levelling, foundations, slabs and drainage.', home_url( '/contracting-services/' ) ),
									array( 'Boundary walls & gates', 'Block and concrete walls, cladding, fencing and gates.', home_url( '/contracting-services/' ) ),
									array( 'Renovation & extensions', 'Annexes, plastering, tiling, painting and finishing.', home_url( '/contracting-services/' ) ),
									array( 'Pergolas & shade structures', 'Steel and timber pergolas, car park shades, majlis.', home_url( '/contracting-services/' ) ),
									array( 'Landscape design', 'Site surveys, planting plans and 3D concepts.', home_url( '/landscaping-services/' ) ),
									array( 'Hardscape & paving', 'Interlock, stone and porcelain paving, kerbs and steps.', home_url( '/landscaping-services/' ) ),
									array( 'Irrigation systems', 'Drip and sprinkler networks with smart controllers.', home_url( '/landscaping-services/' ) ),
									array( 'Maintenance contracts', 'Weekly, monthly or annual care for landscape and buildings.', home_url( '/landscaping-services/' ) ),
								)
							),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 32 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, '_element_id' => 'services' )
	);

	// 5. Process timeline.
	$d[] = dk_box(
		array_merge(
			dk_head( '— Process', 'From survey to handover', 'Five clear stages, an agreed programme and one point of contact.' ),
			array(
				dk_timeline(
					array(
						array( 'Survey', 'We measure the site, check levels, soil and services.' ),
						array( 'Design', 'Drawings, material schedule and planting plan.' ),
						array( 'Quote', 'Itemised quotation and an agreed programme.' ),
						array( 'Build', 'Civil, hardscape, irrigation and planting by our crews.' ),
						array( 'Maintain', 'Handover, then optional maintenance contracts.' ),
					)
				),
			)
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'process' )
	);

	// 6. Projects: asymmetric gallery on earth.
	$caption = function ( $cat, $title ) {
		return array(
			dk_eyebrow( $cat, 'left', DK_SAND ),
			dk_h( $title, 'h3', 'left', DK_CREAM, 26, 24, 22 ),
		);
	};
	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 55, array( dk_eyebrow( '— Selected work', 'left', DK_SAND ), dk_h( 'Projects on the drawing board and on site', 'h2', 'left', DK_CREAM ) ) ),
					dk_col( 40, array( dk_text( '<p>Sample layouts shown. Replace them with photos of your own projects in Elementor.</p>', 'left', 'rgba(245,241,232,0.7)', 16 ) ), array( 'flex_justify_content' => 'flex-end' ) ),
				),
				array( 'flex_align_items' => 'flex-end', 'margin' => dk_dim( 0, 0, 32, 0 ) )
			),
			dk_row(
				array(
					dk_col( 58, array_merge( array( dk_img( dk_media( 'project-paving.jpg' ), 'dk-project-big' ) ), array( dk_box( $caption( 'Hardscape · Entrance plaza', 'Herringbone paving & planters' ), array( 'padding' => dk_dim( 18, 0, 0, 0 ) ), true ) ) ) ),
					dk_col(
						39,
						array(
							dk_img( dk_media( 'project-pergola.jpg' ), 'dk-project-small' ),
							dk_box( $caption( 'Contracting · Villa', 'Steel pergola & outdoor majlis' ), array( 'padding' => dk_dim( 18, 0, 28, 0 ) ), true ),
							dk_img( dk_media( 'project-irrigation.jpg' ), 'dk-project-small' ),
							dk_box( $caption( 'Landscaping · Community park', 'Six-zone irrigation network' ), array( 'padding' => dk_dim( 18, 0, 0, 0 ) ), true ),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 28 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_EARTH, '_element_id' => 'projects' )
	);

	// 7. Sectors.
	$sectors = array();
	foreach ( array(
		array( 'fas fa-home', 'Private villas', 'Complete external works and gardens.' ),
		array( 'fas fa-city', 'Residential compounds', 'Streetscapes, parks and shade structures.' ),
		array( 'fas fa-building', 'Commercial sites', 'Offices, retail and car parks.' ),
		array( 'fas fa-concierge-bell', 'Hospitality', 'Hotel grounds, pools and terraces.' ),
		array( 'fas fa-landmark', 'Public spaces', 'Parks, plazas and road verges.' ),
	) as $s ) {
		$sectors[] = dk_col(
			18.5,
			array(
				dk_w(
					'icon-box',
					array_merge(
						array( 'selected_icon' => dk_icon( $s[0] ), 'view' => 'default', 'title_text' => $s[1], 'description_text' => $s[2], 'position' => 'top', 'title_size' => 'h3', 'text_align' => 'left', 'primary_color' => DK_OLIVE, 'icon_size' => dk_px( 30 ), 'icon_space' => dk_px( 16 ), 'title_color' => DK_EARTH, 'description_color' => DK_MOSS ),
						dk_type( 'title_typography', DK_HEAD, 22, '600', array( 'lh' => 1.1, 'transform' => 'uppercase' ) ),
						dk_type( 'description_typography', DK_BODY, 15, '400', array( 'lh' => 1.5 ) )
					)
				),
			),
			array( 'width_tablet' => dk_px( 31, '%' ), 'width_mobile' => dk_px( 48, '%' ), 'padding' => dk_dim( 24, 0 ), 'border_border' => 'solid', 'border_width' => dk_dim( 2, 0, 0, 0 ), 'border_color' => DK_EARTH )
		);
	}
	$d[] = dk_box(
		array_merge(
			dk_head( '— Sectors', 'Who we work for' ),
			array( dk_row( $sectors, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 8 ), 'margin' => dk_dim( 16, 0, 0, 0 ) ) ) )
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, '_element_id' => 'sectors' )
	);

	// 8. Featured quote.
	$d[] = dk_box(
		array(
			dk_w( 'icon', array( 'selected_icon' => dk_icon( 'fas fa-quote-left' ), 'primary_color' => DK_SAND, 'size' => dk_px( 42 ), 'align' => 'left' ) ),
			dk_h( 'They built the boundary walls, the paving and the whole garden as one job, and handed it over on the agreed date.', 'div', 'left', '#FFFFFF', 44, 36, 28 ),
			dk_text( '<p><strong>Client name</strong> · Villa owner (replace with a real client quote)</p>', 'left', 'rgba(255,255,255,0.85)', 17 ),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_OLIVE, 'padding' => dk_dim( 88, 24 ), 'padding_mobile' => dk_dim( 56, 16 ), 'content_width' => 'boxed', 'boxed_width' => dk_px( 1000 ) )
	);

	// 9. Contact.
	$d[] = dk_contact_box();
	return $d;
}

/* -------------------------------------------------------------------------
 * Inner pages
 * ---------------------------------------------------------------------- */

function dk_page_hero( $eyebrow, $title, $intro, $img = '' ) {
	$copy = dk_col(
		$img ? 55 : 100,
		array(
			dk_eyebrow( $eyebrow, 'left', DK_SAND ),
			dk_h( $title, 'h1', 'left', DK_CREAM, 76, 60, 44 ),
			dk_text( '<p>' . $intro . '</p>', 'left', 'rgba(245,241,232,0.82)', 19 ),
			dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'light' ), dk_btn( 'Call Us', 'tel:+000000000000', 'outline-light' ) ) ),
		),
		array( 'flex_justify_content' => 'center' )
	);
	$cols = array( $copy );
	if ( $img ) {
		$cols[] = dk_col( 40, array( dk_img( dk_media( $img ), 'dk-frame-dark' ) ), dk_media_first() );
	}
	return dk_box(
		array( dk_row( $cols, array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 32 ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_EARTH, 'padding' => dk_dim( 72, 24, 80, 24 ), 'padding_mobile' => dk_dim( 40, 16, 48, 16 ) )
	);
}

function dk_faq_box( $faqs, $title = 'Questions, answered' ) {
	$tabs = array();
	foreach ( $faqs as $f ) {
		$tabs[] = array( '_id' => dk_id(), 'tab_title' => $f[0], 'tab_content' => '<p>' . $f[1] . '</p>' );
	}
	return dk_box(
		array(
			dk_row(
				array(
					dk_col( 34, dk_head( '— FAQ', $title, 'Anything else? Call us or send the form and we will answer the same day.' ) ),
					dk_col(
						62,
						array(
							dk_w(
								'accordion',
								array_merge(
									array(
										'tabs'                 => $tabs,
										'selected_icon'        => dk_icon( 'fas fa-plus' ),
										'selected_active_icon' => dk_icon( 'fas fa-minus' ),
										'icon_align'           => 'right',
										'border_color'         => 'rgba(81,72,59,0.3)',
										'title_color'          => DK_EARTH,
										'tab_active_color'     => DK_OLIVE,
										'icon_color'           => DK_EARTH,
										'icon_active_color'    => DK_OLIVE,
										'content_color'        => DK_MOSS,
										'title_padding'        => dk_dim( 20, 0 ),
										'content_padding'      => dk_dim( 0, 0, 20, 0 ),
										'_css_classes'         => 'dk-faq',
									),
									dk_type( 'title_typography', DK_HEAD, 22, '600', array( 'transform' => 'uppercase', 'ls' => 0.5 ) ),
									dk_type( 'content_typography', DK_BODY, 17, '400', array( 'lh' => 1.6 ) )
								)
							),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 24 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'faq' )
	);
}

function dk_service_page( $c ) {
	$d   = array();
	$d[] = dk_page_hero( $c['eyebrow'], $c['title'], $c['intro'], $c['image'] );

	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 30, dk_head( '— Overview', $c['overview_title'] ) ),
					dk_col( 66, array( dk_text( $c['lead'], 'left', DK_EARTH, 20 ), dk_text( $c['lead2'] ) ) ),
				),
				array( 'flex_gap' => dk_gap( 0, 16 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
	);

	$d[] = dk_box(
		array_merge( dk_head( '— Services', $c['services_title'] ), array( dk_index( $c['services'] ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND )
	);

	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 45, array( dk_img( dk_media( $c['why_image'] ), 'dk-frame' ) ), dk_media_first() ),
					dk_col( 50, array_merge( dk_head( '— Why Danat Al Sharq', $c['why_title'] ), array( dk_list( $c['why'], DK_EARTH, DK_OLIVE, 16, 'traditional', 17, '500' ) ) ), array( 'flex_justify_content' => 'center' ) ),
				),
				array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 32 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
	);

	$d[] = dk_box(
		array_merge( dk_head( '— Process', $c['process_title'], '', 'left', true ), array( dk_timeline( $c['process'], true ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_EARTH )
	);

	$d[] = dk_box(
		array( dk_row( array( dk_col( 34, dk_head( '— Clients', $c['clients_title'] ) ), dk_col( 62, array( dk_text( $c['clients'], 'left', DK_EARTH, 18 ) ) ) ), array( 'flex_gap' => dk_gap( 0, 16 ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND )
	);

	$d[] = dk_faq_box( $c['faqs'], $c['faq_title'] );
	$d[] = dk_cta_band( $c['cta_title'], $c['cta_text'] );
	return $d;
}

function dk_landscaping_data() {
	return dk_service_page(
		array(
			'eyebrow'        => '— Division 02 / Landscaping',
			'title'          => 'Landscaping services in the UAE',
			'intro'          => 'Landscape design, planting, paving, irrigation, lighting and maintenance for villas, compounds and commercial sites. Free site visit and itemised quotation.',
			'image'          => 'division-landscaping.jpg',
			'overview_title' => 'Gardens planned like infrastructure',
			'lead'           => '<p>Danat Al Sharq is a landscaping company serving the UAE. We design, build and maintain outdoor spaces for private villas, residential communities, offices, hotels and public areas, with one team responsible from the first drawing to long-term care.</p>',
			'lead2'          => '<p>Plants, paving, lighting and irrigation are designed together as one system, so the garden uses less water, needs less maintenance and still looks right years after handover.</p>',
			'services_title' => 'Landscaping services',
			'services'       => array(
				array( 'Landscape design & 3D concepts', 'Site surveys, concept plans, planting plans and 3D visuals.' ),
				array( 'Softscape & planting', 'Trees, palms, shrubs and ground cover for heat and low water use.' ),
				array( 'Natural & artificial grass', 'Seeded and turf lawns, or quality artificial grass.' ),
				array( 'Hardscape & paving', 'Interlock, natural stone and porcelain paving, kerbs and steps.' ),
				array( 'Irrigation systems', 'Drip and sprinkler networks with automatic controllers and zoning.' ),
				array( 'Lighting & water features', 'Low-voltage garden lighting, fountains and water features.' ),
				array( 'Pergolas & outdoor seating', 'Pergolas, shade sails and outdoor majlis areas.' ),
				array( 'Landscape maintenance', 'Weekly, monthly or annual contracts with irrigation checks.' ),
			),
			'why_image'      => 'project-irrigation.jpg',
			'why_title'      => 'Why clients choose us',
			'why'            => array(
				array( 'Design and build under one contract' ),
				array( 'Plants chosen for UAE heat, sun and soil' ),
				array( 'Water-efficient irrigation and zoning' ),
				array( 'Itemised quotations, no hidden extras' ),
				array( 'Maintenance teams after handover' ),
			),
			'process_title'  => 'How a landscaping project runs',
			'process'        => array(
				array( 'Site visit', 'Levels, soil, drainage and your requirements.' ),
				array( 'Design', 'Layout plan, planting palette and materials.' ),
				array( 'Quotation', 'Itemised price and programme.' ),
				array( 'Construction', 'Hardscape, irrigation, planting and lighting.' ),
				array( 'Care', 'Handover walk-through and maintenance.' ),
			),
			'clients_title'  => 'Villas, compounds & commercial sites',
			'clients'        => '<p>For <strong>private villas</strong>: shaded seating, lawns, planters and pool surroundings built around how your family uses the space. For <strong>residential communities</strong>: streetscapes, parks and common gardens with planned maintenance. For <strong>commercial and hospitality projects</strong>: work from consultant drawings, coordination with the main contractor and handover with as-built drawings.</p>',
			'faq_title'      => 'Landscaping FAQs',
			'faqs'           => array(
				array( 'How much does landscaping cost?', 'It depends on the area, the amount of hardscape and the plants and irrigation. After a free site visit we send an itemised quotation so you can adjust the scope to your budget.' ),
				array( 'How long does a villa garden take?', 'Most villa gardens take three to eight weeks on site. We confirm the programme before work starts.' ),
				array( 'Which plants suit the UAE climate?', 'Heat- and drought-tolerant species suited to local conditions. Your planting plan lists each plant, its size and its water needs.' ),
				array( 'Do you maintain the garden after handover?', 'Yes: weekly, monthly or annual maintenance contracts for gardens, lawns, irrigation and hardscape.' ),
			),
			'cta_title'      => 'Plan your landscape with us',
			'cta_text'       => 'Free site visit and an itemised quotation within days.',
		)
	);
}

function dk_contracting_data() {
	return dk_service_page(
		array(
			'eyebrow'        => '— Division 01 / Contracting',
			'title'          => 'Contracting services in the UAE',
			'intro'          => 'Civil works, boundary walls, renovation, pergolas, external works and paving, coordinated with our own landscaping division.',
			'image'          => 'division-contracting.jpg',
			'overview_title' => 'Built to drawings, on programme',
			'lead'           => '<p>Danat Al Sharq is a contracting company serving the UAE. We carry out civil, building and external works for villas, residential compounds and commercial sites, and because we are also landscaping specialists, your building works and outdoor spaces are delivered by one coordinated team.</p>',
			'lead2'          => '<p>We plan every job carefully, work to approved drawings and permits, use approved materials and follow safe working practices on site.</p>',
			'services_title' => 'Contracting services',
			'services'       => array(
				array( 'Civil works & foundations', 'Excavation, levelling, backfilling, foundations, slabs and drainage.' ),
				array( 'Boundary walls & gates', 'Block and concrete walls, cladding, fencing and gates.' ),
				array( 'Villa renovation & extensions', 'Extensions, annexes, plastering, painting and tiling.' ),
				array( 'Pergolas, shades & majlis', 'Steel and timber pergolas, car park shades, outdoor majlis.' ),
				array( 'External works & paving', 'Interlock and asphalt paving, kerbs, parking and access roads.' ),
				array( 'Pools & water features', 'Structure, waterproofing and finishing, coordinated with landscaping.' ),
				array( 'MEP coordination', 'Drainage, electrical, lighting and water supply ready before finishing.' ),
				array( 'Building maintenance', 'Planned and reactive maintenance for villas and compounds.' ),
			),
			'why_image'      => 'project-pergola.jpg',
			'why_title'      => 'Why clients choose us',
			'why'            => array(
				array( 'Licensed and insured, working to approved drawings' ),
				array( 'Building and landscaping on one programme' ),
				array( 'In-house engineers, supervisors and crews' ),
				array( 'Bills of quantities and clear payment stages' ),
				array( 'Site safety plans on every project' ),
			),
			'process_title'  => 'How a contracting project runs',
			'process'        => array(
				array( 'Survey', 'Drawings reviewed and site inspected.' ),
				array( 'Quotation', 'Bill of quantities and programme.' ),
				array( 'Approvals', 'Permits coordinated, team mobilised.' ),
				array( 'Execution', 'Daily supervision and progress updates.' ),
				array( 'Handover', 'Snagging, warranty and maintenance.' ),
			),
			'clients_title'  => 'Villas, compounds & commercial sites',
			'clients'        => '<p>We work on <strong>private villas</strong>, from boundary walls and majlis buildings to complete external works; <strong>residential compounds</strong>, including roads, parking and shade structures; and <strong>commercial, retail and hospitality sites</strong>, as main contractor or specialist subcontractor for external works and landscaping.</p>',
			'faq_title'      => 'Contracting FAQs',
			'faqs'           => array(
				array( 'Do you build from our own drawings?', 'Yes. We build from your consultant’s approved drawings, or prepare drawings for smaller works such as walls, pergolas and external areas.' ),
				array( 'Can you handle both construction and landscaping?', 'Yes. Both divisions work on one programme, which avoids delays between contractors.' ),
				array( 'How do you price contracting works?', 'From drawings or a site survey, with a bill of quantities so each item and its cost is clear.' ),
				array( 'Which areas do you cover?', 'We work across the UAE. Send us your project location to confirm.' ),
			),
			'cta_title'      => 'Send us your drawings',
			'cta_text'       => 'We will prepare a bill of quantities and a programme for your project.',
		)
	);
}

function dk_contact_data() {
	return array(
		dk_page_hero( '— Contact', 'Talk to Danat Al Sharq', 'Contracting and landscaping quotations across the UAE. Call, email or send the form and we will arrange a free site visit.' ),
		dk_contact_box( '— Start a project', 'Send us your project details' ),
	);
}

/* -------------------------------------------------------------------------
 * Save & build
 * ---------------------------------------------------------------------- */

/**
 * Save a layout (backing up the previous one once).
 *
 * @param int    $id   Post ID.
 * @param array  $data Elements.
 * @param string $type Elementor document type.
 */
function dk_save( $id, $data, $type = 'wp-page' ) {
	$old = get_post_meta( $id, '_elementor_data', true );
	if ( $old && ! get_post_meta( $id, '_danat_backup_elementor_data', true ) ) {
		update_post_meta( $id, '_danat_backup_elementor_data', wp_slash( $old ) );
		update_post_meta( $id, '_danat_backup_template', get_post_meta( $id, '_wp_page_template', true ) );
	}
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', $type );
	update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $id, '_elementor_css' );
	delete_post_meta( $id, '_elementor_element_cache' );
	dk_clear_autosaves( $id );
	if ( 'wp-page' === $type ) {
		update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
		update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	}
}

/**
 * Delete stale autosaves (the Elementor editor opens a newer autosave instead
 * of the saved layout) and mark the post as just modified.
 *
 * @param int $id Post ID.
 */
function dk_clear_autosaves( $id ) {
	$revs = get_posts(
		array(
			'post_type'      => 'revision',
			'post_parent'    => $id,
			'post_status'    => 'inherit',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $revs as $rev ) {
		if ( wp_is_post_autosave( $rev ) ) {
			wp_delete_post_revision( $rev );
		}
	}
	global $wpdb;
	$now = current_time( 'mysql' );
	$wpdb->update( $wpdb->posts, array( 'post_modified' => $now, 'post_modified_gmt' => get_gmt_from_date( $now ) ), array( 'ID' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	clean_post_cache( $id );
}

/**
 * Repair (1.0.1): remove stale autosaves of the built pages and templates.
 */
function danat_kit_repair_autosaves() {
	$ids = array();
	foreach ( array( 'landscaping-services', 'contracting-services', 'contact-us', 'home' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$ids[] = $p->ID;
		}
	}
	if ( 'page' === get_option( 'show_on_front' ) ) {
		$ids[] = (int) get_option( 'page_on_front' );
	}
	foreach ( array( DANAT_KIT_HEADER, DANAT_KIT_FOOTER ) as $t ) {
		$ids[] = danat_kit_template_id( $t );
	}
	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		dk_clear_autosaves( $id );
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * Create a saved template (Templates > Saved Templates) if it does not exist.
 *
 * @param string $title Title.
 * @param array  $data  Elements.
 */
function dk_template( $title, $data, $force = false ) {
	$existing = danat_kit_template_id( $title );
	if ( $existing ) {
		if ( $force ) {
			dk_save( $existing, $data, 'container' );
		}
		return; // Otherwise never overwrite the owner's edits.
	}
	$id = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'post_title' => $title ) );
	if ( $id && ! is_wp_error( $id ) ) {
		dk_save( $id, $data, 'container' );
		wp_set_object_terms( $id, 'container', 'elementor_library_type' );
	}
}

/**
 * Elementor Site Settings: Global Colors, Global Fonts, layout.
 */
function dk_kit_settings() {
	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id || ! get_post( $kit_id ) ) {
		return;
	}
	$s = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$s = is_array( $s ) ? $s : array();
	$s['system_colors'] = array(
		array( '_id' => 'primary', 'title' => 'Primary (Forest)', 'color' => DK_FOREST ),
		array( '_id' => 'secondary', 'title' => 'Secondary (Moss)', 'color' => DK_MOSS ),
		array( '_id' => 'text', 'title' => 'Text (Earth)', 'color' => DK_EARTH ),
		array( '_id' => 'accent', 'title' => 'Accent (Olive)', 'color' => DK_OLIVE ),
	);
	$s['custom_colors'] = array(
		array( '_id' => 'dk_sand', 'title' => 'Sand', 'color' => DK_SAND ),
		array( '_id' => 'dk_cream', 'title' => 'Cream', 'color' => DK_CREAM ),
	);
	$font = function ( $id, $title, $family, $weight ) {
		return array( '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => $family, 'typography_font_weight' => $weight );
	};
	$s['system_typography']          = array( $font( 'primary', 'Primary (Barlow Condensed)', 'Barlow Condensed', '600' ), $font( 'secondary', 'Secondary (Barlow Condensed)', 'Barlow Condensed', '500' ), $font( 'text', 'Text (Barlow)', 'Barlow', '400' ), $font( 'accent', 'Accent (Barlow)', 'Barlow', '600' ) );
	$s['body_background_background'] = 'classic';
	$s['body_background_color']      = DK_SAND;
	$s['container_width']            = dk_px( 1240 );
	$s['body_color']                 = DK_EARTH;
	$s['body_typography_typography'] = 'custom';
	$s['body_typography_font_family'] = 'Barlow';
	$s['link_normal_color']          = DK_FOREST;
	$s['link_hover_color']           = DK_OLIVE;
	update_post_meta( $kit_id, '_elementor_page_settings', $s );
}

/**
 * Build everything once.
 */
function danat_kit_build_all() {
	dk_kit_settings();
	dk_template( DANAT_KIT_HEADER, dk_header_data() );
	dk_template( DANAT_KIT_FOOTER, dk_footer_data() );

	$pages = array(
		'landscaping-services' => array( 'Landscaping Services', 'dk_landscaping_data' ),
		'contracting-services' => array( 'Contracting Services', 'dk_contracting_data' ),
		'contact-us'           => array( 'Contact Us', 'dk_contact_data' ),
	);
	foreach ( $pages as $slug => $p ) {
		$page = get_page_by_path( $slug );
		$id   = $page ? $page->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug ) );
		if ( $id && ! is_wp_error( $id ) ) {
			dk_save( $id, call_user_func( $p[1] ) );
		}
	}

	$home = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( ! $home ) {
		$page = get_page_by_path( 'home' );
		$home = $page ? $page->ID : (int) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_name' => 'home' ) );
	}
	if ( $home ) {
		dk_save( $home, dk_home_data() );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}

	// Elementor must use Flexbox Containers for these layouts.
	if ( 'inactive' === get_option( 'elementor_experiment-container' ) ) {
		update_option( 'elementor_experiment-container', 'active' );
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'danat_kit_built', DANAT_KIT_VERSION );
}

/**
 * 1.0.2: on existing pages, show image columns first on tablet/mobile.
 * Only adds the Order setting to containers holding a dk-arch / dk-tall image;
 * every other setting and any edits made in Elementor are kept.
 */
function danat_kit_media_first_migration() {
	$ids = array();
	foreach ( array( 'landscaping-services', 'contracting-services', 'contact-us', 'home' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$ids[] = $p->ID;
		}
	}
	if ( 'page' === get_option( 'show_on_front' ) ) {
		$ids[] = (int) get_option( 'page_on_front' );
	}
	$walk = function ( &$els ) use ( &$walk ) {
		$changed = false;
		foreach ( $els as &$el ) {
			if ( isset( $el['elType'] ) && 'container' === $el['elType'] && ! empty( $el['elements'] ) ) {
				foreach ( $el['elements'] as $child ) {
					$cls = isset( $child['settings']['_css_classes'] ) ? $child['settings']['_css_classes'] : '';
					if ( isset( $child['widgetType'] ) && 'image' === $child['widgetType'] && preg_match( '/\bdk-(arch|tall)\b/', $cls ) ) {
						if ( empty( $el['settings']['_flex_order_mobile'] ) ) {
							$el['settings']['_flex_order_tablet'] = 'start';
							$el['settings']['_flex_order_mobile'] = 'start';
							$changed = true;
						}
						break;
					}
				}
			}
			if ( ! empty( $el['elements'] ) && $walk( $el['elements'] ) ) {
				$changed = true;
			}
		}
		return $changed;
	};
	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		$raw  = get_post_meta( $id, '_elementor_data', true );
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		if ( ! is_array( $data ) || ! $walk( $data ) ) {
			continue;
		}
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		delete_post_meta( $id, '_elementor_css' );
		delete_post_meta( $id, '_elementor_element_cache' );
		dk_clear_autosaves( $id );
	}
	if ( class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * 1.1.0 redesign: rebuild the header, footer and pages with the Danat Al Sharq
 * design (backups of the previous layouts are kept in _danat_backup_elementor_data).
 */
function danat_kit_redesign() {
	foreach ( array( DANAT_KIT_HEADER, DANAT_KIT_FOOTER ) as $t ) {
		$id = danat_kit_template_id( $t );
		if ( $id ) {
			// Keep a second backup slot so the 1.0 layout is not lost.
			$old = get_post_meta( $id, '_elementor_data', true );
			if ( $old ) {
				update_post_meta( $id, '_danat_backup_v1_elementor_data', wp_slash( $old ) );
			}
		}
	}
	dk_kit_settings();
	dk_template( DANAT_KIT_HEADER, dk_header_data(), true );
	dk_template( DANAT_KIT_FOOTER, dk_footer_data(), true );
	foreach ( array( 'landscaping-services' => 'dk_landscaping_data', 'contracting-services' => 'dk_contracting_data', 'contact-us' => 'dk_contact_data' ) as $slug => $fn ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			update_post_meta( $p->ID, '_danat_backup_v1_elementor_data', wp_slash( (string) get_post_meta( $p->ID, '_elementor_data', true ) ) );
			dk_save( $p->ID, call_user_func( $fn ) );
		}
	}
	$home = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( $home ) {
		update_post_meta( $home, '_danat_backup_v1_elementor_data', wp_slash( (string) get_post_meta( $home, '_elementor_data', true ) ) );
		dk_save( $home, dk_home_data() );
	}
	if ( class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * 1.1.1: add the About us section to the live homepage (after the
 * credentials band) and an "About" link to the header menu, without
 * changing anything else.
 */
function danat_kit_add_about() {
	$home = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( $home ) {
		$data = json_decode( (string) get_post_meta( $home, '_elementor_data', true ), true );
		if ( is_array( $data ) ) {
			$has = false;
			foreach ( $data as $el ) {
				if ( isset( $el['settings']['_element_id'] ) && 'about' === $el['settings']['_element_id'] ) {
					$has = true;
				}
			}
			if ( ! $has ) {
				$pos = min( 2, count( $data ) );
				array_splice( $data, $pos, 0, array( dk_about_box() ) );
				update_post_meta( $home, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
				delete_post_meta( $home, '_elementor_css' );
				delete_post_meta( $home, '_elementor_element_cache' );
				dk_clear_autosaves( $home );
			}
		}
	}

	$header = danat_kit_template_id( DANAT_KIT_HEADER );
	if ( $header ) {
		$data = json_decode( (string) get_post_meta( $header, '_elementor_data', true ), true );
		if ( is_array( $data ) ) {
			$changed = false;
			$walk    = function ( &$els ) use ( &$walk, &$changed ) {
				foreach ( $els as &$el ) {
					if ( isset( $el['widgetType'] ) && 'icon-list' === $el['widgetType'] && isset( $el['settings']['_css_classes'] ) && false !== strpos( $el['settings']['_css_classes'], 'dk-menu' ) ) {
						$texts = wp_list_pluck( $el['settings']['icon_list'], 'text' );
						if ( ! in_array( 'About', $texts, true ) ) {
							array_splice( $el['settings']['icon_list'], 1, 0, array( array( '_id' => dk_id(), 'text' => 'About', 'selected_icon' => array( 'value' => '', 'library' => '' ), 'link' => dk_link( home_url( '/#about' ) ) ) ) );
							$changed = true;
						}
					}
					if ( isset( $el['widgetType'] ) && 'toggle' === $el['widgetType'] && ! empty( $el['settings']['tabs'][0]['tab_content'] ) && false === strpos( $el['settings']['tabs'][0]['tab_content'], '#about' ) ) {
						$link = '<a href="' . esc_url( home_url( '/#about' ) ) . '">About</a>';
						$html = $el['settings']['tabs'][0]['tab_content'];
						$pos  = strpos( $html, '</a>' );
						$el['settings']['tabs'][0]['tab_content'] = false === $pos ? $link . $html : substr( $html, 0, $pos + 4 ) . $link . substr( $html, $pos + 4 );
						$changed = true;
					}
					if ( ! empty( $el['elements'] ) ) {
						$walk( $el['elements'] );
					}
				}
			};
			$walk( $data );
			if ( $changed ) {
				update_post_meta( $header, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
				delete_post_meta( $header, '_elementor_css' );
				dk_clear_autosaves( $header );
			}
		}
	}
	if ( class_exists( '\\Elementor\\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
