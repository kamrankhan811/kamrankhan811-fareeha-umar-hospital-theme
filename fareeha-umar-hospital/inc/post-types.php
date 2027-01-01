<?php
/**
 * Services and Doctors content types with their admin fields.
 *
 * Content is stored in the database, so it survives a theme switch;
 * it is only hidden while another theme is active.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

function fuh_register_post_types() {
	register_post_type(
		'fuh_service',
		array(
			'labels'        => array(
				'name'          => __( 'Services', 'fuh' ),
				'singular_name' => __( 'Service', 'fuh' ),
				'add_new_item'  => __( 'Add New Service', 'fuh' ),
				'edit_item'     => __( 'Edit Service', 'fuh' ),
				'all_items'     => __( 'All Services', 'fuh' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-heart',
			'menu_position' => 21,
			'has_archive'   => false,
			'hierarchical'  => false,
			'rewrite'       => array( 'slug' => 'services', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	register_post_type(
		'fuh_doctor',
		array(
			'labels'        => array(
				'name'          => __( 'Doctors', 'fuh' ),
				'singular_name' => __( 'Doctor', 'fuh' ),
				'add_new_item'  => __( 'Add New Doctor', 'fuh' ),
				'edit_item'     => __( 'Edit Doctor', 'fuh' ),
				'all_items'     => __( 'All Doctors', 'fuh' ),
				'featured_image'     => __( 'Doctor photo', 'fuh' ),
				'set_featured_image' => __( 'Set doctor photo', 'fuh' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 22,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'doctors', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'fuh_register_post_types' );

/** Field definitions: key => [label, type, help]. */
function fuh_doctor_fields() {
	return array(
		'_fuh_role_label'     => array( __( 'Badge (e.g. Owner, Managing Director)', 'fuh' ), 'text', '' ),
		'_fuh_designation'    => array( __( 'Designation', 'fuh' ), 'text', __( 'e.g. Consultant Gynecologist & IVF Specialist', 'fuh' ) ),
		'_fuh_specialty'      => array( __( 'Specialty / department', 'fuh' ), 'text', '' ),
		'_fuh_qualifications' => array( __( 'Verified qualifications', 'fuh' ), 'text', __( 'e.g. MBBS, FCPS (Obs & Gynae). Publish only after verification.', 'fuh' ) ),
		'_fuh_pmdc'           => array( __( 'PMDC registration no.', 'fuh' ), 'text', '' ),
		'_fuh_timings'        => array( __( 'Consultation days & timings', 'fuh' ), 'text', __( 'e.g. Daily, 12:00 PM – 03:00 PM & 04:00 PM – 10:00 PM', 'fuh' ) ),
		'_fuh_bookable'       => array( __( 'Patients can choose this doctor in the appointment form', 'fuh' ), 'checkbox', '' ),
		'_fuh_leadership'     => array( __( 'Show in “Our Leadership” on the homepage', 'fuh' ), 'checkbox', '' ),
	);
}

function fuh_service_fields() {
	return array(
		'_fuh_icon' => array( __( 'Icon', 'fuh' ), 'icon', '' ),
		'_fuh_home' => array( __( 'Show on homepage services row', 'fuh' ), 'checkbox', __( 'The mockup shows six.', 'fuh' ) ),
	);
}

function fuh_add_meta_boxes() {
	add_meta_box( 'fuh_doctor_details', __( 'Doctor details', 'fuh' ), 'fuh_render_fields_box', 'fuh_doctor', 'normal', 'high', array( 'fields' => fuh_doctor_fields() ) );
	add_meta_box( 'fuh_service_details', __( 'Service display', 'fuh' ), 'fuh_render_fields_box', 'fuh_service', 'side', 'default', array( 'fields' => fuh_service_fields() ) );
}
add_action( 'add_meta_boxes', 'fuh_add_meta_boxes' );

/**
 * Render a simple field list.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Meta box args.
 */
function fuh_render_fields_box( $post, $box ) {
	wp_nonce_field( 'fuh_save_fields', 'fuh_fields_nonce' );
	echo '<div class="fuh-fields">';
	foreach ( $box['args']['fields'] as $key => $f ) {
		list( $label, $type, $help ) = $f;
		$val = get_post_meta( $post->ID, $key, true );
		echo '<p>';
		if ( 'checkbox' === $type ) {
			echo '<label><input type="checkbox" name="' . esc_attr( $key ) . '" value="1" ' . checked( $val, '1', false ) . '> ' . esc_html( $label ) . '</label>';
		} elseif ( 'icon' === $type ) {
			echo '<label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br><select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			foreach ( fuh_icon_choices() as $k => $l ) {
				echo '<option value="' . esc_attr( $k ) . '" ' . selected( $val, $k, false ) . '>' . esc_html( $l ) . '</option>';
			}
			echo '</select>';
		} else {
			echo '<label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br><input class="widefat" type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		if ( $help ) {
			echo '<br><span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	}
	echo '</div>';
}

/**
 * Save doctor/service fields.
 *
 * @param int $post_id Post ID.
 */
function fuh_save_fields( $post_id ) {
	if ( ! isset( $_POST['fuh_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fuh_fields_nonce'] ) ), 'fuh_save_fields' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type   = get_post_type( $post_id );
	$fields = 'fuh_doctor' === $type ? fuh_doctor_fields() : ( 'fuh_service' === $type ? fuh_service_fields() : array() );
	foreach ( $fields as $key => $f ) {
		if ( 'checkbox' === $f[1] ) {
			update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? '1' : '0' );
		} elseif ( isset( $_POST[ $key ] ) ) {
			$val = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			if ( 'icon' === $f[1] && ! isset( fuh_icon_choices()[ $val ] ) ) {
				$val = 'heart';
			}
			update_post_meta( $post_id, $key, $val );
		}
	}
}
add_action( 'save_post', 'fuh_save_fields' );

/** Admin list columns for services and doctors. */
add_filter(
	'manage_fuh_service_posts_columns',
	function ( $cols ) {
		return array_slice( $cols, 0, 2, true ) + array( 'fuh_home' => __( 'Homepage', 'fuh' ) ) + $cols;
	}
);
add_action(
	'manage_fuh_service_posts_custom_column',
	function ( $col, $id ) {
		if ( 'fuh_home' === $col ) {
			echo get_post_meta( $id, '_fuh_home', true ) ? '✔' : '—';
		}
	},
	10,
	2
);
add_filter(
	'manage_fuh_doctor_posts_columns',
	function ( $cols ) {
		return array_slice( $cols, 0, 2, true ) + array( 'fuh_designation' => __( 'Designation', 'fuh' ), 'fuh_leader' => __( 'Leadership', 'fuh' ) ) + $cols;
	}
);
add_action(
	'manage_fuh_doctor_posts_custom_column',
	function ( $col, $id ) {
		if ( 'fuh_designation' === $col ) {
			echo esc_html( get_post_meta( $id, '_fuh_designation', true ) );
		} elseif ( 'fuh_leader' === $col ) {
			echo get_post_meta( $id, '_fuh_leadership', true ) ? '✔' : '—';
		}
	},
	10,
	2
);
