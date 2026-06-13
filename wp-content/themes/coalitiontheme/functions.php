<?php
/**
 * Coalition Theme functions and definitions.
 *
 * @package CoalitionTheme
 */

if ( ! defined( 'COALITION_THEME_VERSION' ) ) {
	define( 'COALITION_THEME_VERSION', '1.0.0' );
}

/**
 * Theme setup.
 */
function coalitiontheme_setup() {
	load_theme_textdomain( 'coalitiontheme', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 300,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'coalitiontheme' ),
		)
	);
}
add_action( 'after_setup_theme', 'coalitiontheme_setup' );

/**
 * Set content width.
 */
function coalitiontheme_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'coalitiontheme_content_width', 978 );
}
add_action( 'after_setup_theme', 'coalitiontheme_content_width', 0 );

/**
 * Register widget areas.
 */
function coalitiontheme_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Left Contact Widgets', 'coalitiontheme' ),
			'id'            => 'contact-left',
			'description'   => esc_html__( 'Left column widgets on the homepage contact section.', 'coalitiontheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Right Contact Widgets', 'coalitiontheme' ),
			'id'            => 'contact-right',
			'description'   => esc_html__( 'Right column widgets on the homepage contact section.', 'coalitiontheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'coalitiontheme_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function coalitiontheme_scripts() {
	wp_enqueue_style(
		'coalitiontheme-google-fonts',
		'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Open+Sans:wght@400;700&family=Ubuntu:wght@300;400;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'coalitiontheme-style', get_stylesheet_uri(), array(), COALITION_THEME_VERSION );

	wp_enqueue_script(
		'coalitiontheme-navigation',
		get_template_directory_uri() . '/js/navigation.js',
		array(),
		COALITION_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'coalitiontheme_scripts' );

/**
 * Theme settings page.
 */
require get_template_directory() . '/inc/theme-settings.php';

/**
 * Helper: get a theme setting value.
 *
 * @param string $key     Option key.
 * @param string $default Default value.
 * @return string
 */
function coalitiontheme_get_setting( $key, $default = '' ) {
	$options = get_option( 'coalitiontheme_settings', array() );
	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}

/**
 * Helper: get logo URL from theme settings or custom logo.
 *
 * @return string
 */
function coalitiontheme_get_logo_url() {
	$logo_id = coalitiontheme_get_setting( 'logo_id' );
	if ( $logo_id ) {
		$url = wp_get_attachment_image_url( (int) $logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	if ( has_custom_logo() ) {
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		$url            = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	return '';
}

/**
 * Render social media links from theme settings.
 */
function coalitiontheme_social_links() {
	$networks = array(
		'facebook'  => array( 'label' => 'Facebook', 'icon' => 'f' ),
		'twitter'   => array( 'label' => 'Twitter', 'icon' => 't' ),
		'linkedin'  => array( 'label' => 'LinkedIn', 'icon' => 'in' ),
		'pinterest' => array( 'label' => 'Pinterest', 'icon' => 'p' ),
	);

	$has_links = false;
	foreach ( $networks as $key => $data ) {
		if ( coalitiontheme_get_setting( $key . '_url' ) ) {
			$has_links = true;
			break;
		}
	}

	if ( ! $has_links ) {
		return;
	}

	echo '<div class="social-links">';
	foreach ( $networks as $key => $data ) {
		$url = coalitiontheme_get_setting( $key . '_url' );
		if ( $url ) {
			printf(
				'<a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s" title="%s"><span aria-hidden="true">%s</span></a>',
				esc_url( $url ),
				esc_attr( $data['label'] ),
				esc_attr( $data['label'] ),
				esc_html( $data['icon'] )
			);
		}
	}
	echo '</div>';
}

/**
 * Fallback menu when no menu is assigned.
 */
function coalitiontheme_fallback_menu() {
	echo '<ul id="primary-menu">';
	echo '<li class="current-menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'coalitiontheme' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Breadcrumbs for pages.
 */
function coalitiontheme_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'coalitiontheme' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'coalitiontheme' ) . '</a>';

	if ( is_page() ) {
		echo '<span class="sep">›</span>';
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	}

	echo '</nav>';
}
