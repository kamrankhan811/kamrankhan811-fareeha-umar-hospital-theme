<?php
/**
 * Styles and scripts.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_enqueue() {
	wp_enqueue_style( 'fuh-fonts', FUH_URI . '/assets/css/fonts.css', array(), FUH_VERSION );
	wp_enqueue_style( 'fuh-main', FUH_URI . '/assets/css/main.css', array( 'fuh-fonts' ), FUH_VERSION );

	if ( fuh_mod( 'enable_urdu' ) ) {
		wp_enqueue_style( 'fuh-urdu', 'https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;600&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	wp_enqueue_script(
		'fuh-main',
		FUH_URI . '/assets/js/main.js',
		array(),
		FUH_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'fuh-main',
		'FUH',
		array(
			'closedWeekday' => (int) fuh_mod( 'closed_weekday' ),
			'closedMsg'     => __( 'OPD is closed on this day. Please choose another date.', 'fuh' ),
		)
	);

	wp_enqueue_script( 'fuh-ask', FUH_URI . '/assets/js/ask-us.js', array(), FUH_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	// Block library CSS is only needed where block content is shown; keep it, but drop the global classic-theme styles.
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'fuh_enqueue' );

/** Preload the fonts used above the fold and the hero image. */
function fuh_preload() {
	echo "<script>document.documentElement.classList.add('js')</script>\n";
	echo '<link rel="preload" href="' . esc_url( FUH_URI . '/assets/fonts/poppins-600.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( FUH_URI . '/assets/fonts/poppins-400.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	if ( is_front_page() && ! fuh_mod( 'hero_image' ) ) {
		echo '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url( fuh_asset( 'images/hero/slide-1.webp' ) ) . '" imagesrcset="' . esc_url( fuh_asset( 'images/hero/slide-1-1024.webp' ) ) . ' 1024w, ' . esc_url( fuh_asset( 'images/hero/slide-1.webp' ) ) . ' 1920w" imagesizes="100vw">' . "\n";
	}
}
add_action( 'wp_head', 'fuh_preload', 2 );

/** Favicon from the logo, unless a Site Icon is set in Customize > Site Identity. */
function fuh_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" href="' . esc_url( fuh_asset( 'images/favicon-32.png' ) ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . esc_url( fuh_asset( 'images/favicon-512.png' ) ) . '" sizes="512x512">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( fuh_asset( 'images/apple-touch-icon.png' ) ) . '">' . "\n";
}
add_action( 'wp_head', 'fuh_favicon', 3 );
