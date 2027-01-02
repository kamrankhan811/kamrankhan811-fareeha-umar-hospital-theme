<?php
/**
 * Appearance > Customize > FUH Hospital Settings.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

/** Sections and their fields: key => [label, type, description]. */
function fuh_customizer_schema() {
	$weekdays = array( 0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', -1 => 'None (accept every day)' );
	$icons    = fuh_icon_choices();
	$trust    = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$trust[ "trust{$i}_title" ] = array( "Indicator {$i} title", 'text' );
		$trust[ "trust{$i}_text" ]  = array( "Indicator {$i} text", 'text' );
		$trust[ "trust{$i}_icon" ]  = array( "Indicator {$i} icon", $icons );
	}

	$slides = array();
	for ( $i = 2; $i <= 5; $i++ ) {
		$slides[ "slide{$i}_eyebrow" ]   = array( "Slide {$i} small heading", 'text', 2 === $i ? 'Slide 1 is the Hero banner section. Leave a title empty to hide that slide.' : '' );
		$slides[ "slide{$i}_title" ]     = array( "Slide {$i} title", 'text' );
		$slides[ "slide{$i}_text" ]      = array( "Slide {$i} text", 'textarea' );
		$slides[ "slide{$i}_image" ]     = array( "Slide {$i} image", 'image', 2 === $i ? 'Upload 1920 × 800 px (WebP or JPG). Keep the subject in the right third; the left half sits under the text.' : '' );
		$slides[ "slide{$i}_alt" ]       = array( "Slide {$i} image description (alt text)", 'text' );
		$slides[ "slide{$i}_btn_label" ] = array( "Slide {$i} button label", 'text' );
		$slides[ "slide{$i}_btn_url" ]   = array( "Slide {$i} button link", 'text' );
	}

	return array(
		'fuh_branding'   => array(
			__( 'Hospital name & branding', 'fuh' ),
			array(
				'name_line1' => array( 'Name line 1', 'text', 'Upload the official logo in Site Identity. This text is used when no logo is set, and in schema/SEO.' ),
				'name_line2' => array( 'Name line 2', 'text' ),
				'name_line3' => array( 'City line', 'text' ),
				'tagline'    => array( 'Tagline', 'text' ),
			),
		),
		'fuh_contact'    => array(
			__( 'Contact settings', 'fuh' ),
			array(
				'phone_primary'   => array( 'Primary / emergency phone', 'text' ),
				'phone_secondary' => array( 'Additional phone', 'text' ),
				'whatsapp'        => array( 'WhatsApp number', 'text', 'International format, e.g. +92 300 1234567' ),
				'show_whatsapp'   => array( 'Show floating WhatsApp button', 'checkbox' ),
				'email'           => array( 'Official email', 'email' ),
				'address'         => array( 'Address', 'textarea' ),
				'map_embed'       => array( 'Google Maps embed URL', 'url', 'Google Maps > Share > Embed a map > copy only the src="…" URL.' ),
				'directions_url'  => array( 'Get Directions URL', 'url' ),
				'geo_lat'         => array( 'Latitude (for schema)', 'text', 'Optional, e.g. 29.54xx' ),
				'geo_lng'         => array( 'Longitude (for schema)', 'text' ),
			),
		),
		'fuh_hero'       => array(
			__( 'Hero banner', 'fuh' ),
			array(
				'hero_eyebrow'    => array( 'Small heading', 'text' ),
				'hero_heading'    => array( 'Highlight heading', 'text', 'Wrap words in <em>…</em> to colour them pink.' ),
				'hero_text'       => array( 'Intro text', 'textarea' ),
				'hero_points'     => array( 'Check-list points (one per line)', 'textarea' ),
				'hero_image'      => array( 'Hero image (slide 1)', 'image', 'Upload 1920 × 800 px (WebP or JPG). Keep the subject in the right third; the left half sits under the text.' ),
				'hero_btn1_label' => array( 'Primary button label', 'text' ),
				'hero_btn1_url'   => array( 'Primary button link', 'text' ),
				'hero_btn2_label' => array( 'Secondary button label', 'text' ),
				'hero_btn2_url'   => array( 'Secondary button link', 'text' ),
			),
		),
		'fuh_slides'     => array( __( 'Hero slider (slides 2–5)', 'fuh' ), $slides ),
		'fuh_trust'      => array( __( 'Trust indicators', 'fuh' ), $trust ),
		'fuh_opd'        => array(
			__( 'OPD timings & location', 'fuh' ),
			array(
				'opd_hours'      => array( 'OPD hours', 'text' ),
				'opd_days'       => array( 'OPD days', 'text' ),
				'opd_closed'     => array( 'Closed note', 'text' ),
				'availability'   => array( 'Hospital availability', 'text' ),
				'closed_weekday' => array( 'Weekday closed for appointments', $weekdays ),
				'building_image' => array( 'Hospital building photo', 'image', 'The bundled image is a placeholder from the mockup.' ),
			),
		),
		'fuh_social'     => array(
			__( 'Social media', 'fuh' ),
			array(
				'facebook'  => array( 'Facebook URL', 'url' ),
				'google_business' => array( 'Google Business / Maps URL', 'url' ),
				'instagram' => array( 'Instagram URL', 'url' ),
				'youtube'   => array( 'YouTube URL', 'url' ),
				'tiktok'    => array( 'TikTok URL', 'url' ),
				'linkedin'  => array( 'LinkedIn URL', 'url' ),
			),
		),
		'fuh_footer'     => array(
			__( 'Footer settings', 'fuh' ),
			array(
				'footer_about' => array( 'Short description', 'textarea' ),
				'phc_licence'  => array( 'PHC licence number', 'text' ),
				'copyright'    => array( 'Copyright line', 'text', '{year} is replaced with the current year.' ),
				'disclaimer'   => array( 'Medical disclaimer', 'textarea' ),
			),
		),
		'fuh_appts'      => array(
			__( 'Appointments', 'fuh' ),
			array(
				'appt_email'    => array( 'Send new requests to (email)', 'email', 'Every form request is emailed here. Empty = the site admin email.' ),
				'recaptcha_site'   => array( 'Google reCAPTCHA v2 site key', 'text', 'From google.com/recaptcha/admin, type “Challenge (v2) – I’m not a robot”, domain fareehaumarhospital.com. The checkbox appears on all forms once both keys are saved.' ),
				'recaptcha_secret' => array( 'Google reCAPTCHA v2 secret key', 'text', 'Keep this private. It is stored only in this WordPress site.' ),
				'appt_max_days' => array( 'How many days ahead patients can choose', 'number' ),
				'appt_success'  => array( 'Message after a request is sent', 'textarea' ),
			),
		),
		'fuh_seo'        => array(
			__( 'SEO & analytics', 'fuh' ),
			array(
				'seo_home_title'   => array( 'Homepage SEO title', 'text' ),
				'seo_home_desc'    => array( 'Homepage meta description', 'textarea' ),
				'seo_og_image'     => array( 'Default social share image', 'image', '1200 × 630 px.' ),
				'ga4_id'           => array( 'Google Analytics 4 ID', 'text', 'e.g. G-XXXXXXXXXX' ),
				'gsc_verification' => array( 'Search Console verification code', 'text', 'Only the content="…" value.' ),
				'enable_urdu'      => array( 'Load Noto Nastaliq Urdu font (use class "urdu")', 'checkbox' ),
			),
		),
	);
}

/**
 * Register everything.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function fuh_customize_register( $wp_customize ) {
	$defaults = fuh_defaults();
	$wp_customize->add_panel(
		'fuh_panel',
		array(
			'title'    => __( 'FUH Hospital Settings', 'fuh' ),
			'priority' => 20,
		)
	);

	foreach ( fuh_customizer_schema() as $section => $def ) {
		list( $title, $fields ) = $def;
		$wp_customize->add_section( $section, array( 'title' => $title, 'panel' => 'fuh_panel' ) );

		foreach ( $fields as $key => $f ) {
			$type = $f[1];
			$id   = 'fuh_' . $key;
			if ( is_array( $type ) ) {
				$san = function ( $v ) use ( $type ) {
					return array_key_exists( $v, $type ) ? $v : key( $type );
				};
			} elseif ( 'url' === $type ) {
				$san = 'esc_url_raw';
			} elseif ( 'email' === $type ) {
				$san = 'sanitize_email';
			} elseif ( 'checkbox' === $type ) {
				$san = function ( $v ) {
					return $v ? 1 : 0;
				};
			} elseif ( 'image' === $type || 'number' === $type ) {
				$san = 'absint';
			} elseif ( 'textarea' === $type ) {
				$san = 'sanitize_textarea_field';
			} elseif ( 'hero_heading' === $key ) {
				$san = 'fuh_kses_inline';
			} else {
				$san = 'sanitize_text_field';
			}

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $san,
				)
			);

			$args = array(
				'label'       => $f[0],
				'section'     => $section,
				'description' => isset( $f[2] ) ? $f[2] : '',
			);
			if ( 'image' === $type ) {
				$args['mime_type'] = 'image';
				$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, $args ) );
				continue;
			}
			if ( is_array( $type ) ) {
				$args['type']    = 'select';
				$args['choices'] = $type;
			} else {
				$args['type'] = $type;
			}
			$wp_customize->add_control( $id, $args );
		}
	}
}
add_action( 'customize_register', 'fuh_customize_register' );
