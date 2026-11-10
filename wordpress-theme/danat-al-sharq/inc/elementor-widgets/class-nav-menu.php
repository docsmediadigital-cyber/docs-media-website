<?php
/**
 * Elementor widget: Navigation Menu (free alternative to Elementor Pro's Nav Menu).
 *
 * Shows any WordPress menu horizontally (with a mobile ☰ panel and optional
 * button) or vertically (for footers).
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
 * Menu widget.
 */
class Nav_Menu extends Widget_Base {

	public function get_name() {
		return 'sagefield-nav-menu';
	}

	public function get_title() {
		return esc_html__( 'Navigation Menu', 'sagefield' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_categories() {
		return array( 'sagefield' );
	}

	public function get_keywords() {
		return array( 'menu', 'nav', 'navigation', 'header', 'links' );
	}

	/**
	 * Menus change outside Elementor: never cache.
	 *
	 * @return bool
	 */
	public function is_dynamic_content(): bool {
		return true;
	}

	protected function register_controls() {
		$menus = array( '' => esc_html__( '— Primary menu location —', 'sagefield' ) );
		foreach ( wp_get_nav_menus() as $menu ) {
			$menus[ $menu->term_id ] = $menu->name;
		}

		$this->start_controls_section( 'content', array( 'label' => esc_html__( 'Menu', 'sagefield' ) ) );
		$this->add_control(
			'menu',
			array(
				'label'       => esc_html__( 'Menu', 'sagefield' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => $menus,
				'default'     => '',
				'description' => esc_html__( 'Edit menu items in Appearance → Menus.', 'sagefield' ),
			)
		);
		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'sagefield' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'horizontal' => esc_html__( 'Horizontal (with mobile menu)', 'sagefield' ),
					'vertical'   => esc_html__( 'Vertical list', 'sagefield' ),
				),
				'default' => 'horizontal',
			)
		);
		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'sagefield' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array( 'title' => esc_html__( 'Left', 'sagefield' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'sagefield' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'Right', 'sagefield' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default'   => 'flex-end',
				'selectors' => array( '{{WRAPPER}} .sf-el-nav' => 'justify-content: {{VALUE}};' ),
				'condition' => array( 'layout' => 'horizontal' ),
			)
		);
		$this->add_control(
			'show_button',
			array(
				'label'        => esc_html__( 'Show button', 'sagefield' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => 'horizontal' ),
			)
		);
		$this->add_control(
			'button_text',
			array(
				'label'     => esc_html__( 'Button text', 'sagefield' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Request a Quote', 'sagefield' ),
				'condition' => array( 'layout' => 'horizontal', 'show_button' => 'yes' ),
			)
		);
		$this->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Button link', 'sagefield' ),
				'type'      => Controls_Manager::URL,
				'default'   => array( 'url' => home_url( '/#contact' ) ),
				'condition' => array( 'layout' => 'horizontal', 'show_button' => 'yes' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'style_links', array( 'label' => esc_html__( 'Links', 'sagefield' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'link_typo',
				'selector' => '{{WRAPPER}} .sf-menu a, {{WRAPPER}} .sf-footer-menu a',
			)
		);
		$this->add_control(
			'link_color',
			array(
				'label'     => esc_html__( 'Color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-menu a, {{WRAPPER}} .sf-footer-menu a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'link_hover',
			array(
				'label'     => esc_html__( 'Hover / active color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-menu a:hover, {{WRAPPER}} .sf-menu .current-menu-item > a, {{WRAPPER}} .sf-footer-menu a:hover' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Space between items', 'sagefield' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}} .sf-menu, {{WRAPPER}} .sf-footer-menu' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'style_button', array( 'label' => esc_html__( 'Button & mobile icon', 'sagefield' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'layout' => 'horizontal' ) ) );
		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-header__cta' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Button text color', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-header__cta' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'toggle_bg',
			array(
				'label'     => esc_html__( 'Mobile menu icon background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-menu-toggle' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'panel_bg',
			array(
				'label'     => esc_html__( 'Mobile menu panel background', 'sagefield' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .sf-nav.is-open' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$args = array(
			'container'   => false,
			'fallback_cb' => 'sagefield_menu_fallback',
			'echo'        => false,
		);
		if ( ! empty( $s['menu'] ) ) {
			$args['menu'] = (int) $s['menu'];
		} else {
			$args['theme_location'] = 'primary';
		}

		if ( 'vertical' === $s['layout'] ) {
			$args['menu_class']     = 'sf-footer-menu';
			$args['depth']          = 1;
			$args['theme_location'] = empty( $s['menu'] ) ? 'footer' : '';
			if ( ! empty( $s['menu'] ) || has_nav_menu( 'footer' ) ) {
				echo wp_nav_menu( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				$args['theme_location'] = 'primary';
				echo wp_nav_menu( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			return;
		}

		$nav_id             = 'sf-nav-' . $this->get_id();
		$args['menu_class'] = 'sf-menu';
		$args['depth']      = 3;
		?>
		<div class="sf-el-nav">
			<button class="sf-menu-toggle" type="button" aria-controls="<?php echo esc_attr( $nav_id ); ?>" aria-expanded="false">
				<span></span><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sagefield' ); ?></span>
			</button>
			<nav class="sf-nav" id="<?php echo esc_attr( $nav_id ); ?>" aria-label="<?php esc_attr_e( 'Primary', 'sagefield' ); ?>">
				<?php echo wp_nav_menu( $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php
				if ( 'yes' === $s['show_button'] && ! empty( $s['button_text'] ) ) :
					if ( ! empty( $s['button_link']['url'] ) ) {
						$this->add_link_attributes( 'button', $s['button_link'] );
					}
					?>
					<a class="sf-btn sf-header__cta" <?php $this->print_render_attribute_string( 'button' ); ?>><?php echo esc_html( $s['button_text'] ); ?></a>
				<?php endif; ?>
			</nav>
		</div>
		<?php
	}
}
