<?php
/**
 * Elementor header & footer ("Site Parts") without Elementor Pro.
 *
 * Appearance → Header & Footer lists the parts. Each is edited with the normal
 * Elementor editor. The published part of type "header" replaces the theme
 * header on every page; the "footer" part replaces the theme footer. Delete or
 * unpublish a part to fall back to the built-in theme header/footer.
 * Elementor Pro Theme Builder locations take priority when used.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the post type.
 */
function sagefield_register_site_parts() {
	register_post_type(
		'sf_site_part',
		array(
			'labels'              => array(
				'name'          => __( 'Header & Footer', 'sagefield' ),
				'singular_name' => __( 'Site Part', 'sagefield' ),
				'add_new_item'  => __( 'Add header or footer', 'sagefield' ),
				'edit_item'     => __( 'Edit site part', 'sagefield' ),
				'menu_name'     => __( 'Header & Footer', 'sagefield' ),
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'show_in_nav_menus'   => false,
			'show_ui'             => true,
			'show_in_menu'        => 'themes.php',
			'show_in_rest'        => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => true,
			'supports'            => array( 'title', 'editor', 'elementor', 'revisions' ),
			'capability_type'     => 'page',
		)
	);
	register_post_meta(
		'sf_site_part',
		'_sf_part_type',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_theme_options' );
			},
		)
	);
}
add_action( 'init', 'sagefield_register_site_parts' );

/**
 * Part type selector (Header / Footer) on the edit screen.
 */
add_action(
	'add_meta_boxes_sf_site_part',
	function () {
		add_meta_box(
			'sf_part_type',
			__( 'Use as', 'sagefield' ),
			function ( $post ) {
				$type = get_post_meta( $post->ID, '_sf_part_type', true );
				wp_nonce_field( 'sf_part_type', 'sf_part_type_nonce' );
				echo '<select name="sf_part_type" style="width:100%">';
				foreach ( array( 'header' => __( 'Site header', 'sagefield' ), 'footer' => __( 'Site footer', 'sagefield' ) ) as $k => $label ) {
					printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $type, $k, false ), esc_html( $label ) );
				}
				echo '</select><p class="description">' . esc_html__( 'The newest published part of each type is shown on every page.', 'sagefield' ) . '</p>';
			},
			'sf_site_part',
			'side'
		);
	}
);
add_action(
	'save_post_sf_site_part',
	function ( $post_id ) {
		if ( ! isset( $_POST['sf_part_type_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['sf_part_type_nonce'] ) ), 'sf_part_type' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$type = isset( $_POST['sf_part_type'] ) ? sanitize_key( wp_unslash( $_POST['sf_part_type'] ) ) : 'header';
		update_post_meta( $post_id, '_sf_part_type', in_array( $type, array( 'header', 'footer' ), true ) ? $type : 'header' );
	}
);

/**
 * "Type" column in the list.
 */
add_filter(
	'manage_sf_site_part_posts_columns',
	function ( $cols ) {
		$cols['sf_type'] = __( 'Used as', 'sagefield' );
		return $cols;
	}
);
add_action(
	'manage_sf_site_part_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'sf_type' === $col ) {
			echo esc_html( 'footer' === get_post_meta( $post_id, '_sf_part_type', true ) ? __( 'Footer', 'sagefield' ) : __( 'Header', 'sagefield' ) );
		}
	},
	10,
	2
);

/**
 * Site parts are only viewable by editors (for the Elementor preview).
 */
add_action(
	'template_redirect',
	function () {
		if ( is_singular( 'sf_site_part' ) && ! current_user_can( 'edit_posts' ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
		}
	}
);

/**
 * Minimal template for editing/previewing a part (no theme header/footer).
 */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_singular( 'sf_site_part' ) ) {
			$part = SAGEFIELD_DIR . '/template-parts/site-part-preview.php';
			if ( file_exists( $part ) ) {
				return $part;
			}
		}
		return $template;
	}
);

/**
 * Published part of a type built with Elementor.
 *
 * @param string $type header|footer.
 * @return int Post ID or 0.
 */
function sagefield_site_part_id( $type ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'sf_site_part',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'fields'         => 'ids',
			'meta_key'       => '_sf_part_type', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_key
			'meta_value'     => $type, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_query_meta_value
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Render a part. Returns true when a part was printed.
 *
 * @param string $type header|footer.
 * @return bool
 */
function sagefield_render_site_part( $type ) {
	$id = sagefield_site_part_id( $type );
	if ( ! $id || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );
	if ( '' === trim( (string) $html ) ) {
		return false;
	}
	if ( 'header' === $type ) {
		echo '<header class="sf-header sf-header--elementor" id="masthead">' . $html . '</header>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
	} else {
		echo '<footer class="sf-footer--elementor" id="colophon">' . $html . '</footer>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor output.
	}
	return true;
}

/**
 * Admin bar shortcuts: edit header / footer with Elementor.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function sagefield_admin_bar_parts( $bar ) {
	if ( is_admin() || ! current_user_can( 'edit_pages' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	foreach ( array( 'header' => __( 'Edit Header', 'sagefield' ), 'footer' => __( 'Edit Footer', 'sagefield' ) ) as $type => $label ) {
		$id = sagefield_site_part_id( $type );
		if ( $id ) {
			$bar->add_node(
				array(
					'id'     => 'sf-edit-' . $type,
					'parent' => 'site-name',
					'title'  => $label . ' (Elementor)',
					'href'   => add_query_arg( array( 'post' => $id, 'action' => 'elementor' ), admin_url( 'post.php' ) ),
				)
			);
		}
	}
}
add_action( 'admin_bar_menu', 'sagefield_admin_bar_parts', 80 );
