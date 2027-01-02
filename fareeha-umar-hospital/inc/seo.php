<?php
/**
 * Built-in SEO: titles, meta descriptions, Open Graph, analytics and JSON-LD schema.
 *
 * When Rank Math or Yoast is active, titles/descriptions/Open Graph/breadcrumb schema
 * are left to the plugin; the medical schema (Hospital, Physician, FAQ) is still output.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_seo_plugin_active() {
	return defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/* ---------- Per-page SEO fields ---------- */

function fuh_seo_post_types() {
	return array( 'page', 'post', 'fuh_service', 'fuh_doctor' );
}

add_action(
	'add_meta_boxes',
	function () {
		if ( fuh_seo_plugin_active() ) {
			return;
		}
		foreach ( fuh_seo_post_types() as $pt ) {
			add_meta_box( 'fuh_seo', __( 'SEO (FUH)', 'fuh' ), 'fuh_render_seo_box', $pt, 'normal', 'low' );
		}
	}
);

/**
 * @param WP_Post $post Post.
 */
function fuh_render_seo_box( $post ) {
	wp_nonce_field( 'fuh_seo', 'fuh_seo_nonce' );
	$title = get_post_meta( $post->ID, '_fuh_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_fuh_seo_desc', true );
	echo '<p><label for="fuh_seo_title"><strong>' . esc_html__( 'SEO title', 'fuh' ) . '</strong> <span class="description">' . esc_html__( '(50–60 characters)', 'fuh' ) . '</span></label><input class="widefat" id="fuh_seo_title" name="fuh_seo_title" value="' . esc_attr( $title ) . '"></p>';
	echo '<p><label for="fuh_seo_desc"><strong>' . esc_html__( 'Meta description', 'fuh' ) . '</strong> <span class="description">' . esc_html__( '(120–160 characters)', 'fuh' ) . '</span></label><textarea class="widefat" rows="3" id="fuh_seo_desc" name="fuh_seo_desc">' . esc_textarea( $desc ) . '</textarea></p>';
	echo '<p><label><input type="checkbox" name="fuh_seo_noindex" value="1" ' . checked( get_post_meta( $post->ID, '_fuh_seo_noindex', true ), '1', false ) . '> ' . esc_html__( 'Hide from search engines (noindex)', 'fuh' ) . '</label></p>';
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['fuh_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fuh_seo_nonce'] ) ), 'fuh_seo' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_fuh_seo_title', sanitize_text_field( wp_unslash( isset( $_POST['fuh_seo_title'] ) ? $_POST['fuh_seo_title'] : '' ) ) );
		update_post_meta( $post_id, '_fuh_seo_desc', sanitize_textarea_field( wp_unslash( isset( $_POST['fuh_seo_desc'] ) ? $_POST['fuh_seo_desc'] : '' ) ) );
		update_post_meta( $post_id, '_fuh_seo_noindex', isset( $_POST['fuh_seo_noindex'] ) ? '1' : '0' );
	}
);

/* ---------- Title, description, Open Graph ---------- */

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( fuh_seo_plugin_active() ) {
			return $title;
		}
		if ( is_front_page() ) {
			return fuh_mod( 'seo_home_title' );
		}
		if ( is_singular() ) {
			$custom = get_post_meta( get_queried_object_id(), '_fuh_seo_title', true );
			if ( $custom ) {
				return $custom;
			}
		}
		return $title;
	}
);

add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

/** Meta description for the current view. */
function fuh_meta_description() {
	if ( is_front_page() ) {
		return fuh_mod( 'seo_home_desc' );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$desc = get_post_meta( $post->ID, '_fuh_seo_desc', true );
		if ( ! $desc && has_excerpt( $post ) ) {
			$desc = get_the_excerpt( $post );
		}
		if ( ! $desc ) {
			$desc = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '…' );
		}
		return $desc ? $desc : fuh_mod( 'seo_home_desc' );
	}
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );
		$desc = $blog ? get_post_meta( $blog, '_fuh_seo_desc', true ) : '';
		return $desc ? $desc : __( 'Health articles from Fareeha Umar Hospital & Maternity Home, Lodhran.', 'fuh' );
	}
	return fuh_mod( 'seo_home_desc' );
}

/** Share image URL. */
function fuh_og_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( null, 'large' );
	}
	$id = (int) fuh_mod( 'seo_og_image' );
	return $id ? wp_get_attachment_image_url( $id, 'full' ) : fuh_asset( 'images/og-fuh-2027.jpg' );
}

function fuh_head_meta() {
	$ga  = trim( fuh_mod( 'ga4_id' ) );
	$gsc = trim( fuh_mod( 'gsc_verification' ) );
	if ( $gsc ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '">' . "\n";
	}
	if ( $ga && preg_match( '/^G-[A-Z0-9]+$/', $ga ) ) {
		echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $ga ) . '"></script>' . "\n";
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $ga ) . "');</script>\n";
	}

	if ( fuh_seo_plugin_active() ) {
		return;
	}

	$desc = fuh_meta_description();
	$url  = is_singular() ? wp_get_canonical_url() : ( is_front_page() ? home_url( '/' ) : '' );
	$title = wp_get_document_title();

	if ( is_singular() && get_post_meta( get_queried_object_id(), '_fuh_seo_noindex', true ) ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}
	// Health Articles (posts page): WordPress prints no canonical there; hide it from search until it has articles.
	if ( is_home() && ! is_front_page() && get_option( 'page_for_posts' ) && ! is_paged() ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:locale" content="en_US">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( fuh_name() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	$og = fuh_og_image();
	echo '<meta property="og:image" content="' . esc_url( $og ) . '">' . "\n";
	if ( false !== strpos( $og, 'og-fuh-2027.jpg' ) ) {
		echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr( fuh_name() . ', Lodhran' ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'fuh_head_meta', 1 );

/* ---------- Structured data ---------- */

/** Hospital entity used on the homepage and referenced elsewhere. */
function fuh_schema_hospital() {
	$logo_id = get_theme_mod( 'custom_logo' );
	$same    = array_values( wp_list_pluck( fuh_socials(), 'url' ) );
	$data    = array(
		'@type'                     => array( 'Hospital', 'MedicalOrganization' ),
		'@id'                       => home_url( '/#hospital' ),
		'name'                      => fuh_name(),
		'alternateName'             => 'FUH Lodhran',
		'url'                       => home_url( '/' ),
		'slogan'                    => fuh_mod( 'tagline' ),
		'telephone'                 => fuh_mod( 'phone_primary' ),
		'image'                     => fuh_og_image(),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => trim( preg_replace( '/,?\s*Lodhran.*$/i', '', fuh_mod( 'address' ) ) ),
			'addressLocality' => 'Lodhran',
			'addressRegion'   => 'Punjab',
			'postalCode'      => '59320',
			'addressCountry'  => 'PK',
		),
		'hasMap'                    => fuh_mod( 'google_business' ) ? fuh_mod( 'google_business' ) : fuh_mod( 'directions_url' ),
		'openingHoursSpecification' => array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
			'opens'     => '00:00',
			'closes'    => '23:59',
		),
		'medicalSpecialty'          => array( 'Gynecologic', 'Obstetric', 'Pediatric', 'Surgical', 'Urologic', 'Musculoskeletal', 'Otolaryngologic', 'Emergency' ),
		'areaServed'                => array( '@type' => 'City', 'name' => 'Lodhran' ),
	);
	$data['logo'] = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : fuh_asset( 'images/favicon-512.png' );
	if ( fuh_mod( 'email' ) ) {
		$data['email'] = fuh_mod( 'email' );
	}
	if ( fuh_mod( 'founded' ) ) {
		$data['foundingDate'] = fuh_mod( 'founded' );
	}
	if ( fuh_mod( 'phone_secondary' ) ) {
		$data['telephone'] = array( fuh_mod( 'phone_primary' ), fuh_mod( 'phone_secondary' ) );
	}
	if ( fuh_mod( 'geo_lat' ) && fuh_mod( 'geo_lng' ) ) {
		$data['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) fuh_mod( 'geo_lat' ), 'longitude' => (float) fuh_mod( 'geo_lng' ) );
	}
	if ( $same ) {
		$data['sameAs'] = $same;
	}
	if ( fuh_mod( 'phc_licence' ) ) {
		$data['identifier'] = array( '@type' => 'PropertyValue', 'propertyID' => 'PHC Licence', 'value' => fuh_mod( 'phc_licence' ) );
	}
	return $data;
}

/** FAQ pairs from <details><summary>Q</summary>A</details> blocks in content. */
function fuh_extract_faqs( $html ) {
	$faqs = array();
	if ( preg_match_all( '#<details[^>]*>\s*<summary[^>]*>(.*?)</summary>(.*?)</details>#si', $html, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $row ) {
			$q = trim( wp_strip_all_tags( $row[1] ) );
			$a = trim( wp_strip_all_tags( $row[2] ) );
			if ( $q && $a ) {
				$faqs[] = array(
					'@type'          => 'Question',
					'name'           => $q,
					'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
				);
			}
		}
	}
	return $faqs;
}

/** Title without HTML entities, for JSON-LD. */
function fuh_plain_title( $id ) {
	return html_entity_decode( wp_strip_all_tags( get_the_title( $id ) ), ENT_QUOTES, 'UTF-8' );
}

/** Short hospital object for provider / worksFor fields (full entity lives on the home page). */
function fuh_schema_hospital_ref() {
	$h = fuh_schema_hospital();
	return array(
		'@type'     => 'Hospital',
		'@id'       => $h['@id'],
		'name'      => $h['name'],
		'url'       => $h['url'],
		'telephone' => fuh_mod( 'phone_primary' ),
		'address'   => $h['address'],
	);
}

/**
 * Rank Math: drop its author Person (it exposed the admin login name), the Article type on
 * pages that are not articles, and its BreadcrumbList (the theme outputs one).
 */
add_filter(
	'rank_math/json_ld',
	function ( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		foreach ( $data as $key => $entity ) {
			$types = is_array( $entity ) && isset( $entity['@type'] ) ? (array) $entity['@type'] : array();
			if ( array_intersect( $types, array( 'Person', 'BreadcrumbList' ) ) || ( array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) && ! is_singular( 'post' ) ) ) {
				unset( $data[ $key ] );
				continue;
			}
			if ( is_array( $entity ) && isset( $entity['author'] ) ) {
				unset( $data[ $key ]['author'] );
			}
		}
		return $data;
	},
	99
);

function fuh_schema_graph() {
	$graph = array();
	$own   = ! fuh_seo_plugin_active();

	if ( is_front_page() ) {
		$graph[] = fuh_schema_hospital();
	}

	if ( is_singular( 'fuh_doctor' ) ) {
		$id  = get_queried_object_id();
		$doc = array(
			'@type'               => 'Physician',
			'name'                => fuh_plain_title( $id ),
			'url'                 => get_permalink( $id ),
			'hospitalAffiliation' => fuh_schema_hospital_ref(),
			'worksFor'            => fuh_schema_hospital_ref(),
			'address'             => fuh_schema_hospital()['address'],
			'telephone'           => fuh_mod( 'phone_primary' ),
		);
		if ( has_post_thumbnail( $id ) ) {
			$doc['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$spec = implode( ', ', array_filter( array( get_post_meta( $id, '_fuh_qualifications', true ), get_post_meta( $id, '_fuh_designation', true ) ) ) );
		if ( $spec ) {
			$doc['description'] = $spec;
		}
		$role = strtolower( get_post_meta( $id, '_fuh_designation', true ) . ' ' . get_post_meta( $id, '_fuh_qualifications', true ) );
		if ( false !== strpos( $role, 'gyn' ) ) {
			$doc['medicalSpecialty'] = array( 'Gynecologic', 'Obstetric' );
		}
		if ( get_post_meta( $id, '_fuh_designation', true ) ) {
			$doc['jobTitle'] = get_post_meta( $id, '_fuh_designation', true );
		}
		$pmdc = get_post_meta( $id, '_fuh_pmdc', true );
		if ( $pmdc ) {
			$doc['identifier'] = array( '@type' => 'PropertyValue', 'propertyID' => 'PMDC', 'value' => $pmdc );
		}
		$graph[] = $doc;
	}

	if ( is_singular( 'fuh_service' ) ) {
		$id      = get_queried_object_id();
		$desc    = html_entity_decode( wp_strip_all_tags( get_the_excerpt( $id ) ), ENT_QUOTES, 'UTF-8' );
		$graph[] = array(
			'@type'        => 'MedicalWebPage',
			'@id'          => get_permalink( $id ) . '#webpage',
			'name'         => fuh_plain_title( $id ),
			'url'          => get_permalink( $id ),
			'description'  => $desc,
			'lastReviewed' => get_the_modified_date( 'Y-m-d', $id ),
			'publisher'    => fuh_schema_hospital_ref(),
			'mainEntity'   => array( '@id' => get_permalink( $id ) . '#service' ),
		);
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => get_permalink( $id ) . '#service',
			'name'        => fuh_plain_title( $id ) . ' in Lodhran',
			'serviceType' => fuh_plain_title( $id ),
			'description' => $desc,
			'url'         => get_permalink( $id ),
			'provider'    => fuh_schema_hospital_ref(),
			'areaServed'  => array( '@type' => 'City', 'name' => 'Lodhran' ),
		);
	}

	if ( $own && is_singular( 'post' ) ) {
		$id      = get_queried_object_id();
		$post    = get_post( $id );
		$article = array(
			'@type'         => 'Article',
			'headline'      => fuh_plain_title( $id ),
			'datePublished' => get_the_date( 'c', $id ),
			'dateModified'  => get_the_modified_date( 'c', $id ),
			'author'        => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ) ),
			'publisher'     => array( '@type' => 'Hospital', 'name' => fuh_name(), 'url' => home_url( '/' ) ),
			'mainEntityOfPage' => get_permalink( $id ),
		);
		if ( has_post_thumbnail( $id ) ) {
			$article['image'] = get_the_post_thumbnail_url( $id, 'large' );
		}
		$graph[] = $article;
	}

	if ( is_singular() ) {
		$faqs = fuh_extract_faqs( get_post_field( 'post_content', get_queried_object_id() ) );
		if ( $faqs ) {
			$graph[] = array( '@type' => 'FAQPage', 'mainEntity' => $faqs );
		}
	}

	if ( ! is_front_page() ) {
		$items = fuh_breadcrumb_items();
		if ( count( $items ) > 1 ) {
			$list = array();
			foreach ( $items as $i => $item ) {
				$el = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => html_entity_decode( wp_strip_all_tags( $item[0] ), ENT_QUOTES, 'UTF-8' ) );
				if ( $item[1] ) {
					$el['item'] = $item[1];
				}
				$list[] = $el;
			}
			$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
		}
	}
	return $graph;
}

function fuh_output_schema() {
	$graph = fuh_schema_graph();
	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'fuh_output_schema', 20 );

/* ---------- Crawl hygiene and AI answer engines (v1.2) ---------- */

// Keep usernames out of public sitemaps and the REST API.
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		unset( $taxonomies['category'], $taxonomies['post_tag'] );
		return $taxonomies;
	}
);
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/** Plain-text summary for AI assistants (llms.txt convention), served at /llms.txt. */
function fuh_llms_txt() {
	$out   = array();
	$out[] = '# ' . fuh_name();
	$out[] = '';
	$out[] = '> ' . wp_strip_all_tags( fuh_mod( 'seo_home_desc' ) );
	$out[] = '';
	$out[] = '- Address: ' . fuh_mod( 'address' );
	$out[] = '- Phone / WhatsApp: ' . fuh_mod( 'phone_primary' );
	if ( fuh_mod( 'phone_secondary' ) ) {
		$out[] = '- Additional phone: ' . fuh_mod( 'phone_secondary' );
	}
	if ( fuh_mod( 'founded' ) ) {
		$out[] = '- Opened: ' . wp_date( 'j F Y', strtotime( fuh_mod( 'founded' ) ) );
	}
	if ( fuh_mod( 'email' ) ) {
		$out[] = '- Email: ' . fuh_mod( 'email' );
	}
	$out[] = '- Hospital: open 24/7 for emergency and inpatient care';
	$out[] = '- OPD: ' . fuh_mod( 'opd_days' ) . ', ' . fuh_mod( 'opd_hours' ) . ( fuh_mod( 'opd_closed' ) ? ' (' . fuh_mod( 'opd_closed' ) . ')' : '' );
	if ( fuh_mod( 'phc_licence' ) ) {
		$out[] = '- Punjab Healthcare Commission (PHC) licence: ' . fuh_mod( 'phc_licence' );
	}
	$out[] = '- Book an appointment: ' . home_url( '/appointment/' );
	$sections = array(
		'Pages'    => get_pages( array( 'sort_column' => 'menu_order' ) ),
		'Services' => get_posts( array( 'post_type' => 'fuh_service', 'numberposts' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ),
		'Doctors'  => get_posts( array( 'post_type' => 'fuh_doctor', 'numberposts' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ),
	);
	foreach ( $sections as $label => $items ) {
		if ( ! $items ) {
			continue;
		}
		$out[] = '';
		$out[] = '## ' . $label;
		foreach ( $items as $item ) {
			$desc  = html_entity_decode( wp_strip_all_tags( get_the_excerpt( $item ) ), ENT_QUOTES, 'UTF-8' );
			if ( 'fuh_doctor' === $item->post_type ) {
				$desc = implode( ', ', array_filter( array( get_post_meta( $item->ID, '_fuh_qualifications', true ), get_post_meta( $item->ID, '_fuh_designation', true ) ) ) );
			}
			$out[] = '- [' . html_entity_decode( get_the_title( $item ), ENT_QUOTES, 'UTF-8' ) . '](' . get_permalink( $item ) . ')' . ( $desc ? ': ' . $desc : '' );
		}
	}
	return implode( "\n", $out ) . "\n";
}
add_action(
	'parse_request',
	function ( $wp ) {
		if ( 'llms.txt' !== $wp->request ) {
			return;
		}
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo fuh_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text.
		exit;
	}
);

/* ---------- IndexNow (Bing, Copilot, Yandex and others learn about new or changed pages at once) ---------- */

/** Public IndexNow key, created once. It is meant to be public: it only proves the pings come from this site. */
function fuh_indexnow_key() {
	$key = get_option( 'fuh_indexnow_key' );
	if ( ! $key ) {
		$key = strtolower( wp_generate_password( 32, false, false ) );
		update_option( 'fuh_indexnow_key', $key, false );
	}
	return $key;
}

/** Serve /<key>.txt so search engines can verify the key. */
function fuh_indexnow_keyfile() {
	$key  = fuh_indexnow_key();
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( '/' . $key . '.txt' === $path ) {
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo $key; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
}
add_action( 'init', 'fuh_indexnow_keyfile', 0 );

/** Ping IndexNow when a public page, service, doctor or article is published or updated. */
function fuh_indexnow_ping( $new, $old, $post ) {
	if ( 'publish' !== $new && 'publish' !== $old ) {
		return;
	}
	if ( wp_is_post_revision( $post ) || ! in_array( $post->post_type, array( 'page', 'post', 'fuh_service', 'fuh_doctor' ), true ) ) {
		return;
	}
	$url  = get_permalink( $post );
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $url || ! $host || in_array( $host, array( 'localhost', '127.0.0.1' ), true ) ) {
		return;
	}
	$key = fuh_indexnow_key();
	wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'blocking' => false,
			'timeout'  => 3,
			'headers'  => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'     => wp_json_encode( array( 'host' => $host, 'key' => $key, 'keyLocation' => home_url( '/' . $key . '.txt' ), 'urlList' => array( $url, home_url( '/' ) ) ) ),
		)
	);
}
add_action( 'transition_post_status', 'fuh_indexnow_ping', 10, 3 );

/* ---------- v1.5.0: Rank Math share image, empty placeholder pages, root favicon ---------- */

/** Rank Math: use the theme's share image where a page has no image of its own. */
function fuh_rm_default_image( $image ) {
	if ( is_singular() && has_post_thumbnail() ) {
		return;
	}
	if ( is_object( $image ) && method_exists( $image, 'add_image' ) ) {
		$image->add_image( fuh_asset( 'images/og-fuh-2027.jpg' ) );
	}
}
add_action( 'rank_math/opengraph/facebook/add_additional_images', 'fuh_rm_default_image' );
add_action( 'rank_math/opengraph/twitter/add_additional_images', 'fuh_rm_default_image' );

/**
 * True for a page that is only a placeholder: the Gallery with no images, or the
 * Health Articles page with no published articles. Such pages get noindex and stay
 * out of the sitemap, and return by themselves once they have content.
 *
 * @param int $id Page ID.
 */
function fuh_is_placeholder_page( $id ) {
	$id = (int) $id;
	if ( ! $id ) {
		return false;
	}
	if ( (int) get_option( 'page_for_posts' ) === $id ) {
		return 0 === (int) wp_count_posts( 'post' )->publish;
	}
	if ( 'templates/gallery.php' === get_page_template_slug( $id ) ) {
		return false === stripos( (string) get_post_field( 'post_content', $id ), '<img' );
	}
	return false;
}

function fuh_current_is_placeholder() {
	if ( is_home() && ! is_front_page() ) {
		return fuh_is_placeholder_page( get_option( 'page_for_posts' ) );
	}
	return is_page() && fuh_is_placeholder_page( get_queried_object_id() );
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( fuh_current_is_placeholder() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( fuh_current_is_placeholder() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}
);
add_filter(
	'rank_math/sitemap/entry',
	function ( $url, $type, $post ) {
		return ( 'post' === $type && is_object( $post ) && 'page' === $post->post_type && fuh_is_placeholder_page( $post->ID ) ) ? false : $url;
	},
	10,
	3
);
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args, $post_type ) {
		if ( 'page' === $post_type ) {
			$skip = array();
			foreach ( get_pages() as $p ) {
				if ( fuh_is_placeholder_page( $p->ID ) ) {
					$skip[] = $p->ID;
				}
			}
			if ( $skip ) {
				$args['post__not_in'] = isset( $args['post__not_in'] ) ? array_merge( (array) $args['post__not_in'], $skip ) : $skip;
			}
		}
		return $args;
	},
	10,
	2
);

/** Serve /favicon.ico from the theme (WordPress routes it here when no file exists at the web root). */
add_action(
	'do_faviconico',
	function () {
		$file = FUH_DIR . '/assets/images/favicon.ico';
		if ( is_readable( $file ) ) {
			header( 'Content-Type: image/x-icon' );
			header( 'Cache-Control: public, max-age=604800' );
			readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			exit;
		}
	}
);

/** Rank Math: drop the "Written by <login>" share data, which shows the admin login name. */
add_filter(
	'rank_math/opengraph/slack_enhanced_data',
	function ( $data ) {
		if ( is_array( $data ) ) {
			foreach ( array_keys( $data ) as $label ) {
				if ( false !== stripos( (string) $label, 'written' ) ) {
					unset( $data[ $label ] );
				}
			}
		}
		return $data;
	}
);
