<?php
/**
 * Elementor widget: Service Card.
 *
 * @package Sagefield
 */

namespace Sagefield\Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service card with icon, number, title, text and link.
 */
class Service_Card extends Widget_Base {

	public function get_name() {
		return 'sagefield-service-card';
	}

	public function get_title() {
		return esc_html__( 'Service Card', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	public function get_categories() {
		return array( 'sagefield' );
	}

	public function get_keywords() {
		return array( 'service', 'card', 'landscaping', 'feature', 'box' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Content', 'sagefield' ) ) );

		$this->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'sagefield' ),
				'type'    => Controls_Manager::SELECT,
				'options' => sagefield_icon_choices(),
				'default' => 'leaf',
			)
		);
		$this->add_control(
			'number',
			array(
				'label'   => esc_html__( 'Number (optional)', 'sagefield' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '01',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'sagefield' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Garden Design', 'sagefield' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);
		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML tag', 'sagefield' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ),
				'default' => 'h3',
			)
		);
		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'sagefield' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Bespoke plans and 3D concepts shaped around how you want to live outdoors.', 'sagefield' ),
				'dynamic' => array( 'active' => true ),
			)
		);
		$this->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Link text', 'sagefield' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Learn more', 'sagefield' ),
			)
		);
		$this->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link', 'sagefield' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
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
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-card' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'icon_bg',
			array(
				'label'     => esc_html__( 'Icon background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-card__icon' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-card__icon' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-card__title' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typo',
				'label'    => esc_html__( 'Title typography', 'sagefield' ),
				'selector' => '{{WRAPPER}} .sf-card__title',
			)
		);
		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-card__text' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'sagefield' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array( '{{WRAPPER}} .sf-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Border radius', 'sagefield' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}} .sf-card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$tag = in_array( $s['title_tag'], array( 'h2', 'h3', 'h4', 'div' ), true ) ? $s['title_tag'] : 'h3';

		if ( ! empty( $s['link']['url'] ) ) {
			$this->add_link_attributes( 'link', $s['link'] );
		}
		?>
		<article class="sf-card">
			<?php if ( ! empty( $s['number'] ) ) : ?>
				<span class="sf-card__num"><?php echo esc_html( $s['number'] ); ?></span>
			<?php endif; ?>
			<div class="sf-card__icon"><?php sagefield_the_icon( $s['icon'] ); ?></div>
			<?php if ( ! empty( $s['title'] ) ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="sf-card__title"><?php echo esc_html( $s['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>
			<?php if ( ! empty( $s['text'] ) ) : ?>
				<p class="sf-card__text"><?php echo esc_html( $s['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $s['link']['url'] ) && ! empty( $s['link_text'] ) ) : ?>
				<a class="sf-card__link" <?php $this->print_render_attribute_string( 'link' ); ?>><?php echo esc_html( $s['link_text'] ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
			<?php endif; ?>
		</article>
		<?php
	}
}
