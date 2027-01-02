<?php
/**
 * Contact form (Contact Us page). Same protections as the appointment form:
 * nonce, honeypot, time trap, optional reCAPTCHA, per-IP rate limit.
 * Each message is saved (Appointments > Contact Messages) and emailed to the hospital.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_register_messages() {
	register_post_type(
		'fuh_message',
		array(
			'labels'          => array(
				'name'          => __( 'Contact Messages', 'fuh' ),
				'singular_name' => __( 'Contact Message', 'fuh' ),
				'edit_item'     => __( 'Contact message', 'fuh' ),
				'all_items'     => __( 'Contact Messages', 'fuh' ),
				'not_found'     => __( 'No contact messages yet.', 'fuh' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=fuh_appointment',
			'show_in_rest'    => false,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fuh_register_messages' );

/** Error texts for the contact form. */
function fuh_contact_error_text( $code ) {
	$map = array(
		'name'    => __( 'Please enter your name.', 'fuh' ),
		'phone'   => __( 'Please enter a valid mobile number, e.g. 0300 1234567.', 'fuh' ),
		'email'   => __( 'Please enter a valid email address, or leave it empty.', 'fuh' ),
		'message' => __( 'Please write your message.', 'fuh' ),
	);
	return isset( $map[ $code ] ) ? $map[ $code ] : fuh_appointment_error_text( $code );
}

/**
 * Validate input. Returns [clean data, error code or ''].
 *
 * @param array $in Raw (unslashed) input.
 */
function fuh_validate_contact( $in ) {
	$len = function_exists( 'mb_strlen' ) ? 'mb_strlen' : 'strlen';
	$cut = function ( $s, $n ) {
		return function_exists( 'mb_substr' ) ? mb_substr( $s, 0, $n ) : substr( $s, 0, $n );
	};
	$d = array(
		'name'    => sanitize_text_field( isset( $in['fuh_c_name'] ) ? $in['fuh_c_name'] : '' ),
		'phone'   => sanitize_text_field( isset( $in['fuh_c_phone'] ) ? $in['fuh_c_phone'] : '' ),
		'email'   => sanitize_email( isset( $in['fuh_c_email'] ) ? $in['fuh_c_email'] : '' ),
		'subject' => $cut( sanitize_text_field( isset( $in['fuh_c_subject'] ) ? $in['fuh_c_subject'] : '' ), 120 ),
		'message' => $cut( sanitize_textarea_field( isset( $in['fuh_c_message'] ) ? $in['fuh_c_message'] : '' ), 1500 ),
	);
	if ( $len( $d['name'] ) < 2 || $len( $d['name'] ) > 80 ) {
		return array( $d, 'name' );
	}
	$digits = preg_replace( '/\D+/', '', $d['phone'] );
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 13 ) {
		return array( $d, 'phone' );
	}
	if ( ! empty( $in['fuh_c_email'] ) && ! is_email( $d['email'] ) ) {
		return array( $d, 'email' );
	}
	if ( $len( trim( $d['message'] ) ) < 5 ) {
		return array( $d, 'message' );
	}
	if ( empty( $in['fuh_c_consent'] ) ) {
		return array( $d, 'consent' );
	}
	return array( $d, '' );
}

/** Handle the contact form post (admin-post.php). */
function fuh_handle_contact() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'msg', 'msg_error' ), $back );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'msg_error', $code, $back ) . '#contact-form' );
		exit;
	};

	if ( ! isset( $_POST['fuh_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fuh_contact_nonce'] ) ), 'fuh_contact' ) ) {
		$fail( 'nonce' );
	}
	$started = isset( $_POST['fuh_ts'] ) ? (int) $_POST['fuh_ts'] : 0;
	if ( ! empty( $_POST['fuh_website'] ) || ( $started && time() - $started < 3 ) ) {
		$fail( 'spam' );
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( fuh_recaptcha_on() && ! fuh_recaptcha_ok( isset( $_POST['g-recaptcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '', $ip ) ) {
		$fail( 'captcha' );
	}
	$ip_hash = wp_hash( $ip );
	$rate    = 'fuh_msg_' . substr( $ip_hash, 0, 20 );
	$count   = (int) get_transient( $rate );
	if ( $count >= 5 ) {
		$fail( 'rate' );
	}

	list( $d, $err ) = fuh_validate_contact( wp_unslash( $_POST ) );
	if ( $err ) {
		$fail( $err );
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'fuh_message',
			'post_status'  => 'private',
			'post_title'   => $d['name'] . ' – ' . ( $d['subject'] ? $d['subject'] : __( 'Contact message', 'fuh' ) ),
			'post_content' => $d['message'],
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$fail( 'save' );
	}
	foreach ( array( 'name', 'phone', 'email', 'subject' ) as $k ) {
		update_post_meta( $id, '_fuh_' . $k, $d[ $k ] );
	}
	update_post_meta( $id, '_fuh_ip_hash', $ip_hash );
	set_transient( $rate, $count + 1, HOUR_IN_SECONDS );
	update_post_meta( $id, '_fuh_mail_sent', fuh_notify_contact( $id, $d ) ? 'yes' : 'no' );

	wp_safe_redirect( add_query_arg( 'msg', 'sent', $back ) . '#contact-form' );
	exit;
}
add_action( 'admin_post_nopriv_fuh_contact', 'fuh_handle_contact' );
add_action( 'admin_post_fuh_contact', 'fuh_handle_contact' );

/**
 * Email the hospital. Reply-To is the visitor's email when given.
 *
 * @param int   $id Message ID.
 * @param array $d  Clean data.
 */
function fuh_notify_contact( $id, $d ) {
	$to = fuh_mod( 'appt_email' ) ? fuh_mod( 'appt_email' ) : get_option( 'admin_email' );
	if ( ! $to ) {
		return false;
	}
	$lines   = array(
		'Name: ' . $d['name'],
		'Mobile: ' . $d['phone'],
		'Email: ' . ( $d['email'] ? $d['email'] : '-' ),
		'Subject: ' . ( $d['subject'] ? $d['subject'] : '-' ),
		'',
		$d['message'],
		'',
		'View: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ),
	);
	$headers = $d['email'] ? array( 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $d['name'] ) . ' <' . $d['email'] . '>' ) : array();
	/* translators: 1 subject 2 name */
	return wp_mail( $to, sprintf( __( 'Website contact message: %1$s (%2$s)', 'fuh' ), $d['subject'] ? $d['subject'] : __( 'General', 'fuh' ), $d['name'] ), implode( "\n", $lines ), $headers );
}

/** Admin: show sender details and email status above the message. */
add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( 'fuh_message' !== $post->post_type ) {
			return;
		}
		$m = function ( $k ) use ( $post ) {
			return (string) get_post_meta( $post->ID, '_fuh_' . $k, true );
		};
		echo '<table class="widefat striped" style="margin:12px 0"><tbody>';
		foreach ( array( 'name' => __( 'Name', 'fuh' ), 'phone' => __( 'Mobile', 'fuh' ), 'email' => __( 'Email', 'fuh' ), 'subject' => __( 'Subject', 'fuh' ) ) as $k => $label ) {
			echo '<tr><th style="width:160px">' . esc_html( $label ) . '</th><td>' . esc_html( $m( $k ) ? $m( $k ) : '-' ) . '</td></tr>';
		}
		echo '<tr><th>' . esc_html__( 'Email to hospital', 'fuh' ) . '</th><td>' . esc_html( 'yes' === $m( 'mail_sent' ) ? __( 'Sent by WordPress', 'fuh' ) : __( 'Not sent', 'fuh' ) ) . '</td></tr>';
		echo '</tbody></table>';
	}
);
