<?php
/**
 * Customizer: colors, business info, homepage sections and footer.
 *
 * Everything on the default homepage is editable from
 * Appearance → Customize, with live preview and edit shortcuts.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every theme mod.
 *
 * @return array
 */
function sagefield_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array(
		// Colors.
		'sagefield_color_sand'      => '#E8E1D2',
		'sagefield_color_cream'     => '#F5F1E8',
		'sagefield_color_olive'     => '#89845F',
		'sagefield_color_forest'    => '#344436',
		'sagefield_color_moss'      => '#6F7258',
		'sagefield_color_earth'     => '#51483B',
		'sagefield_google_fonts'    => true,

		// Header.
		'sagefield_topbar'          => false,
		'sagefield_topbar_text'     => __( 'Free site visit & quotation for new projects', 'sagefield' ),
		'sagefield_header_btn_text' => __( 'Request a Quote', 'sagefield' ),
		'sagefield_header_btn_url'  => '#contact',

		// Business info.
		'sagefield_phone'           => '+000 00 000 0000',
		'sagefield_email'           => 'info@example.com',
		'sagefield_address'         => 'Office address, City, Country',
		'sagefield_hours'           => __( 'Sat – Thu: 8:00 am – 6:00 pm', 'sagefield' ),
		'sagefield_map'             => true,
		'sagefield_form_email'      => '',
		'sagefield_facebook'        => '#',
		'sagefield_instagram'       => '#',
		'sagefield_linkedin'        => '#',
		'sagefield_youtube'         => '',
		'sagefield_x'               => '',
		'sagefield_pinterest'       => '',

		// SEO.
		'sagefield_schema'          => true,
		'sagefield_business_type'   => 'GeneralContractor',
		'sagefield_price_range'     => '$$',
		'sagefield_service_area'    => 'the UAE',
		'sagefield_meta_desc'       => true,
		'sagefield_breadcrumbs'     => true,

		// Hero.
		'sagefield_hero_show'       => true,
		'sagefield_hero_eyebrow'    => __( 'Contracting & Landscaping', 'sagefield' ),
		'sagefield_hero_title'      => __( 'Contracting &amp; landscaping, <em>built to last</em>.', 'sagefield' ),
		'sagefield_hero_text'       => __( 'From construction and hardscape to planting, irrigation and maintenance, one experienced team delivers your project from first drawing to final handover.', 'sagefield' ),
		'sagefield_hero_btn1_text'  => __( 'Request a Site Visit', 'sagefield' ),
		'sagefield_hero_btn1_url'   => '#contact',
		'sagefield_hero_btn2_text'  => __( 'Our Services', 'sagefield' ),
		'sagefield_hero_btn2_url'   => '#services',
		'sagefield_hero_image'      => 0,
		'sagefield_hero_badge_t'    => __( 'Build + Landscape', 'sagefield' ),
		'sagefield_hero_badge_s'    => __( 'One contract, one team, one schedule', 'sagefield' ),
		'sagefield_hero_seal'       => __( 'Design · Build · Landscape · Maintain · ', 'sagefield' ),

		// Services ticker.
		'sagefield_marquee_show'    => true,

		// Services.
		'sagefield_services_show'    => true,
		'sagefield_services_eyebrow' => __( 'What we do', 'sagefield' ),
		'sagefield_services_title'   => __( 'Contracting and landscaping, under one roof', 'sagefield' ),
		'sagefield_services_text'    => __( 'Civil works, hardscape and softscape are planned together, so your project runs to one schedule and one budget.', 'sagefield' ),

		// Landscaping (expertise section).
		'sagefield_landscaping_show'     => true,
		'sagefield_landscaping_eyebrow'  => __( 'Landscaping', 'sagefield' ),
		'sagefield_landscaping_title'    => __( 'Landscaping services in {area}', 'sagefield' ),
		'sagefield_landscaping_text'     => __( 'We design and build gardens that suit the local climate and the way you use your outdoor space. Our landscape team handles softscape, hardscape, irrigation and lighting, then keeps everything healthy with scheduled maintenance.', 'sagefield' ),
		'sagefield_landscaping_list'     => __( "Landscape design & 3D concepts\nNatural & artificial grass\nTrees, palms & planting\nInterlock & stone paving\nDrip & sprinkler irrigation\nGarden lighting & water features", 'sagefield' ),
		'sagefield_landscaping_image'    => 0,
		'sagefield_landscaping_btn_text' => __( 'Explore Landscaping Services', 'sagefield' ),
		'sagefield_landscaping_btn_url'  => '',

		// Contracting (expertise section).
		'sagefield_contracting_show'     => true,
		'sagefield_contracting_eyebrow'  => __( 'Contracting', 'sagefield' ),
		'sagefield_contracting_title'    => __( 'Building & contracting works in {area}', 'sagefield' ),
		'sagefield_contracting_text'     => __( 'Our contracting division delivers civil and building works for villas, residential compounds and commercial sites. Because the same company handles your landscape, external works and planting fit together without delays between trades.', 'sagefield' ),
		'sagefield_contracting_list'     => __( "Civil works & foundations\nBoundary walls & gates\nVilla renovation & extensions\nPergolas, shades & outdoor majlis\nExternal works & road paving\nBuilding maintenance contracts", 'sagefield' ),
		'sagefield_contracting_image'    => 0,
		'sagefield_contracting_btn_text' => __( 'Explore Contracting Services', 'sagefield' ),
		'sagefield_contracting_btn_url'  => '',

		// About.
		'sagefield_about_show'       => true,
		'sagefield_about_eyebrow'    => __( 'About us', 'sagefield' ),
		'sagefield_about_title'      => __( 'Built on solid ground, finished with green', 'sagefield' ),
		'sagefield_about_text'       => __( 'Danat Al Sharq brings contractors, landscape designers and irrigation specialists together. We plan carefully, build with durable materials and choose plants suited to the local climate, so your property looks good on handover day and for years after.', 'sagefield' ),
		'sagefield_about_image'      => 0,
		'sagefield_about_num'        => '15+',
		'sagefield_about_num_label'  => __( 'Years of contracting & landscaping', 'sagefield' ),
		'sagefield_about_list'       => __( "Licensed & insured contractor\nClear, itemised quotations\nIn-house engineers & crews\nMaintenance after handover", 'sagefield' ),
		'sagefield_about_btn_text'   => __( 'Talk to Our Team', 'sagefield' ),
		'sagefield_about_btn_url'    => '#contact',

		// Process.
		'sagefield_process_show'     => true,
		'sagefield_process_eyebrow'  => __( 'How it works', 'sagefield' ),
		'sagefield_process_title'    => __( 'How we deliver your project', 'sagefield' ),
		'sagefield_process_text'     => __( 'Clear stages, agreed timelines and one project manager from survey to handover.', 'sagefield' ),

		// Projects.
		'sagefield_projects_show'    => true,
		'sagefield_projects_eyebrow' => __( 'Recent work', 'sagefield' ),
		'sagefield_projects_title'   => __( 'Projects we are proud of', 'sagefield' ),
		'sagefield_projects_text'    => __( 'A selection of villas, gardens and commercial sites we have built and landscaped.', 'sagefield' ),

		// Testimonials.
		'sagefield_testi_show'       => true,
		'sagefield_testi_eyebrow'    => __( 'Kind words', 'sagefield' ),
		'sagefield_testi_title'      => __( 'Trusted by our clients', 'sagefield' ),

		// FAQ.
		'sagefield_faq_show'         => true,
		'sagefield_faq_eyebrow'      => __( 'Good to know', 'sagefield' ),
		'sagefield_faq_title'        => __( 'Questions, answered', 'sagefield' ),
		'sagefield_faq_text'         => __( 'Still have a question? Call us or send a message and our team will get back to you.', 'sagefield' ),

		// CTA.
		'sagefield_cta_show'         => true,
		'sagefield_cta_title'        => __( 'Planning a new build or landscape project?', 'sagefield' ),
		'sagefield_cta_text'         => __( 'Tell us about your site and we will arrange a free visit and a detailed quotation.', 'sagefield' ),
		'sagefield_cta_btn_text'     => __( 'Request a Quotation', 'sagefield' ),
		'sagefield_cta_btn_url'      => '#contact',

		// Contact.
		'sagefield_contact_show'     => true,
		'sagefield_contact_eyebrow'  => __( 'Contact us', 'sagefield' ),
		'sagefield_contact_title'    => __( 'Let’s talk about your project', 'sagefield' ),
		'sagefield_contact_text'     => __( 'Call, email or send the form — we reply within one business day.', 'sagefield' ),
		'sagefield_form_title'       => __( 'Request a quotation', 'sagefield' ),
		'sagefield_form_text'        => __( 'Share a few details and we will be in touch shortly.', 'sagefield' ),
		'sagefield_form_services'    => __( "Landscape Design\nHardscape & Paving\nIrrigation Systems\nSoftscape & Planting\nGeneral Contracting\nMaintenance Contract\nOther", 'sagefield' ),

		// Footer.
		'sagefield_footer_about'     => __( 'Contracting and landscaping for villas, residential communities and commercial properties.', 'sagefield' ),
		'sagefield_copyright'        => __( '© {year} {site}. All rights reserved.', 'sagefield' ),
	);

	// Repeating items.
	$services = array(
		array( 'pencil', __( 'Landscape Design', 'sagefield' ), __( 'Concept plans, 3D visuals and planting schemes for villas, gardens and commercial sites.', 'sagefield' ) ),
		array( 'home', __( 'General Contracting', 'sagefield' ), __( 'Civil works, boundary walls, renovations and outdoor structures built to specification.', 'sagefield' ) ),
		array( 'stones', __( 'Hardscape & Paving', 'sagefield' ), __( 'Interlock and stone paving, driveways, pathways, kerbs and retaining walls.', 'sagefield' ) ),
		array( 'flower', __( 'Softscape & Planting', 'sagefield' ), __( 'Trees, shrubs, lawns and planters chosen to thrive in the local climate.', 'sagefield' ) ),
		array( 'drop', __( 'Irrigation Systems', 'sagefield' ), __( 'Drip and sprinkler networks with automatic controllers that save water.', 'sagefield' ) ),
		array( 'scissors', __( 'Maintenance Contracts', 'sagefield' ), __( 'Scheduled care for lawns, plants, irrigation and hardscape all year round.', 'sagefield' ) ),
	);
	foreach ( $services as $i => $s ) {
		$n = $i + 1;
		$defaults[ "sagefield_service{$n}_icon" ]  = $s[0];
		$defaults[ "sagefield_service{$n}_title" ] = $s[1];
		$defaults[ "sagefield_service{$n}_text" ]  = $s[2];
		$defaults[ "sagefield_service{$n}_url" ]   = '#contact';
	}

	$stats = array(
		array( '250+', __( 'Projects completed', 'sagefield' ) ),
		array( '100%', __( 'In-house teams', 'sagefield' ) ),
		array( '10+', __( 'Years of experience', 'sagefield' ) ),
	);
	foreach ( $stats as $i => $s ) {
		$n = $i + 1;
		$defaults[ "sagefield_stat{$n}_num" ]   = $s[0];
		$defaults[ "sagefield_stat{$n}_label" ] = $s[1];
	}

	$steps = array(
		array( __( 'Site Visit', 'sagefield' ), __( 'We survey the site and understand your requirements and budget.', 'sagefield' ) ),
		array( __( 'Design & Quote', 'sagefield' ), __( 'You receive drawings, a material schedule and an itemised quotation.', 'sagefield' ) ),
		array( __( 'Build', 'sagefield' ), __( 'Our crews carry out civil, hardscape and landscape works on schedule.', 'sagefield' ) ),
		array( __( 'Handover & Care', 'sagefield' ), __( 'We hand over a finished site and can maintain it under contract.', 'sagefield' ) ),
	);
	foreach ( $steps as $i => $s ) {
		$n = $i + 1;
		$defaults[ "sagefield_step{$n}_title" ] = $s[0];
		$defaults[ "sagefield_step{$n}_text" ]  = $s[1];
	}

	$projects = array(
		array( 'garden', __( 'Villa Landscape', 'sagefield' ), __( 'Private Villa Garden & Majlis Lawn', 'sagefield' ) ),
		array( 'patio', __( 'Hardscape', 'sagefield' ), __( 'Interlock Driveway & Entrance Plaza', 'sagefield' ) ),
		array( 'lawn', __( 'Irrigation', 'sagefield' ), __( 'Community Park Irrigation Network', 'sagefield' ) ),
		array( 'water', __( 'Water Feature', 'sagefield' ), __( 'Courtyard Fountain & Seating', 'sagefield' ) ),
		array( 'about', __( 'Contracting', 'sagefield' ), __( 'Boundary Walls & Pergola Structure', 'sagefield' ) ),
	);
	foreach ( $projects as $i => $p ) {
		$n = $i + 1;
		$defaults[ "sagefield_project{$n}_art" ]   = $p[0];
		$defaults[ "sagefield_project{$n}_cat" ]   = $p[1];
		$defaults[ "sagefield_project{$n}_title" ] = $p[2];
		$defaults[ "sagefield_project{$n}_image" ] = 0;
		$defaults[ "sagefield_project{$n}_url" ]   = '';
	}

	$testis = array(
		array( __( 'They handled the boundary walls, paving and the whole garden as one job. The site was always tidy and they finished on the agreed date.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Villa owner', 'sagefield' ) ),
		array( __( 'Clear quotation, good communication and solid workmanship. The irrigation system has worked perfectly since handover.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Property manager', 'sagefield' ) ),
		array( __( 'Their maintenance team keeps our grounds in excellent condition. Reliable people who respond quickly.', 'sagefield' ), __( 'Client name', 'sagefield' ), __( 'Facilities manager', 'sagefield' ) ),
	);
	foreach ( $testis as $i => $t ) {
		$n = $i + 1;
		$defaults[ "sagefield_testi{$n}_quote" ] = $t[0];
		$defaults[ "sagefield_testi{$n}_name" ]  = $t[1];
		$defaults[ "sagefield_testi{$n}_role" ]  = $t[2];
	}

	$faqs = array(
		array( __( 'Do you handle both construction and landscaping?', 'sagefield' ), __( 'Yes. Civil works, hardscape, softscape and irrigation are all delivered by our own teams under one contract.', 'sagefield' ) ),
		array( __( 'How do you price a project?', 'sagefield' ), __( 'After a free site visit we send an itemised quotation listing materials, quantities and the schedule, so you know exactly what is included.', 'sagefield' ) ),
		array( __( 'How long does a typical project take?', 'sagefield' ), __( 'A villa landscape usually takes three to eight weeks depending on size and civil works. We confirm the programme before work starts.', 'sagefield' ) ),
		array( __( 'Do you offer maintenance after handover?', 'sagefield' ), __( 'Yes. We offer weekly, monthly and annual maintenance contracts covering plants, lawns, irrigation and hardscape.', 'sagefield' ) ),
		array( __( 'Do you work on commercial projects?', 'sagefield' ), __( 'We work on villas, residential communities, offices, hotels and public spaces. Contact us with your drawings or requirements.', 'sagefield' ) ),
	);
	foreach ( $faqs as $i => $f ) {
		$n = $i + 1;
		$defaults[ "sagefield_faq{$n}_q" ] = $f[0];
		$defaults[ "sagefield_faq{$n}_a" ] = $f[1];
	}

	return $defaults;
}

/**
 * Get a theme mod with its registered default.
 *
 * @param string $key Setting id.
 * @return mixed
 */
function sagefield_mod( $key ) {
	// Values set in an Elementor "Sagefield Section" widget win while it renders.
	if ( isset( $GLOBALS['sagefield_override'] ) && array_key_exists( $key, $GLOBALS['sagefield_override'] ) ) {
		return $GLOBALS['sagefield_override'][ $key ];
	}
	$defaults = sagefield_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Number of items in a repeating group (services, steps, ...). An Elementor
 * widget can set any number; otherwise the Customizer's fixed count is used.
 *
 * @param string $group   Group name, e.g. "service".
 * @param int    $default Customizer count.
 * @return int
 */
function sagefield_count( $group, $default ) {
	if ( isset( $GLOBALS['sagefield_counts'][ $group ] ) ) {
		return (int) $GLOBALS['sagefield_counts'][ $group ];
	}
	return $default;
}

/* -------------------------------------------------------------------------
 * Sanitizers
 * ---------------------------------------------------------------------- */

/**
 * Checkbox.
 *
 * @param mixed $v Value.
 */
function sagefield_sanitize_checkbox( $v ) {
	return ( isset( $v ) && ( true === $v || '1' === $v || 1 === $v || 'true' === $v ) );
}

/**
 * Text with limited inline HTML (em, strong, br, span).
 *
 * @param string $v Value.
 */
function sagefield_sanitize_inline_html( $v ) {
	return wp_kses(
		$v,
		array(
			'em'     => array(),
			'strong' => array(),
			'br'     => array(),
			'span'   => array( 'class' => array() ),
		)
	);
}

/**
 * Link: allows absolute URLs, relative paths and #anchors.
 *
 * @param string $v Value.
 */
function sagefield_sanitize_link( $v ) {
	$v = trim( (string) $v );
	if ( '' === $v ) {
		return '';
	}
	if ( 0 === strpos( $v, '#' ) ) {
		return '#' . sanitize_title( substr( $v, 1 ) );
	}
	return esc_url_raw( $v );
}

/**
 * Icon select.
 *
 * @param string $v Value.
 */
function sagefield_sanitize_icon( $v ) {
	return array_key_exists( $v, sagefield_icon_choices() ) ? $v : 'leaf';
}

/**
 * Schema business type.
 *
 * @param string $v Value.
 */
function sagefield_sanitize_business_type( $v ) {
	$allowed = array( 'HomeAndConstructionBusiness', 'LocalBusiness', 'ProfessionalService', 'GeneralContractor' );
	return in_array( $v, $allowed, true ) ? $v : 'HomeAndConstructionBusiness';
}

/* -------------------------------------------------------------------------
 * Registration
 * ---------------------------------------------------------------------- */

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function sagefield_customize_register( $wp_customize ) {
	$d = sagefield_defaults();

	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	// Small helper to register a setting + control in one call.
	$add = function ( $id, $section, $label, $type = 'text', $args = array() ) use ( $wp_customize, $d ) {
		$sanitize = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'html'     => 'sagefield_sanitize_inline_html',
			'link'     => 'sagefield_sanitize_link',
			'url'      => 'esc_url_raw',
			'email'    => 'sanitize_email',
			'checkbox' => 'sagefield_sanitize_checkbox',
			'color'    => 'sanitize_hex_color',
			'image'    => 'absint',
			'icon'     => 'sagefield_sanitize_icon',
			'select'   => 'sanitize_key',
		);
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $d[ $id ] ) ? $d[ $id ] : '',
				'sanitize_callback' => isset( $args['sanitize'] ) ? $args['sanitize'] : $sanitize[ $type ],
				'transport'         => isset( $args['transport'] ) ? $args['transport'] : 'refresh',
			)
		);

		$control = array(
			'label'       => $label,
			'section'     => $section,
			'description' => isset( $args['description'] ) ? $args['description'] : '',
		);

		if ( 'color' === $type ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control ) );
			return;
		}
		if ( 'image' === $type ) {
			$control['mime_type'] = 'image';
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, $control ) );
			return;
		}
		if ( 'icon' === $type ) {
			$control['type']    = 'select';
			$control['choices'] = sagefield_icon_choices();
		} elseif ( 'select' === $type ) {
			$control['type']    = 'select';
			$control['choices'] = $args['choices'];
		} elseif ( 'html' === $type ) {
			$control['type'] = 'text';
		} elseif ( 'link' === $type ) {
			$control['type'] = 'text';
		} else {
			$control['type'] = $type;
		}
		$wp_customize->add_control( $id, $control );
	};

	/* ---------- Brand colors & fonts ---------- */
	$wp_customize->add_section(
		'sagefield_colors',
		array(
			'title'       => __( 'Sagefield: Colors & Fonts', 'sagefield' ),
			'priority'    => 25,
			'description' => __( 'The six brand colors are used across the whole site and are also available in the block editor.', 'sagefield' ),
		)
	);
	$colors = array(
		'sand'   => __( 'Sand (soft backgrounds)', 'sagefield' ),
		'cream'  => __( 'Cream (page background)', 'sagefield' ),
		'olive'  => __( 'Olive (accent)', 'sagefield' ),
		'forest' => __( 'Forest (primary / headings)', 'sagefield' ),
		'moss'   => __( 'Moss (secondary text)', 'sagefield' ),
		'earth'  => __( 'Earth (body text)', 'sagefield' ),
	);
	foreach ( $colors as $slug => $label ) {
		$add( "sagefield_color_{$slug}", 'sagefield_colors', $label, 'color', array( 'transport' => 'postMessage' ) );
	}
	$add( 'sagefield_google_fonts', 'sagefield_colors', __( 'Load Google Fonts (Fraunces + Manrope)', 'sagefield' ), 'checkbox', array( 'description' => __( 'Untick to use fast system fonts (better privacy, no external requests).', 'sagefield' ) ) );

	/* ---------- Header ---------- */
	$wp_customize->add_section( 'sagefield_header', array( 'title' => __( 'Sagefield: Header', 'sagefield' ), 'priority' => 26 ) );
	$add( 'sagefield_topbar', 'sagefield_header', __( 'Show top bar (phone, email, hours)', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_topbar_text', 'sagefield_header', __( 'Top bar message', 'sagefield' ) );
	$add( 'sagefield_header_btn_text', 'sagefield_header', __( 'Header button text', 'sagefield' ), 'text', array( 'description' => __( 'Leave empty to hide the button.', 'sagefield' ) ) );
	$add( 'sagefield_header_btn_url', 'sagefield_header', __( 'Header button link', 'sagefield' ), 'link' );

	/* ---------- Business info ---------- */
	$wp_customize->add_section(
		'sagefield_business',
		array(
			'title'       => __( 'Sagefield: Business Info & Social', 'sagefield' ),
			'priority'    => 27,
			'description' => __( 'Used in the header, footer, contact section, contact form and schema markup.', 'sagefield' ),
		)
	);
	$add( 'sagefield_phone', 'sagefield_business', __( 'Phone', 'sagefield' ) );
	$add( 'sagefield_email', 'sagefield_business', __( 'Public email', 'sagefield' ), 'email' );
	$add( 'sagefield_address', 'sagefield_business', __( 'Address', 'sagefield' ), 'textarea' );
	$add( 'sagefield_hours', 'sagefield_business', __( 'Opening hours', 'sagefield' ) );
	$add( 'sagefield_map', 'sagefield_business', __( 'Show Google Map of the address in the contact section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_form_email', 'sagefield_business', __( 'Send contact form messages to', 'sagefield' ), 'email', array( 'description' => __( 'Defaults to the site admin email.', 'sagefield' ) ) );
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'x' => 'X (Twitter)', 'pinterest' => 'Pinterest' ) as $net => $label ) {
		/* translators: %s: social network name. */
		$add( "sagefield_{$net}", 'sagefield_business', sprintf( __( '%s URL', 'sagefield' ), $label ), 'url' );
	}

	/* ---------- SEO ---------- */
	$wp_customize->add_section(
		'sagefield_seo',
		array(
			'title'       => __( 'Sagefield: SEO', 'sagefield' ),
			'priority'    => 28,
			'description' => __( 'Lightweight built-in SEO. Meta descriptions are skipped automatically when Yoast SEO, Rank Math, SEOPress or AIOSEO is active.', 'sagefield' ),
		)
	);
	$add( 'sagefield_schema', 'sagefield_seo', __( 'Output LocalBusiness schema (JSON-LD)', 'sagefield' ), 'checkbox' );
	$add(
		'sagefield_business_type',
		'sagefield_seo',
		__( 'Schema business type', 'sagefield' ),
		'select',
		array(
			'sanitize' => 'sagefield_sanitize_business_type',
			'choices'  => array(
				'HomeAndConstructionBusiness' => 'HomeAndConstructionBusiness',
				'GeneralContractor'           => 'GeneralContractor',
				'ProfessionalService'         => 'ProfessionalService',
				'LocalBusiness'               => 'LocalBusiness',
			),
		)
	);
	$add( 'sagefield_price_range', 'sagefield_seo', __( 'Price range (e.g. $$)', 'sagefield' ) );
	$add( 'sagefield_service_area', 'sagefield_seo', __( 'Service area (city / country)', 'sagefield' ), 'text', array( 'description' => __( 'For local SEO, e.g. "Doha, Qatar". Replaces {area} in homepage headings and [sagefield_area] in pages, and is added to the schema as areaServed.', 'sagefield' ) ) );
	$add( 'sagefield_meta_desc', 'sagefield_seo', __( 'Output meta description & Open Graph tags', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_breadcrumbs', 'sagefield_seo', __( 'Show breadcrumbs on inner pages', 'sagefield' ), 'checkbox' );

	/* ---------- Homepage panel ---------- */
	$wp_customize->add_panel(
		'sagefield_home',
		array(
			'title'       => __( 'Sagefield: Homepage Sections', 'sagefield' ),
			'priority'    => 29,
			'description' => __( 'Edit the built-in homepage. If your front page is built with Elementor, the Elementor layout is shown instead.', 'sagefield' ),
		)
	);

	// Hero.
	$wp_customize->add_section( 'sagefield_hero', array( 'title' => __( 'Hero', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_hero_show', 'sagefield_hero', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_hero_eyebrow', 'sagefield_hero', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_hero_title', 'sagefield_hero', __( 'Heading', 'sagefield' ), 'html', array( 'description' => __( 'Wrap words in &lt;em&gt;…&lt;/em&gt; to highlight them.', 'sagefield' ) ) );
	$add( 'sagefield_hero_text', 'sagefield_hero', __( 'Text', 'sagefield' ), 'textarea' );
	$add( 'sagefield_hero_btn1_text', 'sagefield_hero', __( 'Primary button text', 'sagefield' ) );
	$add( 'sagefield_hero_btn1_url', 'sagefield_hero', __( 'Primary button link', 'sagefield' ), 'link' );
	$add( 'sagefield_hero_btn2_text', 'sagefield_hero', __( 'Secondary button text', 'sagefield' ) );
	$add( 'sagefield_hero_btn2_url', 'sagefield_hero', __( 'Secondary button link', 'sagefield' ), 'link' );
	$add( 'sagefield_hero_image', 'sagefield_hero', __( 'Hero image', 'sagefield' ), 'image', array( 'description' => __( 'Portrait image, at least 900×1100px.', 'sagefield' ) ) );
	$add( 'sagefield_hero_badge_t', 'sagefield_hero', __( 'Badge title', 'sagefield' ) );
	$add( 'sagefield_hero_badge_s', 'sagefield_hero', __( 'Badge text', 'sagefield' ) );
	$add( 'sagefield_hero_seal', 'sagefield_hero', __( 'Rotating seal text (empty = hidden)', 'sagefield' ) );
	for ( $n = 1; $n <= 3; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_stat{$n}_num", 'sagefield_hero', sprintf( __( 'Stat %d number', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_stat{$n}_label", 'sagefield_hero', sprintf( __( 'Stat %d label', 'sagefield' ), $n ) );
	}

	// Ticker.
	$wp_customize->add_section( 'sagefield_marquee', array( 'title' => __( 'Services Ticker', 'sagefield' ), 'panel' => 'sagefield_home', 'description' => __( 'A scrolling band listing your service titles, shown below the hero.', 'sagefield' ) ) );
	$add( 'sagefield_marquee_show', 'sagefield_marquee', __( 'Show ticker', 'sagefield' ), 'checkbox' );

	// Services.
	$wp_customize->add_section( 'sagefield_services', array( 'title' => __( 'Services', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_services_show', 'sagefield_services', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_services_eyebrow', 'sagefield_services', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_services_title', 'sagefield_services', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_services_text', 'sagefield_services', __( 'Intro text', 'sagefield' ), 'textarea' );
	for ( $n = 1; $n <= 6; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_service{$n}_icon", 'sagefield_services', sprintf( __( 'Service %d icon', 'sagefield' ), $n ), 'icon' );
		/* translators: %d: number. */
		$add( "sagefield_service{$n}_title", 'sagefield_services', sprintf( __( 'Service %d title (empty = hidden)', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_service{$n}_text", 'sagefield_services', sprintf( __( 'Service %d text', 'sagefield' ), $n ), 'textarea' );
		/* translators: %d: number. */
		$add( "sagefield_service{$n}_url", 'sagefield_services', sprintf( __( 'Service %d link', 'sagefield' ), $n ), 'link' );
	}

	// Landscaping & Contracting expertise sections.
	foreach ( array(
		'landscaping' => __( 'Landscaping Section', 'sagefield' ),
		'contracting' => __( 'Contracting Section', 'sagefield' ),
	) as $key => $title ) {
		$sec = 'sagefield_' . $key;
		$wp_customize->add_section( $sec, array( 'title' => $title, 'panel' => 'sagefield_home', 'description' => __( 'Use {area} in the heading to insert your service area (Sagefield: SEO).', 'sagefield' ) ) );
		$add( "{$sec}_show", $sec, __( 'Show section', 'sagefield' ), 'checkbox' );
		$add( "{$sec}_eyebrow", $sec, __( 'Small label', 'sagefield' ) );
		$add( "{$sec}_title", $sec, __( 'Heading', 'sagefield' ), 'html' );
		$add( "{$sec}_text", $sec, __( 'Text', 'sagefield' ), 'textarea' );
		$add( "{$sec}_list", $sec, __( 'Service list (one per line)', 'sagefield' ), 'textarea' );
		$add( "{$sec}_image", $sec, __( 'Image', 'sagefield' ), 'image' );
		$add( "{$sec}_btn_text", $sec, __( 'Button text', 'sagefield' ) );
		$add( "{$sec}_btn_url", $sec, __( 'Button link', 'sagefield' ), 'link', array( 'description' => __( 'Leave empty to link to the matching service page automatically.', 'sagefield' ) ) );
	}

	// About.
	$wp_customize->add_section( 'sagefield_about', array( 'title' => __( 'About', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_about_show', 'sagefield_about', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_about_eyebrow', 'sagefield_about', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_about_title', 'sagefield_about', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_about_text', 'sagefield_about', __( 'Text', 'sagefield' ), 'textarea' );
	$add( 'sagefield_about_image', 'sagefield_about', __( 'Image', 'sagefield' ), 'image' );
	$add( 'sagefield_about_num', 'sagefield_about', __( 'Highlight number', 'sagefield' ) );
	$add( 'sagefield_about_num_label', 'sagefield_about', __( 'Highlight label', 'sagefield' ) );
	$add( 'sagefield_about_list', 'sagefield_about', __( 'Checklist (one item per line)', 'sagefield' ), 'textarea' );
	$add( 'sagefield_about_btn_text', 'sagefield_about', __( 'Button text', 'sagefield' ) );
	$add( 'sagefield_about_btn_url', 'sagefield_about', __( 'Button link', 'sagefield' ), 'link' );

	// Process.
	$wp_customize->add_section( 'sagefield_process', array( 'title' => __( 'Process', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_process_show', 'sagefield_process', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_process_eyebrow', 'sagefield_process', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_process_title', 'sagefield_process', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_process_text', 'sagefield_process', __( 'Intro text', 'sagefield' ), 'textarea' );
	for ( $n = 1; $n <= 4; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_step{$n}_title", 'sagefield_process', sprintf( __( 'Step %d title', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_step{$n}_text", 'sagefield_process', sprintf( __( 'Step %d text', 'sagefield' ), $n ), 'textarea' );
	}

	// Projects.
	$wp_customize->add_section( 'sagefield_projects', array( 'title' => __( 'Projects', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_projects_show', 'sagefield_projects', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_projects_eyebrow', 'sagefield_projects', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_projects_title', 'sagefield_projects', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_projects_text', 'sagefield_projects', __( 'Intro text', 'sagefield' ), 'textarea' );
	for ( $n = 1; $n <= 5; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_project{$n}_image", 'sagefield_projects', sprintf( __( 'Project %d image', 'sagefield' ), $n ), 'image' );
		/* translators: %d: number. */
		$add( "sagefield_project{$n}_cat", 'sagefield_projects', sprintf( __( 'Project %d category', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_project{$n}_title", 'sagefield_projects', sprintf( __( 'Project %d title (empty = hidden)', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_project{$n}_url", 'sagefield_projects', sprintf( __( 'Project %d link (optional)', 'sagefield' ), $n ), 'link' );
	}

	// Testimonials.
	$wp_customize->add_section( 'sagefield_testimonials', array( 'title' => __( 'Testimonials', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_testi_show', 'sagefield_testimonials', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_testi_eyebrow', 'sagefield_testimonials', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_testi_title', 'sagefield_testimonials', __( 'Heading', 'sagefield' ), 'html' );
	for ( $n = 1; $n <= 3; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_testi{$n}_quote", 'sagefield_testimonials', sprintf( __( 'Testimonial %d quote (empty = hidden)', 'sagefield' ), $n ), 'textarea' );
		/* translators: %d: number. */
		$add( "sagefield_testi{$n}_name", 'sagefield_testimonials', sprintf( __( 'Testimonial %d name', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_testi{$n}_role", 'sagefield_testimonials', sprintf( __( 'Testimonial %d role / location', 'sagefield' ), $n ) );
	}

	// FAQ.
	$wp_customize->add_section( 'sagefield_faq', array( 'title' => __( 'FAQ', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_faq_show', 'sagefield_faq', __( 'Show section (also outputs FAQ schema)', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_faq_eyebrow', 'sagefield_faq', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_faq_title', 'sagefield_faq', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_faq_text', 'sagefield_faq', __( 'Intro text', 'sagefield' ), 'textarea' );
	for ( $n = 1; $n <= 5; $n++ ) {
		/* translators: %d: number. */
		$add( "sagefield_faq{$n}_q", 'sagefield_faq', sprintf( __( 'Question %d (empty = hidden)', 'sagefield' ), $n ) );
		/* translators: %d: number. */
		$add( "sagefield_faq{$n}_a", 'sagefield_faq', sprintf( __( 'Answer %d', 'sagefield' ), $n ), 'textarea' );
	}

	// CTA.
	$wp_customize->add_section( 'sagefield_cta', array( 'title' => __( 'Call to Action', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_cta_show', 'sagefield_cta', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_cta_title', 'sagefield_cta', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_cta_text', 'sagefield_cta', __( 'Text', 'sagefield' ), 'textarea' );
	$add( 'sagefield_cta_btn_text', 'sagefield_cta', __( 'Button text', 'sagefield' ) );
	$add( 'sagefield_cta_btn_url', 'sagefield_cta', __( 'Button link', 'sagefield' ), 'link' );

	// Contact.
	$wp_customize->add_section( 'sagefield_contact', array( 'title' => __( 'Contact', 'sagefield' ), 'panel' => 'sagefield_home' ) );
	$add( 'sagefield_contact_show', 'sagefield_contact', __( 'Show section', 'sagefield' ), 'checkbox' );
	$add( 'sagefield_contact_eyebrow', 'sagefield_contact', __( 'Small label', 'sagefield' ) );
	$add( 'sagefield_contact_title', 'sagefield_contact', __( 'Heading', 'sagefield' ), 'html' );
	$add( 'sagefield_contact_text', 'sagefield_contact', __( 'Text', 'sagefield' ), 'textarea' );
	$add( 'sagefield_form_title', 'sagefield_contact', __( 'Form heading', 'sagefield' ) );
	$add( 'sagefield_form_text', 'sagefield_contact', __( 'Form intro', 'sagefield' ), 'textarea' );
	$add( 'sagefield_form_services', 'sagefield_contact', __( 'Form “service” options (one per line, empty = hide field)', 'sagefield' ), 'textarea' );

	/* ---------- Footer ---------- */
	$wp_customize->add_section( 'sagefield_footer', array( 'title' => __( 'Sagefield: Footer', 'sagefield' ), 'priority' => 30 ) );
	$add( 'sagefield_footer_about', 'sagefield_footer', __( 'About text', 'sagefield' ), 'textarea' );
	$add( 'sagefield_copyright', 'sagefield_footer', __( 'Copyright text', 'sagefield' ), 'html', array( 'description' => __( 'Use {year} and {site} as placeholders.', 'sagefield' ) ) );

	/* ---------- Selective refresh (edit pencils + instant preview) ---------- */
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array( 'selector' => '.sf-brand__name', 'render_callback' => function () { bloginfo( 'name' ); } ) );
		$wp_customize->selective_refresh->add_partial( 'blogdescription', array( 'selector' => '.sf-brand__tagline', 'render_callback' => function () { bloginfo( 'description' ); } ) );

		$sections = array( 'hero', 'services', 'landscaping', 'contracting', 'about', 'process', 'projects', 'testimonials', 'faq', 'cta', 'contact' );
		$prefixes = array(
			'hero'         => array( 'sagefield_hero_', 'sagefield_stat' ),
			'services'     => array( 'sagefield_services_', 'sagefield_service' ),
			'about'        => array( 'sagefield_about_' ),
			'process'      => array( 'sagefield_process_', 'sagefield_step' ),
			'projects'     => array( 'sagefield_projects_', 'sagefield_project' ),
			'testimonials' => array( 'sagefield_testi' ),
			'landscaping'  => array( 'sagefield_landscaping_' ),
			'contracting'  => array( 'sagefield_contracting_' ),
			'faq'          => array( 'sagefield_faq' ),
			'cta'          => array( 'sagefield_cta_' ),
			'contact'      => array( 'sagefield_contact_', 'sagefield_form_title', 'sagefield_form_text', 'sagefield_form_services' ),
		);
		foreach ( $sections as $section ) {
			$settings = array();
			foreach ( array_keys( $d ) as $key ) {
				foreach ( $prefixes[ $section ] as $prefix ) {
					if ( 0 === strpos( $key, $prefix ) && substr( $key, -5 ) !== '_show' ) {
						$settings[] = $key;
					}
				}
			}
			$wp_customize->selective_refresh->add_partial(
				'sagefield_section_' . $section,
				array(
					'selector'            => '[data-sf-section="' . $section . '"]',
					'settings'            => array_values( array_unique( $settings ) ),
					'container_inclusive' => true,
					'render_callback'     => function () use ( $section ) {
						get_template_part( 'template-parts/sections/' . $section );
					},
				)
			);
		}
	}
}
add_action( 'customize_register', 'sagefield_customize_register' );

/**
 * Live color preview script.
 */
function sagefield_customize_preview_js() {
	wp_enqueue_script( 'sagefield-customizer', SAGEFIELD_URI . '/assets/js/customizer.js', array( 'customize-preview' ), SAGEFIELD_VERSION, true );
}
add_action( 'customize_preview_init', 'sagefield_customize_preview_js' );

/**
 * Convert hex to "r, g, b".
 *
 * @param string $hex Hex color.
 */
function sagefield_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return '0, 0, 0';
	}
	return hexdec( substr( $hex, 0, 2 ) ) . ', ' . hexdec( substr( $hex, 2, 2 ) ) . ', ' . hexdec( substr( $hex, 4, 2 ) );
}

/**
 * CSS variables generated from the Customizer.
 *
 * @return string
 */
function sagefield_customizer_css() {
	$vars = array();
	foreach ( array( 'sand', 'cream', 'olive', 'forest', 'moss', 'earth' ) as $slug ) {
		$val = sanitize_hex_color( sagefield_mod( "sagefield_color_{$slug}" ) );
		if ( $val ) {
			$vars[] = "--sf-{$slug}: {$val};";
		}
	}
	$css = ':root{' . implode( '', $vars ) . '}';

	// Block editor palette helper classes.
	foreach ( array( 'sand', 'cream', 'olive', 'forest', 'moss', 'earth' ) as $slug ) {
		$css .= ".has-{$slug}-color{color:var(--sf-{$slug})!important}.has-{$slug}-background-color{background-color:var(--sf-{$slug})!important}";
	}

	if ( ! sagefield_mod( 'sagefield_google_fonts' ) ) {
		$css .= ':root{--sf-font-heading:Georgia,"Times New Roman",serif;}';
	}
	return $css;
}
