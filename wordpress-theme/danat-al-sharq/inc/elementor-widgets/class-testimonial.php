<?php
/**
 * Elementor widget: Testimonial.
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
 * Testimonial card with star rating.
 */
class Testimonial extends Widget_Base {

	public function get_name() {
		return 'sagefield-testimonial';
	}

	public function get_title() {
		return esc_html__( 'Testimonial Card', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	public function get_categories() {
		return array( 'sagefield' );
	}

	public function get_keywords() {
		return array( 'testimonial', 'review', 'quote', 'rating' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'sagefield' ) ) );
		$this->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'sagefield' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 6,
				'default' => esc_html__( 'They turned our bare, sloping yard into the calmest place we know.', 'sagefield' ),
			)
		);
		$this->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Name', 'sagefield' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Emma R.',
			)
		);
		$this->add_control(
			'role',
			array(
				'label'   => esc_html__( 'Role / location', 'sagefield' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Homeowner', 'sagefield' ),
			)
		);
		$this->add_control(
			'photo',
			array(
				'label' => esc_html__( 'Photo (optional)', 'sagefield' ),
				'type'  => Controls_Manager::MEDIA,
			)
		);
		$this->add_control(
			'rating',
			array(
				'label'   => esc_html__( 'Stars', 'sagefield' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 0,
				'max'     => 5,
				'default' => 5,
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'style',
			array(
				'label' => esc_html__( 'Card', 'sagefield' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-quote' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'quote_color',
			array(
				'label'     => esc_html__( 'Quote color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-quote blockquote' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'star_color',
			array(
				'label'     => esc_html__( 'Star color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-quote__stars' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		sagefield_render_testimonial( $s['quote'], $s['name'], $s['role'], (int) $s['rating'], ! empty( $s['photo']['id'] ) ? (int) $s['photo']['id'] : 0 );
	}
}
