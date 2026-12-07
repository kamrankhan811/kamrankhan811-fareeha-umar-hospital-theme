<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_setup() {
	load_theme_textdomain( 'fuh', FUH_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'fuh' ),
			'footer'  => __( 'Footer quick links', 'fuh' ),
		)
	);

	add_image_size( 'fuh-card', 640, 420, true );
	add_image_size( 'fuh-portrait', 480, 600, true );
}
add_action( 'after_setup_theme', 'fuh_setup' );

function fuh_content_width() {
	$GLOBALS['content_width'] = 780;
}
add_action( 'after_setup_theme', 'fuh_content_width', 0 );

/** Shorter excerpts for cards. */
add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/** Menu fallback: list the main pages until a menu is assigned. */
function fuh_fallback_menu() {
	$slugs = array( 'about-us', 'services', 'doctors', 'appointment', 'contact-us' );
	echo '<ul class="menu">';
	echo '<li class="menu-item' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'fuh' ) . '</a></li>';
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$current = is_page( $page->ID ) ? ' current-menu-item' : '';
			echo '<li class="menu-item' . esc_attr( $current ) . '"><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/** Mark the Services menu item current on single service pages, and Doctors on doctor pages. */
function fuh_menu_current_parent( $classes, $item ) {
	$map = array(
		'fuh_service' => 'services',
		'fuh_doctor'  => 'doctors',
	);
	foreach ( $map as $type => $slug ) {
		if ( is_singular( $type ) && 'page' === $item->object ) {
			$page = get_post( $item->object_id );
			if ( $page && $slug === $page->post_name ) {
				$classes[] = 'current-menu-ancestor';
			}
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'fuh_menu_current_parent', 10, 2 );

/** No comments on a hospital site: close them on every post type. */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/** Body class for pages with the pink page hero. */
function fuh_body_classes( $classes ) {
	if ( fuh_mod( 'enable_urdu' ) ) {
		$classes[] = 'has-urdu';
	}
	return $classes;
}
add_filter( 'body_class', 'fuh_body_classes' );

/** Remove emoji scripts (performance). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
