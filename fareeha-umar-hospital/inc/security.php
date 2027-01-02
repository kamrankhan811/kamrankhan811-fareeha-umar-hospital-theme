<?php
/**
 * Light hardening that a theme can do safely: response headers, no version leaks,
 * and no public list of user names (author archives, ?author=N, oEmbed author).
 * HSTS is left to the host: once browsers cache it, it cannot be taken back quickly.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

/** Security headers for every front-end and admin response. */
function fuh_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'X-Powered-By' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()' );
}
add_action( 'send_headers', 'fuh_security_headers' );
add_action( 'admin_init', 'fuh_security_headers' );
add_action( 'login_init', 'fuh_security_headers' );

// No WordPress version in the page head or feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** Author archives and ?author=N reveal the admin login name: send them to the home page. */
function fuh_block_author_pages() {
	if ( is_admin() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only redirect.
	if ( is_author() || isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'fuh_block_author_pages', 1 );
add_filter( 'author_link', function () { return home_url( '/' ); } );

/** oEmbed responses name the post author (the admin login): drop it. */
add_filter(
	'oembed_response_data',
	function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);

/** Keep the users REST endpoints for logged-in editors only. */
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\\d]+)'] );
		}
		return $endpoints;
	}
);

/** Login errors should not say whether the user name exists. */
add_filter( 'login_errors', function () { return __( 'The login details are not correct.', 'fuh' ); } );
