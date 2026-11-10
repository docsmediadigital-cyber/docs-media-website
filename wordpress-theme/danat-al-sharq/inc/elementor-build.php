<?php
/**
 * Native Elementor site builder.
 *
 * Builds the header, footer, homepage and contact page from Elementor's own
 * widgets (Heading, Text Editor, Image, Button, Icon Box, Icon List, Testimonial,
 * Star Rating, Accordion, Google Maps, Social Icons) so every element can be
 * dragged, edited, duplicated or deleted in the Elementor editor.
 *
 * Runs once when Elementor is active (fresh installs and upgrades). Existing
 * Elementor layouts of Home and Contact are backed up in post meta
 * "_sf_backup_elementor_data" before being replaced.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGEFIELD_NATIVE_VERSION', 2 );

/* -------------------------------------------------------------------------
 * Element helpers
 * ---------------------------------------------------------------------- */

/**
 * Random element ID.
 */
function sfb_id() {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

/**
 * Widget.
 *
 * @param string $type Widget type.
 * @param array  $s    Settings.
 */
function sfb_w( $type, $s = array() ) {
	return array( 'id' => sfb_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $s, 'elements' => array() );
}

/**
 * Column.
 *
 * @param int   $size    Width in %.
 * @param array $widgets Widgets / inner sections.
 * @param array $s       Settings.
 */
function sfb_col( $size, $widgets, $s = array() ) {
	return array(
		'id'       => sfb_id(),
		'elType'   => 'column',
		'settings' => array_merge( array( '_column_size' => (int) round( $size ), '_inline_size' => $size ), $s ),
		'elements' => $widgets,
		'isInner'  => false,
	);
}

/**
 * Section.
 *
 * @param array $cols  Columns.
 * @param array $s     Settings.
 * @param bool  $inner Inner section.
 */
function sfb_sec( $cols, $s = array(), $inner = false ) {
	$sec = array(
		'id'       => sfb_id(),
		'elType'   => 'section',
		'settings' => array_merge(
			array(
				'layout'        => 'boxed',
				'content_width' => sfb_px( 1240 ),
				'gap'           => 'no',
			),
			$s
		),
		'elements' => $cols,
		'isInner'  => $inner,
	);
	if ( $inner ) {
		foreach ( $sec['elements'] as &$c ) {
			$c['isInner'] = true;
		}
	}
	return $sec;
}

/**
 * Pixel size value.
 *
 * @param int|float $n    Size.
 * @param string    $unit Unit.
 */
function sfb_px( $n, $unit = 'px' ) {
	return array( 'unit' => $unit, 'size' => $n, 'sizes' => array() );
}

/**
 * Dimensions value.
 */
function sfb_dim( $t, $r = null, $b = null, $l = null, $unit = 'px' ) {
	$r = null === $r ? $t : $r;
	$b = null === $b ? $t : $b;
	$l = null === $l ? $r : $l;
	return array( 'unit' => $unit, 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => ( $t === $r && $r === $b && $b === $l ) );
}

/**
 * Typography settings for a group control prefix.
 *
 * @param string $prefix  Control prefix ("typography", "title_typography", ...).
 * @param string $family  Font family.
 * @param int    $size    Desktop size (px).
 * @param string $weight  Weight.
 * @param array  $extra   tablet/mobile sizes, line height, letter spacing, transform.
 */
function sfb_type( $prefix, $family, $size, $weight = '400', $extra = array() ) {
	$t = array(
		$prefix . '_typography'  => 'custom',
		$prefix . '_font_family' => $family,
		$prefix . '_font_size'   => sfb_px( $size ),
		$prefix . '_font_weight' => $weight,
	);
	if ( isset( $extra['tablet'] ) ) {
		$t[ $prefix . '_font_size_tablet' ] = sfb_px( $extra['tablet'] );
	}
	if ( isset( $extra['mobile'] ) ) {
		$t[ $prefix . '_font_size_mobile' ] = sfb_px( $extra['mobile'] );
	}
	if ( isset( $extra['lh'] ) ) {
		$t[ $prefix . '_line_height' ] = sfb_px( $extra['lh'], 'em' );
	}
	if ( isset( $extra['ls'] ) ) {
		$t[ $prefix . '_letter_spacing' ] = sfb_px( $extra['ls'] );
	}
	if ( isset( $extra['transform'] ) ) {
		$t[ $prefix . '_text_transform' ] = $extra['transform'];
	}
	if ( isset( $extra['style'] ) ) {
		$t[ $prefix . '_font_style' ] = $extra['style'];
	}
	return $t;
}

/**
 * Brand colors.
 *
 * @param string $slug Color slug.
 */
function sfb_c( $slug ) {
	return sagefield_mod( 'sagefield_color_' . $slug );
}

/**
 * Font Awesome icon value.
 *
 * @param string $class Icon classes.
 */
function sfb_icon( $class ) {
	return array( 'value' => $class, 'library' => 0 === strpos( $class, 'fab' ) ? 'fa-brands' : 'fa-solid' );
}

/* -------------------------------------------------------------------------
 * Reusable blocks
 * ---------------------------------------------------------------------- */

/**
 * Small uppercase label above headings.
 */
function sfb_eyebrow( $text, $align = 'left', $color = null ) {
	return sfb_w(
		'heading',
		array_merge(
			array(
				'title'        => $text,
				'header_size'  => 'div',
				'align'        => $align,
				'title_color'  => $color ? $color : sfb_c( 'olive' ),
				'_css_classes' => 'sf-el-eyebrow',
				'_margin'      => sfb_dim( 0, 0, 14, 0 ),
			),
			sfb_type( 'typography', 'Manrope', 13, '700', array( 'ls' => 2.4, 'transform' => 'uppercase' ) )
		)
	);
}

/**
 * Heading.
 */
function sfb_h( $text, $tag = 'h2', $align = 'left', $color = null, $size = 48, $tablet = 40, $mobile = 32 ) {
	return sfb_w(
		'heading',
		array_merge(
			array(
				'title'        => $text,
				'header_size'  => $tag,
				'align'        => $align,
				'title_color'  => $color ? $color : sfb_c( 'forest' ),
				'_css_classes' => 'sf-el-title',
				'_margin'      => sfb_dim( 0, 0, 18, 0 ),
			),
			sfb_type( 'typography', 'Fraunces', $size, '500', array( 'tablet' => $tablet, 'mobile' => $mobile, 'lh' => 1.12, 'ls' => -0.5 ) )
		)
	);
}

/**
 * Paragraph text.
 */
function sfb_text( $html, $align = 'left', $color = null, $size = 17 ) {
	return sfb_w(
		'text-editor',
		array_merge(
			array(
				'editor'     => $html,
				'align'      => $align,
				'text_color' => $color ? $color : sfb_c( 'moss' ),
			),
			sfb_type( 'typography', 'Manrope', $size, '400', array( 'mobile' => min( $size, 16 ), 'lh' => 1.7 ) )
		)
	);
}

/**
 * Button.
 *
 * @param string $text  Text.
 * @param string $url   URL.
 * @param string $style solid|ghost|light|ghost-light.
 * @param bool   $inline Inline (auto width).
 */
function sfb_btn( $text, $url, $style = 'solid', $inline = true ) {
	$styles = array(
		'solid'       => array( sfb_c( 'forest' ), sfb_c( 'cream' ), sfb_c( 'forest' ), sfb_c( 'olive' ) ),
		'ghost'       => array( 'transparent', sfb_c( 'forest' ), 'rgba(52,68,54,0.35)', sfb_c( 'forest' ) ),
		'light'       => array( sfb_c( 'cream' ), sfb_c( 'forest' ), sfb_c( 'cream' ), '#FFFFFF' ),
		'ghost-light' => array( 'transparent', sfb_c( 'cream' ), 'rgba(245,241,232,0.45)', sfb_c( 'cream' ) ),
	);
	$c = $styles[ $style ];
	$s = array_merge(
		array(
			'text'                          => $text,
			'link'                          => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'size'                          => 'md',
			'background_color'              => $c[0],
			'button_text_color'             => $c[1],
			'border_border'                 => 'solid',
			'border_width'                  => sfb_dim( 1 ),
			'border_color'                  => $c[2],
			'border_radius'                 => sfb_dim( 999 ),
			'text_padding'                  => sfb_dim( 16, 30 ),
			'button_background_hover_color' => $c[3],
			'hover_color'                   => in_array( $style, array( 'ghost' ), true ) ? sfb_c( 'cream' ) : ( 'light' === $style ? sfb_c( 'forest' ) : ( 'ghost-light' === $style ? sfb_c( 'forest' ) : '#FFFFFF' ) ),
			'button_hover_border_color'     => $c[3],
		),
		sfb_type( 'typography', 'Manrope', 15, '700' )
	);
	if ( $inline ) {
		$s['_element_width'] = 'auto';
		$s['_margin']        = sfb_dim( 6, 12, 6, 0 );
	}
	return sfb_w( 'button', $s );
}

/**
 * Image.
 *
 * @param array  $img   Media value (id/url).
 * @param string $class Extra CSS class.
 * @param int    $radius Border radius.
 */
function sfb_img( $img, $class = '', $radius = 18 ) {
	return sfb_w(
		'image',
		array(
			'image'               => $img,
			'image_size'          => 'large',
			'width'               => sfb_px( 100, '%' ),
			'image_border_radius' => sfb_dim( $radius ),
			'_css_classes'        => trim( 'sf-el-img ' . $class ),
		)
	);
}

/**
 * Icon list.
 *
 * @param array  $items  Array of array( text, icon, url ).
 * @param string $text   Text color.
 * @param string $icon   Icon color.
 * @param int    $gap    Space between.
 */
function sfb_list( $items, $text = null, $icon = null, $gap = 12 ) {
	$list = array();
	foreach ( $items as $it ) {
		$list[] = array(
			'_id'           => sfb_id(),
			'text'          => $it[0],
			'selected_icon' => sfb_icon( isset( $it[1] ) ? $it[1] : 'fas fa-check-circle' ),
			'link'          => array( 'url' => isset( $it[2] ) ? $it[2] : '', 'is_external' => '', 'nofollow' => '' ),
		);
	}
	return sfb_w(
		'icon-list',
		array_merge(
			array(
				'icon_list'     => $list,
				'space_between' => sfb_px( $gap ),
				'icon_color'    => $icon ? $icon : sfb_c( 'olive' ),
				'text_color'    => $text ? $text : sfb_c( 'forest' ),
				'icon_size'     => sfb_px( 16 ),
				'text_indent'   => sfb_px( 10 ),
				'_margin'       => sfb_dim( 6, 0, 24, 0 ),
			),
			sfb_type( 'icon_typography', 'Manrope', 16, '600' )
		)
	);
}

/**
 * White card column (with hover lift from theme CSS).
 */
function sfb_card_col( $size, $widgets, $bg = '#FFFFFF', $pad = 36 ) {
	return sfb_col(
		$size,
		$widgets,
		array(
			'background_background' => 'classic',
			'background_color'      => $bg,
			'border_border'         => 'solid',
			'border_width'          => sfb_dim( 1 ),
			'border_color'          => 'rgba(81,72,59,0.12)',
			'border_radius'         => sfb_dim( 18 ),
			'padding'               => sfb_dim( $pad ),
			'margin'                => sfb_dim( 12 ),
			'_inline_size_tablet'   => 50,
			'_inline_size_mobile'   => 100,
			'css_classes'           => 'sf-el-card',
		)
	);
}

/**
 * Section heading block (eyebrow + title + intro).
 */
function sfb_head( $eyebrow, $title, $intro = '', $align = 'center', $dark = false ) {
	$w = array(
		sfb_eyebrow( $eyebrow, $align ),
		sfb_h( $title, 'h2', $align, $dark ? sfb_c( 'cream' ) : null ),
	);
	if ( $intro ) {
		$w[] = sfb_text( '<p>' . $intro . '</p>', $align, $dark ? sfb_c( 'sand' ) : null );
	}
	return $w;
}

/* -------------------------------------------------------------------------
 * Media
 * ---------------------------------------------------------------------- */

/**
 * Import a bundled image into the Media Library once and return an
 * Elementor media value.
 *
 * @param string $rel Path relative to assets/images.
 * @return array
 */
function sfb_media( $rel ) {
	$map = get_option( 'sagefield_media', array() );
	if ( ! empty( $map[ $rel ] ) && get_post( $map[ $rel ] ) ) {
		$id = (int) $map[ $rel ];
		return array( 'id' => $id, 'url' => wp_get_attachment_url( $id ), 'source' => 'library' );
	}
	$src = SAGEFIELD_DIR . '/assets/images/' . $rel;
	$url = SAGEFIELD_URI . '/assets/images/' . $rel;
	if ( ! file_exists( $src ) ) {
		return array( 'id' => '', 'url' => $url );
	}
	$name   = 'danat-' . str_replace( '/', '-', $rel );
	$upload = wp_upload_bits( $name, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return array( 'id' => '', 'url' => $url );
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => ucwords( str_replace( array( '-', '.jpg', '.png' ), array( ' ', '', '' ), basename( $rel ) ) ),
			'post_status'    => 'inherit',
			'guid'           => $upload['url'],
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return array( 'id' => '', 'url' => $url );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', __( 'Danat Al Sharq landscaping and contracting', 'sagefield' ) );
	$map[ $rel ] = $id;
	update_option( 'sagefield_media', $map, false );
	return array( 'id' => $id, 'url' => wp_get_attachment_url( $id ), 'source' => 'library' );
}

/* -------------------------------------------------------------------------
 * Layouts
 * ---------------------------------------------------------------------- */

/**
 * Site header.
 */
function sfb_header_data() {
	return array(
		sfb_sec(
			array(
				sfb_col(
					30,
					array(
						sfb_w(
							'image',
							array(
								'image'              => sfb_media( 'logo-horizontal.png' ),
								'image_size'         => 'full',
								'align'              => 'left',
								'width'              => sfb_px( 230 ),
								'width_mobile'       => sfb_px( 180 ),
								'link_to'            => 'custom',
								'link'               => array( 'url' => home_url( '/' ), 'is_external' => '', 'nofollow' => '' ),
								'_css_classes'       => 'sf-el-logo',
							)
						),
					),
					array( '_inline_size_tablet' => 60, '_inline_size_mobile' => 70, 'content_position' => 'center' )
				),
				sfb_col(
					70,
					array(
						sfb_w(
							'sagefield-nav-menu',
							array(
								'layout'      => 'horizontal',
								'align'       => 'flex-end',
								'show_button' => 'yes',
								'button_text' => __( 'Request a Quote', 'sagefield' ),
								'button_link' => array( 'url' => home_url( '/#contact' ), 'is_external' => '', 'nofollow' => '' ),
							)
						),
					),
					array( '_inline_size_tablet' => 40, '_inline_size_mobile' => 30, 'content_position' => 'center' )
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => sfb_c( 'cream' ),
				'padding'               => sfb_dim( 14, 16 ),
				'content_position'      => 'middle',
				'css_classes'           => 'sf-el-header',
			)
		),
	);
}

/**
 * Site footer.
 */
function sfb_footer_data() {
	$sand  = 'rgba(232,225,210,0.82)';
	$cream = sfb_c( 'cream' );
	$head  = function ( $t ) use ( $cream ) {
		return sfb_w(
			'heading',
			array_merge(
				array( 'title' => $t, 'header_size' => 'h3', 'title_color' => $cream, '_margin' => sfb_dim( 0, 0, 18, 0 ) ),
				sfb_type( 'typography', 'Fraunces', 20, '500' )
			)
		);
	};
	$col_s = array( '_inline_size_tablet' => 50, '_inline_size_mobile' => 100, 'padding' => sfb_dim( 0, 20, 32, 0 ) );

	$services = array();
	foreach ( array( 'Landscape Design', 'General Contracting', 'Hardscape & Paving', 'Softscape & Planting', 'Irrigation Systems', 'Maintenance Contracts' ) as $i => $t ) {
		$services[] = array( $t, 'fas fa-angle-right', home_url( $i % 2 ? '/contracting-services/' : '/landscaping-services/' ) );
	}

	return array(
		sfb_sec(
			array(
				sfb_col(
					34,
					array(
						sfb_w(
							'image',
							array(
								'image'      => sfb_media( 'logo-light.png' ),
								'image_size' => 'full',
								'align'      => 'left',
								'width'      => sfb_px( 140 ),
								'link_to'    => 'custom',
								'link'       => array( 'url' => home_url( '/' ), 'is_external' => '', 'nofollow' => '' ),
							)
						),
						sfb_text( '<p>' . __( 'Contracting and landscaping for villas, residential communities and commercial properties across the UAE.', 'sagefield' ) . '</p>', 'left', $sand, 15 ),
						sfb_w(
							'social-icons',
							array(
								'social_icon_list'     => array(
									array( '_id' => sfb_id(), 'social_icon' => sfb_icon( 'fab fa-facebook-f' ), 'link' => array( 'url' => '#', 'is_external' => 'true', 'nofollow' => '' ) ),
									array( '_id' => sfb_id(), 'social_icon' => sfb_icon( 'fab fa-instagram' ), 'link' => array( 'url' => '#', 'is_external' => 'true', 'nofollow' => '' ) ),
									array( '_id' => sfb_id(), 'social_icon' => sfb_icon( 'fab fa-linkedin-in' ), 'link' => array( 'url' => '#', 'is_external' => 'true', 'nofollow' => '' ) ),
									array( '_id' => sfb_id(), 'social_icon' => sfb_icon( 'fab fa-whatsapp' ), 'link' => array( 'url' => '#', 'is_external' => 'true', 'nofollow' => '' ) ),
								),
								'align'                => 'left',
								'shape'                => 'circle',
								'icon_color'           => 'custom',
								'icon_primary_color'   => 'rgba(232,225,210,0.12)',
								'icon_secondary_color' => $cream,
								'icon_size'            => sfb_px( 15 ),
								'icon_padding'         => sfb_px( 0.8, 'em' ),
								'icon_spacing'         => sfb_px( 10 ),
							)
						),
					),
					$col_s
				),
				sfb_col(
					20,
					array(
						$head( __( 'Quick Links', 'sagefield' ) ),
						sfb_w( 'sagefield-nav-menu', array( 'layout' => 'vertical', 'link_color' => $sand, 'link_hover' => '#FFFFFF' ) ),
					),
					$col_s
				),
				sfb_col( 22, array( $head( __( 'Services', 'sagefield' ) ), sfb_list( $services, $sand, sfb_c( 'olive' ), 8 ) ), $col_s ),
				sfb_col(
					24,
					array(
						$head( __( 'Get in Touch', 'sagefield' ) ),
						sfb_list(
							array(
								array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
								array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
								array( __( 'Office address, City, UAE', 'sagefield' ), 'fas fa-map-marker-alt' ),
								array( __( 'Sat – Thu: 8:00 am – 6:00 pm', 'sagefield' ), 'fas fa-clock' ),
							),
							$sand,
							sfb_c( 'olive' ),
							10
						),
					),
					$col_s
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => sfb_c( 'forest' ),
				'padding'               => sfb_dim( 80, 16, 24, 16 ),
				'css_classes'           => 'sf-el-footer',
			)
		),
		sfb_sec(
			array(
				sfb_col(
					100,
					array(
						sfb_w(
							'heading',
							array(
								'title'        => __( 'Danat Al Sharq', 'sagefield' ),
								'header_size'  => 'div',
								'align'        => 'center',
								'_css_classes' => 'sf-el-wordmark',
							)
						),
					)
				),
			),
			array( 'background_background' => 'classic', 'background_color' => sfb_c( 'forest' ), 'padding' => sfb_dim( 0, 16 ), 'layout' => 'full_width' )
		),
		sfb_sec(
			array(
				sfb_col(
					100,
					array( sfb_text( '<p>© [sagefield_year] ' . __( 'Danat Al Sharq. All rights reserved.', 'sagefield' ) . '</p>', 'center', 'rgba(232,225,210,0.7)', 14 ) )
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => sfb_c( 'forest' ),
				'padding'               => sfb_dim( 18, 16, 6, 16 ),
				'border_border'         => 'solid',
				'border_width'          => sfb_dim( 1, 0, 0, 0 ),
				'border_color'          => 'rgba(232,225,210,0.14)',
			)
		),
	);
}

/**
 * Homepage.
 */
function sfb_home_data() {
	$cream = sfb_c( 'cream' );
	$sand  = sfb_c( 'sand' );
	$sec   = function ( $cols, $extra = array() ) {
		return sfb_sec( $cols, array_merge( array( 'padding' => sfb_dim( 104, 16 ), 'padding_mobile' => sfb_dim( 64, 16 ) ), $extra ) );
	};
	$half  = array( '_inline_size_tablet' => 100, '_inline_size_mobile' => 100, 'padding' => sfb_dim( 0, 24 ), 'padding_mobile' => sfb_dim( 0, 0, 24, 0 ), 'content_position' => 'center' );
	$stat  = function ( $num, $label ) {
		return sfb_col(
			33.333,
			array(
				sfb_w( 'heading', array_merge( array( 'title' => $num, 'header_size' => 'div', 'title_color' => sfb_c( 'forest' ) ), sfb_type( 'typography', 'Fraunces', 40, '500', array( 'mobile' => 28, 'lh' => 1 ) ) ) ),
				sfb_text( '<p>' . $label . '</p>', 'left', sfb_c( 'moss' ), 14 ),
			),
			array( '_inline_size_mobile' => 33.333, 'padding' => sfb_dim( 0, 12, 0, 0 ) )
		);
	};

	$data = array();

	// Hero.
	$data[] = $sec(
		array(
			sfb_col(
				55,
				array(
					sfb_eyebrow( __( 'Contracting & Landscaping', 'sagefield' ) ),
					sfb_w(
						'heading',
						array_merge(
							array(
								'title'        => __( 'Contracting &amp; landscaping, <em>built to last</em>.', 'sagefield' ),
								'header_size'  => 'h1',
								'title_color'  => sfb_c( 'forest' ),
								'_css_classes' => 'sf-el-title sf-el-hero-title',
								'_margin'      => sfb_dim( 0, 0, 22, 0 ),
							),
							sfb_type( 'typography', 'Fraunces', 70, '500', array( 'tablet' => 54, 'mobile' => 40, 'lh' => 1.06, 'ls' => -1 ) )
						)
					),
					sfb_text( '<p>' . __( 'From construction and hardscape to planting, irrigation and maintenance, one experienced team delivers your project from first drawing to final handover.', 'sagefield' ) . '</p>', 'left', sfb_c( 'moss' ), 19 ),
					sfb_btn( __( 'Request a Site Visit', 'sagefield' ), '#contact' ),
					sfb_btn( __( 'Our Services', 'sagefield' ), '#services', 'ghost' ),
					sfb_sec(
						array( $stat( '250+', __( 'Projects completed', 'sagefield' ) ), $stat( '100%', __( 'In-house teams', 'sagefield' ) ), $stat( '10+', __( 'Years of experience', 'sagefield' ) ) ),
						array(
							'margin'        => sfb_dim( 40, 0, 0, 0 ),
							'padding'       => sfb_dim( 28, 0, 0, 0 ),
							'border_border' => 'solid',
							'border_width'  => sfb_dim( 1, 0, 0, 0 ),
							'border_color'  => 'rgba(81,72,59,0.14)',
						),
						true
					),
				),
				array_merge( $half, array( 'padding' => sfb_dim( 0, 40, 0, 0 ) ) )
			),
			sfb_col( 45, array( sfb_img( sfb_media( 'placeholders/hero.jpg' ), 'sf-el-arch' ) ), $half ),
		),
		array(
			'background_background' => 'gradient',
			'background_color'      => $cream,
			'background_color_b'    => $sand,
			'background_gradient_angle' => array( 'unit' => 'deg', 'size' => 160, 'sizes' => array() ),
			'padding'               => sfb_dim( 88, 16, 104, 16 ),
			'content_position'      => 'middle',
			'_element_id'           => 'top',
		)
	);

	// Services ticker (theme widget with an editable item list).
	$data[] = sfb_sec(
		array( sfb_col( 100, array( sfb_w( 'sagefield-theme-section', array( 'section' => 'marquee' ) ) ) ) ),
		array( 'layout' => 'full_width' )
	);

	// Services.
	$services = array(
		array( 'fas fa-drafting-compass', __( 'Landscape Design', 'sagefield' ), __( 'Concept plans, 3D visuals and planting schemes for villas, gardens and commercial sites.', 'sagefield' ), '/landscaping-services/' ),
		array( 'fas fa-hard-hat', __( 'General Contracting', 'sagefield' ), __( 'Civil works, boundary walls, renovations and outdoor structures built to specification.', 'sagefield' ), '/contracting-services/' ),
		array( 'fas fa-th-large', __( 'Hardscape & Paving', 'sagefield' ), __( 'Interlock and stone paving, driveways, pathways, kerbs and retaining walls.', 'sagefield' ), '/landscaping-services/' ),
		array( 'fas fa-seedling', __( 'Softscape & Planting', 'sagefield' ), __( 'Trees, shrubs, lawns and planters chosen to thrive in the local climate.', 'sagefield' ), '/landscaping-services/' ),
		array( 'fas fa-tint', __( 'Irrigation Systems', 'sagefield' ), __( 'Drip and sprinkler networks with automatic controllers that save water.', 'sagefield' ), '/landscaping-services/' ),
		array( 'fas fa-cut', __( 'Maintenance Contracts', 'sagefield' ), __( 'Scheduled care for lawns, plants, irrigation and hardscape all year round.', 'sagefield' ), '/contracting-services/' ),
	);
	$cards = array();
	foreach ( $services as $sv ) {
		$cards[] = sfb_card_col(
			33.333,
			array(
				sfb_w(
					'icon-box',
					array_merge(
						array(
							'selected_icon'     => sfb_icon( $sv[0] ),
							'view'              => 'stacked',
							'shape'             => 'square',
							'title_text'        => $sv[1],
							'description_text'  => $sv[2],
							'link'              => array( 'url' => home_url( $sv[3] ), 'is_external' => '', 'nofollow' => '' ),
							'position'          => 'top',
							'title_size'        => 'h3',
							'text_align'        => 'left',
							'primary_color'     => $sand,
							'secondary_color'   => sfb_c( 'forest' ),
							'icon_size'         => sfb_px( 26 ),
							'icon_padding'      => sfb_px( 18 ),
							'border_radius'     => sfb_dim( 14 ),
							'icon_space'        => sfb_px( 22 ),
							'title_color'       => sfb_c( 'forest' ),
							'description_color' => sfb_c( 'moss' ),
						),
						sfb_type( 'title_typography', 'Fraunces', 24, '500', array( 'lh' => 1.25 ) ),
						sfb_type( 'description_typography', 'Manrope', 16, '400', array( 'lh' => 1.65 ) )
					)
				),
			)
		);
	}
	$data[] = $sec(
		array(
			sfb_col(
				100,
				array_merge(
					sfb_head( __( 'What we do', 'sagefield' ), __( 'Contracting and landscaping, under one roof', 'sagefield' ), __( 'Civil works, hardscape and softscape are planned together, so your project runs to one schedule and one budget.', 'sagefield' ) ),
					array(
						sfb_sec( array_slice( $cards, 0, 3 ), array( 'margin' => sfb_dim( 36, 0, 0, 0 ) ), true ),
						sfb_sec( array_slice( $cards, 3, 3 ), array(), true ),
					)
				)
			),
		),
		array( '_element_id' => 'services', 'background_background' => 'classic', 'background_color' => $cream )
	);

	// Landscaping & contracting split sections.
	$split = function ( $id, $img, $eyebrow, $title, $text, $items, $btn, $url, $reverse, $bg ) use ( $sec, $half ) {
		$media = sfb_col( 50, array( sfb_img( sfb_media( $img ), 'sf-el-tall' ) ), $half );
		$body  = sfb_col(
			50,
			array(
				sfb_eyebrow( $eyebrow ),
				sfb_h( $title ),
				sfb_text( '<p>' . $text . '</p>' ),
				sfb_list( array_map( function ( $t ) { return array( $t ); }, $items ) ),
				sfb_btn( $btn, $url ),
				sfb_btn( __( 'Get a Quotation', 'sagefield' ), '#contact', 'ghost' ),
			),
			$half
		);
		return $sec( $reverse ? array( $body, $media ) : array( $media, $body ), array( '_element_id' => $id, 'background_background' => 'classic', 'background_color' => $bg, 'content_position' => 'middle', 'reverse_order_tablet' => $reverse ? 'reverse-tablet' : '', 'reverse_order_mobile' => $reverse ? 'reverse-mobile' : '' ) );
	};
	$data[] = $split(
		'landscaping',
		'placeholders/garden.jpg',
		__( 'Landscaping', 'sagefield' ),
		__( 'Landscaping services in the UAE', 'sagefield' ),
		__( 'We design and build gardens that suit the local climate and the way you use your outdoor space. Our landscape team handles softscape, hardscape, irrigation and lighting, then keeps everything healthy with scheduled maintenance.', 'sagefield' ),
		array( __( 'Landscape design & 3D concepts', 'sagefield' ), __( 'Natural & artificial grass', 'sagefield' ), __( 'Trees, palms & planting', 'sagefield' ), __( 'Interlock & stone paving', 'sagefield' ), __( 'Drip & sprinkler irrigation', 'sagefield' ), __( 'Garden lighting & water features', 'sagefield' ) ),
		__( 'Explore Landscaping Services', 'sagefield' ),
		home_url( '/landscaping-services/' ),
		false,
		$cream
	);
	$data[] = $split(
		'contracting',
		'placeholders/patio.jpg',
		__( 'Contracting', 'sagefield' ),
		__( 'Building & contracting works in the UAE', 'sagefield' ),
		__( 'Our contracting division delivers civil and building works for villas, residential compounds and commercial sites. Because the same company handles your landscape, external works and planting fit together without delays between trades.', 'sagefield' ),
		array( __( 'Civil works & foundations', 'sagefield' ), __( 'Boundary walls & gates', 'sagefield' ), __( 'Villa renovation & extensions', 'sagefield' ), __( 'Pergolas, shades & outdoor majlis', 'sagefield' ), __( 'External works & road paving', 'sagefield' ), __( 'Building maintenance contracts', 'sagefield' ) ),
		__( 'Explore Contracting Services', 'sagefield' ),
		home_url( '/contracting-services/' ),
		true,
		$sand
	);

	// About.
	$data[] = $sec(
		array(
			sfb_col( 50, array( sfb_img( sfb_media( 'placeholders/about.jpg' ), 'sf-el-tall' ) ), $half ),
			sfb_col(
				50,
				array(
					sfb_eyebrow( __( 'About us', 'sagefield' ) ),
					sfb_h( __( 'Built on solid ground, finished with green', 'sagefield' ) ),
					sfb_text( '<p>' . __( 'Danat Al Sharq brings contractors, landscape designers and irrigation specialists together. We plan carefully, build with durable materials and choose plants suited to the local climate, so your property looks good on handover day and for years after.', 'sagefield' ) . '</p>' ),
					sfb_list( array( array( __( 'Licensed & insured contractor', 'sagefield' ) ), array( __( 'Clear, itemised quotations', 'sagefield' ) ), array( __( 'In-house engineers & crews', 'sagefield' ) ), array( __( 'Maintenance after handover', 'sagefield' ) ) ) ),
					sfb_btn( __( 'Talk to Our Team', 'sagefield' ), '#contact' ),
				),
				$half
			),
		),
		array( '_element_id' => 'about', 'background_background' => 'classic', 'background_color' => $cream, 'content_position' => 'middle' )
	);

	// Process.
	$steps = array(
		array( '01', __( 'Site Visit', 'sagefield' ), __( 'We survey the site and understand your requirements and budget.', 'sagefield' ) ),
		array( '02', __( 'Design & Quote', 'sagefield' ), __( 'You receive drawings, a material schedule and an itemised quotation.', 'sagefield' ) ),
		array( '03', __( 'Build', 'sagefield' ), __( 'Our crews carry out civil, hardscape and landscape works on schedule.', 'sagefield' ) ),
		array( '04', __( 'Handover & Care', 'sagefield' ), __( 'We hand over a finished site and can maintain it under contract.', 'sagefield' ) ),
	);
	$step_cols = array();
	foreach ( $steps as $st ) {
		$step_cols[] = sfb_col(
			25,
			array(
				sfb_w( 'heading', array_merge( array( 'title' => $st[0], 'header_size' => 'div', 'title_color' => sfb_c( 'olive' ), '_margin' => sfb_dim( 0, 0, 14, 0 ) ), sfb_type( 'typography', 'Fraunces', 48, '400', array( 'mobile' => 34, 'lh' => 1 ) ) ) ),
				sfb_h( $st[1], 'h3', 'left', $cream, 22, 22, 20 ),
				sfb_text( '<p>' . $st[2] . '</p>', 'left', 'rgba(232,225,210,0.85)', 16 ),
			),
			array(
				'_inline_size_tablet' => 50,
				'_inline_size_mobile' => 100,
				'padding'             => sfb_dim( 28, 24, 12, 0 ),
				'border_border'       => 'solid',
				'border_width'        => sfb_dim( 1, 0, 0, 0 ),
				'border_color'        => 'rgba(232,225,210,0.25)',
				'margin'              => sfb_dim( 0, 12, 24, 0 ),
			)
		);
	}
	$data[] = $sec(
		array(
			sfb_col(
				100,
				array_merge(
					sfb_head( __( 'How it works', 'sagefield' ), __( 'How we deliver your project', 'sagefield' ), __( 'Clear stages, agreed timelines and one project manager from survey to handover.', 'sagefield' ), 'left', true ),
					array( sfb_sec( $step_cols, array( 'margin' => sfb_dim( 28, 0, 0, 0 ) ), true ) )
				)
			),
		),
		array( '_element_id' => 'process', 'background_background' => 'classic', 'background_color' => sfb_c( 'forest' ) )
	);

	// Projects.
	$projects = array(
		array( 'placeholders/garden.jpg', __( 'Private Villa Garden & Majlis Lawn', 'sagefield' ), __( 'Villa landscape', 'sagefield' ) ),
		array( 'placeholders/patio.jpg', __( 'Interlock Driveway & Entrance Plaza', 'sagefield' ), __( 'Hardscape', 'sagefield' ) ),
		array( 'placeholders/lawn.jpg', __( 'Community Park Irrigation Network', 'sagefield' ), __( 'Irrigation', 'sagefield' ) ),
		array( 'placeholders/water.jpg', __( 'Courtyard Fountain & Seating', 'sagefield' ), __( 'Water feature', 'sagefield' ) ),
		array( 'placeholders/about.jpg', __( 'Boundary Walls & Pergola Structure', 'sagefield' ), __( 'Contracting', 'sagefield' ) ),
		array( 'placeholders/hero.jpg', __( 'Residential Compound Streetscape', 'sagefield' ), __( 'Landscape & civil works', 'sagefield' ) ),
	);
	$pcols = array();
	foreach ( $projects as $pr ) {
		$pcols[] = sfb_card_col(
			33.333,
			array(
				sfb_w(
					'image-box',
					array_merge(
						array(
							'image'             => sfb_media( $pr[0] ),
							'thumbnail_size'    => 'large',
							'title_text'        => $pr[1],
							'description_text'  => $pr[2],
							'position'          => 'top',
							'title_size'        => 'h3',
							'text_align'        => 'left',
							'image_size'        => sfb_px( 100, '%' ),
							'image_space'       => sfb_px( 18 ),
							'title_color'       => sfb_c( 'forest' ),
							'description_color' => sfb_c( 'olive' ),
							'_css_classes'      => 'sf-el-project',
						),
						sfb_type( 'title_typography', 'Fraunces', 21, '500', array( 'lh' => 1.25 ) ),
						sfb_type( 'description_typography', 'Manrope', 13, '700', array( 'ls' => 1.6, 'transform' => 'uppercase' ) )
					)
				),
			),
			'#FFFFFF',
			14
		);
	}
	$data[] = $sec(
		array(
			sfb_col(
				100,
				array_merge(
					sfb_head( __( 'Recent work', 'sagefield' ), __( 'Projects we are proud of', 'sagefield' ), __( 'A selection of villas, gardens and commercial sites we have built and landscaped.', 'sagefield' ) ),
					array(
						sfb_sec( array_slice( $pcols, 0, 3 ), array( 'margin' => sfb_dim( 36, 0, 0, 0 ) ), true ),
						sfb_sec( array_slice( $pcols, 3, 3 ), array(), true ),
					)
				)
			),
		),
		array( '_element_id' => 'projects', 'background_background' => 'classic', 'background_color' => $cream )
	);

	// Testimonials.
	$quotes = array(
		array( __( 'They handled the boundary walls, paving and the whole garden as one job. The site was always tidy and they finished on the agreed date.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Villa owner', 'sagefield' ) ),
		array( __( 'Clear quotation, good communication and solid workmanship. The irrigation system has worked perfectly since handover.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Property manager', 'sagefield' ) ),
		array( __( 'Their maintenance team keeps our grounds in excellent condition. Reliable people who respond quickly.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Facilities manager', 'sagefield' ) ),
	);
	$qcols = array();
	foreach ( $quotes as $q ) {
		$qcols[] = sfb_card_col(
			33.333,
			array(
				sfb_w( 'star-rating', array( 'rating' => 5, 'rating_scale' => '5', 'star_style' => 'star_unicode', 'stars_color' => sfb_c( 'olive' ), 'icon_size' => sfb_px( 18 ), 'align' => 'left' ) ),
				sfb_w(
					'testimonial',
					array_merge(
						array(
							'testimonial_content'       => $q[0],
							'testimonial_name'          => $q[1],
							'testimonial_job'           => $q[2],
							'testimonial_image_position' => 'aside',
							'testimonial_alignment'     => 'left',
							'content_content_color'     => sfb_c( 'forest' ),
							'name_text_color'           => sfb_c( 'forest' ),
							'job_text_color'            => sfb_c( 'moss' ),
						),
						sfb_type( 'content_typography', 'Fraunces', 18, '400', array( 'lh' => 1.55 ) )
					)
				),
			),
			$cream,
			32
		);
	}
	$data[] = $sec(
		array( sfb_col( 100, array_merge( sfb_head( __( 'Kind words', 'sagefield' ), __( 'Trusted by our clients', 'sagefield' ) ), array( sfb_sec( $qcols, array( 'margin' => sfb_dim( 24, 0, 0, 0 ) ), true ) ) ) ) ),
		array( '_element_id' => 'testimonials', 'background_background' => 'classic', 'background_color' => $sand )
	);

	// FAQ.
	$faqs = array();
	foreach ( array(
		array( __( 'Do you handle both construction and landscaping?', 'sagefield' ), __( 'Yes. Civil works, hardscape, softscape and irrigation are all delivered by our own teams under one contract.', 'sagefield' ) ),
		array( __( 'How do you price a project?', 'sagefield' ), __( 'After a free site visit we send an itemised quotation listing materials, quantities and the schedule, so you know exactly what is included.', 'sagefield' ) ),
		array( __( 'How long does a typical project take?', 'sagefield' ), __( 'A villa landscape usually takes three to eight weeks depending on size and civil works. We confirm the programme before work starts.', 'sagefield' ) ),
		array( __( 'Do you offer maintenance after handover?', 'sagefield' ), __( 'Yes. We offer weekly, monthly and annual maintenance contracts covering plants, lawns, irrigation and hardscape.', 'sagefield' ) ),
		array( __( 'Do you work on commercial projects?', 'sagefield' ), __( 'We work on villas, residential communities, offices, hotels and public spaces. Contact us with your drawings or requirements.', 'sagefield' ) ),
	) as $f ) {
		$faqs[] = array( '_id' => sfb_id(), 'tab_title' => $f[0], 'tab_content' => '<p>' . $f[1] . '</p>' );
	}
	$data[] = $sec(
		array(
			sfb_col(
				40,
				array_merge(
					sfb_head( __( 'Good to know', 'sagefield' ), __( 'Questions, answered', 'sagefield' ), __( 'Still have a question? Call us or send a message and our team will get back to you.', 'sagefield' ), 'left' ),
					array( sfb_btn( __( 'Call +000 00 000 0000', 'sagefield' ), 'tel:+000000000000', 'ghost' ) )
				),
				$half
			),
			sfb_col(
				60,
				array(
					sfb_w(
						'accordion',
						array_merge(
							array(
								'tabs'             => $faqs,
								'border_color'     => 'rgba(81,72,59,0.14)',
								'title_background' => 'transparent',
								'title_color'      => sfb_c( 'forest' ),
								'tab_active_color' => sfb_c( 'olive' ),
								'content_color'    => sfb_c( 'moss' ),
								'title_padding'    => sfb_dim( 22, 0 ),
								'content_padding'  => sfb_dim( 0, 0, 22, 0 ),
							),
							sfb_type( 'title_typography', 'Fraunces', 20, '500' ),
							sfb_type( 'content_typography', 'Manrope', 16, '400', array( 'lh' => 1.7 ) )
						)
					),
				),
				$half
			),
		),
		array( '_element_id' => 'faq', 'background_background' => 'classic', 'background_color' => $cream )
	);

	// Call to action.
	$data[] = sfb_sec(
		array(
			sfb_col(
				100,
				array(
					sfb_h( __( 'Planning a new build or landscape project?', 'sagefield' ), 'h2', 'left', $cream, 42, 36, 28 ),
					sfb_text( '<p>' . __( 'Tell us about your site and we will arrange a free visit and a detailed quotation.', 'sagefield' ) . '</p>', 'left', 'rgba(232,225,210,0.88)' ),
					sfb_btn( __( 'Request a Quotation', 'sagefield' ), '#contact', 'light' ),
					sfb_btn( __( '+000 00 000 0000', 'sagefield' ), 'tel:+000000000000', 'ghost-light' ),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => sfb_c( 'forest' ),
					'border_radius'         => sfb_dim( 26 ),
					'padding'               => sfb_dim( 64 ),
					'padding_mobile'        => sfb_dim( 32, 22 ),
					'css_classes'           => 'sf-el-cta',
				)
			),
		),
		array( 'background_background' => 'classic', 'background_color' => $cream, 'padding' => sfb_dim( 24, 16, 24, 16 ) )
	);

	// Contact.
	$data[] = sfb_contact_section();

	return $data;
}

/**
 * Contact section (shared by Home and Contact page).
 */
function sfb_contact_section() {
	return sfb_sec(
		array(
			sfb_col(
				45,
				array_merge(
					sfb_head( __( 'Contact us', 'sagefield' ), __( 'Let’s talk about your project', 'sagefield' ), __( 'Call, email or send the form and we will reply within one working day.', 'sagefield' ), 'left' ),
					array(
						sfb_list(
							array(
								array( '+000 00 000 0000', 'fas fa-phone-alt', 'tel:+000000000000' ),
								array( 'info@example.com', 'fas fa-envelope', 'mailto:info@example.com' ),
								array( __( 'Office address, City, UAE', 'sagefield' ), 'fas fa-map-marker-alt' ),
								array( __( 'Sat – Thu: 8:00 am – 6:00 pm', 'sagefield' ), 'fas fa-clock' ),
							),
							null,
							null,
							16
						),
						sfb_w( 'google_maps', array( 'address' => 'Dubai, United Arab Emirates', 'zoom' => sfb_px( 11 ), 'height' => sfb_px( 280 ), '_border_radius' => sfb_dim( 14 ), '_css_classes' => 'sf-el-map' ) ),
					)
				),
				array( '_inline_size_tablet' => 100, '_inline_size_mobile' => 100, 'padding' => sfb_dim( 0, 40, 24, 0 ), 'padding_mobile' => sfb_dim( 0, 0, 24, 0 ) )
			),
			sfb_col(
				55,
				array( sfb_w( 'sagefield-contact-form', array( 'title' => __( 'Request a quotation', 'sagefield' ), 'text' => __( 'Share a few details and we will be in touch shortly.', 'sagefield' ), 'button' => __( 'Send Message', 'sagefield' ) ) ) ),
				array(
					'_inline_size_tablet'   => 100,
					'_inline_size_mobile'   => 100,
					'background_background' => 'classic',
					'background_color'      => '#FFFFFF',
					'border_radius'         => sfb_dim( 18 ),
					'box_shadow_box_shadow_type' => 'yes',
					'box_shadow_box_shadow' => array( 'horizontal' => 0, 'vertical' => 24, 'blur' => 60, 'spread' => -28, 'color' => 'rgba(52,68,54,0.35)' ),
					'padding'               => sfb_dim( 16 ),
				)
			),
		),
		array( 'padding' => sfb_dim( 104, 16 ), 'padding_mobile' => sfb_dim( 64, 16 ), '_element_id' => 'contact', 'background_background' => 'classic', 'background_color' => sfb_c( 'cream' ) )
	);
}

/**
 * Contact page.
 */
function sfb_contact_page_data() {
	return array(
		sfb_sec(
			array(
				sfb_col(
					100,
					array(
						sfb_h( __( 'Contact Us', 'sagefield' ), 'h1', 'left', null, 56, 46, 36 ),
						sfb_text( '<p>' . __( 'Contact Danat Al Sharq for landscaping and contracting quotations across the UAE. Call, email or send the form for a free site visit.', 'sagefield' ) . '</p>' ),
					)
				),
			),
			array( 'background_background' => 'classic', 'background_color' => sfb_c( 'sand' ), 'padding' => sfb_dim( 80, 16, 56, 16 ) )
		),
		sfb_contact_section(),
	);
}

/* -------------------------------------------------------------------------
 * Build / upgrade
 * ---------------------------------------------------------------------- */

/**
 * Save Elementor data on a post, backing up any previous layout once.
 *
 * @param int   $id   Post ID.
 * @param array $data Elements.
 */
function sfb_save( $id, $data ) {
	$old = get_post_meta( $id, '_elementor_data', true );
	if ( $old && ! get_post_meta( $id, '_sf_backup_elementor_data', true ) ) {
		update_post_meta( $id, '_sf_backup_elementor_data', wp_slash( $old ) );
	}
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'sf_site_part' === get_post_type( $id ) ? 'wp-post' : 'wp-page' );
	update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $id, '_elementor_css' );
	delete_post_meta( $id, '_elementor_element_cache' );
	update_post_meta( $id, '_wp_page_template', 'default' );
}

/**
 * Create or update a site part.
 *
 * @param string $type  header|footer.
 * @param array  $data  Elements.
 */
function sfb_site_part( $type, $data ) {
	if ( function_exists( 'sagefield_site_part_id' ) && sagefield_site_part_id( $type ) ) {
		return; // Keep the user's existing part.
	}
	$id = wp_insert_post(
		array(
			'post_type'   => 'sf_site_part',
			'post_status' => 'publish',
			'post_title'  => 'header' === $type ? __( 'Site Header', 'sagefield' ) : __( 'Site Footer', 'sagefield' ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_sf_part_type', $type );
		sfb_save( $id, $data );
	}
}

/**
 * Build the native Elementor site.
 */
function sagefield_build_native_site() {
	if ( ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
		return;
	}

	// Make sure Elementor can edit pages, posts and site parts.
	$cpt = get_option( 'elementor_cpt_support', array( 'page', 'post' ) );
	if ( is_array( $cpt ) && ! in_array( 'sf_site_part', $cpt, true ) ) {
		$cpt[] = 'sf_site_part';
		update_option( 'elementor_cpt_support', $cpt );
	}

	sfb_site_part( 'header', sfb_header_data() );
	sfb_site_part( 'footer', sfb_footer_data() );

	// Home page.
	$home = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( ! $home ) {
		$page = get_page_by_path( 'home' );
		$home = $page ? $page->ID : 0;
	}
	if ( ! $home ) {
		$home = (int) wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => __( 'Home', 'sagefield' ), 'post_name' => 'home' ) );
	}
	if ( $home ) {
		sfb_save( $home, sfb_home_data() );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}

	// Contact page.
	$contact = get_page_by_path( 'contact-us' );
	if ( $contact ) {
		sfb_save( $contact->ID, sfb_contact_page_data() );
	}

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'sagefield_native_version', SAGEFIELD_NATIVE_VERSION );
}

/**
 * Run once per builder version (after the starter content on fresh installs).
 */
add_action(
	'wp_loaded',
	function () {
		if ( (int) get_option( 'sagefield_native_version' ) >= SAGEFIELD_NATIVE_VERSION || ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		// Simple lock so two simultaneous requests cannot build twice.
		if ( ! add_option( 'sagefield_native_lock', time(), '', false ) ) {
			if ( time() - (int) get_option( 'sagefield_native_lock' ) < 120 ) {
				return;
			}
			update_option( 'sagefield_native_lock', time(), false );
		}
		sagefield_build_native_site();
		delete_option( 'sagefield_native_lock' );
	},
	20
);

/**
 * [sagefield_year] shortcode for copyright lines.
 */
add_shortcode(
	'sagefield_year',
	function () {
		return esc_html( wp_date( 'Y' ) );
	}
);
