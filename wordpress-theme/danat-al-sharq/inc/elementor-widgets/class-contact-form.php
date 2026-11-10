<?php
/**
 * Elementor widget: Contact Form.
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
 * The built-in secure contact form.
 */
class Contact_Form extends Widget_Base {

	public function get_name() {
		return 'sagefield-contact-form';
	}

	public function get_title() {
		return esc_html__( 'Quote / Contact Form', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	/**
	 * Output contains nonces / site settings: never cache it.
	 *
	 * @return bool
	 */
	public function is_dynamic_content(): bool {
		return true;
	}

	public function get_categories() {
		return array( 'sagefield' );
	}

	public function get_keywords() {
		return array( 'contact', 'form', 'quote', 'enquiry' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Form', 'sagefield' ) ) );
		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Heading', 'sagefield' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => sagefield_mod( 'sagefield_form_title' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Intro', 'sagefield' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => sagefield_mod( 'sagefield_form_text' ),
			)
		);
		$this->add_control(
			'button',
			array(
				'label'   => esc_html__( 'Button text', 'sagefield' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Send Message', 'sagefield' ),
			)
		);
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Recipient email and the “service” options are set in Appearance → Customize → Sagefield: Business Info and Homepage Sections → Contact.', 'sagefield' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'style',
			array(
				'label' => esc_html__( 'Box', 'sagefield' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-form-wrap' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-btn' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'sagefield' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( '{{WRAPPER}} .sf-form-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo sagefield_contact_form( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			array(
				'title'  => $s['title'],
				'text'   => $s['text'],
				'button' => $s['button'],
			)
		);
	}
}
