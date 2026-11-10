<?php
/**
 * Elementor & Elementor Pro integration.
 *
 * - Registers all Theme Builder locations (header, footer, single, archive).
 * - Adds a "Sagefield" widget category with custom widgets.
 * - Syncs the theme palette and fonts into Elementor's Global Colors / Fonts once.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Elementor Pro theme locations.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Manager.
 */
function sagefield_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'sagefield_elementor_locations' );

/**
 * Widget category.
 *
 * @param \Elementor\Elements_Manager $elements_manager Manager.
 */
function sagefield_elementor_category( $elements_manager ) {
	$elements_manager->add_category(
		'sagefield',
		array(
			'title' => esc_html__( 'Sagefield', 'sagefield' ),
			'icon'  => 'eicon-leaf',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'sagefield_elementor_category' );

/**
 * Register widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Manager.
 */
function sagefield_elementor_widgets( $widgets_manager ) {
	$dir = SAGEFIELD_DIR . '/inc/elementor-widgets/';
	require_once $dir . 'class-service-card.php';
	require_once $dir . 'class-testimonial.php';
	require_once $dir . 'class-contact-form.php';
	require_once $dir . 'class-business-info.php';
	require_once $dir . 'class-theme-section.php';
	require_once $dir . 'class-nav-menu.php';

	$widgets_manager->register( new \Sagefield\Elementor\Service_Card() );
	$widgets_manager->register( new \Sagefield\Elementor\Testimonial() );
	$widgets_manager->register( new \Sagefield\Elementor\Contact_Form() );
	$widgets_manager->register( new \Sagefield\Elementor\Business_Info() );
	$widgets_manager->register( new \Sagefield\Elementor\Theme_Section() );
	$widgets_manager->register( new \Sagefield\Elementor\Nav_Menu() );
}
add_action( 'elementor/widgets/register', 'sagefield_elementor_widgets' );

/**
 * Make sure theme styles load inside the Elementor editor preview.
 */
function sagefield_elementor_preview_styles() {
	wp_enqueue_style( 'sagefield-style' );
}
add_action( 'elementor/preview/enqueue_styles', 'sagefield_elementor_preview_styles' );

/**
 * Push theme colors and fonts into the active Elementor Kit (once),
 * so Elementor's Global Colors / Global Fonts match the theme.
 *
 * @param bool $force Re-sync even if done before.
 */
function sagefield_elementor_sync_kit( $force = false ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	if ( ! $force && get_option( 'sagefield_elementor_kit_synced' ) ) {
		return;
	}

	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id || ! get_post( $kit_id ) ) {
		return;
	}

	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}

	$settings['system_colors'] = array(
		array( '_id' => 'primary', 'title' => 'Primary', 'color' => sagefield_mod( 'sagefield_color_forest' ) ),
		array( '_id' => 'secondary', 'title' => 'Secondary', 'color' => sagefield_mod( 'sagefield_color_moss' ) ),
		array( '_id' => 'text', 'title' => 'Text', 'color' => sagefield_mod( 'sagefield_color_earth' ) ),
		array( '_id' => 'accent', 'title' => 'Accent', 'color' => sagefield_mod( 'sagefield_color_olive' ) ),
	);
	$settings['custom_colors'] = array(
		array( '_id' => 'sf_sand', 'title' => 'Sand', 'color' => sagefield_mod( 'sagefield_color_sand' ) ),
		array( '_id' => 'sf_cream', 'title' => 'Cream', 'color' => sagefield_mod( 'sagefield_color_cream' ) ),
	);

	$font = function ( $id, $title, $family, $weight ) {
		return array(
			'_id'                    => $id,
			'title'                  => $title,
			'typography_typography'  => 'custom',
			'typography_font_family' => $family,
			'typography_font_weight' => $weight,
		);
	};
	$settings['system_typography'] = array(
		$font( 'primary', 'Primary', 'Fraunces', '500' ),
		$font( 'secondary', 'Secondary', 'Fraunces', '400' ),
		$font( 'text', 'Text', 'Manrope', '400' ),
		$font( 'accent', 'Accent', 'Manrope', '700' ),
	);

	$settings['body_background_background'] = 'classic';
	$settings['body_background_color']      = sagefield_mod( 'sagefield_color_cream' );
	$settings['container_width']            = array( 'unit' => 'px', 'size' => 1240, 'sizes' => array() );

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );
	update_option( 'sagefield_elementor_kit_synced', 1 );

	// Let theme fonts & colors apply to widgets without Elementor's legacy defaults.
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );

	if ( isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}
add_action(
	'elementor/init',
	function () {
		sagefield_elementor_sync_kit();
	}
);
add_action(
	'after_switch_theme',
	function () {
		delete_option( 'sagefield_elementor_kit_synced' );
	}
);

/**
 * Re-sync Elementor globals when brand colors are changed in the Customizer.
 */
add_action(
	'customize_save_after',
	function ( $manager ) {
		foreach ( array_keys( $manager->unsanitized_post_values() ) as $key ) {
			if ( 0 === strpos( $key, 'sagefield_color_' ) ) {
				sagefield_elementor_sync_kit( true );
				return;
			}
		}
	}
);

/**
 * Admin notice recommending Elementor on theme activation.
 */
function sagefield_admin_notice() {
	if ( did_action( 'elementor/loaded' ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard' ), true ) ) {
		return;
	}
	$url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ), 'install-plugin_elementor' );
	printf(
		'<div class="notice notice-info is-dismissible"><p>%1$s <a href="%2$s" class="button button-primary" style="margin-left:8px">%3$s</a></p></div>',
		esc_html__( 'Sagefield works great out of the box and is fully compatible with Elementor. Install Elementor to drag & drop every page and use the Sagefield widgets.', 'sagefield' ),
		esc_url( $url ),
		esc_html__( 'Install Elementor', 'sagefield' )
	);
}
add_action( 'admin_notices', 'sagefield_admin_notice' );
