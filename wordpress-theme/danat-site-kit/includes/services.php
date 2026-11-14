<?php
/**
 * Services: header dropdown menu, Services overview page and six service pages.
 * All built from standard Elementor widgets (Heading, Icon List, Text Editor,
 * Image, Button, Accordion) inside containers.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The six services shown in the header dropdown.
 *
 * @return array slug => array( title, short description, icon, image )
 */
function dk_services() {
	return array(
		'garden-maintenance'              => array( 'Garden Maintenance', 'Scheduled lawn, plant, irrigation and hardscape care for villas, compounds and commercial sites.', 'fas fa-cut', 'project-irrigation.jpg' ),
		'garden-design-landscaping'       => array( 'Garden Design & Landscaping', 'Complete garden design and build: layouts, planting, paving, irrigation and lighting.', 'fas fa-drafting-compass', 'plan-site.jpg' ),
		'indoor-outdoor-plant-services'   => array( 'Indoor & Outdoor Plant Services', 'Plant selection, supply, potting, installation and ongoing care for homes and offices.', 'fas fa-seedling', 'division-landscaping.jpg' ),
		'artificial-grass-installation'   => array( 'Artificial Grass Installation', 'Quality artificial turf on a properly prepared, drained base for lawns, terraces and play areas.', 'fas fa-leaf', 'plan-site.jpg' ),
		'outdoor-lighting-installation'   => array( 'Outdoor Lighting Installation', 'Low-voltage garden, path, facade and feature lighting with timers and safe wiring.', 'fas fa-lightbulb', 'project-pergola.jpg' ),
		'water-feature-installation'      => array( 'Water Feature Installation', 'Fountains, reflection pools, waterfalls and wall features with pumps and filtration.', 'fas fa-water', 'project-paving.jpg' ),
		'decking-installation'            => array( 'Decking Installation', 'Composite and timber decking for terraces, pool surrounds, roofs and garden platforms.', 'fas fa-grip-lines', 'project-paving.jpg' ),
		'ceramic-pots'                    => array( 'Ceramic Pots', 'Glazed and terracotta ceramic pots and planters, supplied, planted and placed for you.', 'fas fa-spa', 'division-landscaping.jpg' ),
		'outdoor-seating-areas'           => array( 'Outdoor Seating Areas', 'Majlis, lounge and dining areas with built-in seating, shade, paving and lighting.', 'fas fa-couch', 'plan-site.jpg' ),
		'pergola-design-installation'     => array( 'Pergola Design & Installation', 'Custom pergolas in timber, aluminium or steel, with shade options and lighting.', 'fas fa-archway', 'project-pergola.jpg' ),
	);
}

/* -------------------------------------------------------------------------
 * Header menu (desktop bar with dropdown + mobile toggle content)
 * ---------------------------------------------------------------------- */

function dk_nav_link( $text, $url, $extra_class = '' ) {
	return dk_w(
		'heading',
		array_merge(
			array( 'title' => $text, 'header_size' => 'div', 'link' => dk_link( $url ), 'title_color' => DK_EARTH, '_css_classes' => trim( 'dk-nav-link ' . $extra_class ), 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' ),
			dk_type( 'typography', DK_HEAD, 18, '600', array( 'ls' => 1.2, 'transform' => 'uppercase', 'lh' => 1 ) )
		)
	);
}

/**
 * "Services" item with its dropdown (a container that opens on hover/focus).
 */
function dk_services_menu() {
	$items = array( array( 'All services', 'fas fa-angle-right', home_url( '/services/' ) ) );
	foreach ( dk_services() as $slug => $s ) {
		$items[] = array( $s[0], 'fas fa-angle-right', home_url( '/' . $slug . '/' ) );
	}
	$list             = dk_list( $items, DK_EARTH, DK_OLIVE, 4, 'traditional', 16, '500' );
	$list['settings'] = array_merge( $list['settings'], array( 'text_color_hover' => DK_OLIVE, 'divider' => 'yes', 'divider_color' => 'rgba(81,72,59,0.12)', 'divider_weight' => dk_px( 1 ) ) );
	return dk_box(
		array(
			dk_nav_link( 'Services', home_url( '/services/' ), 'dk-has-sub' ),
			dk_box(
				array( $list ),
				array(
					'css_classes'           => 'dk-submenu',
					'background_background' => 'classic',
					'background_color'      => '#FFFFFF',
					'padding'               => dk_dim( 14, 20 ),
					'border_border'         => 'solid',
					'border_width'          => dk_dim( 3, 0, 0, 0 ),
					'border_color'          => DK_OLIVE,
					'width'                 => dk_px( 320 ),
				),
				true
			),
		),
		array( 'css_classes' => 'dk-dropdown', 'flex_gap' => dk_gap( 0, 0 ), 'width' => dk_px( 118 ), 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' ),
		true
	);
}

/**
 * Desktop menu items: Home · About · Services ▾ · Contracting · Landscaping · Projects · Contact.
 * Placed directly in the header's right-hand container (before the button).
 *
 * @return array Elements.
 */
function dk_menu_elements() {
	$out = array();
	foreach ( dk_menu_items() as $m ) {
		$out[] = 'Services' === $m[0] ? dk_services_menu() : dk_nav_link( $m[0], $m[1] );
	}
	return $out;
}

/**
 * Mobile menu (Toggle widget content) with the services indented under Services.
 */
function dk_mobile_menu_html() {
	$html = '';
	foreach ( dk_menu_items() as $m ) {
		$html .= '<a href="' . esc_url( $m[1] ) . '">' . esc_html( $m[0] ) . '</a>';
		if ( 'Services' === $m[0] ) {
			foreach ( dk_services() as $slug => $s ) {
				$html .= '<a class="dk-sub" href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $s[0] ) . '</a>';
			}
		}
	}
	return $html . '<a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Get a Quotation →</a>';
}

/* -------------------------------------------------------------------------
 * Pages
 * ---------------------------------------------------------------------- */

/**
 * Services overview page: hero, cards for the six services, two divisions, CTA.
 */
function dk_service_card( $slug, $s ) {
	return dk_col(
		31.5,
		array(
			dk_w(
				'icon-box',
				array_merge(
					array( 'selected_icon' => dk_icon( $s[2] ), 'view' => 'default', 'title_text' => $s[0], 'description_text' => $s[1], 'link' => dk_link( home_url( '/' . $slug . '/' ) ), 'position' => 'top', 'title_size' => 'h2', 'text_align' => 'left', 'primary_color' => DK_OLIVE, 'icon_size' => dk_px( 32 ), 'icon_space' => dk_px( 18 ), 'title_color' => DK_EARTH, 'description_color' => DK_MOSS ),
					dk_type( 'title_typography', DK_HEAD, 26, '600', array( 'lh' => 1.1, 'transform' => 'uppercase' ) ),
					dk_type( 'description_typography', DK_BODY, 16, '400', array( 'lh' => 1.55 ) )
				)
			),
			dk_btns( array( dk_btn( 'View service', home_url( '/' . $slug . '/' ), 'outline' ) ) ),
		),
		array( 'width_tablet' => dk_px( 48, '%' ), 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => dk_dim( 30 ), 'border_border' => 'solid', 'border_width' => dk_dim( 2, 0, 0, 0 ), 'border_color' => DK_EARTH, 'css_classes' => 'dk-division' )
	);
}

function dk_services_overview_data() {
	$cards = array();
	foreach ( dk_services() as $slug => $s ) {
		$cards[] = dk_service_card( $slug, $s );
	}
	return array(
		dk_page_hero( '— Services', 'Our services', 'Garden maintenance and design, plants and ceramic pots, artificial grass, decking, pergolas, seating areas, outdoor lighting and water features, plus our full contracting division. One team, one quotation.' ),
		dk_box(
			array_merge( dk_head( '— Landscaping services', 'What we can do for your outdoor space' ), array( dk_row( $cards, array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 24 ), 'margin' => dk_dim( 16, 0, 0, 0 ) ) ) ) ),
			array( 'background_background' => 'classic', 'background_color' => DK_SAND )
		),
		dk_box(
			array(
				dk_row(
					array(
						dk_col( 48, array( dk_eyebrow( '01 / Contracting' ), dk_h( 'Contracting services', 'h2', 'left', DK_EARTH, 40, 36, 30 ), dk_text( '<p>Civil works, boundary walls, renovation, pergolas, external works and paving, built to drawings and coordinated with our landscaping team.</p>' ), dk_btns( array( dk_btn( 'Contracting services', home_url( '/contracting-services/' ), 'solid' ) ) ) ) ),
						dk_col( 48, array( dk_eyebrow( '02 / Landscaping' ), dk_h( 'Landscaping services', 'h2', 'left', DK_EARTH, 40, 36, 30 ), dk_text( '<p>Landscape design, softscape, hardscape, irrigation and maintenance for villas, compounds and commercial sites across the UAE.</p>' ), dk_btns( array( dk_btn( 'Landscaping services', home_url( '/landscaping-services/' ), 'solid' ) ) ) ) ),
					),
					array( 'flex_gap' => dk_gap( 0, 32 ) )
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
		),
		dk_cta_band( 'Not sure which service you need?', 'Tell us about your site and we will recommend the right mix and send an itemised quotation.' ),
	);
}

/**
 * Content for each service page.
 *
 * @param string $slug Service slug.
 * @return array
 */
function dk_service_content( $slug ) {
	$c = array(
		'garden-maintenance'            => array(
			'intro'    => 'Scheduled garden maintenance across the UAE: lawns, plants, irrigation and hardscape kept healthy and tidy all year.',
			'lead'     => '<p>A garden in the UAE climate needs regular, planned care. Our maintenance teams visit on a fixed schedule, check irrigation, feed and prune plants, look after lawns and keep paths and hardscape clean, so your outdoor space looks right in every season.</p><p>We maintain private villas, residential compounds, offices and hotels, including gardens we did not build ourselves.</p>',
			'included' => array( array( 'Lawn care', 'Mowing, edging, aeration, top-dressing and feeding.' ), array( 'Pruning & hedge trimming', 'Shaping trees, shrubs and hedges at the right time of year.' ), array( 'Irrigation checks', 'Testing zones, cleaning drippers and adjusting timers.' ), array( 'Plant health', 'Fertilising, pest and disease control, replacement planting.' ), array( 'Seasonal planting', 'Refreshing beds and planters with seasonal colour.' ), array( 'Clean-up', 'Leaf and green-waste removal, path and paving cleaning.' ) ),
			'benefits' => array( array( 'Weekly, fortnightly or monthly visits' ), array( 'Same supervised team on every visit' ), array( 'Visit reports and early problem alerts' ), array( 'Annual contracts with fixed pricing' ) ),
			'faqs'     => array( array( 'How often should a garden be maintained?', 'Most villa gardens need a visit every one to two weeks; larger or more formal gardens weekly. We recommend a schedule after a free site visit.' ), array( 'Do you maintain gardens you did not build?', 'Yes. We take over existing gardens and start with a check of plants and irrigation.' ), array( 'Is irrigation included?', 'Irrigation checks and small adjustments are included; repairs and upgrades are quoted separately.' ) ),
		),
		'garden-design-landscaping'     => array(
			'intro'    => 'Garden design and landscaping in the UAE, from the first sketch to planting, paving, irrigation and lighting.',
			'lead'     => '<p>We design gardens around how you use your outdoor space: shade, seating, play, privacy and easy maintenance. You receive a layout plan, planting palette and an itemised quotation before work starts.</p><p>Our own crews then build everything, so the design you approve is the garden you get.</p>',
			'included' => array( array( 'Site survey', 'Levels, soil, drainage, sun and existing services.' ), array( 'Concept & 3D visuals', 'Layout plan and visuals so you can see the result.' ), array( 'Planting design', 'Trees, palms, shrubs and ground cover suited to the climate.' ), array( 'Hardscape', 'Paving, paths, steps, edging and retaining walls.' ), array( 'Irrigation design', 'Drip and sprinkler zones with automatic controllers.' ), array( 'Build & handover', 'Construction by our crews and a walk-through at handover.' ) ),
			'benefits' => array( array( 'Design and build under one contract' ), array( 'Plants chosen for UAE heat and water use' ), array( 'Itemised quotation before work starts' ), array( 'Optional maintenance after handover' ) ),
			'faqs'     => array( array( 'How long does a garden design take?', 'A concept is usually ready within one to two weeks of the site visit, depending on size.' ), array( 'Can you work with my budget?', 'Yes. The itemised quotation lets you adjust scope, materials and planting to your budget.' ), array( 'Do you build the design as well?', 'Yes. Our own crews carry out hardscape, irrigation, planting and lighting.' ) ),
		),
		'indoor-outdoor-plant-services' => array(
			'intro'    => 'Indoor and outdoor plant services: selection, supply, potting, installation and ongoing care for homes and offices.',
			'lead'     => '<p>The right plants make homes, offices, lobbies and terraces feel calmer and more welcoming. We choose plants that suit the light, temperature and air conditioning of each space, supply quality pots and planters, install everything and keep it healthy.</p>',
			'included' => array( array( 'Plant selection', 'Species matched to light, heat and air-conditioning.' ), array( 'Supply & potting', 'Healthy plants, quality pots, soil and drainage layers.' ), array( 'Office & lobby plants', 'Reception, office and corridor planting schemes.' ), array( 'Terrace & balcony planters', 'Heat-tolerant outdoor planters for terraces and balconies.' ), array( 'Plant care visits', 'Watering, cleaning, feeding and pruning on a schedule.' ), array( 'Replacements', 'Tired or damaged plants replaced under contract.' ) ),
			'benefits' => array( array( 'Plants chosen for each room or terrace' ), array( 'Supply, installation and care from one team' ), array( 'Flexible care contracts for offices' ), array( 'Healthy-plant replacement included in contracts' ) ),
			'faqs'     => array( array( 'Which indoor plants suit air-conditioned rooms?', 'Many tropical foliage plants cope well; we recommend species after checking light and temperature on site.' ), array( 'Do you provide plants for offices?', 'Yes, including supply, installation and regular care visits.' ), array( 'Can you look after plants I already have?', 'Yes. We can take over care of existing indoor and outdoor plants.' ) ),
		),
		'artificial-grass-installation' => array(
			'intro'    => 'Artificial grass installation in the UAE: quality turf on a properly prepared, drained base for lawns, terraces, roofs and play areas.',
			'lead'     => '<p>Artificial grass gives a green finish all year without watering or mowing. The result depends on the base: we excavate, level, compact and add a drainage layer before laying and joining the turf, so it stays flat and drains well.</p>',
			'included' => array( array( 'Site preparation', 'Removal of old surface, levelling and compaction.' ), array( 'Sub-base & drainage', 'Crushed stone base and drainage for a flat, dry surface.' ), array( 'Turf supply', 'Choice of pile heights and colours for gardens and play areas.' ), array( 'Installation', 'Cutting, joining and fixing for invisible seams.' ), array( 'Infill & brushing', 'Infill where needed and brushing for a natural look.' ), array( 'Edging', 'Neat edges against paving, planters and walls.' ) ),
			'benefits' => array( array( 'No watering or mowing needed' ), array( 'Properly prepared, drained base' ), array( 'Suitable for villas, roofs and play areas' ), array( 'Combine with real planting and paving' ) ),
			'faqs'     => array( array( 'Does artificial grass get hot in summer?', 'All turf warms in direct sun; lighter colours, shade and a quick rinse help. We advise on the best product for your area.' ), array( 'How long does installation take?', 'Most villa lawns are installed in one to three days after base preparation.' ), array( 'Can it be laid on concrete or a roof?', 'Yes, with the right underlay and drainage detail.' ) ),
		),
		'outdoor-lighting-installation' => array(
			'intro'    => 'Outdoor lighting installation: garden, path, facade and feature lighting that is safe, efficient and easy to control.',
			'lead'     => '<p>Good lighting makes a garden usable after sunset and shows off trees, walls and water features. We design low-voltage lighting schemes, install fittings and cabling safely and set up timers or smart controls.</p>',
			'included' => array( array( 'Lighting design', 'A plan for paths, planting, facades and features.' ), array( 'Path & step lights', 'Safe, glare-free lighting for walkways and steps.' ), array( 'Tree & feature uplights', 'Highlighting trees, palms, walls and sculptures.' ), array( 'Pergola & seating lights', 'Warm lighting for outdoor majlis and dining areas.' ), array( 'Cabling & transformers', 'Low-voltage cabling, junctions and protected transformers.' ), array( 'Timers & controls', 'Timers, sensors or smart controls for easy use.' ) ),
			'benefits' => array( array( 'Energy-efficient LED fittings' ), array( 'Safe low-voltage installation' ), array( 'Coordinated with planting and hardscape' ), array( 'Easy timers or smart control' ) ),
			'faqs'     => array( array( 'Can lighting be added to an existing garden?', 'Yes. We plan cable routes to minimise disturbance to planting and paving.' ), array( 'Is outdoor lighting safe around water?', 'We use suitably rated fittings and low-voltage systems with protected connections.' ), array( 'Can I control the lights from my phone?', 'Smart controllers can be included on request.' ) ),
		),
		'water-feature-installation'    => array(
			'intro'    => 'Water feature installation in the UAE: fountains, reflection pools, waterfalls and wall features built to last.',
			'lead'     => '<p>A water feature brings movement, sound and a cooler feel to a courtyard or garden. We build the structure, waterproofing, pumps, filtration and lighting as one system, coordinated with the surrounding paving and planting.</p>',
			'included' => array( array( 'Design', 'Size, style and placement to suit your space.' ), array( 'Structure & waterproofing', 'Concrete or block structure with a reliable waterproof finish.' ), array( 'Pumps & filtration', 'Correctly sized pumps, filters and pipework.' ), array( 'Finishes', 'Stone, tile or cladding to match your paving and walls.' ), array( 'Feature lighting', 'Underwater and surrounding lights for evening effect.' ), array( 'Servicing', 'Cleaning, water treatment and pump checks under contract.' ) ),
			'benefits' => array( array( 'Built by our own contracting team' ), array( 'Waterproofing and filtration done properly' ), array( 'Matched to your paving and planting' ), array( 'Servicing contracts available' ) ),
			'faqs'     => array( array( 'Do water features use a lot of water?', 'Recirculating systems lose mainly to evaporation; we design to keep top-ups low.' ), array( 'How much maintenance do they need?', 'Regular cleaning and pump checks; we offer servicing contracts.' ), array( 'Can a feature be added to an existing courtyard?', 'Yes. We check levels, power and drainage during the site visit.' ) ),
		),
		'decking-installation'          => array(
			'intro'    => 'Decking installation in the UAE: composite and timber decks for terraces, pool surrounds, roof gardens and garden platforms.',
			'lead'     => '<p>A well-built deck creates a warm, level outdoor floor for seating, dining or lounging by the pool. We design the layout, build a solid, ventilated sub-frame and fix boards with hidden or stainless fixings, using materials that cope with UAE sun and heat.</p><p>Composite decking needs very little maintenance; hardwood gives a natural look and ages to a soft grey.</p>',
			'included' => array( array( 'Design & layout', 'Shape, levels, steps and board direction to suit your space.' ), array( 'Sub-frame', 'Treated timber or aluminium frame on a stable, level base.' ), array( 'Composite decking', 'Low-maintenance boards that resist fading, rot and splinters.' ), array( 'Timber decking', 'Hardwood options for a natural finish.' ), array( 'Steps, edges & skirting', 'Neat fascia boards, steps and edge trims.' ), array( 'Lighting & planters', 'Integrated deck lights and built-in planters on request.' ) ),
			'benefits' => array( array( 'Materials suited to UAE heat and sun' ), array( 'Ventilated frame for a long life' ), array( 'Hidden or stainless-steel fixings' ), array( 'Combined with pergolas, lighting and planting' ) ),
			'faqs'     => array( array( 'Composite or timber decking?', 'Composite needs almost no maintenance and keeps its colour; hardwood looks natural and needs occasional oiling. We show samples of both.' ), array( 'Does decking get hot in summer?', 'All decking warms in direct sun; lighter colours and shade from a pergola or trees keep it comfortable.' ), array( 'Can you build decking around a pool?', 'Yes, with slip-resistant boards and details suited to wet areas.' ) ),
		),
		'ceramic-pots'                  => array(
			'intro'    => 'Ceramic pots and planters in the UAE: glazed and terracotta pots supplied, planted and placed for homes, terraces and offices.',
			'lead'     => '<p>Ceramic pots add colour, texture and focus to entrances, terraces, courtyards and interiors. We help you choose sizes, glazes and shapes that suit your space, then supply, plant and place them with the right soil and drainage.</p>',
			'included' => array( array( 'Pot selection', 'Glazed, terracotta and textured ceramic pots in many sizes and colours.' ), array( 'Planting', 'Plants chosen for each pot and position, indoors or outdoors.' ), array( 'Soil & drainage', 'Quality potting mix, drainage layers and protective feet.' ), array( 'Arrangement', 'Groupings for entrances, terraces, pool decks and lobbies.' ), array( 'Delivery & placement', 'Careful delivery and positioning of heavy pots.' ), array( 'Plant care', 'Optional watering and care visits to keep plants healthy.' ) ),
			'benefits' => array( array( 'Wide choice of glazes and sizes' ), array( 'Supplied, planted and placed in one visit' ), array( 'Correct drainage to protect plants' ), array( 'Care visits available' ) ),
			'faqs'     => array( array( 'Are ceramic pots suitable for outdoor use in the UAE?', 'Yes. Glazed and frost-free ceramic pots handle heat well; we add drainage and feet to protect them.' ), array( 'Can you plant pots I already own?', 'Yes. We can plant and arrange your existing pots too.' ), array( 'Which plants grow well in pots?', 'Many palms, olives, bougainvillea, succulents and foliage plants; we choose by light and position.' ) ),
		),
		'outdoor-seating-areas'         => array(
			'intro'    => 'Outdoor seating areas in the UAE: majlis, lounge and dining spaces with built-in seating, shade, paving and lighting.',
			'lead'     => '<p>An outdoor seating area turns a garden into a place to gather. We design and build complete spaces: a level paved or decked floor, built-in benches or majlis seating, shade from pergolas or planting, lighting and finishing touches, coordinated by one team.</p>',
			'included' => array( array( 'Layout & design', 'Seating plan sized for family use and entertaining.' ), array( 'Built-in seating', 'Masonry or timber benches and outdoor majlis seating.' ), array( 'Flooring', 'Paving, stone or decking laid level with proper drainage.' ), array( 'Shade', 'Pergolas, shade sails or planting for comfort in the heat.' ), array( 'Lighting', 'Warm ambient lighting and power points where needed.' ), array( 'Fire & BBQ areas', 'Fire pits and outdoor kitchen or BBQ counters on request.' ) ),
			'benefits' => array( array( 'Complete space designed and built by one team' ), array( 'Shade planned for UAE summers' ), array( 'Durable outdoor materials' ), array( 'Coordinated with planting and lighting' ) ),
			'faqs'     => array( array( 'Can you build an outdoor majlis?', 'Yes. We build majlis seating with shade, lighting and durable outdoor upholstery options.' ), array( 'How long does a seating area take?', 'Most villa seating areas take one to three weeks, depending on size and finishes.' ), array( 'Can a seating area include a BBQ?', 'Yes. We can add BBQ counters, outdoor kitchens or fire pits.' ) ),
		),
		'pergola-design-installation'   => array(
			'intro'    => 'Pergola design and installation in the UAE: custom timber, aluminium and steel pergolas with shade options and lighting.',
			'lead'     => '<p>A pergola adds shade, structure and a sense of place to terraces, gardens, roofs and pool areas. We design each pergola to your space and style, calculate the structure, and build it on proper footings with the shade and lighting you choose.</p>',
			'included' => array( array( 'Design', 'Size, style and orientation planned for shade and views.' ), array( 'Materials', 'Hardwood, aluminium or powder-coated steel options.' ), array( 'Footings & structure', 'Proper foundations and fixings for a stable, safe structure.' ), array( 'Shade options', 'Louvres, slats, fabric, polycarbonate or climbing plants.' ), array( 'Lighting & fans', 'Integrated lights, power and ceiling fans on request.' ), array( 'Finishing', 'Weather-resistant paints, stains and powder coating.' ) ),
			'benefits' => array( array( 'Custom designed for your space' ), array( 'Built by our own contracting team' ), array( 'Shade options for UAE summers' ), array( 'Combined with decking, seating and lighting' ) ),
			'faqs'     => array( array( 'Which pergola material is best for the UAE?', 'Aluminium and powder-coated steel need the least maintenance; hardwood gives a warm, natural look. We advise based on use and budget.' ), array( 'Do I need permission to build a pergola?', 'Some communities require approval. We prepare drawings to support your application.' ), array( 'Can you add lighting to a pergola?', 'Yes. We can integrate lights, power points and fans.' ) ),
		),
	);
	return $c[ $slug ];
}

/**
 * One service page.
 *
 * @param string $slug Service slug.
 * @return array
 */
function dk_service_detail_data( $slug ) {
	$all = dk_services();
	$s   = $all[ $slug ];
	$c   = dk_service_content( $slug );
	return array(
		dk_page_hero( '— Services', $s[0] . ' in the UAE', $c['intro'], $s[3] ),
		dk_box(
			array( dk_row( array( dk_col( 30, dk_head( '— Overview', $s[0] ) ), dk_col( 66, array( dk_text( $c['lead'], 'left', DK_EARTH, 19 ) ) ) ), array( 'flex_gap' => dk_gap( 0, 16 ) ) ) ),
			array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
		),
		dk_box(
			array_merge( dk_head( '— What’s included', 'What we do' ), array( dk_index( $c['included'] ) ) ),
			array( 'background_background' => 'classic', 'background_color' => DK_SAND )
		),
		dk_box(
			array(
				dk_row(
					array(
						dk_col( 45, array( dk_img( dk_media( $s[3] ), 'dk-frame' ) ), dk_media_first() ),
						dk_col( 50, array_merge( dk_head( '— Why Danat Al Sharq', 'Why clients choose us' ), array( dk_list( $c['benefits'], DK_EARTH, DK_OLIVE, 16, 'traditional', 17, '500' ), dk_btns( array( dk_btn( 'Get a Quotation', home_url( '/contact-us/' ), 'solid' ) ) ) ) ), array( 'flex_justify_content' => 'center' ) ),
					),
					array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 32 ) )
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
		),
		dk_box(
			array_merge(
				dk_head( '— Process', 'How it works', '', 'left', true ),
				array( dk_timeline( array( array( 'Site visit', 'We check the site and your requirements.' ), array( 'Proposal', 'Scope, materials and itemised quotation.' ), array( 'Schedule', 'Agreed start date and programme.' ), array( 'Delivery', 'Work by our own supervised crews.' ), array( 'Aftercare', 'Handover and optional maintenance.' ) ), true ) )
			),
			array( 'background_background' => 'classic', 'background_color' => DK_EARTH )
		),
		dk_faq_box( $c['faqs'], $s[0] . ' FAQs' ),
		dk_cta_band( 'Ask for a ' . strtolower( $s[0] ) . ' quotation', 'Free site visit and an itemised quotation within days.' ),
	);
}

/**
 * Create the Services overview and service pages (only those that do not exist).
 */
function danat_kit_create_service_pages() {
	$pages = array( 'services' => array( 'Services', 'dk_services_overview_data', null, 'Landscaping and contracting services in the UAE: garden maintenance, garden design, plant services, artificial grass, outdoor lighting and water features.' ) );
	foreach ( dk_services() as $slug => $s ) {
		$c              = dk_service_content( $slug );
		$pages[ $slug ] = array( $s[0], 'dk_service_detail_data', $slug, $c['intro'] );
	}
	foreach ( $pages as $slug => $p ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug, 'post_excerpt' => $p[3] ) );
		if ( $id && ! is_wp_error( $id ) ) {
			dk_save( $id, null === $p[2] ? call_user_func( $p[1] ) : call_user_func( $p[1], $p[2] ) );
		}
	}
}

/**
 * 1.3.0: update the live header (menu bar with Services dropdown, mobile menu)
 * and footer menu (Process → Services), keeping every other setting.
 */
function danat_kit_services_menu_migration() {
	$header = danat_kit_part_id( 'header' );
	if ( $header ) {
		$data = danat_kit_decode_layout( get_post_meta( $header, '_elementor_data', true ) );
		if ( is_array( $data ) ) {
			$changed = false;
			$walk    = function ( &$els ) use ( &$walk, &$changed ) {
				foreach ( $els as $i => $el ) {
					$cls = isset( $el['settings']['_css_classes'] ) ? $el['settings']['_css_classes'] : '';
					if ( isset( $el['widgetType'] ) && 'icon-list' === $el['widgetType'] && false !== strpos( $cls, 'dk-menu' ) ) {
						array_splice( $els, $i, 1, dk_menu_elements() );
						$changed = true;
						return $walk( $els );
					}
				}
				foreach ( $els as &$el ) {
					$cls = isset( $el['settings']['_css_classes'] ) ? $el['settings']['_css_classes'] : '';
					if ( isset( $el['widgetType'] ) && 'toggle' === $el['widgetType'] && false !== strpos( $cls, 'dk-mobile-menu' ) ) {
						$el['settings']['tabs'][0]['tab_content'] = dk_mobile_menu_html();
						$changed                                  = true;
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

	$footer = danat_kit_part_id( 'footer' );
	if ( $footer ) {
		$data = danat_kit_decode_layout( get_post_meta( $footer, '_elementor_data', true ) );
		if ( is_array( $data ) ) {
			$changed = false;
			$walk    = function ( &$els ) use ( &$walk, &$changed ) {
				foreach ( $els as &$el ) {
					if ( isset( $el['widgetType'] ) && 'icon-list' === $el['widgetType'] && ! empty( $el['settings']['icon_list'] ) ) {
						foreach ( $el['settings']['icon_list'] as &$item ) {
							if ( isset( $item['text'] ) && 'Process' === $item['text'] ) {
								$item['text'] = 'Services';
								$item['link'] = dk_link( home_url( '/services/' ) );
								$changed      = true;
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
				update_post_meta( $footer, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
				delete_post_meta( $footer, '_elementor_css' );
				dk_clear_autosaves( $footer );
			}
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * CSS for the dropdown and mobile sub-items.
 *
 * @return string
 */
function danat_kit_services_css() {
	return '
.dk-nav-link .elementor-heading-title a{color:inherit;white-space:nowrap}
.dk-nav-link .elementor-heading-title a:hover{color:#89845F}
.dk-dropdown{position:relative;width:auto!important;--width:auto!important;flex:0 0 auto!important}
.dk-has-sub .elementor-heading-title a::after{content:"";display:inline-block;width:7px;height:7px;margin-left:8px;border-right:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(45deg) translateY(-3px)}
.dk-dropdown>.dk-submenu,.dk-dropdown>.e-con-inner>.dk-submenu{position:absolute!important;top:100%;left:-20px;z-index:1000;margin-top:22px;box-shadow:0 18px 40px -20px rgba(81,72,59,.55);opacity:0;visibility:hidden;transform:translateY(8px);transition:opacity .2s,transform .2s,visibility .2s}
.dk-dropdown::after{content:"";position:absolute;left:0;right:0;top:100%;height:24px}
.dk-dropdown:hover>.dk-submenu,.dk-dropdown:focus-within>.dk-submenu,.dk-dropdown:hover>.e-con-inner>.dk-submenu,.dk-dropdown:focus-within>.e-con-inner>.dk-submenu{opacity:1;visibility:visible;transform:none}
.dk-submenu .elementor-icon-list-item a{padding:8px 0}
.dk-submenu .elementor-icon-list-text{white-space:nowrap}
/* Phone/tablet menu: full-width panel under the header bar. */
.dk-mobile-menu .elementor-tab-content{position:fixed!important;left:0!important;right:0!important;top:var(--dk-menu-top,70px);width:auto!important;max-height:calc(100vh - var(--dk-menu-top,70px));max-height:calc(100dvh - var(--dk-menu-top,70px));overflow-y:auto;-webkit-overflow-scrolling:touch;overscroll-behavior:contain;margin:0;padding:8px 20px 22px!important;background:#fff;border:0!important;border-top:1px solid rgba(81,72,59,.12)!important;border-bottom:3px solid #51483B!important;box-shadow:0 24px 40px -24px rgba(81,72,59,.55);z-index:1000}
.dk-mobile-menu .elementor-tab-content a{padding:13px 0;font-size:19px;line-height:1.15;border-bottom:1px solid rgba(81,72,59,.12)}
.dk-mobile-menu .elementor-tab-content a:has(+a.dk-sub){border-bottom:0;padding-bottom:8px}
.dk-mobile-menu .elementor-tab-content a.dk-sub{margin:0 0 0 2px;padding:8px 0 8px 16px;border-bottom:0;border-left:2px solid #E8E1D2;font-family:"Barlow",sans-serif;font-size:15px;line-height:1.3;font-weight:500;text-transform:none;letter-spacing:0;color:#6F7258}
.dk-mobile-menu .elementor-tab-content a.dk-sub:hover,.dk-mobile-menu .elementor-tab-content a.dk-sub:focus{color:#51483B;border-left-color:#89845F}
.dk-mobile-menu .elementor-tab-content a.dk-sub+a:not(.dk-sub){margin-top:8px;border-top:1px solid rgba(81,72,59,.12)}
.dk-mobile-menu .elementor-tab-content a:last-child{margin-top:18px;padding:15px 18px;border:0;background:#89845F;color:#fff;text-align:center;font-size:17px;letter-spacing:1.5px}
.dk-mobile-menu .elementor-tab-content a:last-child:hover{background:#51483B}
@media(min-width:1025px) and (max-width:1300px){
 .danat-site-header .e-con.e-child{--column-gap:14px!important;--gap:0px 14px!important;column-gap:14px!important}
 .danat-site-header .dk-nav-link .elementor-heading-title{font-size:15px!important;letter-spacing:.5px!important}
}
';
}
