<?php
/**
 * Sagefield functions and definitions.
 *
 * @package Sagefield
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGEFIELD_VERSION', '1.1.0' );
define( 'SAGEFIELD_DIR', get_template_directory() );
define( 'SAGEFIELD_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function sagefield_setup() {
	load_theme_textdomain( 'sagefield', SAGEFIELD_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'custom-background', array( 'default-color' => 'F5F1E8' ) );

	$editor_styles = array( 'assets/css/editor-style.css' );
	if ( sagefield_fonts_url() ) {
		$editor_styles[] = str_replace( ',', '%2C', sagefield_fonts_url() );
	}
	add_editor_style( $editor_styles );

	add_image_size( 'sagefield-card', 800, 500, true );
	add_image_size( 'sagefield-tall', 900, 1100, true );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'sagefield' ),
			'footer'  => esc_html__( 'Footer Quick Links', 'sagefield' ),
			'legal'   => esc_html__( 'Footer Bottom (Legal)', 'sagefield' ),
		)
	);

	// Block editor palette – matches the theme palette.
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => esc_html__( 'Sand', 'sagefield' ), 'slug' => 'sand', 'color' => '#E8E1D2' ),
			array( 'name' => esc_html__( 'Cream', 'sagefield' ), 'slug' => 'cream', 'color' => '#F5F1E8' ),
			array( 'name' => esc_html__( 'Olive', 'sagefield' ), 'slug' => 'olive', 'color' => '#89845F' ),
			array( 'name' => esc_html__( 'Forest', 'sagefield' ), 'slug' => 'forest', 'color' => '#344436' ),
			array( 'name' => esc_html__( 'Moss', 'sagefield' ), 'slug' => 'moss', 'color' => '#6F7258' ),
			array( 'name' => esc_html__( 'Earth', 'sagefield' ), 'slug' => 'earth', 'color' => '#51483B' ),
		)
	);
}
add_action( 'after_setup_theme', 'sagefield_setup' );

/**
 * Content width.
 */
function sagefield_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'sagefield_content_width', 820 );
}
add_action( 'after_setup_theme', 'sagefield_content_width', 0 );

/**
 * Widget areas.
 */
function sagefield_widgets_init() {
	$defaults = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$defaults,
			array(
				'name'        => esc_html__( 'Blog Sidebar', 'sagefield' ),
				'id'          => 'sidebar-1',
				'description' => esc_html__( 'Widgets shown beside blog posts and archives.', 'sagefield' ),
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$defaults,
				array(
					/* translators: %d: footer column number. */
					'name'        => sprintf( esc_html__( 'Footer Column %d', 'sagefield' ), $i + 1 ),
					'id'          => 'footer-' . $i,
					'description' => esc_html__( 'Optional. Replaces the default content of this footer column.', 'sagefield' ),
					'before_title' => '<h3 class="widget-title">',
					'after_title'  => '</h3>',
				)
			)
		);
	}
}
add_action( 'widgets_init', 'sagefield_widgets_init' );

/**
 * Google Fonts URL (can be disabled in the Customizer for privacy / performance).
 */
function sagefield_fonts_url() {
	if ( ! get_theme_mod( 'sagefield_google_fonts', true ) ) {
		return '';
	}
	return 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Manrope:wght@400;500;600;700&display=swap';
}

/**
 * Preconnect to Google Fonts.
 */
function sagefield_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && sagefield_fonts_url() ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sagefield_resource_hints', 10, 2 );

/**
 * Cache-busting version for a theme file: changes whenever the file changes.
 *
 * @param string $file Path relative to the theme folder.
 * @return string
 */
function sagefield_asset_version( $file ) {
	$path = SAGEFIELD_DIR . '/' . $file;
	return file_exists( $path ) ? SAGEFIELD_VERSION . '.' . filemtime( $path ) : SAGEFIELD_VERSION;
}

/**
 * Scripts and styles.
 */
function sagefield_scripts() {
	$fonts = sagefield_fonts_url();
	if ( $fonts ) {
		wp_enqueue_style( 'sagefield-fonts', $fonts, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	wp_enqueue_style( 'sagefield-style', get_stylesheet_uri(), array(), sagefield_asset_version( 'style.css' ) );
	wp_add_inline_style( 'sagefield-style', sagefield_customizer_css() );

	wp_enqueue_script( 'sagefield-main', SAGEFIELD_URI . '/assets/js/main.js', array(), sagefield_asset_version( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sagefield_scripts' );

/**
 * Editor fonts.
 */
function sagefield_block_editor_assets() {
	$fonts = sagefield_fonts_url();
	if ( $fonts ) {
		wp_enqueue_style( 'sagefield-editor-fonts', $fonts, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}
add_action( 'enqueue_block_editor_assets', 'sagefield_block_editor_assets' );

/**
 * Add "sf-js" class early so reveal animations never hide content without JS.
 */
function sagefield_js_detection() {
	echo "<script>document.documentElement.classList.add('sf-js');</script>\n";
}
add_action( 'wp_head', 'sagefield_js_detection', 0 );

/**
 * Bundled favicon until a Site Icon is set in Customize → Site Identity.
 */
function sagefield_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( SAGEFIELD_URI . '/assets/images/favicon.png' ) );
}
add_action( 'wp_head', 'sagefield_favicon', 3 );

/**
 * Body classes.
 */
function sagefield_body_classes( $classes ) {
	if ( ! is_active_sidebar( 'sidebar-1' ) || is_page() ) {
		$classes[] = 'sf-no-sidebar';
	}
	if ( sagefield_is_elementor_page() ) {
		$classes[] = 'sf-elementor-page';
	}
	return $classes;
}
add_filter( 'body_class', 'sagefield_body_classes' );

/**
 * Excerpt tweaks.
 */
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '&hellip;';
	}
);

require SAGEFIELD_DIR . '/inc/icons.php';
require SAGEFIELD_DIR . '/inc/template-tags.php';
require SAGEFIELD_DIR . '/inc/customizer.php';
require SAGEFIELD_DIR . '/inc/contact-form.php';
require SAGEFIELD_DIR . '/inc/seo.php';
require SAGEFIELD_DIR . '/inc/elementor.php';
require SAGEFIELD_DIR . '/inc/starter-content.php';
require SAGEFIELD_DIR . '/inc/site-parts.php';
require SAGEFIELD_DIR . '/inc/elementor-build.php';
