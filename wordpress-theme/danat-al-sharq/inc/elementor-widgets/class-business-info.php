<?php
/**
 * Elementor widget: Business Info (phone, email, address, hours, map).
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
 * Contact details pulled from the Customizer, so they stay in sync site-wide.
 */
class Business_Info extends Widget_Base {

	public function get_name() {
		return 'sagefield-business-info';
	}

	public function get_title() {
		return esc_html__( 'Business Contact Info', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-map-pin';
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
		return array( 'contact', 'phone', 'email', 'address', 'map', 'hours' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Show', 'sagefield' ) ) );
		foreach ( array(
			'phone'   => __( 'Phone', 'sagefield' ),
			'email'   => __( 'Email', 'sagefield' ),
			'address' => __( 'Address', 'sagefield' ),
			'hours'   => __( 'Hours', 'sagefield' ),
			'map'     => __( 'Map', 'sagefield' ),
			'social'  => __( 'Social icons', 'sagefield' ),
		) as $key => $label ) {
			$this->add_control(
				'show_' . $key,
				array(
					'label'        => $label,
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => in_array( $key, array( 'map', 'social' ), true ) ? '' : 'yes',
				)
			);
		}
		$this->add_control(
			'note',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Details are edited once in Appearance → Customize → Sagefield: Business Info & Social.', 'sagefield' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		sagefield_render_contact_info(
			array(
				'phone'   => 'yes' === $s['show_phone'],
				'email'   => 'yes' === $s['show_email'],
				'address' => 'yes' === $s['show_address'],
				'hours'   => 'yes' === $s['show_hours'],
				'map'     => 'yes' === $s['show_map'],
			)
		);
		if ( 'yes' === $s['show_social'] ) {
			echo '<div style="margin-top:18px" class="sf-social-wrap">';
			sagefield_social_links();
			echo '</div>';
		}
	}
}
