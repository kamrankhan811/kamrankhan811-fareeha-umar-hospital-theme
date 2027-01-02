<?php
/**
 * "Ask us" assistant: a floating button that opens a small panel with quick answers
 * (timings, booking, location, services, doctors, fees, emergency) in English and Roman Urdu.
 * All matching runs in the browser; nothing typed here is sent anywhere.
 *
 * @package FUH
 */

$fuh_services = get_posts(
	array(
		'post_type'      => 'fuh_service',
		'posts_per_page' => 30,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	)
);
$fuh_doctors = array();
foreach ( fuh_get_doctors() as $fuh_doc ) {
	$fuh_doctors[] = array(
		'name'  => get_the_title( $fuh_doc ),
		'quals' => (string) get_post_meta( $fuh_doc->ID, '_fuh_qualifications', true ),
		'role'  => (string) get_post_meta( $fuh_doc->ID, '_fuh_designation', true ),
		'url'   => get_permalink( $fuh_doc ),
	);
}
$fuh_appt  = get_page_by_path( 'appointment' );
$fuh_faq   = get_page_by_path( 'frequently-asked-questions' );
$fuh_data  = array(
	'name'       => fuh_mod( 'name_line1' ) . ' ' . fuh_mod( 'name_line2' ),
	'opd'        => fuh_mod( 'opd_hours' ),
	'opdDays'    => fuh_mod( 'opd_days' ),
	'emergency'  => fuh_mod( 'availability' ),
	'address'    => fuh_mod( 'address' ),
	'directions' => fuh_mod( 'directions_url' ),
	'phone'      => fuh_mod( 'phone_primary' ),
	'tel'        => fuh_tel( fuh_mod( 'phone_primary' ) ),
	'whatsapp'   => fuh_mod( 'whatsapp' ) ? fuh_whatsapp_url( __( 'Assalam o Alaikum, I have a question.', 'fuh' ) ) : '',
	'email'      => fuh_mod( 'email' ),
	'licence'    => fuh_mod( 'phc_licence' ),
	'book'       => $fuh_appt ? get_permalink( $fuh_appt ) : home_url( '/appointment/' ),
	'faq'        => $fuh_faq ? get_permalink( $fuh_faq ) : '',
	'services'   => array_map(
		function ( $s ) {
			return array( 'name' => get_the_title( $s ), 'url' => get_permalink( $s ) );
		},
		$fuh_services
	),
	'doctors'    => $fuh_doctors,
);
?>
<button class="ask-open" type="button" aria-expanded="false" aria-controls="ask-panel"><?php echo fuh_icon( 'message', 22 ); // phpcs:ignore ?><span><?php esc_html_e( 'Ask us', 'fuh' ); ?></span></button>
<div class="ask-panel" id="ask-panel" role="dialog" aria-modal="false" aria-labelledby="ask-title" hidden>
	<div class="ask-head">
		<div>
			<strong id="ask-title"><?php echo esc_html( fuh_mod( 'name_line1' ) ); ?></strong>
			<small><?php esc_html_e( 'Hospital assistant · general information only', 'fuh' ); ?></small>
		</div>
		<button class="ask-x" type="button" aria-label="<?php esc_attr_e( 'Close', 'fuh' ); ?>">×</button>
	</div>
	<div class="ask-log" aria-live="polite"></div>
	<div class="ask-chips" role="group" aria-label="<?php esc_attr_e( 'Quick questions', 'fuh' ); ?>"></div>
	<form class="ask-form">
		<label class="screen-reader-text" for="ask-input"><?php esc_html_e( 'Type your question', 'fuh' ); ?></label>
		<input id="ask-input" type="text" maxlength="200" autocomplete="off" placeholder="<?php esc_attr_e( 'Type your question… / Sawal likhein…', 'fuh' ); ?>">
		<button type="submit" aria-label="<?php esc_attr_e( 'Send', 'fuh' ); ?>"><?php echo fuh_icon( 'send', 18 ); // phpcs:ignore ?></button>
	</form>
</div>
<script type="application/json" id="ask-data"><?php echo wp_json_encode( $fuh_data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ); ?></script>
