<?php
/**
 * Appointment requests: public form handler, private storage, admin management.
 *
 * Security: nonce (CSRF), honeypot + time trap + per-IP rate limit (spam),
 * strict validation, records stored as private posts visible only to
 * Editors and Administrators, IP stored only as a salted hash.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

const FUH_APPT_STATUSES = array(
	'pending'   => 'Pending',
	'confirmed' => 'Confirmed',
	'completed' => 'Completed',
	'cancelled' => 'Cancelled',
);

function fuh_register_appointments() {
	register_post_type(
		'fuh_appointment',
		array(
			'labels'          => array(
				'name'          => __( 'Appointments', 'fuh' ),
				'singular_name' => __( 'Appointment', 'fuh' ),
				'edit_item'     => __( 'Appointment request', 'fuh' ),
				'all_items'     => __( 'All Requests', 'fuh' ),
				'not_found'     => __( 'No appointment requests yet.', 'fuh' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-calendar-alt',
			'menu_position'   => 20,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fuh_register_appointments' );

/** Weekday (0–6) on which appointments are refused, or -1. */
function fuh_closed_weekday() {
	return (int) fuh_mod( 'closed_weekday' );
}

/**
 * Validate submitted data. Returns [clean data, error code or ''].
 *
 * @param array $in Raw (unslashed) input.
 */
function fuh_validate_appointment( $in ) {
	$d = array(
		'name'    => sanitize_text_field( isset( $in['fuh_name'] ) ? $in['fuh_name'] : '' ),
		'phone'   => sanitize_text_field( isset( $in['fuh_phone'] ) ? $in['fuh_phone'] : '' ),
		'service' => absint( isset( $in['fuh_service'] ) ? $in['fuh_service'] : 0 ),
		'doctor'  => absint( isset( $in['fuh_doctor'] ) ? $in['fuh_doctor'] : 0 ),
		'date'    => sanitize_text_field( isset( $in['fuh_date'] ) ? $in['fuh_date'] : '' ),
		'message' => sanitize_textarea_field( isset( $in['fuh_message'] ) ? $in['fuh_message'] : '' ),
	);

	$len = function_exists( 'mb_strlen' ) ? 'mb_strlen' : 'strlen';
	if ( $len( $d['name'] ) < 2 || $len( $d['name'] ) > 80 ) {
		return array( $d, 'name' );
	}
	// Pakistani mobile/landline: 10–13 digits after removing spaces, dashes and +.
	$digits = preg_replace( '/\D+/', '', $d['phone'] );
	if ( strlen( $digits ) < 10 || strlen( $digits ) > 13 ) {
		return array( $d, 'phone' );
	}
	if ( $d['service'] && 'fuh_service' !== get_post_type( $d['service'] ) ) {
		$d['service'] = 0;
	}
	if ( $d['doctor'] && 'fuh_doctor' !== get_post_type( $d['doctor'] ) ) {
		$d['doctor'] = 0;
	}
	$date = DateTime::createFromFormat( '!Y-m-d', $d['date'], wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $d['date'] ) {
		return array( $d, 'date' );
	}
	$today = new DateTime( 'today', wp_timezone() );
	$max   = ( clone $today )->modify( '+' . max( 1, (int) fuh_mod( 'appt_max_days' ) ) . ' days' );
	if ( $date < $today || $date > $max ) {
		return array( $d, 'date' );
	}
	if ( (int) $date->format( 'w' ) === fuh_closed_weekday() ) {
		return array( $d, 'closed' );
	}
	if ( $len( $d['message'] ) > 500 ) {
		$d['message'] = function_exists( 'mb_substr' ) ? mb_substr( $d['message'], 0, 500 ) : substr( $d['message'], 0, 500 );
	}
	if ( empty( $in['fuh_consent'] ) ) {
		return array( $d, 'consent' );
	}
	return array( $d, '' );
}

function fuh_appointment_error_text( $code ) {
	$map = array(
		'nonce'   => __( 'Your session expired. Please reload the page and try again.', 'fuh' ),
		'spam'    => __( 'Your request could not be sent. Please call the hospital.', 'fuh' ),
		'rate'    => __( 'Too many requests from your connection. Please call the hospital or try again later.', 'fuh' ),
		'name'    => __( 'Please enter the patient’s name.', 'fuh' ),
		'phone'   => __( 'Please enter a valid mobile number, e.g. 0300 1234567.', 'fuh' ),
		'date'    => __( 'Please choose a valid date from today onwards.', 'fuh' ),
		'closed'  => __( 'OPD is closed on the selected day. Please choose another date.', 'fuh' ),
		'consent' => __( 'Please agree to be contacted about your request.', 'fuh' ),
		'captcha' => __( 'Please tick “I’m not a robot” and try again.', 'fuh' ),
		'save'    => __( 'Something went wrong. Please call the hospital.', 'fuh' ),
	);
	return isset( $map[ $code ] ) ? $map[ $code ] : $map['save'];
}

/** Handle the form post (admin-post.php). */
function fuh_handle_appointment() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'appt', 'appt_error' ), $back );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'appt_error', $code, $back ) . '#appointment-form' );
		exit;
	};

	if ( ! isset( $_POST['fuh_appt_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fuh_appt_nonce'] ) ), 'fuh_appointment' ) ) {
		$fail( 'nonce' );
	}
	// Honeypot must stay empty; a human needs at least 3 seconds to fill the form.
	$started = isset( $_POST['fuh_ts'] ) ? (int) $_POST['fuh_ts'] : 0;
	if ( ! empty( $_POST['fuh_website'] ) || ( $started && time() - $started < 3 ) ) {
		$fail( 'spam' );
	}

	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( fuh_recaptcha_on() && ! fuh_recaptcha_ok( isset( $_POST['g-recaptcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['g-recaptcha-response'] ) ) : '', $ip ) ) {
		$fail( 'captcha' );
	}
	$ip_hash = wp_hash( $ip );
	$rate    = 'fuh_appt_' . substr( $ip_hash, 0, 20 );
	$count   = (int) get_transient( $rate );
	if ( $count >= 5 ) {
		$fail( 'rate' );
	}

	list( $d, $err ) = fuh_validate_appointment( wp_unslash( $_POST ) );
	if ( $err ) {
		$fail( $err );
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'fuh_appointment',
			'post_status' => 'private',
			'post_title'  => $d['name'] . ' – ' . $d['date'],
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$fail( 'save' );
	}
	foreach ( $d as $k => $v ) {
		update_post_meta( $id, '_fuh_' . $k, $v );
	}
	update_post_meta( $id, '_fuh_status', 'pending' );
	update_post_meta( $id, '_fuh_ip_hash', $ip_hash );
	set_transient( $rate, $count + 1, HOUR_IN_SECONDS );

	update_post_meta( $id, '_fuh_mail_sent', fuh_notify_appointment( $id, $d ) ? 'yes' : 'no' );

	wp_safe_redirect( add_query_arg( 'appt', 'sent', $back ) . '#appointment-form' );
	exit;
}
add_action( 'admin_post_nopriv_fuh_appointment', 'fuh_handle_appointment' );
add_action( 'admin_post_fuh_appointment', 'fuh_handle_appointment' );

/**
 * Email the hospital about a new request.
 *
 * @param int   $id Appointment ID.
 * @param array $d  Clean data.
 */
function fuh_notify_appointment( $id, $d ) {
	$to = fuh_mod( 'appt_email' ) ? fuh_mod( 'appt_email' ) : get_option( 'admin_email' );
	if ( ! $to ) {
		return false;
	}
	$lines = array(
		'Patient: ' . $d['name'],
		'Mobile: ' . $d['phone'],
		'Department: ' . ( $d['service'] ? get_the_title( $d['service'] ) : 'Not specified' ),
		'Doctor: ' . ( $d['doctor'] ? get_the_title( $d['doctor'] ) : 'Any available' ),
		'Preferred date: ' . $d['date'],
		'Message: ' . ( $d['message'] ? $d['message'] : '-' ),
		'',
		'Manage: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ),
	);
	/* translators: 1 patient name 2 date */
	return wp_mail( $to, sprintf( __( 'New appointment request: %1$s (%2$s)', 'fuh' ), $d['name'], $d['date'] ), implode( "\n", $lines ) );
}

/** Check a reCAPTCHA v2 token with Google. Fails closed if Google cannot be reached. */
function fuh_recaptcha_ok( $token, $ip ) {
	if ( '' === $token ) {
		return false;
	}
	$res = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 10,
			'body'    => array(
				'secret'   => fuh_mod( 'recaptcha_secret' ),
				'response' => $token,
				'remoteip' => $ip,
			),
		)
	);
	if ( is_wp_error( $res ) ) {
		return false;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	return ! empty( $body['success'] );
}

/** Load the reCAPTCHA script only on pages that show the form, and only once keys are saved. */
function fuh_recaptcha_script() {
	if ( fuh_recaptcha_on() ) {
		wp_enqueue_script( 'google-recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'async' ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}

/* ---------- Admin ---------- */

add_filter(
	'manage_fuh_appointment_posts_columns',
	function () {
		return array(
			'cb'           => '<input type="checkbox">',
			'title'        => __( 'Patient', 'fuh' ),
			'fuh_phone'    => __( 'Mobile', 'fuh' ),
			'fuh_service'  => __( 'Department', 'fuh' ),
			'fuh_date'     => __( 'Preferred date', 'fuh' ),
			'fuh_status'   => __( 'Status', 'fuh' ),
			'date'         => __( 'Received', 'fuh' ),
		);
	}
);

add_action(
	'manage_fuh_appointment_posts_custom_column',
	function ( $col, $id ) {
		switch ( $col ) {
			case 'fuh_phone':
				$phone = get_post_meta( $id, '_fuh_phone', true );
				echo '<a href="' . esc_url( fuh_tel( $phone ) ) . '">' . esc_html( $phone ) . '</a> · <a href="' . esc_url( 'https://wa.me/' . fuh_phone_digits( $phone ) ) . '" target="_blank" rel="noopener">WhatsApp</a>';
				break;
			case 'fuh_service':
				$s = (int) get_post_meta( $id, '_fuh_service', true );
				echo esc_html( $s ? get_the_title( $s ) : '—' );
				break;
			case 'fuh_date':
				echo esc_html( get_post_meta( $id, '_fuh_date', true ) );
				break;
			case 'fuh_status':
				$st = get_post_meta( $id, '_fuh_status', true );
				$st = isset( FUH_APPT_STATUSES[ $st ] ) ? $st : 'pending';
				echo '<span class="fuh-status fuh-status-' . esc_attr( $st ) . '">' . esc_html( FUH_APPT_STATUSES[ $st ] ) . '</span>';
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_edit-fuh_appointment_sortable_columns',
	function ( $cols ) {
		$cols['fuh_date'] = 'fuh_date';
		return $cols;
	}
);

/** Sort by preferred date, and filter by status. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() || ! $q->is_main_query() || 'fuh_appointment' !== $q->get( 'post_type' ) ) {
			return;
		}
		if ( 'fuh_date' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_fuh_date' );
			$q->set( 'orderby', 'meta_value' );
		}
		$status = isset( $_GET['fuh_status'] ) ? sanitize_key( $_GET['fuh_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $status && isset( FUH_APPT_STATUSES[ $status ] ) ) {
			$q->set( 'meta_query', array( array( 'key' => '_fuh_status', 'value' => $status ) ) );
		}
	}
);

add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'fuh_appointment' !== $type ) {
			return;
		}
		$cur = isset( $_GET['fuh_status'] ) ? sanitize_key( $_GET['fuh_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="fuh_status"><option value="">' . esc_html__( 'All statuses', 'fuh' ) . '</option>';
		foreach ( FUH_APPT_STATUSES as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '" ' . selected( $cur, $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select>';
	}
);

/** Pending count bubble in the admin menu. */
add_action(
	'admin_menu',
	function () {
		global $menu;
		$pending = get_posts(
			array(
				'post_type'      => 'fuh_appointment',
				'post_status'    => 'private',
				'meta_key'       => '_fuh_status', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
				'posts_per_page' => 99,
				'no_found_rows'  => true,
			)
		);
		if ( ! $pending ) {
			return;
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=fuh_appointment' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . count( $pending ) . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	}
);

add_action(
	'add_meta_boxes_fuh_appointment',
	function () {
		add_meta_box( 'fuh_appt_details', __( 'Request details', 'fuh' ), 'fuh_render_appointment_box', 'fuh_appointment', 'normal', 'high' );
	}
);

/**
 * Details + status box.
 *
 * @param WP_Post $post Appointment.
 */
function fuh_render_appointment_box( $post ) {
	wp_nonce_field( 'fuh_appt_admin', 'fuh_appt_admin_nonce' );
	$m      = function ( $k ) use ( $post ) {
		return get_post_meta( $post->ID, '_fuh_' . $k, true );
	};
	$phone  = $m( 'phone' );
	$status = $m( 'status' ) ? $m( 'status' ) : 'pending';
	$msg    = sprintf(
		/* translators: 1 patient 2 hospital 3 date */
		__( 'Assalam o Alaikum %1$s, this is %2$s. Your appointment request for %3$s has been received.', 'fuh' ),
		$m( 'name' ),
		fuh_name(),
		$m( 'date' )
	);
	echo '<table class="form-table"><tbody>';
	$rows = array(
		__( 'Patient', 'fuh' )        => esc_html( $m( 'name' ) ),
		__( 'Mobile', 'fuh' )         => '<a href="' . esc_url( fuh_tel( $phone ) ) . '">' . esc_html( $phone ) . '</a> &nbsp; <a class="button" target="_blank" rel="noopener" href="' . esc_url( 'https://wa.me/' . fuh_phone_digits( $phone ) . '?text=' . rawurlencode( $msg ) ) . '">' . esc_html__( 'Message on WhatsApp', 'fuh' ) . '</a>',
		__( 'Department', 'fuh' )     => esc_html( $m( 'service' ) ? get_the_title( (int) $m( 'service' ) ) : '—' ),
		__( 'Doctor', 'fuh' )         => esc_html( $m( 'doctor' ) ? get_the_title( (int) $m( 'doctor' ) ) : __( 'Any available', 'fuh' ) ),
		__( 'Preferred date', 'fuh' ) => esc_html( $m( 'date' ) ),
		__( 'Message', 'fuh' )        => nl2br( esc_html( $m( 'message' ) ) ),
	);
	foreach ( $rows as $label => $html ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
	$fuh_mail = get_post_meta( $post->ID, '_fuh_mail_sent', true );
	if ( $fuh_mail ) {
		echo '<tr><th scope="row">' . esc_html__( 'Email to hospital', 'fuh' ) . '</th><td>' . ( 'yes' === $fuh_mail ? esc_html__( 'Sent by WordPress', 'fuh' ) : '<strong>' . esc_html__( 'Not sent: check the site email settings', 'fuh' ) . '</strong>' ) . '</td></tr>';
	}
	echo '<tr><th scope="row"><label for="fuh_status">' . esc_html__( 'Status', 'fuh' ) . '</label></th><td><select name="fuh_status" id="fuh_status">';
	foreach ( FUH_APPT_STATUSES as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $status, $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th scope="row"><label for="fuh_note">' . esc_html__( 'Staff note (internal)', 'fuh' ) . '</label></th><td><textarea class="large-text" rows="3" name="fuh_note" id="fuh_note">' . esc_textarea( $m( 'note' ) ) . '</textarea></td></tr>';
	echo '</tbody></table>';
	echo '<p class="description">' . esc_html__( 'Patient data is private. Delete requests you no longer need (see Privacy Policy).', 'fuh' ) . '</p>';
}

add_action(
	'save_post_fuh_appointment',
	function ( $post_id ) {
		if ( ! isset( $_POST['fuh_appt_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fuh_appt_admin_nonce'] ) ), 'fuh_appt_admin' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$status = isset( $_POST['fuh_status'] ) ? sanitize_key( $_POST['fuh_status'] ) : 'pending';
		update_post_meta( $post_id, '_fuh_status', isset( FUH_APPT_STATUSES[ $status ] ) ? $status : 'pending' );
		update_post_meta( $post_id, '_fuh_note', sanitize_textarea_field( wp_unslash( isset( $_POST['fuh_note'] ) ? $_POST['fuh_note'] : '' ) ) );
	}
);

/** Keep appointment records private even if someone clicks Publish. */
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( 'fuh_appointment' === $data['post_type'] && ! in_array( $data['post_status'], array( 'trash', 'auto-draft' ), true ) ) {
			$data['post_status'] = 'private';
		}
		return $data;
	}
);

add_action(
	'admin_head',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'fuh_appointment' !== $screen->post_type ) {
			return;
		}
		echo '<style>.fuh-status{padding:2px 8px;border-radius:10px;font-weight:600;font-size:12px}.fuh-status-pending{background:#fff3cd;color:#7a5b00}.fuh-status-confirmed{background:#d1e7ff;color:#0866b5}.fuh-status-completed{background:#d4edda;color:#1e6b34}.fuh-status-cancelled{background:#f8d7da;color:#8a1c25}#minor-publishing{display:none}</style>';
	}
);
