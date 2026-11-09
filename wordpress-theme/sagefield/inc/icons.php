<?php
/**
 * Inline SVG icon set (stroke-based, inherits currentColor).
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * List of icons available to the Customizer / Elementor widgets.
 *
 * @return array slug => label
 */
function sagefield_icon_choices() {
	return array(
		'leaf'     => __( 'Leaf', 'sagefield' ),
		'tree'     => __( 'Tree', 'sagefield' ),
		'flower'   => __( 'Flower', 'sagefield' ),
		'shovel'   => __( 'Shovel', 'sagefield' ),
		'drop'     => __( 'Water drop', 'sagefield' ),
		'stones'   => __( 'Stones / hardscape', 'sagefield' ),
		'scissors' => __( 'Shears', 'sagefield' ),
		'sun'      => __( 'Sun', 'sagefield' ),
		'home'     => __( 'Home', 'sagefield' ),
		'pencil'   => __( 'Design pencil', 'sagefield' ),
		'shield'   => __( 'Shield', 'sagefield' ),
		'calendar' => __( 'Calendar', 'sagefield' ),
	);
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name  Icon slug.
 * @param string $class Extra class.
 * @return string
 */
function sagefield_icon( $name, $class = '' ) {
	$paths = array(
		'leaf'        => '<path d="M5 21c0-9 5-15 16-16-1 11-7 16-16 16Z"/><path d="M5 21 14 12"/>',
		'tree'        => '<path d="M12 22v-7"/><path d="M12 15c-4.4 0-7-2.6-7-6a7 7 0 0 1 14 0c0 3.4-2.6 6-7 6Z"/><path d="M9 22h6"/>',
		'flower'      => '<circle cx="12" cy="9" r="2.5"/><path d="M12 6.5C12 4 13.5 2.5 15 3s1.4 3-.5 4.6M14.5 9c2.5 0 4 1.5 3.5 3s-3 1.4-4.6-.5M12 11.5c0 2.5-1.5 4-3 3.5s-1.4-3 .5-4.6M9.5 9C7 9 5.5 7.5 6 6s3-1.4 4.6.5"/><path d="M12 14v8M12 19c-2 0-4-1-5-3M12 18c2 0 3.5-1 4.5-2.5"/>',
		'shovel'      => '<path d="M14.5 9.5 21 3"/><path d="m19 2 3 3"/><path d="M12.6 7.4 16.6 11.4 13 15a3.5 3.5 0 0 1-5 0l-1-1a3.5 3.5 0 0 1 0-5Z"/><path d="M7.5 14.5 2 20v2h2l5.5-5.5"/>',
		'drop'        => '<path d="M12 2.5S5 10.2 5 15a7 7 0 0 0 14 0c0-4.8-7-12.5-7-12.5Z"/><path d="M9 15.5a3 3 0 0 0 3 3"/>',
		'stones'      => '<ellipse cx="8" cy="16" rx="6" ry="4"/><ellipse cx="16.5" cy="10" rx="5" ry="3.5"/><path d="M14 20h7"/>',
		'scissors'    => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.1 8.1 20 20M8.1 15.9 20 4M14.8 12h.01"/>',
		'sun'         => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
		'home'        => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9v12h14V9"/><path d="M10 21v-6h4v6"/>',
		'pencil'      => '<path d="M17 3a2.8 2.8 0 0 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/>',
		'shield'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
		'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'phone'       => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>',
		'mail'        => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'pin'         => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'clock'       => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'check'       => '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',
		'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-up'    => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'star'        => '<path fill="currentColor" stroke="none" d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1Z"/>',
		'facebook'    => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3Z"/>',
		'instagram'   => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'linkedin'    => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6Z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',
		'youtube'     => '<path d="M2.5 17a24 24 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.6 49.6 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24 24 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.6 49.6 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
		'x'           => '<path d="M4 4l16 16M20 4 4 20"/>',
		'pinterest'   => '<circle cx="12" cy="12" r="10"/><path d="M9.5 21 12 11M10 14.5c.5 1 1.4 1.5 2.5 1.5 2.5 0 4-2.3 4-5a4.5 4.5 0 0 0-9 0c0 .8.2 1.5.5 2"/>',
		'quote'       => '<path fill="currentColor" stroke="none" d="M3 21v-7.5C3 8.4 5.6 5.1 10 4l1 2c-2.4.9-3.6 2.6-3.8 5H11v10Zm10 0v-7.5c0-5.1 2.6-8.4 7-9.5l1 2c-2.4.9-3.6 2.6-3.8 5H21v10Z"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'leaf';
	}

	return sprintf(
		'<svg class="sf-icon sf-icon--%1$s %2$s" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		$paths[ $name ]
	);
}

/**
 * Echo an icon. Output is a hard-coded, trusted SVG string.
 *
 * @param string $name  Icon slug.
 * @param string $class Extra class.
 */
function sagefield_the_icon( $name, $class = '' ) {
	echo sagefield_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Brand mark used when no custom logo is uploaded.
 */
function sagefield_brand_mark() {
	return '<svg class="sf-brand__mark" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><circle cx="24" cy="24" r="24" fill="var(--sf-forest)"/><path d="M14 33c0-11 6-18 20-19-1 13-8 19-20 19Z" fill="var(--sf-olive)"/><path d="M14 33 26 21" stroke="var(--sf-cream)" stroke-width="1.8" stroke-linecap="round"/></svg>';
}

/**
 * Decorative leaf illustration.
 *
 * @param string $class Class name.
 */
function sagefield_leaf_art( $class ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M30 170C30 80 80 30 180 20c-8 100-60 150-150 150Z"/><path d="M30 170 150 50"/><path d="M60 140c20-2 40 0 60 8M80 120c16-6 34-6 52-2M100 100c10-10 26-14 44-14M70 150c-4-20-2-40 6-58M92 128c-6-16-6-32 0-48M112 106c-4-14-2-28 4-40"/></svg>';
}

/**
 * Landscape illustration used as placeholder artwork until real photos are chosen.
 *
 * @param string $variant Variant key to vary composition.
 * @return string
 */
function sagefield_placeholder_art( $variant = 'hero' ) {
	$scenes = array(
		'hero'    => array( '#89845F', '#6F7258', '#344436', '#E8E1D2' ),
		'about'   => array( '#6F7258', '#89845F', '#344436', '#F5F1E8' ),
		'garden'  => array( '#89845F', '#344436', '#51483B', '#E8E1D2' ),
		'patio'   => array( '#E8E1D2', '#89845F', '#51483B', '#F5F1E8' ),
		'lawn'    => array( '#6F7258', '#344436', '#89845F', '#F5F1E8' ),
		'water'   => array( '#89845F', '#6F7258', '#51483B', '#E8E1D2' ),
	);
	$c   = isset( $scenes[ $variant ] ) ? $scenes[ $variant ] : $scenes['hero'];
	$uid = 'sfg' . wp_rand( 1000, 99999 );

	return '<svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="' . esc_attr__( 'Landscape illustration', 'sagefield' ) . '">'
		. '<defs><linearGradient id="' . $uid . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $c[3] . '"/><stop offset="1" stop-color="' . $c[0] . '"/></linearGradient></defs>'
		. '<rect width="400" height="500" fill="url(#' . $uid . ')"/>'
		. '<circle cx="290" cy="120" r="46" fill="#F5F1E8" opacity=".75"/>'
		. '<path d="M0 300C70 250 140 240 210 270s140 20 190-10v240H0Z" fill="' . $c[1] . '"/>'
		. '<path d="M0 360c80-40 170-50 250-20s110 10 150 0v160H0Z" fill="' . $c[2] . '"/>'
		. '<g fill="' . $c[2] . '"><path d="M70 300v-40"/><ellipse cx="70" cy="245" rx="34" ry="48"/><rect x="66" y="260" width="8" height="60"/>'
		. '<ellipse cx="330" cy="275" rx="26" ry="38"/><rect x="327" y="290" width="6" height="45"/></g>'
		. '<path d="M150 500c10-60 40-110 100-150" stroke="#E8E1D2" stroke-width="22" stroke-linecap="round" fill="none" opacity=".55"/>'
		. '<g fill="#F5F1E8" opacity=".55"><circle cx="40" cy="430" r="5"/><circle cx="60" cy="445" r="4"/><circle cx="340" cy="420" r="5"/><circle cx="365" cy="440" r="4"/><circle cx="110" cy="470" r="4"/></g>'
		. '</svg>';
}
