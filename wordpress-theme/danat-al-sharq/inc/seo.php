<?php
/**
 * Lightweight SEO: meta description, Open Graph, Twitter cards and
 * LocalBusiness JSON-LD. Automatically steps aside for SEO plugins.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a dedicated SEO plugin active?
 *
 * @return bool
 */
function sagefield_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Description for the current view.
 *
 * @return string
 */
function sagefield_meta_description() {
	$desc = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$desc = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		}
		if ( is_front_page() && ! trim( $desc ) ) {
			$desc = sagefield_mod( 'sagefield_hero_text' );
		}
	} elseif ( is_front_page() || is_home() ) {
		$desc = get_bloginfo( 'description' );
		if ( ! $desc || is_front_page() ) {
			$desc = sagefield_mod( 'sagefield_hero_text' );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
	} elseif ( is_author() ) {
		$desc = get_the_author_meta( 'description', (int) get_query_var( 'author' ) );
	}

	$desc = sagefield_area_text( do_shortcode( (string) $desc ) );
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $desc ) ) );
	if ( '' === $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	return wp_html_excerpt( $desc, 158, '…' );
}

/**
 * Output meta + social tags.
 */
function sagefield_head_meta() {
	if ( sagefield_seo_plugin_active() || ! sagefield_mod( 'sagefield_meta_desc' ) || is_404() ) {
		return;
	}

	$desc  = sagefield_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	$image = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	} elseif ( sagefield_mod( 'sagefield_hero_image' ) ) {
		$image = wp_get_attachment_image_url( absint( sagefield_mod( 'sagefield_hero_image' ) ), 'large' );
	} elseif ( has_custom_logo() ) {
		$image = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}

	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'sagefield_head_meta', 2 );

/**
 * Add the service area to the <title> of the service pages, e.g.
 * "Landscaping Services in Doha, Qatar – Danat Al Sharq".
 *
 * @param array $parts Title parts.
 * @return array
 */
function sagefield_title_parts( $parts ) {
	$area = sagefield_service_area();
	if ( $area && ! sagefield_seo_plugin_active() && is_page( array( 'landscaping-services', 'contracting-services' ) ) ) {
		/* translators: 1: page title, 2: service area. */
		$parts['title'] = sprintf( __( '%1$s in %2$s', 'sagefield' ), $parts['title'], $area );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'sagefield_title_parts' );

/**
 * LocalBusiness structured data on the front page.
 */
function sagefield_schema() {
	if ( ! is_front_page() || ! sagefield_mod( 'sagefield_schema' ) ) {
		return;
	}

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => sagefield_mod( 'sagefield_business_type' ),
		'@id'         => home_url( '/#business' ),
		'name'        => get_bloginfo( 'name' ),
		'description' => sagefield_meta_description(),
		'url'         => home_url( '/' ),
	);

	$phone   = sagefield_mod( 'sagefield_phone' );
	$email   = sagefield_mod( 'sagefield_email' );
	$address = sagefield_mod( 'sagefield_address' );
	$price   = sagefield_mod( 'sagefield_price_range' );
	$hours   = sagefield_mod( 'sagefield_hours' );

	if ( $phone ) {
		$data['telephone'] = $phone;
	}
	if ( $email ) {
		$data['email'] = $email;
	}
	if ( $address ) {
		$data['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => trim( preg_replace( '/\s+/', ' ', $address ) ),
		);
	}
	if ( $price ) {
		$data['priceRange'] = $price;
	}
	if ( sagefield_service_area() ) {
		$data['areaServed'] = preg_replace( '/^the\s+/i', '', sagefield_service_area() );
	}
	if ( $hours ) {
		$data['openingHours'] = $hours;
	}
	if ( has_custom_logo() ) {
		$data['logo']  = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
		$data['image'] = $data['logo'];
	}
	if ( sagefield_mod( 'sagefield_hero_image' ) ) {
		$data['image'] = wp_get_attachment_image_url( absint( sagefield_mod( 'sagefield_hero_image' ) ), 'large' );
	}

	$same = array();
	foreach ( sagefield_social_networks() as $net ) {
		if ( '#' !== $net['url'] ) {
			$same[] = $net['url'];
		}
	}
	if ( $same ) {
		$data['sameAs'] = $same;
	}

	$offers = array();
	for ( $n = 1; $n <= 6; $n++ ) {
		$title = sagefield_mod( "sagefield_service{$n}_title" );
		if ( $title ) {
			$offers[] = array(
				'@type'       => 'Offer',
				'itemOffered' => array(
					'@type'       => 'Service',
					'name'        => $title,
					'description' => sagefield_mod( "sagefield_service{$n}_text" ),
				),
			);
		}
	}
	if ( $offers ) {
		$data['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'Landscaping services', 'sagefield' ),
			'itemListElement' => $offers,
		);
	}

	$data = apply_filters( 'sagefield_schema_data', $data );

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'sagefield_schema', 20 );

/**
 * FAQPage structured data for the homepage FAQ section.
 */
function sagefield_faq_schema() {
	if ( ! is_front_page() || ! sagefield_mod( 'sagefield_schema' ) || ! sagefield_mod( 'sagefield_faq_show' ) ) {
		return;
	}
	if ( 'page' === get_option( 'show_on_front' ) && sagefield_is_elementor_page() ) {
		return; // Section not rendered on an Elementor-built front page.
	}
	$items = array();
	for ( $n = 1; $n <= 5; $n++ ) {
		$q = sagefield_mod( "sagefield_faq{$n}_q" );
		$a = sagefield_mod( "sagefield_faq{$n}_a" );
		if ( $q && $a ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => $q,
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
			);
		}
	}
	if ( ! $items ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'sagefield_faq_schema', 21 );

/**
 * FAQPage structured data for pages that contain <details><summary> FAQs
 * (e.g. the Landscaping and Contracting service pages).
 */
function sagefield_page_faq_schema() {
	if ( ! is_page() || is_front_page() || ! sagefield_mod( 'sagefield_schema' ) || sagefield_seo_plugin_active() ) {
		return;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post || false === strpos( $post->post_content, '<details' ) ) {
		return;
	}
	$content = do_shortcode( $post->post_content );
	if ( ! preg_match_all( '#<details[^>]*>\s*<summary[^>]*>(.*?)</summary>(.*?)</details>#is', $content, $m, PREG_SET_ORDER ) ) {
		return;
	}
	$items = array();
	foreach ( $m as $faq ) {
		$q = trim( wp_strip_all_tags( $faq[1] ) );
		$a = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $faq[2] ) ) );
		if ( $q && $a ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => $q,
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
			);
		}
	}
	if ( ! $items ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'sagefield_page_faq_schema', 21 );
