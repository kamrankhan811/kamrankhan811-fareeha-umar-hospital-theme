<?php
/**
 * Defaults and small template helpers.
 *
 * Values marked PLACEHOLDER must be confirmed by the hospital before launch.
 * Every value here can be changed in Appearance > Customize > FUH Hospital Settings.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default value for every Customizer setting.
 */
function fuh_defaults() {
	return array(
		// Branding.
		'name_line1'        => 'Fareeha Umar',
		'name_line2'        => 'Hospital & Maternity Home',
		'name_line3'        => 'Lodhran',
		'tagline'           => 'Compassionate Care. Healthier Families.',

		// Contact. Phones come from public listings quoted in the content brief.
		'phone_primary'     => '+92 300 6829575',
		'phone_secondary'   => '+92 333 6364995',
		'founded'           => '2018-01-01',
		'whatsapp'          => '+92 300 6829575',
		'email'             => 'info@fareehaumarhospital.com',
		'address'           => 'Near THQ Level (Old Family & Children) Hospital Lodhran',
		'map_embed'         => 'https://maps.google.com/maps?q=Fareeha+Umar+Hospital+%26+Maternity+Home+Lodhran&ll=29.5286423,71.6333085&z=17&output=embed',
		'directions_url'    => 'https://www.google.com/maps/dir/?api=1&destination=29.5286423%2C71.6333085',
		'geo_lat'           => '29.5286423',
		'geo_lng'           => '71.6333085',

		// Hero.
		'hero_eyebrow'      => 'Welcome to',
		'hero_heading'      => 'Expert <em>Women’s Healthcare</em> &amp; <em>Family Care</em>',
		'hero_text'         => 'Comprehensive, compassionate and specialized healthcare for women, mothers and the entire family in Lodhran.',
		'hero_points'       => "30-Bedded PHC Licensed Hospital\n1st Private Hospital in District Lodhran with Regular License", // PLACEHOLDER: verify against the PHC record.
		'hero_image'        => 0,
		'hero_btn1_label'   => 'Book Online Appointment',
		'hero_btn1_url'     => '/appointment/',
		'hero_btn2_label'   => 'Contact Us',
		'hero_btn2_url'     => '/contact-us/',

		// Hero slides 2–5 (slide 1 is the main hero above). Empty title = slide hidden.
		'slide2_eyebrow'    => 'Maternity & Antenatal Care',
		'slide2_title'      => 'Caring for mothers at every stage of pregnancy',
		'slide2_text'       => 'Antenatal check-ups, ultrasound, delivery planning and postnatal support, close to home in Lodhran.',
		'slide2_image'      => 0,
		'slide2_alt'        => 'Newborn baby resting in a hospital cot',
		'slide2_btn_label'  => 'Book Antenatal Visit',
		'slide2_btn_url'    => '/appointment/',
		'slide3_eyebrow'    => 'Meet our Consultant',
		'slide3_title'      => 'Dr. Fareeha Umar – Consultant Gynecologist & IVF Specialist',
		'slide3_text'       => 'Women’s health, pregnancy and fertility consultations. OPD daily, 12 PM to 3 PM and 4 PM to 10 PM.',
		'slide3_image'      => 0,
		'slide3_alt'        => 'Pregnancy test, ultrasound scans and baby shoes',
		'slide3_btn_label'  => 'View Profile',
		'slide3_btn_url'    => '/doctors/dr-fareeha-umar/',
		'slide4_eyebrow'    => 'Fertility & IVF Care',
		'slide4_title'      => 'Support for couples trying to conceive',
		'slide4_text'       => 'Fertility assessment and IVF guidance with Dr. Fareeha Umar, Consultant Gynecologist & IVF Specialist.',
		'slide4_image'      => 0,
		'slide4_alt'        => 'Ultrasound scan, ovulation test strips and medicines',
		'slide4_btn_label'  => 'Book Fertility Consultation',
		'slide4_btn_url'    => '/appointment/',
		'slide5_eyebrow'    => 'Pregnancy Care',
		'slide5_title'      => 'Expecting? Start your pregnancy care early',
		'slide5_text'       => 'Pregnancy confirmation, early check-ups and care through every trimester. Emergency care 24/7.',
		'slide5_image'      => 0,
		'slide5_alt'        => 'Positive pregnancy test and a baby pacifier',
		'slide5_btn_label'  => 'Pregnancy & Antenatal Care',
		'slide5_btn_url'    => '/services/pregnancy-care-in-lodhran/',

		// Trust indicators.
		'trust1_title'      => '24/7 Hospital',
		'trust1_text'       => 'Emergency & inpatient care round the clock',
		'trust1_icon'       => 'hospital',
		'trust2_title'      => 'Online Appointment Available',
		'trust2_text'       => 'Book your visit easily anytime',
		'trust2_icon'       => 'calendar-check',
		'trust3_title'      => 'PHC Licensed',
		'trust3_text'       => 'Registered & authorized hospital',
		'trust3_icon'       => 'shield-check',
		'trust4_title'      => '', // Empty = hidden. The mockup shows three.
		'trust4_text'       => '',
		'trust4_icon'       => 'bed',

		// OPD.
		'opd_hours'         => '12:00 PM – 03:00 PM & 04:00 PM – 10:00 PM',
		'opd_days'          => 'Daily',
		'opd_closed'        => '',
		'availability'      => '24/7',
		'closed_weekday'    => -1, // -1 = open daily. 0 = Sunday, 1 = Monday ... refuses appointments on that weekday.
		'building_image'    => 0,

		// Social. Empty links are hidden.
		'facebook'          => 'https://www.facebook.com/fareehaumarlodhran',
		'google_business' => 'https://www.google.com/maps?cid=9321928260896945275',
		'instagram'         => '',
		'youtube'           => '',
		'tiktok'            => '',
		'linkedin'          => '',

		// Footer.
		'phc_licence'       => 'RL No. 2062367060',
		'footer_about'      => 'A trusted name for women’s, children’s and family healthcare in Lodhran.',
		'copyright'         => '© {year} Fareeha Umar Hospital & Maternity Home. All Rights Reserved.',
		'disclaimer'        => 'Medical information on this website is provided for general educational purposes and is not a substitute for professional medical advice, examination, diagnosis or treatment. In an emergency, contact the hospital directly or call Rescue 1122 for ambulance assistance in Punjab.',

		// Appointments.
		'appt_email'        => 'info@fareehaumarhospital.com',
		'recaptcha_site'    => '',
		'recaptcha_secret'  => '',
		'appt_max_days'     => 60,
		'appt_success'      => 'Thank you. Your appointment request has been received. Our team will call you to confirm the time. This is a request, not a confirmed booking.',

		// SEO.
		'seo_home_title'    => 'Hospital in Lodhran | Fareeha Umar Hospital & Maternity Home',
		'seo_home_desc'     => 'Looking for a hospital in Lodhran? Contact Fareeha Umar Hospital & Maternity Home for maternity care, gynaecology, medical consultations and 24/7 emergency assistance.',
		'seo_og_image'      => 0,
		'ga4_id'            => '',
		'gsc_verification'  => '',

		// Show WhatsApp button / Urdu font.
		'show_whatsapp'     => 1,
		'enable_urdu'       => 0,
	);
}

/**
 * Read a theme setting with its default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function fuh_mod( $key ) {
	$defaults = fuh_defaults();
	return get_theme_mod( 'fuh_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/** Full public name, e.g. "Fareeha Umar Hospital & Maternity Home". */
function fuh_name() {
	return trim( fuh_mod( 'name_line1' ) . ' ' . fuh_mod( 'name_line2' ) );
}

/** Digits-only phone for tel: and wa.me links. Converts 03xx to 923xx. */
function fuh_phone_digits( $phone ) {
	$d = preg_replace( '/\D+/', '', (string) $phone );
	if ( 0 === strpos( $d, '0' ) ) {
		$d = '92' . substr( $d, 1 );
	}
	return $d;
}

function fuh_tel( $phone ) {
	return 'tel:+' . fuh_phone_digits( $phone );
}

function fuh_whatsapp_url( $text = '' ) {
	$url = 'https://wa.me/' . fuh_phone_digits( fuh_mod( 'whatsapp' ) );
	return $text ? $url . '?text=' . rawurlencode( $text ) : $url;
}

/** Make a relative URL from a setting absolute. */
function fuh_url( $url ) {
	return ( $url && '/' === $url[0] ) ? home_url( $url ) : $url;
}

/** URL of a bundled image. */
function fuh_asset( $path ) {
	return FUH_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Image tag for an attachment ID set in the Customizer, else a bundled fallback.
 *
 * @param int    $id       Attachment ID (0 = use fallback).
 * @param string $fallback File in assets/images.
 * @param array  $attr     alt, class, width, height, loading, fetchpriority, sizes.
 */
function fuh_img( $id, $fallback, $attr = array() ) {
	$attr = wp_parse_args( $attr, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) );
	if ( $id && wp_attachment_is_image( $id ) ) {
		unset( $attr['width'], $attr['height'] );
		return wp_get_attachment_image( $id, 'large', false, $attr );
	}
	$html = '<img src="' . esc_url( fuh_asset( 'images/' . $fallback ) ) . '"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/**
 * Full-width hero slide photo: a Customizer image, or the theme's slide-N.webp (1920x800 + 1024 w).
 * Slide 1 loads first; the rest load eagerly at low priority so the fade never shows a blank slide.
 */
function fuh_hero_img( $id, $n, $alt ) {
	$attr = array(
		'class'         => 'slide-bg',
		'alt'           => (string) $alt,
		'sizes'         => '100vw',
		'loading'       => 'eager',
		'decoding'      => 'async',
		'fetchpriority' => 1 === $n ? 'high' : 'low',
	);
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, 'full', false, $attr );
	}
	$base = 'images/hero/slide-' . (int) $n;
	$html = '<img src="' . esc_url( fuh_asset( $base . '.webp' ) ) . '" srcset="' . esc_url( fuh_asset( $base . '-1024.webp' ) ) . ' 1024w, ' . esc_url( fuh_asset( $base . '.webp' ) ) . ' 1920w" width="1920" height="800"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . '>';
}

/**
 * 5-star patient reviews from the hospital's Google listing, word for word: [name, text].
 * Read from Google Maps on 2 January 2027. Reviews by staff, owner replies and star-only ratings are left out.
 */
function fuh_reviews() {
	return array(
		array( 'Sadaf Gill', 'Experience is excellent. Staff boat cooperative ha. Dr. Fareeha ki diagnosis bhi achi han' ),
		array( 'rana raza', 'The staff was very nice and polite and the environment was very beautiful. The doctor was also very cooperative. I would advise everyone to choose this hospital for their wife\'s delivery.' ),
		array( 'F H', 'Dr.freeha umer very genius doctor...she is like a Angel for patients..mera case boht complicated tha but doctor fareeha NY boht achy tareeky sy usko Handel kia... hospital is very clean and stuff is very helpful and caring....I give 5 star for doctor fareeha umer and your hospital....she is very hamble lady I recommend doctor for all ladies..best gynecologist in lodhran and district bahawalpur.....' ),
		array( 'abdul qayyum', 'It\'s a good facility for patients. The overall look of hospital is good, cleanliness is good and the behavior of hospital staff is also good.' ),
		array( 'Hamid Raza', 'Clean and care. Staff\'s is co-operative. Good invirement for patients. Overall good and well.' ),
		array( 'Sam Gill', 'Best service in Lodhran' ),
		array( 'Malik Abid', 'Good hospital in Lodhran' ),
	);
}

/** Social profiles that have a URL, keyed by icon name. */
function fuh_socials() {
	$out = array();
	foreach ( array( 'facebook' => 'Facebook', 'google_business' => 'Google', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn' ) as $key => $label ) {
		$url = fuh_mod( $key );
		if ( $url ) {
			$out[ $key ] = array( 'url' => $url, 'label' => $label );
		}
	}
	return $out;
}

/** Text with {year} replaced. */
function fuh_copyright() {
	return str_replace( '{year}', gmdate( 'Y' ), fuh_mod( 'copyright' ) );
}

/**
 * Published services, ordered by menu order.
 *
 * @param bool $home_only Only services flagged "Show on homepage".
 */
function fuh_get_services( $home_only = false ) {
	$args = array(
		'post_type'      => 'fuh_service',
		'posts_per_page' => 50,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $home_only ) {
		$args['meta_key']   = '_fuh_home'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

/** Published doctors. */
function fuh_get_doctors( $leadership_only = false ) {
	$args = array(
		'post_type'      => 'fuh_doctor',
		'posts_per_page' => 50,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $leadership_only ) {
		$args['meta_key']   = '_fuh_leadership'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

/** Initials avatar for doctors without a photo. */
function fuh_initials( $name ) {
	$name  = preg_replace( '/^(dr\.?|prof\.?)\s+/i', '', $name );
	$parts = preg_split( '/\s+/', trim( $name ) );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $p ) {
		$out .= function_exists( 'mb_substr' ) ? mb_substr( $p, 0, 1 ) : substr( $p, 0, 1 );
	}
	return strtoupper( $out );
}

/**
 * Breadcrumb trail as [ [label, url], ... ]. Last item has no URL.
 */
function fuh_breadcrumb_items() {
	$items = array( array( __( 'Home', 'fuh' ), home_url( '/' ) ) );
	if ( is_front_page() ) {
		return array();
	}
	if ( is_singular( 'fuh_service' ) ) {
		$p = get_page_by_path( 'services' );
		if ( $p ) {
			$items[] = array( get_the_title( $p ), get_permalink( $p ) );
		}
	} elseif ( is_singular( 'fuh_doctor' ) ) {
		$p = get_page_by_path( 'doctors' );
		if ( $p ) {
			$items[] = array( get_the_title( $p ), get_permalink( $p ) );
		}
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $anc ) {
			$items[] = array( get_the_title( $anc ), get_permalink( $anc ) );
		}
	}

	if ( is_singular() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_home() ) {
		$items[] = array( single_post_title( '', false ), '' );
	} elseif ( is_search() ) {
		/* translators: %s search term */
		$items[] = array( sprintf( __( 'Search: %s', 'fuh' ), get_search_query() ), '' );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'fuh' ), '' );
	} elseif ( is_archive() ) {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}
	return $items;
}

function fuh_breadcrumbs() {
	$items = fuh_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'fuh' ) . '"><ol>';
	foreach ( $items as $item ) {
		echo '<li>';
		if ( $item[1] ) {
			echo '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>';
		} else {
			echo '<span aria-current="page">' . esc_html( $item[0] ) . '</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/** Allowed HTML for short Customizer text with emphasis. */
function fuh_kses_inline( $text ) {
	return wp_kses( $text, array( 'em' => array(), 'strong' => array(), 'br' => array(), 'span' => array( 'class' => true ) ) );
}

/** OPD hours as HTML, one time slot per line ("A & B" becomes two lines). */
function fuh_opd_hours_html() {
	return implode( '<br>', array_map( 'esc_html', explode( ' & ', fuh_mod( 'opd_hours' ) ) ) );
}

/** Google reCAPTCHA v2 is on only when both keys are saved in Customize > Appointments. */
function fuh_recaptcha_on() {
	return fuh_mod( 'recaptcha_site' ) && fuh_mod( 'recaptcha_secret' );
}
