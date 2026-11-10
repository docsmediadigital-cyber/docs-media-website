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

/* ---- Widgets ---- */

function dk_eyebrow( $t, $align = 'left', $color = DK_OLIVE ) {
	return dk_w( 'heading', array_merge( array( 'title' => $t, 'header_size' => 'div', 'align' => $align, 'title_color' => $color, '_css_classes' => 'dk-eyebrow', '_margin' => dk_dim( 0, 0, 14, 0 ) ), dk_type( 'typography', 'Manrope', 13, '700', array( 'ls' => 2.4, 'transform' => 'uppercase' ) ) ) );
}

function dk_h( $t, $tag = 'h2', $align = 'left', $color = DK_FOREST, $size = 46, $tablet = 38, $mobile = 31 ) {
	return dk_w( 'heading', array_merge( array( 'title' => $t, 'header_size' => $tag, 'align' => $align, 'title_color' => $color, '_css_classes' => 'dk-title', '_margin' => dk_dim( 0, 0, 18, 0 ) ), dk_type( 'typography', 'Fraunces', $size, '500', array( 'tablet' => $tablet, 'mobile' => $mobile, 'lh' => 1.12, 'ls' => -0.5 ) ) ) );
}

function dk_text( $html, $align = 'left', $color = DK_MOSS, $size = 17 ) {
	return dk_w( 'text-editor', array_merge( array( 'editor' => $html, 'align' => $align, 'text_color' => $color ), dk_type( 'typography', 'Manrope', $size, '400', array( 'mobile' => min( $size, 16 ), 'lh' => 1.7 ) ) ) );
}

function dk_btn( $t, $url, $style = 'solid' ) {
	$st = array(
		'solid'       => array( DK_FOREST, DK_CREAM, DK_FOREST, DK_OLIVE, '#FFFFFF' ),
		'ghost'       => array( 'rgba(0,0,0,0)', DK_FOREST, 'rgba(52,68,54,0.35)', DK_FOREST, DK_CREAM ),
		'light'       => array( DK_CREAM, DK_FOREST, DK_CREAM, '#FFFFFF', DK_FOREST ),
		'ghost-light' => array( 'rgba(0,0,0,0)', DK_CREAM, 'rgba(245,241,232,0.45)', DK_CREAM, DK_FOREST ),
	);
	$c  = $st[ $style ];
	return dk_w(
		'button',
		array_merge(
			array(
				'text'                          => $t,
				'link'                          => dk_link( $url ),
				'background_color'              => $c[0],
				'button_text_color'             => $c[1],
				'border_border'                 => 'solid',
				'border_width'                  => dk_dim( 1 ),
				'border_color'                  => $c[2],
				'border_radius'                 => dk_dim( 999 ),
				'text_padding'                  => dk_dim( 16, 30 ),
				'button_background_hover_color' => $c[3],
				'hover_color'                   => $c[4],
				'button_hover_border_color'     => $c[3],
			),
			dk_type( 'typography', 'Manrope', 15, '700' )
		)
	);
}

/**
 * Row of buttons.
 */
function dk_btns( $buttons ) {
	return dk_box(
		$buttons,
		array(
			'flex_direction'        => 'row',
			'flex_direction_mobile' => 'column',
			'flex_wrap'             => 'wrap',
			'flex_gap'              => dk_gap( 12, 12 ),
			'flex_align_items'      => 'center',
			'flex_align_items_mobile' => 'stretch',
			'css_classes'           => 'dk-btns',
			'margin'                => dk_dim( 8, 0, 0, 0 ),
		),
		true
	);
}

function dk_img( $media, $class = '', $radius = 18 ) {
	return dk_w( 'image', array( 'image' => $media, 'image_size' => 'large', 'width' => dk_px( 100, '%' ), 'image_border_radius' => dk_dim( $radius ), '_css_classes' => trim( 'dk-img ' . $class ) ) );
}

function dk_list( $items, $text = DK_FOREST, $icon = DK_OLIVE, $gap = 12, $view = 'traditional', $size = 16, $weight = '600' ) {
	$list = array();
	foreach ( $items as $it ) {
		$row = array( '_id' => dk_id(), 'text' => $it[0], 'link' => dk_link( isset( $it[2] ) ? $it[2] : '' ) );
		$row['selected_icon'] = isset( $it[1] ) && '' === $it[1] ? array( 'value' => '', 'library' => '' ) : dk_icon( isset( $it[1] ) ? $it[1] : 'fas fa-check-circle' );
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
				'icon_size'     => dk_px( 15 ),
				'text_indent'   => dk_px( 10 ),
			),
			dk_type( 'icon_typography', 'Manrope', $size, $weight )
		)
	);
}

function dk_head( $eyebrow, $title, $intro = '', $align = 'center', $dark = false ) {
	$w = array( dk_eyebrow( $eyebrow, $align ), dk_h( $title, 'h2', $align, $dark ? DK_CREAM : DK_FOREST ) );
	if ( $intro ) {
		$w[] = dk_text( '<p>' . $intro . '</p>', $align, $dark ? 'rgba(232,225,210,0.85)' : DK_MOSS );
	}
	return $w;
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
		array( __( 'Home', 'danat-site-kit' ), home_url( '/' ) ),
		array( __( 'Landscaping', 'danat-site-kit' ), home_url( '/landscaping-services/' ) ),
		array( __( 'Contracting', 'danat-site-kit' ), home_url( '/contracting-services/' ) ),
		array( __( 'Projects', 'danat-site-kit' ), home_url( '/#projects' ) ),
		array( __( 'FAQ', 'danat-site-kit' ), home_url( '/#faq' ) ),
		array( __( 'Contact', 'danat-site-kit' ), home_url( '/contact-us/' ) ),
	);
}

function dk_header_data() {
	$items = array();
	$links = '';
	foreach ( dk_menu_items() as $m ) {
		$items[] = array( $m[0], '', $m[1] );
		$links  .= '<a href="' . esc_url( $m[1] ) . '">' . esc_html( $m[0] ) . '</a>';
	}
	$links .= '<a href="' . esc_url( home_url( '/#contact' ) ) . '">' . esc_html__( 'Request a Quote', 'danat-site-kit' ) . ' →</a>';

	$menu = dk_list( $items, DK_FOREST, DK_FOREST, 30, 'inline', 15, '600' );
	$menu['settings'] = array_merge(
		$menu['settings'],
		array(
			'text_color_hover' => DK_OLIVE,
			'_css_classes'     => 'dk-menu',
			'hide_tablet'      => 'hidden-tablet',
			'hide_mobile'      => 'hidden-mobile',
			'icon_align'       => 'right',
		)
	);
	$quote                     = dk_btn( __( 'Request a Quote', 'danat-site-kit' ), home_url( '/#contact' ) );
	$quote['settings']['hide_tablet'] = 'hidden-tablet';
	$quote['settings']['hide_mobile'] = 'hidden-mobile';

	$mobile = dk_w(
		'toggle',
		array_merge(
			array(
				'tabs'             => array( array( '_id' => dk_id(), 'tab_title' => __( 'Menu', 'danat-site-kit' ), 'tab_content' => $links ) ),
				'selected_icon'    => dk_icon( 'fas fa-bars' ),
				'selected_active_icon' => dk_icon( 'fas fa-times' ),
				'icon_align'       => 'right',
				'border_width'     => dk_px( 0 ),
				'title_background' => DK_FOREST,
				'title_color'      => DK_CREAM,
				'tab_active_color' => DK_CREAM,
				'icon_color'       => DK_CREAM,
				'icon_active_color' => DK_CREAM,
				'title_padding'    => dk_dim( 12, 18 ),
				'_css_classes'     => 'dk-mobile-menu',
				'hide_desktop'     => 'hidden-desktop',
				'_element_width'   => 'initial',
				'_element_custom_width' => dk_px( 130 ),
			),
			dk_type( 'title_typography', 'Manrope', 15, '700' )
		)
	);

	return array(
		dk_box(
			array(
				dk_w(
					'image',
					array(
						'image'        => dk_media( 'logo-horizontal.png' ),
						'image_size'   => 'full',
						'width'        => dk_px( 230 ),
						'width_mobile' => dk_px( 175 ),
						'link_to'      => 'custom',
						'link'         => dk_link( home_url( '/' ) ),
						'_element_width' => 'initial',
						'_element_custom_width' => dk_px( 240 ),
						'_element_custom_width_mobile' => dk_px( 180 ),
					)
				),
				dk_box(
					array( $menu, $quote, $mobile ),
					array(
						'flex_direction'       => 'row',
						'flex_justify_content' => 'flex-end',
						'flex_align_items'     => 'center',
						'flex_gap'             => dk_gap( 28, 0 ),
						'width'                => dk_px( 75, '%' ),
						'width_tablet'         => dk_px( 50, '%' ),
						'width_mobile'         => dk_px( 50, '%' ),
					),
					true
				),
			),
			array(
				'flex_direction'         => 'row',
				'flex_direction_tablet'  => 'row',
				'flex_direction_mobile'  => 'row',
				'flex_justify_content'   => 'space-between',
				'flex_align_items'       => 'center',
				'flex_wrap'              => 'nowrap',
				'padding'                => dk_dim( 14, 20 ),
				'padding_mobile'         => dk_dim( 12, 16 ),
				'background_background'  => 'classic',
				'background_color'       => DK_CREAM,
				'border_border'          => 'solid',
				'border_width'           => dk_dim( 0, 0, 1, 0 ),
				'border_color'           => 'rgba(81,72,59,0.10)',
			)
		),
	);
}

function dk_footer_data() {
	$sand = 'rgba(232,225,210,0.82)';
	$head = function ( $t ) {
		return dk_w( 'heading', array_merge( array( 'title' => $t, 'header_size' => 'h3', 'title_color' => DK_CREAM, '_margin' => dk_dim( 0, 0, 18, 0 ) ), dk_type( 'typography', 'Fraunces', 20, '500' ) ) );
	};
	$quick = array();
	foreach ( dk_menu_items() as $m ) {
		$quick[] = array( $m[0], 'fas fa-angle-right', $m[1] );
	}
	$services = array();
	foreach ( array( 'Landscape Design' => '/landscaping-services/', 'General Contracting' => '/contracting-services/', 'Hardscape & Paving' => '/landscaping-services/', 'Softscape & Planting' => '/landscaping-services/', 'Irrigation Systems' => '/landscaping-services/', 'Maintenance Contracts' => '/contracting-services/' ) as $t => $u ) {
		$services[] = array( $t, 'fas fa-angle-right', home_url( $u ) );
	}
	$social = array();
	foreach ( array( 'fab fa-facebook-f', 'fab fa-instagram', 'fab fa-linkedin-in', 'fab fa-whatsapp' ) as $ic ) {
		$social[] = array( '_id' => dk_id(), 'social_icon' => dk_icon( $ic ), 'link' => dk_link( '#', true ) );
	}

	return array(
		dk_box(
			array(
				dk_row(
					array(
						dk_col(
							30,
							array(
								dk_w( 'image', array( 'image' => dk_media( 'logo-light.png' ), 'image_size' => 'full', 'align' => 'left', 'width' => dk_px( 140 ), 'link_to' => 'custom', 'link' => dk_link( home_url( '/' ) ) ) ),
								dk_text( '<p>Contracting and landscaping for villas, residential communities and commercial properties across the UAE.</p>', 'left', $sand, 15 ),
								dk_w( 'social-icons', array( 'social_icon_list' => $social, 'align' => 'left', 'shape' => 'circle', 'icon_color' => 'custom', 'icon_primary_color' => 'rgba(232,225,210,0.12)', 'icon_secondary_color' => DK_CREAM, 'icon_size' => dk_px( 15 ), 'icon_padding' => dk_px( 0.8, 'em' ), 'icon_spacing' => dk_px( 10 ) ) ),
							),
							array( 'width_tablet' => dk_px( 48, '%' ) )
						),
						dk_col( 18, array( $head( 'Quick Links' ), dk_list( $quick, $sand, DK_OLIVE, 8, 'traditional', 15, '500' ) ), array( 'width_tablet' => dk_px( 48, '%' ) ) ),
						dk_col( 22, array( $head( 'Services' ), dk_list( $services, $sand, DK_OLIVE, 8, 'traditional', 15, '500' ) ), array( 'width_tablet' => dk_px( 48, '%' ) ) ),
						dk_col(
							24,
							array(
								$head( 'Get in Touch' ),
								dk_list(
									array(
										array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
										array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
										array( 'Office address, City, UAE', 'fas fa-map-marker-alt' ),
										array( 'Sat – Thu: 8:00 am – 6:00 pm', 'fas fa-clock' ),
									),
									$sand,
									DK_OLIVE,
									10,
									'traditional',
									15,
									'500'
								),
							),
							array( 'width_tablet' => dk_px( 48, '%' ) )
						),
					),
					array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 36 ) )
				),
				dk_w( 'heading', array_merge( array( 'title' => 'Danat Al Sharq', 'header_size' => 'div', 'align' => 'center', 'title_color' => 'rgba(0,0,0,0)', '_css_classes' => 'dk-wordmark', '_margin' => dk_dim( 48, 0, 0, 0 ) ), dk_type( 'typography', 'Fraunces', 190, '500', array( 'tablet' => 110, 'mobile' => 56 ) ) ) ),
				dk_box(
					array( dk_text( '<p>© [danat_year] Danat Al Sharq. All rights reserved.</p>', 'center', 'rgba(232,225,210,0.7)', 14 ) ),
					array( 'border_border' => 'solid', 'border_width' => dk_dim( 1, 0, 0, 0 ), 'border_color' => 'rgba(232,225,210,0.14)', 'padding' => dk_dim( 18, 0, 0, 0 ) ),
					true
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_FOREST, 'padding' => dk_dim( 80, 20, 24, 20 ), 'padding_mobile' => dk_dim( 56, 16, 20, 16 ) )
		),
	);
}

/* -------------------------------------------------------------------------
 * Pages
 * ---------------------------------------------------------------------- */

function dk_split( $id, $img, $eyebrow, $title, $text, $items, $btn, $url, $reverse, $bg, $tag = 'h2' ) {
	$media = dk_col( 47, array( dk_img( dk_media( $img ), 'dk-tall' ) ), dk_media_first() );
	$body  = dk_col(
		47,
		array(
			dk_eyebrow( $eyebrow ),
			dk_h( $title, $tag ),
			dk_text( '<p>' . $text . '</p>' ),
			dk_list( array_map( function ( $t ) { return array( $t ); }, $items ) ),
			dk_btns( array( dk_btn( $btn, $url ), dk_btn( 'Get a Quotation', '#contact', 'ghost' ) ) ),
		),
		array( 'flex_justify_content' => 'center' )
	);
	return dk_box(
		array( dk_row( $reverse ? array( $body, $media ) : array( $media, $body ), array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 32 ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => $bg, '_element_id' => $id )
	);
}

function dk_contact_box() {
	return dk_box(
		array(
			dk_row(
				array(
					dk_col(
						42,
						array_merge(
							dk_head( 'Contact us', 'Let’s talk about your project', 'Call, email or send the form and we will reply within one working day.', 'left' ),
							array(
								dk_list(
									array(
										array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
										array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
										array( 'Office address, City, UAE', 'fas fa-map-marker-alt' ),
										array( 'Sat – Thu: 8:00 am – 6:00 pm', 'fas fa-clock' ),
									),
									DK_FOREST,
									DK_OLIVE,
									16
								),
								dk_w( 'google_maps', array( 'address' => 'Dubai, United Arab Emirates', 'zoom' => dk_px( 11 ), 'height' => dk_px( 280 ), '_margin' => dk_dim( 24, 0, 0, 0 ) ) ),
							)
						)
					),
					dk_col(
						53,
						array(
							dk_h( 'Request a quotation', 'h3', 'left', DK_FOREST, 28, 26, 24 ),
							dk_text( '<p>Share a few details and we will be in touch shortly.</p>' ),
							dk_w( 'shortcode', array( 'shortcode' => '[danat_contact_form button="Send Message"]' ) ),
						),
						array(
							'background_background' => 'classic',
							'background_color'      => '#FFFFFF',
							'border_radius'         => dk_dim( 18 ),
							'padding'               => dk_dim( 40 ),
							'padding_mobile'        => dk_dim( 24, 18 ),
							'box_shadow_box_shadow_type' => 'yes',
							'box_shadow_box_shadow' => array( 'horizontal' => 0, 'vertical' => 24, 'blur' => 60, 'spread' => -28, 'color' => 'rgba(52,68,54,0.35)' ),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 32 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'contact' )
	);
}

function dk_cta_box( $title = 'Planning a new build or landscape project?', $text = 'Tell us about your site and we will arrange a free visit and a detailed quotation.' ) {
	return dk_box(
		array(
			dk_box(
				array(
					dk_h( $title, 'h2', 'left', DK_CREAM, 40, 34, 27 ),
					dk_text( '<p>' . $text . '</p>', 'left', 'rgba(232,225,210,0.88)' ),
					dk_btns( array( dk_btn( 'Request a Quotation', home_url( '/contact-us/' ), 'light' ), dk_btn( '+000 00 000 0000', 'tel:+000000000000', 'ghost-light' ) ) ),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => DK_FOREST,
					'border_radius'         => dk_dim( 26 ),
					'padding'               => dk_dim( 64 ),
					'padding_mobile'        => dk_dim( 32, 22 ),
				),
				true
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, 'padding' => dk_dim( 24, 20 ) )
	);
}

function dk_home_data() {
	$stat = function ( $n, $l ) {
		return dk_col(
			33,
			array(
				dk_w( 'heading', array_merge( array( 'title' => $n, 'header_size' => 'div', 'title_color' => DK_FOREST ), dk_type( 'typography', 'Fraunces', 40, '500', array( 'mobile' => 28, 'lh' => 1 ) ) ) ),
				dk_text( '<p>' . $l . '</p>', 'left', DK_MOSS, 14 ),
			),
			array( 'width_tablet' => dk_px( 33, '%' ), 'width_mobile' => dk_px( 33, '%' ) )
		);
	};
	$d = array();

	// Hero.
	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col(
						53,
						array(
							dk_eyebrow( 'Contracting & Landscaping' ),
							dk_w( 'heading', array_merge( array( 'title' => 'Contracting &amp; landscaping, <em>built to last</em>.', 'header_size' => 'h1', 'title_color' => DK_FOREST, '_css_classes' => 'dk-title', '_margin' => dk_dim( 0, 0, 22, 0 ) ), dk_type( 'typography', 'Fraunces', 68, '500', array( 'tablet' => 52, 'mobile' => 39, 'lh' => 1.06, 'ls' => -1 ) ) ) ),
							dk_text( '<p>From construction and hardscape to planting, irrigation and maintenance, one experienced team delivers your project from first drawing to final handover.</p>', 'left', DK_MOSS, 19 ),
							dk_btns( array( dk_btn( 'Request a Site Visit', '#contact' ), dk_btn( 'Our Services', '#services', 'ghost' ) ) ),
							dk_row(
								array( $stat( '250+', 'Projects completed' ), $stat( '100%', 'In-house teams' ), $stat( '10+', 'Years of experience' ) ),
								array( 'flex_direction_tablet' => 'row', 'flex_wrap' => 'nowrap', 'margin' => dk_dim( 40, 0, 0, 0 ), 'padding' => dk_dim( 28, 0, 0, 0 ), 'border_border' => 'solid', 'border_width' => dk_dim( 1, 0, 0, 0 ), 'border_color' => 'rgba(81,72,59,0.14)' )
							),
						),
						array( 'flex_justify_content' => 'center' )
					),
					dk_col( 42, array( dk_img( dk_media( 'hero.jpg' ), 'dk-arch' ) ), dk_media_first() ),
				),
				array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 40 ) )
			),
		),
		array(
			'background_background'     => 'gradient',
			'background_color'          => DK_CREAM,
			'background_color_b'        => DK_SAND,
			'background_gradient_angle' => array( 'unit' => 'deg', 'size' => 160, 'sizes' => array() ),
			'padding'                   => dk_dim( 80, 20, 100, 20 ),
			'padding_mobile'            => dk_dim( 40, 16, 56, 16 ),
			'_element_id'               => 'top',
		)
	);

	// Services.
	$services = array(
		array( 'fas fa-drafting-compass', 'Landscape Design', 'Concept plans, 3D visuals and planting schemes for villas, gardens and commercial sites.', '/landscaping-services/' ),
		array( 'fas fa-hard-hat', 'General Contracting', 'Civil works, boundary walls, renovations and outdoor structures built to specification.', '/contracting-services/' ),
		array( 'fas fa-th-large', 'Hardscape & Paving', 'Interlock and stone paving, driveways, pathways, kerbs and retaining walls.', '/landscaping-services/' ),
		array( 'fas fa-seedling', 'Softscape & Planting', 'Trees, shrubs, lawns and planters chosen to thrive in the local climate.', '/landscaping-services/' ),
		array( 'fas fa-tint', 'Irrigation Systems', 'Drip and sprinkler networks with automatic controllers that save water.', '/landscaping-services/' ),
		array( 'fas fa-cut', 'Maintenance Contracts', 'Scheduled care for lawns, plants, irrigation and hardscape all year round.', '/contracting-services/' ),
	);
	$cards = array();
	foreach ( $services as $s ) {
		$cards[] = dk_card(
			31.5,
			array(
				dk_w(
					'icon-box',
					array_merge(
						array(
							'selected_icon'     => dk_icon( $s[0] ),
							'view'              => 'stacked',
							'shape'             => 'square',
							'title_text'        => $s[1],
							'description_text'  => $s[2],
							'link'              => dk_link( home_url( $s[3] ) ),
							'position'          => 'top',
							'title_size'        => 'h3',
							'text_align'        => 'left',
							'primary_color'     => DK_SAND,
							'secondary_color'   => DK_FOREST,
							'icon_size'         => dk_px( 26 ),
							'icon_padding'      => dk_px( 18 ),
							'border_radius'     => dk_dim( 14 ),
							'icon_space'        => dk_px( 22 ),
							'title_color'       => DK_FOREST,
							'description_color' => DK_MOSS,
						),
						dk_type( 'title_typography', 'Fraunces', 23, '500', array( 'lh' => 1.25 ) ),
						dk_type( 'description_typography', 'Manrope', 16, '400', array( 'lh' => 1.65 ) )
					)
				),
			)
		);
	}
	$d[] = dk_box(
		array_merge(
			dk_head( 'What we do', 'Contracting and landscaping, under one roof', 'Civil works, hardscape and softscape are planned together, so your project runs to one schedule and one budget.' ),
			array( dk_row( $cards, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 24 ), 'margin' => dk_dim( 28, 0, 0, 0 ) ) ) )
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'services' )
	);

	// Landscaping / Contracting / About.
	$d[] = dk_split( 'landscaping', 'garden.jpg', 'Landscaping', 'Landscaping services in the UAE', 'We design and build gardens that suit the local climate and the way you use your outdoor space. Our landscape team handles softscape, hardscape, irrigation and lighting, then keeps everything healthy with scheduled maintenance.', array( 'Landscape design & 3D concepts', 'Natural & artificial grass', 'Trees, palms & planting', 'Interlock & stone paving', 'Drip & sprinkler irrigation', 'Garden lighting & water features' ), 'Explore Landscaping Services', home_url( '/landscaping-services/' ), false, DK_CREAM );
	$d[] = dk_split( 'contracting', 'patio.jpg', 'Contracting', 'Building & contracting works in the UAE', 'Our contracting division delivers civil and building works for villas, residential compounds and commercial sites. Because the same company handles your landscape, external works and planting fit together without delays between trades.', array( 'Civil works & foundations', 'Boundary walls & gates', 'Villa renovation & extensions', 'Pergolas, shades & outdoor majlis', 'External works & road paving', 'Building maintenance contracts' ), 'Explore Contracting Services', home_url( '/contracting-services/' ), true, DK_SAND );
	$d[] = dk_split( 'about', 'about.jpg', 'About us', 'Built on solid ground, finished with green', 'Danat Al Sharq brings contractors, landscape designers and irrigation specialists together. We plan carefully, build with durable materials and choose plants suited to the local climate, so your property looks good on handover day and for years after.', array( 'Licensed & insured contractor', 'Clear, itemised quotations', 'In-house engineers & crews', 'Maintenance after handover' ), 'Talk to Our Team', home_url( '/contact-us/' ), false, DK_CREAM );

	// Process.
	$steps = array();
	foreach ( array(
		array( '01', 'Site Visit', 'We survey the site and understand your requirements and budget.' ),
		array( '02', 'Design & Quote', 'You receive drawings, a material schedule and an itemised quotation.' ),
		array( '03', 'Build', 'Our crews carry out civil, hardscape and landscape works on schedule.' ),
		array( '04', 'Handover & Care', 'We hand over a finished site and can maintain it under contract.' ),
	) as $s ) {
		$steps[] = dk_col(
			23.5,
			array(
				dk_w( 'heading', array_merge( array( 'title' => $s[0], 'header_size' => 'div', 'title_color' => DK_OLIVE, '_margin' => dk_dim( 0, 0, 14, 0 ) ), dk_type( 'typography', 'Fraunces', 48, '400', array( 'mobile' => 34, 'lh' => 1 ) ) ) ),
				dk_h( $s[1], 'h3', 'left', DK_CREAM, 22, 22, 20 ),
				dk_text( '<p>' . $s[2] . '</p>', 'left', 'rgba(232,225,210,0.85)', 16 ),
			),
			array( 'width_tablet' => dk_px( 48.5, '%' ), 'padding' => dk_dim( 28, 0, 0, 0 ), 'border_border' => 'solid', 'border_width' => dk_dim( 1, 0, 0, 0 ), 'border_color' => 'rgba(232,225,210,0.25)' )
		);
	}
	$d[] = dk_box(
		array_merge(
			dk_head( 'How it works', 'How we deliver your project', 'Clear stages, agreed timelines and one project manager from survey to handover.', 'left', true ),
			array( dk_row( $steps, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 28 ), 'margin' => dk_dim( 24, 0, 0, 0 ) ) ) )
		),
		array( 'background_background' => 'classic', 'background_color' => DK_FOREST, '_element_id' => 'process' )
	);

	// Projects.
	$pcards = array();
	foreach ( array(
		array( 'garden.jpg', 'Private Villa Garden & Majlis Lawn', 'Villa landscape' ),
		array( 'patio.jpg', 'Interlock Driveway & Entrance Plaza', 'Hardscape' ),
		array( 'lawn.jpg', 'Community Park Irrigation Network', 'Irrigation' ),
		array( 'water.jpg', 'Courtyard Fountain & Seating', 'Water feature' ),
		array( 'about.jpg', 'Boundary Walls & Pergola Structure', 'Contracting' ),
		array( 'hero.jpg', 'Residential Compound Streetscape', 'Landscape & civil works' ),
	) as $p ) {
		$pcards[] = dk_card(
			31.5,
			array(
				dk_w(
					'image-box',
					array_merge(
						array(
							'image'             => dk_media( $p[0] ),
							'thumbnail_size'    => 'large',
							'title_text'        => $p[1],
							'description_text'  => $p[2],
							'position'          => 'top',
							'title_size'        => 'h3',
							'text_align'        => 'left',
							'image_size'        => dk_px( 100, '%' ),
							'image_space'       => dk_px( 18 ),
							'title_color'       => DK_FOREST,
							'description_color' => DK_OLIVE,
							'_css_classes'      => 'dk-project',
						),
						dk_type( 'title_typography', 'Fraunces', 21, '500', array( 'lh' => 1.25 ) ),
						dk_type( 'description_typography', 'Manrope', 13, '700', array( 'ls' => 1.6, 'transform' => 'uppercase' ) )
					)
				),
			),
			'#FFFFFF',
			14
		);
	}
	$d[] = dk_box(
		array_merge(
			dk_head( 'Recent work', 'Projects we are proud of', 'A selection of villas, gardens and commercial sites we have built and landscaped.' ),
			array( dk_row( $pcards, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 24 ), 'margin' => dk_dim( 28, 0, 0, 0 ) ) ) )
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'projects' )
	);

	// Testimonials.
	$q = array();
	foreach ( array(
		array( 'They handled the boundary walls, paving and the whole garden as one job. The site was always tidy and they finished on the agreed date.', 'Client name', 'Villa owner' ),
		array( 'Clear quotation, good communication and solid workmanship. The irrigation system has worked perfectly since handover.', 'Client name', 'Property manager' ),
		array( 'Their maintenance team keeps our grounds in excellent condition. Reliable people who respond quickly.', 'Client name', 'Facilities manager' ),
	) as $t ) {
		$q[] = dk_card(
			31.5,
			array(
				dk_w( 'star-rating', array( 'rating' => 5, 'rating_scale' => '5', 'star_style' => 'star_unicode', 'stars_color' => DK_OLIVE, 'icon_size' => dk_px( 18 ), 'align' => 'left' ) ),
				dk_w( 'testimonial', array_merge( array( 'testimonial_content' => $t[0], 'testimonial_name' => $t[1], 'testimonial_job' => $t[2], 'testimonial_alignment' => 'left', 'content_content_color' => DK_FOREST, 'name_text_color' => DK_FOREST, 'job_text_color' => DK_MOSS ), dk_type( 'content_typography', 'Fraunces', 18, '400', array( 'lh' => 1.55 ) ) ) ),
			),
			DK_CREAM,
			32,
			100
		);
	}
	$d[] = dk_box(
		array_merge( dk_head( 'Kind words', 'Trusted by our clients' ), array( dk_row( $q, array( 'flex_gap' => dk_gap( 0, 24 ), 'margin' => dk_dim( 20, 0, 0, 0 ) ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, '_element_id' => 'testimonials' )
	);

	// FAQ.
	$d[] = dk_faq_box(
		array(
			array( 'Do you handle both construction and landscaping?', 'Yes. Civil works, hardscape, softscape and irrigation are all delivered by our own teams under one contract.' ),
			array( 'How do you price a project?', 'After a free site visit we send an itemised quotation listing materials, quantities and the schedule, so you know exactly what is included.' ),
			array( 'How long does a typical project take?', 'A villa landscape usually takes three to eight weeks depending on size and civil works. We confirm the programme before work starts.' ),
			array( 'Do you offer maintenance after handover?', 'Yes. We offer weekly, monthly and annual maintenance contracts covering plants, lawns, irrigation and hardscape.' ),
			array( 'Do you work on commercial projects?', 'We work on villas, residential communities, offices, hotels and public spaces. Contact us with your drawings or requirements.' ),
		)
	);

	$d[] = dk_cta_box();
	$d[] = dk_contact_box();
	return $d;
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
					dk_col(
						38,
						array_merge(
							dk_head( 'Good to know', $title, 'Still have a question? Call us or send a message and our team will get back to you.', 'left' ),
							array( dk_btns( array( dk_btn( 'Call +000 00 000 0000', 'tel:+000000000000', 'ghost' ) ) ) )
						)
					),
					dk_col(
						57,
						array(
							dk_w(
								'accordion',
								array_merge(
									array(
										'tabs'             => $tabs,
										'selected_icon'    => dk_icon( 'fas fa-plus' ),
										'selected_active_icon' => dk_icon( 'fas fa-minus' ),
										'icon_align'       => 'right',
										'border_color'     => 'rgba(81,72,59,0.14)',
										'title_color'      => DK_FOREST,
										'tab_active_color' => DK_OLIVE,
										'icon_color'       => DK_FOREST,
										'icon_active_color' => DK_OLIVE,
										'content_color'    => DK_MOSS,
										'title_padding'    => dk_dim( 22, 0 ),
										'content_padding'  => dk_dim( 0, 0, 22, 0 ),
										'_css_classes'     => 'dk-faq',
									),
									dk_type( 'title_typography', 'Fraunces', 20, '500' ),
									dk_type( 'content_typography', 'Manrope', 16, '400', array( 'lh' => 1.7 ) )
								)
							),
						)
					),
				),
				array( 'flex_gap' => dk_gap( 0, 28 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, '_element_id' => 'faq' )
	);
}

/**
 * Inner page hero (H1 + intro on sand background).
 */
function dk_page_hero( $title, $intro ) {
	return dk_box(
		array(
			dk_eyebrow( 'Danat Al Sharq' ),
			dk_h( $title, 'h1', 'left', DK_FOREST, 56, 46, 36 ),
			dk_text( '<p>' . $intro . '</p>', 'left', DK_MOSS, 18 ),
			dk_btns( array( dk_btn( 'Request a Quotation', home_url( '/contact-us/' ) ), dk_btn( 'Call +000 00 000 0000', 'tel:+000000000000', 'ghost' ) ) ),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND, 'padding' => dk_dim( 80, 20, 64, 20 ), 'padding_mobile' => dk_dim( 48, 16, 40, 16 ) )
	);
}

/**
 * Service page (landscaping / contracting).
 *
 * @param array $c Content.
 */
function dk_service_page( $c ) {
	$d   = array();
	$d[] = dk_page_hero( $c['title'], $c['intro'] );

	$d[] = dk_box(
		array( dk_row( array( dk_col( 50, array( dk_text( $c['lead'], 'left', DK_FOREST, 19 ) ) ), dk_col( 44, array( dk_text( $c['lead2'] ) ) ) ), array( 'flex_gap' => dk_gap( 0, 16 ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, 'padding' => dk_dim( 72, 20, 24, 20 ) )
	);

	$cards = array();
	foreach ( $c['services'] as $s ) {
		$cards[] = dk_card(
			23.5,
			array(
				dk_w(
					'icon-box',
					array_merge(
						array(
							'selected_icon' => dk_icon( $s[0] ), 'view' => 'stacked', 'shape' => 'square', 'title_text' => $s[1], 'description_text' => $s[2],
							'position' => 'top', 'title_size' => 'h3', 'text_align' => 'left', 'primary_color' => DK_SAND, 'secondary_color' => DK_FOREST,
							'icon_size' => dk_px( 22 ), 'icon_padding' => dk_px( 16 ), 'border_radius' => dk_dim( 12 ), 'icon_space' => dk_px( 18 ),
							'title_color' => DK_FOREST, 'description_color' => DK_MOSS,
						),
						dk_type( 'title_typography', 'Fraunces', 20, '500', array( 'lh' => 1.25 ) ),
						dk_type( 'description_typography', 'Manrope', 15, '400', array( 'lh' => 1.6 ) )
					)
				),
			),
			'#FFFFFF',
			26
		);
	}
	$d[] = dk_box(
		array_merge( dk_head( 'Our services', $c['services_title'], '', 'left' ), array( dk_row( $cards, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 22 ), 'margin' => dk_dim( 16, 0, 0, 0 ) ) ) ) ),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM, 'padding' => dk_dim( 56, 20, 88, 20 ) )
	);

	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 47, array( dk_img( dk_media( $c['image'] ), 'dk-tall' ) ), dk_media_first() ),
					dk_col( 47, array( dk_eyebrow( 'Why choose us' ), dk_h( $c['why_title'] ), dk_list( $c['why'], DK_FOREST, DK_OLIVE, 14, 'traditional', 16, '500' ) ), array( 'flex_justify_content' => 'center' ) ),
				),
				array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 32 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_SAND )
	);

	$d[] = dk_box(
		array(
			dk_row(
				array(
					dk_col( 47, array( dk_eyebrow( 'Who we work with' ), dk_h( $c['clients_title'] ), dk_text( $c['clients'] ) ) ),
					dk_col( 47, array( dk_eyebrow( 'How it works' ), dk_h( $c['process_title'] ), dk_list( $c['process'], DK_FOREST, DK_OLIVE, 14, 'traditional', 16, '500' ) ) ),
				),
				array( 'flex_gap' => dk_gap( 0, 32 ) )
			),
		),
		array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
	);

	$d[] = dk_faq_box( $c['faqs'], $c['faq_title'] );
	$d[] = dk_cta_box( $c['cta_title'], $c['cta_text'] );
	$d[] = dk_box( array(), array( 'padding' => dk_dim( 40, 0, 0, 0 ), 'background_background' => 'classic', 'background_color' => DK_CREAM ) );
	return $d;
}

function dk_landscaping_data() {
	return dk_service_page(
		array(
			'title'          => 'Landscaping Services in the UAE',
			'intro'          => 'Landscape design, planting, paving, irrigation, lighting and maintenance for villas, communities and commercial sites. Free site visit and itemised quotation.',
			'lead'           => '<p>Danat Al Sharq is a landscaping company serving the UAE. We design, build and maintain gardens and outdoor spaces for private villas, residential communities, offices, hotels and public areas, with one team responsible from the first drawing to long-term care.</p>',
			'lead2'          => '<p>Good landscaping adds value to a property, makes outdoor areas usable in every season and reduces water and maintenance costs when it is planned properly. Our landscape designers, irrigation technicians and gardeners work together on every project, so the plants, paving, lighting and irrigation are designed as one system.</p>',
			'services_title' => 'Our landscaping services in the UAE',
			'services'       => array(
				array( 'fas fa-drafting-compass', 'Landscape design & 3D concepts', 'Site surveys, concept plans, planting plans and 3D visuals before work starts.' ),
				array( 'fas fa-seedling', 'Softscape & planting', 'Trees, palms, shrubs, hedges and ground cover chosen for heat tolerance and low water use.' ),
				array( 'fas fa-leaf', 'Natural & artificial grass', 'Seeded and turf lawns with proper soil preparation, or quality artificial grass.' ),
				array( 'fas fa-th-large', 'Hardscape & paving', 'Interlock, natural stone and porcelain paving, kerbs, steps and retaining walls.' ),
				array( 'fas fa-tint', 'Irrigation systems', 'Drip and sprinkler irrigation with automatic controllers, zoning and filtration.' ),
				array( 'fas fa-lightbulb', 'Lighting & water features', 'Low-voltage garden lighting, fountains and water features.' ),
				array( 'fas fa-umbrella-beach', 'Pergolas & outdoor seating', 'Timber and steel pergolas, shade sails, outdoor majlis areas and built-in seating.' ),
				array( 'fas fa-cut', 'Landscape maintenance', 'Weekly, monthly or annual contracts: mowing, pruning, fertilising and irrigation checks.' ),
			),
			'image'          => 'garden.jpg',
			'why_title'      => 'Why choose Danat Al Sharq for landscaping',
			'why'            => array(
				array( 'Design and build under one contract, with no gaps between contractors' ),
				array( 'Plants that suit local heat, sun and soil, keeping replacement costs low' ),
				array( 'Water-efficient drip lines, smart controllers and correct zoning' ),
				array( 'Clear, itemised quotations listing materials, quantities and the programme' ),
				array( 'Maintenance teams that keep your garden as it was handed over' ),
			),
			'clients_title'  => 'Villas, communities and commercial properties',
			'clients'        => '<p>For <strong>private villas</strong> we create gardens built around how your family uses the space: shaded seating, play areas, lawns, planters and pool surroundings. For <strong>residential communities and compounds</strong> we deliver streetscapes, parks and common gardens with planned maintenance. For <strong>commercial and hospitality projects</strong> we work from consultant drawings, coordinate with the main contractor and hand over with as-built drawings and maintenance schedules.</p>',
			'process_title'  => 'Our landscaping process',
			'process'        => array(
				array( 'Site visit: we check levels, soil, drainage and your requirements', 'fas fa-dot-circle' ),
				array( 'Design & quotation: layout plan, planting palette and itemised price', 'fas fa-dot-circle' ),
				array( 'Construction: earthworks, hardscape, irrigation, planting and lighting', 'fas fa-dot-circle' ),
				array( 'Handover: irrigation tested and a site walk-through with you', 'fas fa-dot-circle' ),
				array( 'Maintenance: optional contracts keep the landscape healthy all year', 'fas fa-dot-circle' ),
			),
			'faq_title'      => 'Landscaping FAQs',
			'faqs'           => array(
				array( 'How much does landscaping cost?', 'It depends on the area, the amount of hardscape and the type of plants and irrigation. After a free site visit we provide an itemised quotation so you can adjust the scope to your budget.' ),
				array( 'How long does a villa landscaping project take?', 'Most villa gardens take three to eight weeks on site. Larger projects with significant civil works take longer. We confirm the programme before work starts.' ),
				array( 'Which plants grow best in the UAE?', 'We recommend heat- and drought-tolerant species suited to local conditions. Your planting plan lists each plant, its size and its water needs.' ),
				array( 'Do you offer landscape maintenance after handover?', 'Yes. We offer weekly, monthly and annual maintenance contracts for gardens, lawns, irrigation systems and hardscape.' ),
			),
			'cta_title'      => 'Plan your landscaping project',
			'cta_text'       => 'Tell us about your site and we will arrange a free visit and a detailed quotation.',
		)
	);
}

function dk_contracting_data() {
	return dk_service_page(
		array(
			'title'          => 'Contracting Services in the UAE',
			'intro'          => 'Civil works, boundary walls, villa renovation, pergolas, external works and paving. Building and landscaping under one contract.',
			'lead'           => '<p>Danat Al Sharq is a contracting company serving the UAE. We carry out civil, building and external works for villas, residential compounds and commercial sites, and because we are also landscaping specialists, your building works and outdoor spaces are delivered by one coordinated team.</p>',
			'lead2'          => '<p>Whether you are building a new villa, renovating an existing property or developing a commercial site, the quality of the groundwork, structures and finishes decides how well the project performs for years to come. We plan every job carefully, use approved materials and follow safe working practices on site.</p>',
			'services_title' => 'Our contracting services in the UAE',
			'services'       => array(
				array( 'fas fa-hard-hat', 'Civil works & foundations', 'Excavation, levelling, backfilling, foundations, slabs and drainage.' ),
				array( 'fas fa-border-all', 'Boundary walls & gates', 'Block and concrete walls, cladding, fencing and gate installation.' ),
				array( 'fas fa-home', 'Villa renovation & extensions', 'Extensions, annexes, plastering, painting, tiling and finishing works.' ),
				array( 'fas fa-campground', 'Pergolas, shades & majlis', 'Steel and timber pergolas, car park shades and outdoor majlis buildings.' ),
				array( 'fas fa-road', 'External works & paving', 'Interlock and asphalt paving, kerbs, parking areas, access roads and ramps.' ),
				array( 'fas fa-swimming-pool', 'Pools & water features', 'Structural works, waterproofing and finishing, coordinated with landscaping.' ),
				array( 'fas fa-plug', 'MEP coordination', 'Drainage, electrical, lighting and water supply ready before finishing and planting.' ),
				array( 'fas fa-tools', 'Building maintenance', 'Planned and reactive maintenance for villas, compounds and commercial buildings.' ),
			),
			'image'          => 'patio.jpg',
			'why_title'      => 'Why choose Danat Al Sharq as your contractor',
			'why'            => array(
				array( 'Licensed and insured, working to approved drawings and permits' ),
				array( 'Building and landscaping planned as one programme, saving time and cost' ),
				array( 'In-house engineers, supervisors and crews, so quality stays under our control' ),
				array( 'Bills of quantities and clear payment stages, with no hidden extras' ),
				array( 'Site safety plans, protective equipment and toolbox talks on every site' ),
			),
			'clients_title'  => 'Projects we deliver',
			'clients'        => '<p>We work on <strong>private villas</strong>, from boundary walls and majlis buildings to complete external works; <strong>residential compounds and communities</strong>, including roads, parking, shade structures and common areas; and <strong>commercial, retail and hospitality sites</strong>, where we work as a main contractor or as a specialist subcontractor for external works and landscaping.</p>',
			'process_title'  => 'Our contracting process',
			'process'        => array(
				array( 'Enquiry & site survey: we review your drawings and inspect the site', 'fas fa-dot-circle' ),
				array( 'Quotation & programme: detailed quotation, bill of quantities and schedule', 'fas fa-dot-circle' ),
				array( 'Approvals & mobilisation: permits coordinated, team and equipment on site', 'fas fa-dot-circle' ),
				array( 'Execution & supervision: daily supervision and regular progress updates', 'fas fa-dot-circle' ),
				array( 'Testing & handover: snagging, handover, warranty and maintenance options', 'fas fa-dot-circle' ),
			),
			'faq_title'      => 'Contracting FAQs',
			'faqs'           => array(
				array( 'Do you work from our own drawings?', 'Yes. We build from your consultant’s approved drawings, or prepare drawings for smaller works such as boundary walls, pergolas and external areas.' ),
				array( 'Can you handle both construction and landscaping?', 'Yes. Civil works, external works and landscaping are all delivered by our teams, which avoids delays between contractors.' ),
				array( 'How do you price contracting works?', 'We price from drawings or a site survey and provide a bill of quantities, so each item and its cost is clear.' ),
				array( 'Which areas do you cover?', 'We work across the UAE. Contact us with your project location to confirm.' ),
			),
			'cta_title'      => 'Discuss your contracting project',
			'cta_text'       => 'Send us your drawings or requirements and we will prepare a detailed quotation.',
		)
	);
}

function dk_contact_data() {
	return array(
		dk_page_hero( 'Contact Danat Al Sharq', 'Landscaping and contracting quotations across the UAE. Call, email or send the form and we will arrange a free site visit.' ),
		dk_contact_box(),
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
function dk_template( $title, $data ) {
	if ( danat_kit_template_id( $title ) ) {
		return; // Never overwrite the owner's edits.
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
	$s['system_typography']          = array( $font( 'primary', 'Primary', 'Fraunces', '500' ), $font( 'secondary', 'Secondary', 'Fraunces', '400' ), $font( 'text', 'Text', 'Manrope', '400' ), $font( 'accent', 'Accent', 'Manrope', '700' ) );
	$s['body_background_background'] = 'classic';
	$s['body_background_color']      = DK_CREAM;
	$s['container_width']            = dk_px( 1240 );
	$s['body_color']                 = DK_EARTH;
	$s['body_typography_typography'] = 'custom';
	$s['body_typography_font_family'] = 'Manrope';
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
