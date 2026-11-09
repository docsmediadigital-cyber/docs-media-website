<?php
/**
 * Template helpers.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is the current singular page built with Elementor?
 *
 * @param int $post_id Optional post ID.
 * @return bool
 */
function sagefield_is_elementor_page( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	if ( ! $post_id ) {
		if ( ! is_singular() ) {
			return false;
		}
		$post_id = get_queried_object_id();
	}
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Echo a section heading block.
 *
 * @param string $prefix Theme mod prefix, e.g. "sagefield_services".
 * @param bool   $center Centered heading.
 * @param bool   $text   Include intro text.
 */
function sagefield_section_head( $prefix, $center = false, $text = true ) {
	$eyebrow = sagefield_mod( $prefix . '_eyebrow' );
	$title   = sagefield_area_text( sagefield_mod( $prefix . '_title' ) );
	$intro   = $text ? sagefield_mod( $prefix . '_text' ) : '';
	if ( ! $eyebrow && ! $title && ! $intro ) {
		return;
	}
	?>
	<header class="sf-section-head<?php echo $center ? ' sf-section-head--center' : ''; ?> sf-reveal">
		<?php if ( $eyebrow ) : ?>
			<span class="sf-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
		<?php endif; ?>
		<?php if ( $title ) : ?>
			<h2><?php echo sagefield_sanitize_inline_html( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		<?php endif; ?>
		<?php if ( $intro ) : ?>
			<p><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Output an attachment image or a decorative placeholder illustration.
 *
 * @param int    $id      Attachment ID.
 * @param string $variant Placeholder variant.
 * @param string $size    Image size.
 * @param bool   $eager   Load eagerly (above the fold).
 */
function sagefield_image( $id, $variant = 'hero', $size = 'large', $eager = false ) {
	$id = absint( $id );
	if ( $id && wp_attachment_is_image( $id ) ) {
		$attr = array( 'loading' => $eager ? 'eager' : 'lazy' );
		if ( $eager ) {
			$attr['fetchpriority'] = 'high';
		}
		echo wp_get_attachment_image( $id, $size, false, $attr );
		return;
	}
	echo sagefield_placeholder_art( $variant ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Escape a link stored with sagefield_sanitize_link (#anchor, relative or absolute).
 * On inner pages, "#anchor" links point to the anchor on the homepage.
 *
 * @param string $link Link.
 * @return string
 */
function sagefield_esc_link( $link ) {
	if ( '' === $link ) {
		return '';
	}
	if ( 0 === strpos( $link, '#' ) ) {
		if ( ! is_front_page() ) {
			return esc_url( home_url( '/' ) . $link );
		}
		return esc_attr( $link );
	}
	return esc_url( $link );
}

/**
 * Phone link href.
 *
 * @param string $phone Phone.
 */
function sagefield_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/**
 * Social networks with URLs set.
 *
 * @return array
 */
function sagefield_social_networks() {
	$out = array();
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'x' => 'X', 'pinterest' => 'Pinterest' ) as $net => $label ) {
		$url = sagefield_mod( "sagefield_{$net}" );
		if ( $url ) {
			$out[ $net ] = array( 'url' => $url, 'label' => $label );
		}
	}
	return $out;
}

/**
 * Social icon list.
 */
function sagefield_social_links() {
	$nets = sagefield_social_networks();
	if ( ! $nets ) {
		return;
	}
	echo '<ul class="sf-social">';
	foreach ( $nets as $net => $data ) {
		printf(
			'<li><a href="%1$s" target="_blank" rel="noopener noreferrer"><span class="screen-reader-text">%2$s</span>%3$s</a></li>',
			esc_url( $data['url'] ),
			esc_html( $data['label'] ),
			sagefield_icon( $net ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
	echo '</ul>';
}

/**
 * Site branding (custom logo or text + mark).
 */
function sagefield_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$tagline = get_bloginfo( 'description', 'display' );
	?>
	<a class="sf-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php echo sagefield_brand_mark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="sf-brand__text">
			<span class="sf-brand__name"><?php bloginfo( 'name' ); ?></span>
			<?php if ( $tagline ) : ?>
				<span class="sf-brand__tagline"><?php echo esc_html( $tagline ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/**
 * Footer logo: the full logo in light colors (or the custom logo).
 */
function sagefield_footer_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="sf-footer__logo" href="%1$s" rel="home"><img src="%2$s" width="520" height="556" alt="%3$s" decoding="async"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( SAGEFIELD_URI . '/assets/images/logo-light.png' ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/**
 * Fallback for the primary menu when none is assigned: links to homepage sections.
 */
function sagefield_menu_fallback( $args = array() ) {
	$is_footer = is_array( $args ) && isset( $args['theme_location'] ) && 'footer' === $args['theme_location'];
	$items = array(
		( sagefield_page_url( 'landscaping-services' ) ? sagefield_page_url( 'landscaping-services' ) : '#landscaping' ) => __( 'Landscaping', 'sagefield' ),
		( sagefield_page_url( 'contracting-services' ) ? sagefield_page_url( 'contracting-services' ) : '#contracting' ) => __( 'Contracting', 'sagefield' ),
		'#projects' => __( 'Projects', 'sagefield' ),
		'#about'    => __( 'About', 'sagefield' ),
		'#faq'      => __( 'FAQ', 'sagefield' ),
		( sagefield_page_url( 'contact-us' ) ? sagefield_page_url( 'contact-us' ) : '#contact' ) => __( 'Contact', 'sagefield' ),
	);
	echo $is_footer ? '<ul class="sf-footer-menu">' : '<ul id="sf-primary-menu" class="sf-menu">';
	printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'sagefield' ) );
	foreach ( $items as $anchor => $label ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', sagefield_esc_link( $anchor ), esc_html( $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
}

/**
 * Post meta line.
 */
function sagefield_posted_on() {
	$time = sprintf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	echo '<div class="sf-meta">';
	echo '<span class="posted-on">' . $time . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	$cats = get_the_category_list( ', ' );
	if ( $cats && 'post' === get_post_type() ) {
		echo '<span class="cat-links">' . $cats . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}

/**
 * Breadcrumbs with BreadcrumbList microdata.
 */
function sagefield_breadcrumbs() {
	if ( is_front_page() || ! sagefield_mod( 'sagefield_breadcrumbs' ) ) {
		return;
	}
	// Defer to SEO plugins that provide breadcrumbs.
	if ( function_exists( 'yoast_breadcrumb' ) && current_theme_supports( 'yoast-seo-breadcrumbs' ) ) {
		yoast_breadcrumb( '<nav class="sf-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'sagefield' ) . '">', '</nav>' );
		return;
	}

	$crumbs   = array();
	$crumbs[] = array( home_url( '/' ), __( 'Home', 'sagefield' ) );

	if ( is_home() ) {
		$crumbs[] = array( '', get_the_title( get_option( 'page_for_posts' ) ) ?: __( 'Blog', 'sagefield' ) );
	} elseif ( is_singular( 'post' ) ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$crumbs[] = array( get_permalink( $blog ), get_the_title( $blog ) );
		}
		$cats = get_the_category();
		if ( $cats ) {
			$crumbs[] = array( get_category_link( $cats[0] ), $cats[0]->name );
		}
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor ) {
			$crumbs[] = array( get_permalink( $ancestor ), get_the_title( $ancestor ) );
		}
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_singular() ) {
		$crumbs[] = array( '', get_the_title() );
	} elseif ( is_search() ) {
		/* translators: %s: search query. */
		$crumbs[] = array( '', sprintf( __( 'Search: %s', 'sagefield' ), get_search_query() ) );
	} elseif ( is_404() ) {
		$crumbs[] = array( '', __( 'Page not found', 'sagefield' ) );
	} elseif ( is_archive() ) {
		$crumbs[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	}

	echo '<nav class="sf-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'sagefield' ) . '"><ol itemscope itemtype="https://schema.org/BreadcrumbList">';
	foreach ( $crumbs as $i => $crumb ) {
		echo '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
		if ( $crumb[0] ) {
			printf( '<a itemprop="item" href="%1$s"><span itemprop="name">%2$s</span></a>', esc_url( $crumb[0] ), esc_html( $crumb[1] ) );
		} else {
			printf( '<span itemprop="name" aria-current="page">%s</span>', esc_html( $crumb[1] ) );
		}
		printf( '<meta itemprop="position" content="%d" />', (int) $i + 1 );
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Inner page header (title + breadcrumbs).
 *
 * @param string $title    Title.
 * @param string $subtitle Optional subtitle (HTML allowed).
 */
function sagefield_page_header( $title, $subtitle = '' ) {
	?>
	<header class="sf-page-header">
		<?php echo sagefield_leaf_art( 'sf-page-header__leaf' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="sf-container">
			<?php sagefield_breadcrumbs(); ?>
			<h1><?php echo wp_kses_post( $title ); ?></h1>
			<?php if ( $subtitle ) : ?>
				<div class="sf-page-header__sub"><?php echo wp_kses_post( wpautop( do_shortcode( $subtitle ) ) ); ?></div>
			<?php endif; ?>
		</div>
	</header>
	<?php
}

/**
 * Homepage section slugs => labels (order = default homepage order).
 *
 * @return array
 */
function sagefield_section_choices() {
	return array(
		'hero'         => __( 'Hero', 'sagefield' ),
		'marquee'      => __( 'Services Ticker', 'sagefield' ),
		'services'     => __( 'Services', 'sagefield' ),
		'landscaping'  => __( 'Landscaping', 'sagefield' ),
		'contracting'  => __( 'Contracting', 'sagefield' ),
		'about'        => __( 'About', 'sagefield' ),
		'process'      => __( 'Process', 'sagefield' ),
		'projects'     => __( 'Projects', 'sagefield' ),
		'testimonials' => __( 'Testimonials', 'sagefield' ),
		'faq'          => __( 'FAQ', 'sagefield' ),
		'cta'          => __( 'Call to Action', 'sagefield' ),
		'contact'      => __( 'Contact', 'sagefield' ),
	);
}

/**
 * Should a homepage section render?
 *
 * @param string $key  Show-setting key.
 * @param array  $args Template args (force = true when placed via Elementor widget).
 * @return bool
 */
function sagefield_section_enabled( $key, $args ) {
	return ( is_array( $args ) && ! empty( $args['force'] ) ) || sagefield_mod( $key );
}

/**
 * Testimonial card markup.
 *
 * @param string $quote  Quote.
 * @param string $name   Name.
 * @param string $role   Role.
 * @param int    $rating Stars 0-5.
 * @param int    $photo  Attachment ID.
 */
function sagefield_render_testimonial( $quote, $name, $role, $rating = 5, $photo = 0 ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	?>
	<figure class="sf-quote">
		<?php sagefield_the_icon( 'quote', 'sf-quote__mark' ); ?>
		<?php if ( $rating ) : ?>
			<div class="sf-quote__stars" role="img" aria-label="<?php /* translators: %d: star rating. */ echo esc_attr( sprintf( __( 'Rated %d out of 5', 'sagefield' ), $rating ) ); ?>">
				<?php
				for ( $i = 0; $i < $rating; $i++ ) {
					sagefield_the_icon( 'star' );
				}
				?>
			</div>
		<?php endif; ?>
		<blockquote><p><?php echo esc_html( $quote ); ?></p></blockquote>
		<figcaption>
			<?php if ( $photo && wp_attachment_is_image( $photo ) ) : ?>
				<?php echo wp_get_attachment_image( $photo, 'thumbnail', false, array( 'class' => 'sf-quote__avatar', 'loading' => 'lazy' ) ); ?>
			<?php else : ?>
				<span class="sf-quote__avatar" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1 ) : substr( $name, 0, 1 ) ); ?></span>
			<?php endif; ?>
			<span>
				<cite class="sf-quote__name"><?php echo esc_html( $name ); ?></cite>
				<?php if ( $role ) : ?>
					<span class="sf-quote__role"><?php echo esc_html( $role ); ?></span>
				<?php endif; ?>
			</span>
		</figcaption>
	</figure>
	<?php
}

/**
 * Contact info cards (+ optional map).
 *
 * @param array $show Which items to show.
 */
function sagefield_render_contact_info( $show = array() ) {
	$show    = wp_parse_args( $show, array( 'phone' => true, 'email' => true, 'address' => true, 'hours' => true, 'map' => false ) );
	$phone   = sagefield_mod( 'sagefield_phone' );
	$email   = sagefield_mod( 'sagefield_email' );
	$address = sagefield_mod( 'sagefield_address' );
	$hours   = sagefield_mod( 'sagefield_hours' );

	echo '<div class="sf-contact__info">';
	if ( $show['phone'] && $phone ) {
		printf(
			'<div class="sf-info"><span class="sf-info__icon">%1$s</span><div><span class="sf-info__label">%2$s</span><a class="sf-info__value" href="%3$s">%4$s</a></div></div>',
			sagefield_icon( 'phone' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Call us', 'sagefield' ),
			esc_url( sagefield_tel( $phone ) ),
			esc_html( $phone )
		);
	}
	if ( $show['email'] && $email ) {
		printf(
			'<div class="sf-info"><span class="sf-info__icon">%1$s</span><div><span class="sf-info__label">%2$s</span><a class="sf-info__value" href="mailto:%3$s">%4$s</a></div></div>',
			sagefield_icon( 'mail' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Email us', 'sagefield' ),
			esc_attr( antispambot( $email ) ),
			esc_html( antispambot( $email ) )
		);
	}
	if ( $show['address'] && $address ) {
		printf(
			'<div class="sf-info"><span class="sf-info__icon">%1$s</span><div><span class="sf-info__label">%2$s</span><address class="sf-info__value" style="font-style:normal">%3$s</address></div></div>',
			sagefield_icon( 'pin' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Visit us', 'sagefield' ),
			nl2br( esc_html( $address ) )
		);
	}
	if ( $show['hours'] && $hours ) {
		printf(
			'<div class="sf-info"><span class="sf-info__icon">%1$s</span><div><span class="sf-info__label">%2$s</span><span class="sf-info__value">%3$s</span></div></div>',
			sagefield_icon( 'clock' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html__( 'Opening hours', 'sagefield' ),
			esc_html( $hours )
		);
	}
	echo '</div>';

	if ( $show['map'] && $address ) {
		printf(
			'<div class="sf-contact__map"><iframe title="%1$s" src="%2$s" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>',
			esc_attr__( 'Map showing our location', 'sagefield' ),
			esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( preg_replace( '/\s+/', ' ', $address ) ) . '&output=embed' )
		);
	}
}

/**
 * Service area from the Customizer (empty string when not set).
 *
 * @return string
 */
function sagefield_service_area() {
	return trim( (string) sagefield_mod( 'sagefield_service_area' ) );
}

/**
 * Replace {area} in a string with the service area. Without an area,
 * " in {area}" and similar phrases are removed so headings still read well.
 *
 * @param string $text Text.
 * @return string
 */
function sagefield_area_text( $text ) {
	$area = sagefield_service_area();
	if ( '' === $area ) {
		$text = preg_replace( '/\s+(in|across|for|near)\s+\{area\}/i', '', (string) $text );
		return str_replace( '{area}', '', $text );
	}
	return str_replace( '{area}', esc_html( $area ), (string) $text );
}

/**
 * [sagefield_area] shortcode: the service area, or a fallback phrase.
 *
 * @param array $atts Attributes (fallback).
 * @return string
 */
function sagefield_area_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'fallback' => __( 'your area', 'sagefield' ) ), $atts, 'sagefield_area' );
	$area = sagefield_service_area();
	return esc_html( '' !== $area ? $area : $atts['fallback'] );
}
add_shortcode( 'sagefield_area', 'sagefield_area_shortcode' );

/**
 * URL of a page created by the starter content importer (by slug), or ''.
 *
 * @param string $slug Page slug.
 * @return string
 */
function sagefield_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}
