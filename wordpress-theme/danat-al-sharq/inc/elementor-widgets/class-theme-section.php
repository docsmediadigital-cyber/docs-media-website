<?php
/**
 * Elementor widget: Sagefield Section.
 *
 * Renders any homepage section (hero, services, landscaping, ...) and exposes
 * all of its content as Elementor controls, so the section is edited directly
 * in the Elementor panel. Every control starts with the Customizer value, so
 * a section looks the same until it is changed here. Values set in the widget
 * apply to that widget only.
 *
 * @package Sagefield
 */

namespace Sagefield\Elementor;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Homepage section with full content controls.
 */
class Theme_Section extends Widget_Base {

	public function get_name() {
		return 'sagefield-theme-section';
	}

	public function get_title() {
		return esc_html__( 'Sagefield Section', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-section';
	}

	public function get_categories() {
		return array( 'sagefield' );
	}

	public function get_keywords() {
		return array( 'hero', 'services', 'landscaping', 'contracting', 'about', 'process', 'projects', 'testimonials', 'faq', 'cta', 'contact', 'section' );
	}

	/**
	 * Output depends on site settings and nonces: never cache it.
	 *
	 * @return bool
	 */
	public function is_dynamic_content(): bool {
		return true;
	}

	/**
	 * Field map. Simple field: array( control suffix, type, theme mod key, label ).
	 * Repeater: array( control suffix, 'repeater', group, label, key pattern with {n}, sub-fields, max default ).
	 * Types: text, textarea, html, link, media, icon.
	 *
	 * @return array
	 */
	public static function fields() {
		return array(
			'hero'         => array(
				array( 'eyebrow', 'text', 'sagefield_hero_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_hero_title', __( 'Heading (wrap words in <em></em> to highlight)', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_hero_text', __( 'Text', 'sagefield' ) ),
				array( 'btn1_text', 'text', 'sagefield_hero_btn1_text', __( 'Primary button text', 'sagefield' ) ),
				array( 'btn1_url', 'link', 'sagefield_hero_btn1_url', __( 'Primary button link', 'sagefield' ) ),
				array( 'btn2_text', 'text', 'sagefield_hero_btn2_text', __( 'Secondary button text', 'sagefield' ) ),
				array( 'btn2_url', 'link', 'sagefield_hero_btn2_url', __( 'Secondary button link', 'sagefield' ) ),
				array( 'image', 'media', 'sagefield_hero_image', __( 'Image', 'sagefield' ) ),
				array( 'badge_t', 'text', 'sagefield_hero_badge_t', __( 'Badge title', 'sagefield' ) ),
				array( 'badge_s', 'text', 'sagefield_hero_badge_s', __( 'Badge text', 'sagefield' ) ),
				array( 'seal', 'text', 'sagefield_hero_seal', __( 'Rotating seal text (empty = hidden)', 'sagefield' ) ),
				array( 'stats', 'repeater', 'stat', __( 'Stats', 'sagefield' ), 'sagefield_stat{n}_', array( array( 'num', 'text', __( 'Number', 'sagefield' ) ), array( 'label', 'text', __( 'Label', 'sagefield' ) ) ), 3 ),
			),
			'marquee'      => array(
				array( 'items', 'repeater', 'service', __( 'Ticker items', 'sagefield' ), 'sagefield_service{n}_', array( array( 'title', 'text', __( 'Text', 'sagefield' ) ) ), 6 ),
			),
			'services'     => array(
				array( 'eyebrow', 'text', 'sagefield_services_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_services_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_services_text', __( 'Intro text', 'sagefield' ) ),
				array( 'items', 'repeater', 'service', __( 'Services', 'sagefield' ), 'sagefield_service{n}_', array( array( 'icon', 'icon', __( 'Icon', 'sagefield' ) ), array( 'title', 'text', __( 'Title', 'sagefield' ) ), array( 'text', 'textarea', __( 'Text', 'sagefield' ) ), array( 'url', 'link', __( 'Link', 'sagefield' ) ) ), 6 ),
			),
			'landscaping'  => self::expertise_fields( 'landscaping' ),
			'contracting'  => self::expertise_fields( 'contracting' ),
			'about'        => array(
				array( 'eyebrow', 'text', 'sagefield_about_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_about_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_about_text', __( 'Text', 'sagefield' ) ),
				array( 'image', 'media', 'sagefield_about_image', __( 'Image', 'sagefield' ) ),
				array( 'num', 'text', 'sagefield_about_num', __( 'Highlight number', 'sagefield' ) ),
				array( 'num_label', 'text', 'sagefield_about_num_label', __( 'Highlight label', 'sagefield' ) ),
				array( 'list', 'textarea', 'sagefield_about_list', __( 'Checklist (one item per line)', 'sagefield' ) ),
				array( 'btn_text', 'text', 'sagefield_about_btn_text', __( 'Button text', 'sagefield' ) ),
				array( 'btn_url', 'link', 'sagefield_about_btn_url', __( 'Button link', 'sagefield' ) ),
			),
			'process'      => array(
				array( 'eyebrow', 'text', 'sagefield_process_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_process_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_process_text', __( 'Intro text', 'sagefield' ) ),
				array( 'steps', 'repeater', 'step', __( 'Steps', 'sagefield' ), 'sagefield_step{n}_', array( array( 'title', 'text', __( 'Title', 'sagefield' ) ), array( 'text', 'textarea', __( 'Text', 'sagefield' ) ) ), 4 ),
			),
			'projects'     => array(
				array( 'eyebrow', 'text', 'sagefield_projects_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_projects_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_projects_text', __( 'Intro text', 'sagefield' ) ),
				array( 'items', 'repeater', 'project', __( 'Projects', 'sagefield' ), 'sagefield_project{n}_', array( array( 'image', 'media', __( 'Image', 'sagefield' ) ), array( 'cat', 'text', __( 'Category', 'sagefield' ) ), array( 'title', 'text', __( 'Title', 'sagefield' ) ), array( 'url', 'link', __( 'Link (optional)', 'sagefield' ) ) ), 5 ),
			),
			'testimonials' => array(
				array( 'eyebrow', 'text', 'sagefield_testi_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_testi_title', __( 'Heading', 'sagefield' ) ),
				array( 'items', 'repeater', 'testi', __( 'Testimonials', 'sagefield' ), 'sagefield_testi{n}_', array( array( 'quote', 'textarea', __( 'Quote', 'sagefield' ) ), array( 'name', 'text', __( 'Name', 'sagefield' ) ), array( 'role', 'text', __( 'Role / location', 'sagefield' ) ) ), 3 ),
			),
			'faq'          => array(
				array( 'eyebrow', 'text', 'sagefield_faq_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_faq_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_faq_text', __( 'Intro text', 'sagefield' ) ),
				array( 'items', 'repeater', 'faq', __( 'Questions', 'sagefield' ), 'sagefield_faq{n}_', array( array( 'q', 'text', __( 'Question', 'sagefield' ) ), array( 'a', 'textarea', __( 'Answer', 'sagefield' ) ) ), 5 ),
			),
			'cta'          => array(
				array( 'title', 'html', 'sagefield_cta_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_cta_text', __( 'Text', 'sagefield' ) ),
				array( 'btn_text', 'text', 'sagefield_cta_btn_text', __( 'Button text', 'sagefield' ) ),
				array( 'btn_url', 'link', 'sagefield_cta_btn_url', __( 'Button link', 'sagefield' ) ),
			),
			'contact'      => array(
				array( 'eyebrow', 'text', 'sagefield_contact_eyebrow', __( 'Small label', 'sagefield' ) ),
				array( 'title', 'html', 'sagefield_contact_title', __( 'Heading', 'sagefield' ) ),
				array( 'text', 'textarea', 'sagefield_contact_text', __( 'Text', 'sagefield' ) ),
				array( 'form_title', 'text', 'sagefield_form_title', __( 'Form heading', 'sagefield' ) ),
				array( 'form_text', 'textarea', 'sagefield_form_text', __( 'Form intro', 'sagefield' ) ),
				array( 'form_services', 'textarea', 'sagefield_form_services', __( 'Form “service” options (one per line)', 'sagefield' ) ),
			),
		);
	}

	/**
	 * Fields for the Landscaping / Contracting sections.
	 *
	 * @param string $key Section key.
	 * @return array
	 */
	private static function expertise_fields( $key ) {
		$p = 'sagefield_' . $key . '_';
		return array(
			array( 'eyebrow', 'text', $p . 'eyebrow', __( 'Small label', 'sagefield' ) ),
			array( 'title', 'html', $p . 'title', __( 'Heading ({area} = service area)', 'sagefield' ) ),
			array( 'text', 'textarea', $p . 'text', __( 'Text', 'sagefield' ) ),
			array( 'list', 'textarea', $p . 'list', __( 'Service list (one per line)', 'sagefield' ) ),
			array( 'image', 'media', $p . 'image', __( 'Image', 'sagefield' ) ),
			array( 'btn_text', 'text', $p . 'btn_text', __( 'Button text', 'sagefield' ) ),
			array( 'btn_url', 'link', $p . 'btn_url', __( 'Button link (empty = service page)', 'sagefield' ) ),
		);
	}

	/**
	 * Elementor control for one field type.
	 *
	 * @param string $type    Field type.
	 * @param string $label   Label.
	 * @param mixed  $default Default value.
	 * @return array
	 */
	private static function control( $type, $label, $default ) {
		switch ( $type ) {
			case 'textarea':
			case 'html':
				return array( 'label' => $label, 'type' => Controls_Manager::TEXTAREA, 'rows' => 'html' === $type ? 2 : 4, 'default' => (string) $default, 'label_block' => true );
			case 'media':
				$id = absint( $default );
				return array( 'label' => $label, 'type' => Controls_Manager::MEDIA, 'default' => array( 'id' => $id, 'url' => $id ? (string) wp_get_attachment_image_url( $id, 'large' ) : '' ) );
			case 'icon':
				return array( 'label' => $label, 'type' => Controls_Manager::SELECT, 'options' => sagefield_icon_choices(), 'default' => $default ? $default : 'leaf' );
			case 'link':
				return array( 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => (string) $default, 'placeholder' => '#contact or https://…', 'label_block' => true );
			default:
				return array( 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => (string) $default, 'label_block' => true );
		}
	}

	protected function register_controls() {
		$sections = sagefield_section_choices();

		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Section', 'sagefield' ) ) );
		$this->add_control(
			'section',
			array(
				'label'   => esc_html__( 'Section', 'sagefield' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hero',
				'options' => $sections,
			)
		);
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Edit this section’s content below. Changes apply to this widget only. Use the Style controls under “Advanced” for spacing and background.', 'sagefield' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->end_controls_section();

		foreach ( self::fields() as $section => $fields ) {
			$this->start_controls_section(
				$section . '_content',
				array(
					/* translators: %s: section name. */
					'label'     => sprintf( esc_html__( '%s content', 'sagefield' ), $sections[ $section ] ),
					'condition' => array( 'section' => $section ),
				)
			);

			foreach ( $fields as $f ) {
				$id = $section . '_' . $f[0];

				if ( 'repeater' !== $f[1] ) {
					$this->add_control( $id, self::control( $f[1], $f[3], sagefield_mod( $f[2] ) ) );
					continue;
				}

				// Repeater: sub-fields mapped to numbered theme mods.
				list( , , $group, $label, $pattern, $subs, $max ) = $f;
				$repeater = new Repeater();
				foreach ( $subs as $sub ) {
					$repeater->add_control( $sub[0], self::control( $sub[1], $sub[2], '' ) );
				}
				$defaults = array();
				for ( $n = 1; $n <= $max; $n++ ) {
					$prefix = str_replace( '{n}', $n, $pattern );
					$row    = array();
					$empty  = true;
					foreach ( $subs as $sub ) {
						$value = sagefield_mod( $prefix . $sub[0] );
						if ( 'media' === $sub[1] ) {
							$aid   = absint( $value );
							$value = array( 'id' => $aid, 'url' => $aid ? (string) wp_get_attachment_image_url( $aid, 'large' ) : '' );
						} elseif ( '' !== (string) $value && 'icon' !== $sub[1] && 'url' !== $sub[0] ) {
							$empty = false;
						}
						$row[ $sub[0] ] = $value;
					}
					if ( ! $empty ) {
						$defaults[] = $row;
					}
				}
				$this->add_control(
					$id,
					array(
						'label'       => $label,
						'type'        => Controls_Manager::REPEATER,
						'fields'      => $repeater->get_controls(),
						'default'     => $defaults,
						'title_field' => '{{{ ' . $subs[ 'icon' === $subs[0][1] || 'media' === $subs[0][1] ? 1 : 0 ][0] . ' }}}',
					)
				);
			}

			$this->end_controls_section();
		}
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$section = isset( $s['section'] ) ? $s['section'] : 'hero';
		$all     = self::fields();
		if ( ! isset( $all[ $section ] ) ) {
			return;
		}

		$override = array();
		$counts   = array();
		foreach ( $all[ $section ] as $f ) {
			$id = $section . '_' . $f[0];
			if ( ! array_key_exists( $id, $s ) ) {
				continue;
			}
			if ( 'repeater' !== $f[1] ) {
				$override[ $f[2] ] = self::value( $f[1], $s[ $id ] );
				continue;
			}
			list( , , $group, , $pattern, $subs ) = $f;
			$rows             = is_array( $s[ $id ] ) ? array_values( $s[ $id ] ) : array();
			$counts[ $group ] = count( $rows );
			foreach ( $rows as $i => $row ) {
				$prefix = str_replace( '{n}', $i + 1, $pattern );
				foreach ( $subs as $sub ) {
					$override[ $prefix . $sub[0] ] = self::value( $sub[1], isset( $row[ $sub[0] ] ) ? $row[ $sub[0] ] : '' );
				}
			}
		}

		$prev_override              = isset( $GLOBALS['sagefield_override'] ) ? $GLOBALS['sagefield_override'] : array();
		$prev_counts                = isset( $GLOBALS['sagefield_counts'] ) ? $GLOBALS['sagefield_counts'] : array();
		$GLOBALS['sagefield_override'] = array_merge( $prev_override, $override );
		$GLOBALS['sagefield_counts']   = array_merge( $prev_counts, $counts );

		get_template_part( 'template-parts/sections/' . $section, null, array( 'force' => true ) );

		$GLOBALS['sagefield_override'] = $prev_override;
		$GLOBALS['sagefield_counts']   = $prev_counts;
	}

	/**
	 * Normalise a control value for the templates (sanitised like the Customizer).
	 *
	 * @param string $type  Field type.
	 * @param mixed  $value Value.
	 * @return mixed
	 */
	private static function value( $type, $value ) {
		switch ( $type ) {
			case 'media':
				return is_array( $value ) && ! empty( $value['id'] ) ? absint( $value['id'] ) : 0;
			case 'html':
				return sagefield_sanitize_inline_html( (string) $value );
			case 'link':
				return sagefield_sanitize_link( (string) $value );
			case 'icon':
				return sagefield_sanitize_icon( (string) $value );
			case 'textarea':
				return sanitize_textarea_field( (string) $value );
			default:
				return sanitize_text_field( (string) $value );
		}
	}
}
