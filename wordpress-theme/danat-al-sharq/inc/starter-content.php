<?php
/**
 * Starter pages: SEO-structured "Landscaping Services", "Contracting Services"
 * and "Contact Us" pages, created on request from an admin notice
 * (Appearance → Themes or Dashboard). Nothing is created automatically.
 *
 * Pages use [sagefield_area] so the service area set in
 * Customize → Sagefield: SEO appears throughout the copy.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pages excerpts are used as meta descriptions.
 */
add_action(
	'init',
	function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

/**
 * Starter page definitions.
 *
 * @return array slug => array( title, excerpt, content, template )
 */
function sagefield_starter_pages() {
	$quote = esc_url( home_url( '/contact-us/' ) );

	$landscaping = <<<HTML
<p class="sf-lead">Danat Al Sharq is a landscaping company serving [sagefield_area]. We design, build and maintain gardens and outdoor spaces for private villas, residential communities, offices, hotels and public areas, with one team responsible from the first drawing to long-term care.</p>

<p>Good landscaping adds value to a property, makes outdoor areas usable in every season and reduces water and maintenance costs when it is planned properly. Our landscape designers, irrigation technicians and gardeners work together on every project, so the plants, paving, lighting and irrigation are designed as one system rather than added piece by piece.</p>

<h2>Our landscaping services in [sagefield_area]</h2>

<div class="sf-service-grid">
<div>
<h3>Landscape design &amp; 3D concepts</h3>
<p>Site surveys, concept plans, planting plans and 3D visuals that show exactly how your garden will look before work starts.</p>
</div>
<div>
<h3>Softscape &amp; planting</h3>
<p>Trees, palms, shrubs, hedges, flower beds and ground cover selected for heat tolerance, low water use and year-round appearance.</p>
</div>
<div>
<h3>Natural &amp; artificial grass</h3>
<p>Seeded and turf lawns with proper soil preparation, or high-quality artificial grass for areas that need a green finish with no watering.</p>
</div>
<div>
<h3>Hardscape &amp; paving</h3>
<p>Interlock, natural stone and porcelain paving for driveways, walkways, patios and pool decks, plus kerbs, steps and retaining walls.</p>
</div>
<div>
<h3>Irrigation systems</h3>
<p>Drip and sprinkler irrigation with automatic controllers, zoning and filtration, designed to deliver the right amount of water to every plant.</p>
</div>
<div>
<h3>Garden lighting &amp; water features</h3>
<p>Low-voltage landscape lighting, fountains and water features that make outdoor spaces safe and attractive after sunset.</p>
</div>
<div>
<h3>Pergolas, shades &amp; outdoor seating</h3>
<p>Timber and steel pergolas, shade sails, outdoor majlis areas and built-in seating, coordinated with our contracting team.</p>
</div>
<div>
<h3>Landscape maintenance</h3>
<p>Weekly, monthly or annual maintenance contracts covering mowing, pruning, fertilising, pest control and irrigation checks.</p>
</div>
</div>

<h2>Why choose Danat Al Sharq for landscaping</h2>
<ul>
<li><strong>Design and build under one contract.</strong> One company is responsible for design, civil works, landscaping and irrigation, so there are no gaps between contractors.</li>
<li><strong>Plants that suit the climate.</strong> We specify species that cope with local heat, sun and soil conditions, which keeps replacement costs low.</li>
<li><strong>Water-efficient irrigation.</strong> Drip lines, smart controllers and correct zoning reduce water consumption without stressing the plants.</li>
<li><strong>Clear, itemised quotations.</strong> Every quotation lists materials, quantities and the programme, so you know exactly what is included.</li>
<li><strong>Aftercare you can rely on.</strong> Our maintenance teams keep your garden in the condition it was handed over in.</li>
</ul>

<h2>Landscaping for villas, communities and commercial properties</h2>
<p>For <strong>private villas</strong> we create gardens built around how your family uses the space: shaded seating, play areas, lawns, planters and pool surroundings. For <strong>residential communities and compounds</strong> we deliver streetscapes, parks, play areas and common gardens that stay tidy with planned maintenance. For <strong>commercial and hospitality projects</strong> we work from consultant drawings and specifications, coordinate with the main contractor and hand over with as-built drawings and maintenance schedules.</p>

<h2>Our landscaping process</h2>
<ol>
<li><strong>Site visit:</strong> we measure the site, check soil, levels, drainage and existing services, and discuss your requirements and budget.</li>
<li><strong>Design &amp; quotation:</strong> you receive a layout plan, planting palette, material samples and an itemised quotation.</li>
<li><strong>Construction:</strong> our crews carry out earthworks, hardscape, irrigation, planting and lighting to the agreed programme.</li>
<li><strong>Handover:</strong> we test the irrigation, walk the site with you and explain how to care for your new landscape.</li>
<li><strong>Maintenance:</strong> optional maintenance contracts keep your landscape healthy all year.</li>
</ol>

<h2>Landscaping FAQs</h2>
<details><summary>How much does landscaping cost?</summary><p>The cost depends on the area, the amount of hardscape and the type of plants and irrigation. After a free site visit we provide an itemised quotation so you can adjust the scope to your budget.</p></details>
<details><summary>How long does a villa landscaping project take?</summary><p>Most villa gardens take three to eight weeks on site. Larger projects with significant civil works or pools take longer. We confirm the programme before work starts.</p></details>
<details><summary>Which plants grow best in [sagefield_area]?</summary><p>We recommend heat- and drought-tolerant species suited to local conditions. Your planting plan will list each plant, its size and its water needs.</p></details>
<details><summary>Do you offer landscape maintenance after handover?</summary><p>Yes. We offer weekly, monthly and annual maintenance contracts for gardens, lawns, irrigation systems and hardscape.</p></details>

<div class="sf-callout">
<h2 class="sf-callout__title">Plan your landscaping project</h2>
<p>Tell us about your site in [sagefield_area] and we will arrange a free visit and a detailed quotation.</p>
<p><a class="sf-btn sf-btn--light" href="{$quote}">Request a Quotation</a></p>
</div>
HTML;

	$contracting = <<<HTML
<p class="sf-lead">Danat Al Sharq is a contracting company serving [sagefield_area]. We carry out civil, building and external works for villas, residential compounds and commercial sites, and because we are also landscaping specialists, your building works and outdoor spaces are delivered by one coordinated team.</p>

<p>Whether you are building a new villa, renovating an existing property or developing a commercial site, the quality of the groundwork, structures and finishes decides how well the project performs for years to come. We plan every job carefully, use approved materials and follow safe working practices on site.</p>

<h2>Our contracting services in [sagefield_area]</h2>

<div class="sf-service-grid">
<div>
<h3>Civil works &amp; foundations</h3>
<p>Excavation, levelling, backfilling, foundations, slabs and drainage for new buildings and external areas.</p>
</div>
<div>
<h3>Boundary walls, fencing &amp; gates</h3>
<p>Block and concrete boundary walls, cladding, fencing and gate installation built to approved drawings.</p>
</div>
<div>
<h3>Villa renovation &amp; extensions</h3>
<p>Extensions, annexes, interior and exterior renovation, plastering, painting, tiling and finishing works.</p>
</div>
<div>
<h3>Pergolas, shades &amp; outdoor majlis</h3>
<p>Steel and timber pergolas, car park shades, tensile shade structures and outdoor majlis buildings.</p>
</div>
<div>
<h3>External works &amp; paving</h3>
<p>Interlock and asphalt paving, kerbs, car parking areas, access roads, ramps and pedestrian walkways.</p>
</div>
<div>
<h3>Swimming pool &amp; water feature construction</h3>
<p>Structural works, waterproofing and finishing for pools, fountains and water features, coordinated with our landscape team.</p>
</div>
<div>
<h3>MEP coordination</h3>
<p>Coordination of drainage, electrical, lighting and water supply works so services are ready before finishing and planting.</p>
</div>
<div>
<h3>Building maintenance contracts</h3>
<p>Planned and reactive maintenance for villas, compounds and commercial buildings, including external areas.</p>
</div>
</div>

<h2>Why choose Danat Al Sharq as your contractor</h2>
<ul>
<li><strong>Licensed and insured contractor.</strong> We work to approved drawings and the required permits for every project.</li>
<li><strong>Building and landscaping together.</strong> Civil works, external works and landscaping are planned as one programme, which saves time and cost.</li>
<li><strong>In-house crews and supervision.</strong> Our own engineers, supervisors and workers carry out the job, so quality and safety stay under our control.</li>
<li><strong>Transparent quotations.</strong> Bills of quantities and clear payment stages, with no hidden extras.</li>
<li><strong>Safety first.</strong> Site safety plans, protective equipment and toolbox talks are standard on every site.</li>
</ul>

<h2>Projects we deliver</h2>
<p>We work on <strong>private villas</strong>, from boundary walls and majlis buildings to complete external works; <strong>residential compounds and communities</strong>, including roads, parking, shade structures and common areas; and <strong>commercial, retail and hospitality sites</strong>, where we work as a main contractor or as a specialist subcontractor for external works and landscaping.</p>

<h2>Our contracting process</h2>
<ol>
<li><strong>Enquiry &amp; site survey:</strong> we review your drawings or requirements and inspect the site.</li>
<li><strong>Quotation &amp; programme:</strong> you receive a detailed quotation, bill of quantities and a work programme.</li>
<li><strong>Approvals &amp; mobilisation:</strong> we coordinate the required approvals and mobilise our team and equipment.</li>
<li><strong>Execution &amp; supervision:</strong> works are carried out under daily supervision, with regular progress updates.</li>
<li><strong>Testing &amp; handover:</strong> we complete snagging, hand over the works and provide warranty and maintenance options.</li>
</ol>

<h2>Contracting FAQs</h2>
<details><summary>Do you work from our own drawings?</summary><p>Yes. We can build from your consultant's approved drawings, or prepare drawings and design for smaller works such as boundary walls, pergolas and external areas.</p></details>
<details><summary>Can you handle both construction and landscaping?</summary><p>Yes. Civil works, external works and landscaping are all delivered by our teams, which avoids delays between different contractors.</p></details>
<details><summary>How do you price contracting works?</summary><p>We price from drawings or a site survey and provide a bill of quantities, so each item and its cost is clear.</p></details>
<details><summary>Which areas do you cover?</summary><p>We work across [sagefield_area] and nearby areas. Contact us with your project location to confirm.</p></details>

<div class="sf-callout">
<h2 class="sf-callout__title">Discuss your contracting project</h2>
<p>Send us your drawings or requirements and we will prepare a detailed quotation for your project in [sagefield_area].</p>
<p><a class="sf-btn sf-btn--light" href="{$quote}">Request a Quotation</a></p>
</div>
HTML;

	$contact = <<<HTML
<p>Planning a landscaping or contracting project in [sagefield_area]? Call us, send an email or fill in the form and our team will get back to you within one working day to arrange a free site visit.</p>
HTML;

	return array(
		'landscaping-services' => array(
			'title'    => __( 'Landscaping Services', 'sagefield' ),
			'excerpt'  => __( 'Professional landscaping services in [sagefield_area]: landscape design, planting, paving, irrigation, lighting and maintenance for villas and commercial sites. Free site visit.', 'sagefield' ),
			'content'  => $landscaping,
			'template' => '',
		),
		'contracting-services' => array(
			'title'    => __( 'Contracting Services', 'sagefield' ),
			'excerpt'  => __( 'Contracting company in [sagefield_area] for civil works, boundary walls, villa renovation, pergolas, external works and paving. Building and landscaping under one contract.', 'sagefield' ),
			'content'  => $contracting,
			'template' => '',
		),
		'contact-us'           => array(
			'title'    => __( 'Contact Us', 'sagefield' ),
			'excerpt'  => __( 'Contact Danat Al Sharq for landscaping and contracting quotations in [sagefield_area]. Call, email or send the form for a free site visit.', 'sagefield' ),
			'content'  => $contact,
			'template' => 'page-templates/template-contact.php',
		),
	);
}

/**
 * Pages that do not exist yet.
 *
 * @return array
 */
function sagefield_missing_starter_pages() {
	$missing = array();
	foreach ( sagefield_starter_pages() as $slug => $page ) {
		if ( ! get_page_by_path( $slug ) ) {
			$missing[ $slug ] = $page;
		}
	}
	return $missing;
}

/**
 * Admin notice offering to create the starter pages.
 */
function sagefield_starter_notice() {
	if ( ! current_user_can( 'edit_pages' ) || get_option( 'sagefield_starter_dismissed' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard', 'edit-page' ), true ) ) {
		return;
	}
	if ( isset( $_GET['sf_starter'] ) && 'done' === $_GET['sf_starter'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Starter pages created. Review them under Pages, and set your service area in Appearance → Customize → Sagefield: SEO.', 'sagefield' ) . '</p></div>';
		return;
	}
	$missing = sagefield_missing_starter_pages();
	if ( ! $missing ) {
		return;
	}
	$titles  = implode( ', ', wp_list_pluck( $missing, 'title' ) );
	$create  = wp_nonce_url( admin_url( 'admin-post.php?action=sagefield_starter&do=create' ), 'sagefield_starter' );
	$dismiss = wp_nonce_url( admin_url( 'admin-post.php?action=sagefield_starter&do=dismiss' ), 'sagefield_starter' );
	printf(
		'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a> <a class="button" href="%5$s">%6$s</a></p></div>',
		esc_html__( 'Add SEO-ready service pages?', 'sagefield' ),
		/* translators: %s: list of page titles. */
		esc_html( sprintf( __( 'Creates: %s, with headings, service descriptions, FAQs and meta descriptions. A main menu is added if you have none.', 'sagefield' ), $titles ) ),
		esc_url( $create ),
		esc_html__( 'Create pages', 'sagefield' ),
		esc_url( $dismiss ),
		esc_html__( 'No thanks', 'sagefield' )
	);
}
add_action( 'admin_notices', 'sagefield_starter_notice' );

/**
 * Create pages (and a primary menu when none is assigned).
 */
function sagefield_handle_starter() {
	if ( ! current_user_can( 'edit_pages' ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_GET['_wpnonce'] ) ), 'sagefield_starter' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'sagefield' ) );
	}
	$do = isset( $_GET['do'] ) ? sanitize_key( wp_unslash( $_GET['do'] ) ) : '';

	if ( 'dismiss' === $do ) {
		update_option( 'sagefield_starter_dismissed', 1 );
		wp_safe_redirect( admin_url( 'themes.php' ) );
		exit;
	}

	sagefield_run_starter();

	update_option( 'sagefield_starter_dismissed', 1 );
	wp_safe_redirect( admin_url( 'edit.php?post_type=page&sf_starter=done' ) );
	exit;
}
add_action( 'admin_post_sagefield_starter', 'sagefield_handle_starter' );

/**
 * Build a main menu: Home, Landscaping, Contracting, Projects, FAQ, Contact.
 */
function sagefield_create_primary_menu() {
	$name    = __( 'Main Menu', 'sagefield' );
	$menu    = wp_get_nav_menu_object( $name );
	$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	if ( ! $menu ) {
		$add_custom = function ( $title, $url ) use ( $menu_id ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
		};
		$add_page = function ( $slug, $label ) use ( $menu_id ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $label, 'menu-item-object-id' => $page->ID, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
			}
		};
		$add_custom( __( 'Home', 'sagefield' ), home_url( '/' ) );
		$add_page( 'landscaping-services', __( 'Landscaping', 'sagefield' ) );
		$add_page( 'contracting-services', __( 'Contracting', 'sagefield' ) );
		$add_custom( __( 'Projects', 'sagefield' ), home_url( '/#projects' ) );
		$add_custom( __( 'FAQ', 'sagefield' ), home_url( '/#faq' ) );
		$add_page( 'contact-us', __( 'Contact', 'sagefield' ) );
	}

	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/* -------------------------------------------------------------------------
 * Elementor-ready page builder
 * ---------------------------------------------------------------------- */

/**
 * Is Elementor loaded?
 *
 * @return bool
 */
function sagefield_elementor_active() {
	return did_action( 'elementor/loaded' ) && defined( 'ELEMENTOR_VERSION' );
}

/**
 * Random Elementor element ID.
 *
 * @return string
 */
function sagefield_el_id() {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

/**
 * Elementor widget element.
 *
 * @param string $type     Widget type.
 * @param array  $settings Settings.
 * @return array
 */
function sagefield_el_widget( $type, $settings ) {
	return array(
		'id'         => sagefield_el_id(),
		'elType'     => 'widget',
		'widgetType' => $type,
		'settings'   => $settings,
		'elements'   => array(),
	);
}

/**
 * Elementor section with one full-width column.
 *
 * @param array $widgets  Widgets.
 * @param array $settings Section settings.
 * @return array
 */
function sagefield_el_section( $widgets, $settings = array() ) {
	$zero = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	return array(
		'id'       => sagefield_el_id(),
		'elType'   => 'section',
		'settings' => $settings,
		'elements' => array(
			array(
				'id'       => sagefield_el_id(),
				'elType'   => 'column',
				'settings' => array( '_column_size' => 100, 'padding' => $zero ),
				'elements' => $widgets,
				'isInner'  => false,
			),
		),
		'isInner'  => false,
	);
}

/**
 * Homepage as Elementor data: one "Sagefield Section" widget per theme section.
 *
 * @return array
 */
function sagefield_home_elementor_data() {
	$data = array();
	foreach ( array_keys( sagefield_section_choices() ) as $key ) {
		$data[] = sagefield_el_section(
			array( sagefield_el_widget( 'sagefield-theme-section', array( 'section' => $key ) ) ),
			array( 'layout' => 'full_width', 'gap' => 'no', 'css_classes' => 'sf-el-section' )
		);
	}
	return $data;
}

/**
 * Service page as Elementor data: page header, then one heading +
 * text editor per H2 part of the HTML content.
 *
 * @param string $title   Title.
 * @param string $excerpt Intro.
 * @param string $html    Page HTML.
 * @return array
 */
function sagefield_page_elementor_data( $title, $excerpt, $html ) {
	$pad   = function ( $top, $bottom ) {
		return array( 'unit' => 'px', 'top' => (string) $top, 'right' => '16', 'bottom' => (string) $bottom, 'left' => '16', 'isLinked' => false );
	};
	$boxed = function ( $top, $bottom, $extra = array() ) use ( $pad ) {
		return array_merge(
			array(
				'layout'        => 'boxed',
				'content_width' => array( 'unit' => 'px', 'size' => 880, 'sizes' => array() ),
				'gap'           => 'no',
				'padding'       => $pad( $top, $bottom ),
			),
			$extra
		);
	};

	$data   = array();
	$data[] = sagefield_el_section(
		array(
			sagefield_el_widget( 'heading', array( 'title' => $title, 'header_size' => 'h1' ) ),
			sagefield_el_widget( 'text-editor', array( 'editor' => '<p>' . $excerpt . '</p>' ) ),
		),
		$boxed( 72, 56, array( 'background_background' => 'classic', 'background_color' => sagefield_mod( 'sagefield_color_sand' ), 'content_width' => array( 'unit' => 'px', 'size' => 1240, 'sizes' => array() ) ) )
	);

	$parts = preg_split( '#^<h2>(.*?)</h2>\s*$#m', trim( $html ), -1, PREG_SPLIT_DELIM_CAPTURE );
	$intro = array_shift( $parts );
	if ( trim( $intro ) ) {
		$data[] = sagefield_el_section( array( sagefield_el_widget( 'text-editor', array( 'editor' => trim( $intro ), '_css_classes' => 'sf-entry' ) ) ), $boxed( 56, 0 ) );
	}
	for ( $i = 0; $i < count( $parts ); $i += 2 ) {
		$heading = $parts[ $i ];
		$body    = isset( $parts[ $i + 1 ] ) ? trim( $parts[ $i + 1 ] ) : '';
		$widgets = array( sagefield_el_widget( 'heading', array( 'title' => do_shortcode( $heading ), 'header_size' => 'h2' ) ) );
		if ( $body ) {
			$widgets[] = sagefield_el_widget( 'text-editor', array( 'editor' => $body, '_css_classes' => 'sf-entry' ) );
		}
		$data[] = sagefield_el_section( $widgets, $boxed( 40, $i + 2 >= count( $parts ) ? 80 : 0 ) );
	}
	return $data;
}

/**
 * Contact page as Elementor data: page header, contact section, call to action.
 *
 * @param string $title   Title.
 * @param string $excerpt Intro.
 * @return array
 */
function sagefield_contact_elementor_data( $title, $excerpt ) {
	$full = array( 'layout' => 'full_width', 'gap' => 'no', 'css_classes' => 'sf-el-section' );
	return array(
		sagefield_el_section(
			array(
				sagefield_el_widget( 'heading', array( 'title' => $title, 'header_size' => 'h1' ) ),
				sagefield_el_widget( 'text-editor', array( 'editor' => '<p>' . $excerpt . '</p>' ) ),
			),
			array(
				'layout'                => 'boxed',
				'content_width'         => array( 'unit' => 'px', 'size' => 1240, 'sizes' => array() ),
				'gap'                   => 'no',
				'padding'               => array( 'unit' => 'px', 'top' => '72', 'right' => '16', 'bottom' => '56', 'left' => '16', 'isLinked' => false ),
				'background_background' => 'classic',
				'background_color'      => sagefield_mod( 'sagefield_color_sand' ),
			)
		),
		sagefield_el_section( array( sagefield_el_widget( 'sagefield-theme-section', array( 'section' => 'contact' ) ) ), $full ),
		sagefield_el_section( array( sagefield_el_widget( 'sagefield-theme-section', array( 'section' => 'cta' ) ) ), array_merge( $full, array( 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '96', 'left' => '0', 'isLinked' => false ) ) ) ),
	);
}

/**
 * Store Elementor data on a page.
 *
 * @param int   $id   Page ID.
 * @param array $data Elementor elements.
 */
function sagefield_save_elementor( $id, $data ) {
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
}

/**
 * Create the Home page and the service pages (Elementor-ready when Elementor
 * is active), set Home as the front page on a fresh site, and add the menu.
 */
function sagefield_run_starter() {
	$elementor = sagefield_elementor_active();

	foreach ( sagefield_missing_starter_pages() as $slug => $page ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_excerpt' => $page['excerpt'],
				'post_content' => $page['content'],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		if ( $elementor && 'contact-us' === $slug ) {
			sagefield_save_elementor( $id, sagefield_contact_elementor_data( $page['title'], $page['excerpt'] ) );
		} elseif ( $page['template'] ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		} elseif ( $elementor ) {
			sagefield_save_elementor( $id, sagefield_page_elementor_data( $page['title'], $page['excerpt'], $page['content'] ) );
		}
	}

	// Home page: the theme sections, as Elementor widgets when Elementor is active.
	if ( ! get_page_by_path( 'home' ) && 'posts' === get_option( 'show_on_front' ) && ! get_option( 'page_on_front' ) ) {
		$home = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => __( 'Home', 'sagefield' ),
				'post_name'   => 'home',
			)
		);
		if ( $home && ! is_wp_error( $home ) ) {
			if ( $elementor ) {
				sagefield_save_elementor( $home, sagefield_home_elementor_data() );
			}
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
		}
	}

	if ( ! has_nav_menu( 'primary' ) ) {
		sagefield_create_primary_menu();
	}
	update_option( 'sagefield_starter_done', 1 );
	update_option( 'sagefield_starter_dismissed', 1 );
}

/**
 * On a fresh site (no published pages yet), build the starter content
 * automatically the first time the theme loads after activation.
 */
add_action(
	'after_switch_theme',
	function () {
		if ( get_option( 'sagefield_starter_done' ) ) {
			return;
		}
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( ! $pages ) {
			sagefield_run_starter();
		}
	}
);
