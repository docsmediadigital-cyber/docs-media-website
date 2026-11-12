<?php
/**
 * 1.3.5: About Us page (Elementor containers + standard widgets) and menu links.
 *
 * @package DanatSiteKit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * One value card (icon box with a ruled top border).
 */
function dk_value_card( $icon, $title, $text, $width = 23.5 ) {
	return dk_col(
		$width,
		array(
			dk_w(
				'icon-box',
				array_merge(
					array( 'selected_icon' => dk_icon( $icon ), 'view' => 'default', 'title_text' => $title, 'description_text' => $text, 'position' => 'top', 'title_size' => 'h3', 'text_align' => 'left', 'primary_color' => DK_OLIVE, 'icon_size' => dk_px( 30 ), 'icon_space' => dk_px( 16 ), 'title_color' => DK_EARTH, 'description_color' => DK_MOSS ),
					dk_type( 'title_typography', DK_HEAD, 24, '600', array( 'lh' => 1.1, 'transform' => 'uppercase', 'ls' => 0.5 ) ),
					dk_type( 'description_typography', DK_BODY, 16, '400', array( 'lh' => 1.55 ) )
				)
			),
		),
		array( 'width_tablet' => dk_px( 48, '%' ), 'width_mobile' => dk_px( 100, '%' ), 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'padding' => dk_dim( 28 ), 'border_border' => 'solid', 'border_width' => dk_dim( 2, 0, 0, 0 ), 'border_color' => DK_EARTH, 'css_classes' => 'dk-division' )
	);
}

/**
 * About Us page layout.
 */
function dk_about_page_data() {
	$division = function ( $num, $title, $text, $img, $url ) {
		return dk_col(
			48,
			array(
				dk_img( dk_media( $img ), 'dk-division-img' ),
				dk_box(
					array(
						dk_eyebrow( $num ),
						dk_h( $title, 'h3', 'left', DK_EARTH, 34, 30, 28 ),
						dk_text( '<p>' . $text . '</p>', 'left', DK_MOSS, 17 ),
						dk_btns( array( dk_btn( 'Explore ' . strtolower( $title ), $url, 'outline' ) ) ),
					),
					array( 'padding' => dk_dim( 28 ), 'flex_gap' => dk_gap( 0, 0 ) ),
					true
				),
			),
			array( 'width_tablet' => dk_px( 100, '%' ), 'background_background' => 'classic', 'background_color' => '#FFFFFF', 'border_border' => 'solid', 'border_width' => dk_dim( 2, 0, 0, 0 ), 'border_color' => DK_EARTH, 'css_classes' => 'dk-division' )
		);
	};
	$statement = function ( $label, $text ) {
		return dk_col(
			48,
			array( dk_eyebrow( $label, 'left', DK_SAND ), dk_text( '<p>' . $text . '</p>', 'left', DK_CREAM, 21 ) ),
			array( 'width_tablet' => dk_px( 48, '%' ), 'width_mobile' => dk_px( 100, '%' ) )
		);
	};

	return array(
		// 1. Hero.
		dk_page_hero(
			'— About us',
			'Built solid.<br><em>Grown green.</em>',
			'Danat Al Sharq Contracting &amp; Landscaping is one UAE team for building works and outdoor spaces: from foundations, walls and paving to gardens, irrigation and long-term care.',
			'plan-site.jpg'
		),

		// 2. Who we are.
		dk_box(
			array(
				dk_row(
					array(
						dk_col( 44, array( dk_img( dk_media( 'division-landscaping.jpg' ), 'dk-frame' ) ), dk_media_first() ),
						dk_col(
							50,
							array(
								dk_eyebrow( '— Who we are' ),
								dk_h( 'One company that builds and grows' ),
								dk_text( '<p>We bring civil contractors, landscape designers, irrigation technicians and gardeners together in one company. That means one point of contact, one programme and one team responsible for the result, on private villas, residential compounds and commercial sites across the UAE.</p><p>Our name, Danat Al Sharq, means <em>“Pearl of the East”</em>. We treat it as a standard: work that is carefully made, holds its value and still looks right years after handover.</p>', 'left', DK_MOSS, 18 ),
								dk_btns( array( dk_btn( 'Talk to Our Team', home_url( '/contact-us/' ), 'solid' ), dk_btn( 'Our Services', home_url( '/services/' ), 'outline' ) ) ),
							),
							array( 'flex_justify_content' => 'center' )
						),
					),
					array( 'flex_align_items' => 'center', 'flex_gap' => dk_gap( 0, 36 ) )
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
		),

		// 3. Two divisions.
		dk_box(
			array_merge(
				dk_head( '— Two divisions, one team', 'What we do', 'Our contracting and landscaping teams plan together from day one, so walls, levels, drainage, irrigation and planting fit together the first time.' ),
				array(
					dk_row(
						array(
							$division( '01 / Contracting', 'Contracting', 'Civil works, boundary walls, renovation, pergolas, paving and external works, built to drawings and supervised by our own engineers.', 'division-contracting.jpg', home_url( '/contracting-services/' ) ),
							$division( '02 / Landscaping', 'Landscaping', 'Garden design, softscape, hardscape, irrigation, artificial grass, lighting, water features and scheduled maintenance.', 'division-landscaping.jpg', home_url( '/landscaping-services/' ) ),
						),
						array( 'flex_gap' => dk_gap( 0, 24 ), 'margin' => dk_dim( 16, 0, 0, 0 ) )
					),
				)
			),
			array( 'background_background' => 'classic', 'background_color' => DK_SAND )
		),

		// 4. Values.
		dk_box(
			array_merge(
				dk_head( '— What we stand for', 'Our values' ),
				array(
					dk_row(
						array(
							dk_value_card( 'fas fa-handshake', 'Accountability', 'One project manager and one contract for building and landscaping, so there is never a gap between trades.' ),
							dk_value_card( 'fas fa-ruler-combined', 'Craft', 'Work to drawings, tidy sites and details finished properly, from boundary walls to planting beds.' ),
							dk_value_card( 'fas fa-seedling', 'Climate-smart', 'Plants, materials and irrigation chosen for UAE heat, sun and water use.' ),
							dk_value_card( 'fas fa-hard-hat', 'Safety', 'Site safety plans, protective equipment and supervised crews on every project.' ),
						),
						array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 20 ), 'margin' => dk_dim( 16, 0, 0, 0 ) )
					),
				)
			),
			array( 'background_background' => 'classic', 'background_color' => DK_CREAM )
		),

		// 5. Mission & vision.
		dk_box(
			array(
				dk_row(
					array(
						$statement( 'Our mission', 'To deliver building and landscape works under one accountable team, on programme and to the agreed quality.' ),
						$statement( 'Our vision', 'To be the contractor UAE property owners trust for outdoor spaces that last, from the first wall to the last plant.' ),
					),
					array( 'flex_direction_tablet' => 'row', 'flex_gap' => dk_gap( 0, 28 ) )
				),
			),
			array( 'background_background' => 'classic', 'background_color' => DK_EARTH, 'padding' => dk_dim( 72, 24 ), 'padding_mobile' => dk_dim( 48, 16 ) )
		),

		// 6. Why choose us.
		dk_box(
			array_merge(
				dk_head( '— Why clients choose us', 'What working with us is like' ),
				array(
					dk_index(
						array(
							array( 'One accountable team', 'Building and landscaping under one contract and one project manager.' ),
							array( 'Clear, itemised quotations', 'Scope, materials and quantities written down before work starts.' ),
							array( 'Our own supervised crews', 'Experienced teams on site, with daily supervision and tidy working.' ),
							array( 'Built for the UAE climate', 'Heat-tolerant plants, efficient irrigation and durable materials.' ),
							array( 'On programme', 'An agreed schedule with regular progress updates.' ),
							array( 'Care after handover', 'Maintenance plans that keep gardens and outdoor spaces at their best.' ),
						)
					),
				)
			),
			array( 'background_background' => 'classic', 'background_color' => DK_SAND )
		),

		// 7. How we work.
		dk_box(
			array_merge(
				dk_head( '— How we work', 'From first visit to aftercare', '', 'left', true ),
				array( dk_timeline( array( array( 'Site visit', 'We see the site and listen to what you need.' ), array( 'Design & quote', 'Drawings, materials and an itemised quotation.' ), array( 'Build', 'Our crews deliver to the agreed programme.' ), array( 'Handover', 'Walk-through, snag list and care guide.' ), array( 'Aftercare', 'Optional scheduled maintenance.' ) ), true ) )
			),
			array( 'background_background' => 'classic', 'background_color' => DK_EARTH )
		),

		// 8. Call to action.
		dk_cta_band( 'Let’s plan your project', 'Tell us about your villa, compound or commercial site and we will arrange a site visit and an itemised quotation.' ),
	);
}

/**
 * Create the page (once) and point the header/footer "About" links to it.
 */
function danat_kit_about_page_migration() {
	$page = get_page_by_path( 'about-us' );
	if ( ! $page ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'About Us',
				'post_name'    => 'about-us',
				'post_excerpt' => 'Danat Al Sharq Contracting & Landscaping: one UAE team for building works, landscaping, irrigation and garden maintenance.',
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			return false;
		}
		dk_save( $id, dk_about_page_data() );
	}

	$old = home_url( '/#about' );
	$new = home_url( '/about-us/' );
	foreach ( array( 'header', 'footer' ) as $type ) {
		$part = danat_kit_part_id( $type );
		if ( ! $part ) {
			continue;
		}
		$data = danat_kit_decode_layout( get_post_meta( $part, '_elementor_data', true ) );
		if ( ! is_array( $data ) ) {
			continue;
		}
		$changed = false;
		$swap    = function ( &$v ) use ( &$swap, &$changed, $old, $new ) {
			if ( is_array( $v ) ) {
				foreach ( $v as &$x ) {
					$swap( $x );
				}
			} elseif ( is_string( $v ) && false !== strpos( $v, $old ) ) {
				$v       = str_replace( array( $old . '"', $old . '\'', $old ), array( $new . '"', $new . '\'', $new ), $v );
				$changed = true;
			}
		};
		$swap( $data );
		if ( $changed ) {
			update_post_meta( $part, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $part, '_elementor_css' );
			delete_post_meta( $part, '_elementor_element_cache' );
			dk_clear_autosaves( $part );
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}
