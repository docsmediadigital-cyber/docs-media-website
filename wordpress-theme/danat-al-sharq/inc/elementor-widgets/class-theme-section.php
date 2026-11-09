<?php
/**
 * Elementor widget: Theme Section.
 *
 * Drop any of the built-in homepage sections into an Elementor layout.
 *
 * @package Sagefield
 */

namespace Sagefield\Elementor;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a Sagefield homepage section.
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
		return array( 'hero', 'services', 'about', 'process', 'projects', 'testimonials', 'cta', 'contact', 'section' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Section', 'sagefield' ) ) );
		$this->add_control(
			'section',
			array(
				'label'   => esc_html__( 'Section', 'sagefield' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hero',
				'options' => sagefield_section_choices(),
			)
		);
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Section text and images are edited in Appearance → Customize → Sagefield: Homepage Sections. Place this widget in a full-width container with no padding for best results.', 'sagefield' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$section = $this->get_settings_for_display( 'section' );
		if ( array_key_exists( $section, sagefield_section_choices() ) ) {
			get_template_part( 'template-parts/sections/' . $section, null, array( 'force' => true ) );
		}
	}
}
