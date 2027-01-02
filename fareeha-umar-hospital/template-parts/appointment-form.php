<?php
/**
 * Appointment request form. Posts to admin-post.php (see inc/appointments.php).
 *
 * @package FUH
 */

$fuh_services = fuh_get_services();
$fuh_doctors  = array_filter(
	fuh_get_doctors(),
	function ( $d ) {
		return (bool) get_post_meta( $d->ID, '_fuh_bookable', true );
	}
);
$fuh_pre_doc  = isset( $_GET['doctor'] ) ? absint( $_GET['doctor'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$fuh_pre_srv  = isset( $_GET['service'] ) ? absint( $_GET['service'] ) : ( is_singular( 'fuh_service' ) ? get_queried_object_id() : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
$fuh_sent     = isset( $_GET['appt'] ) && 'sent' === $_GET['appt']; // phpcs:ignore WordPress.Security.NonceVerification
$fuh_error    = isset( $_GET['appt_error'] ) ? sanitize_key( $_GET['appt_error'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$fuh_today    = wp_date( 'Y-m-d' );
$fuh_max      = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS * max( 1, (int) fuh_mod( 'appt_max_days' ) ) );
$fuh_privacy  = get_privacy_policy_url();
?>
<div class="appt-card" id="appointment-form">
	<h2 class="appt-title"><?php echo fuh_icon( 'calendar-check', 28 ); // phpcs:ignore ?> <?php esc_html_e( 'Book Your Appointment', 'fuh' ); ?></h2>

	<?php if ( $fuh_sent ) : ?>
	<div class="notice notice-success" role="status"><?php echo fuh_icon( 'check-circle', 22 ); // phpcs:ignore ?> <span><?php echo esc_html( fuh_mod( 'appt_success' ) ); ?></span></div>
	<?php elseif ( $fuh_error ) : ?>
	<div class="notice notice-error" role="alert"><?php echo fuh_icon( 'alert', 22 ); // phpcs:ignore ?> <span><?php echo esc_html( fuh_appointment_error_text( $fuh_error ) ); ?></span></div>
	<?php endif; ?>

	<form class="appt-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="fuh_appointment">
		<input type="hidden" name="fuh_ts" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'fuh_appointment', 'fuh_appt_nonce' ); ?>
		<p class="hp" aria-hidden="true"><label>Website <input type="text" name="fuh_website" tabindex="-1" autocomplete="off"></label></p>

		<div class="field">
			<label for="fuh_name"><?php esc_html_e( 'Patient name', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<input id="fuh_name" name="fuh_name" type="text" required minlength="2" maxlength="80" autocomplete="name">
		</div>
		<div class="field">
			<label for="fuh_phone"><?php esc_html_e( 'Mobile number', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<input id="fuh_phone" name="fuh_phone" type="tel" required inputmode="tel" pattern="[0-9+\-\s]{10,16}" placeholder="03XX XXXXXXX" autocomplete="tel">
		</div>
		<div class="field">
			<label for="fuh_service"><?php esc_html_e( 'Department', 'fuh' ); ?></label>
			<select id="fuh_service" name="fuh_service">
				<option value="0"><?php esc_html_e( 'General enquiry / not sure', 'fuh' ); ?></option>
				<?php foreach ( $fuh_services as $fuh_s ) : ?>
				<option value="<?php echo esc_attr( $fuh_s->ID ); ?>" <?php selected( $fuh_pre_srv, $fuh_s->ID ); ?>><?php echo esc_html( get_the_title( $fuh_s ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php if ( $fuh_doctors ) : ?>
		<div class="field">
			<label for="fuh_doctor"><?php esc_html_e( 'Doctor', 'fuh' ); ?></label>
			<select id="fuh_doctor" name="fuh_doctor">
				<option value="0"><?php esc_html_e( 'Any available doctor', 'fuh' ); ?></option>
				<?php foreach ( $fuh_doctors as $fuh_d ) : ?>
				<option value="<?php echo esc_attr( $fuh_d->ID ); ?>" <?php selected( $fuh_pre_doc, $fuh_d->ID ); ?>><?php echo esc_html( get_the_title( $fuh_d ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php endif; ?>
		<div class="field">
			<label for="fuh_date"><?php esc_html_e( 'Preferred date', 'fuh' ); ?> <span aria-hidden="true">*</span></label>
			<input id="fuh_date" name="fuh_date" type="date" required min="<?php echo esc_attr( $fuh_today ); ?>" max="<?php echo esc_attr( $fuh_max ); ?>" aria-describedby="fuh_date_help">
			<small id="fuh_date_help" class="help"><?php echo esc_html( trim( 'OPD ' . fuh_mod( 'opd_days' ) . ', ' . fuh_mod( 'opd_hours' ) . '. ' . fuh_mod( 'opd_closed' ) ) ); ?></small>
		</div>
		<div class="field field-full">
			<label for="fuh_message"><?php esc_html_e( 'Reason for visit (optional)', 'fuh' ); ?></label>
			<textarea id="fuh_message" name="fuh_message" rows="3" maxlength="500" placeholder="<?php esc_attr_e( 'Short note only. Please do not share detailed medical history or CNIC here.', 'fuh' ); ?>"></textarea>
		</div>
		<div class="field field-full consent">
			<label><input type="checkbox" name="fuh_consent" value="1" required>
				<?php esc_html_e( 'I agree that the hospital may call or WhatsApp me about this request.', 'fuh' ); ?>
				<?php if ( $fuh_privacy ) : ?>
					<a href="<?php echo esc_url( $fuh_privacy ); ?>"><?php esc_html_e( 'Privacy Policy', 'fuh' ); ?></a>
				<?php endif; ?>
			</label>
		</div>
		<?php if ( fuh_recaptcha_on() ) : ?>
		<?php fuh_recaptcha_script(); ?>
		<div class="field field-full captcha">
			<div class="g-recaptcha" data-sitekey="<?php echo esc_attr( fuh_mod( 'recaptcha_site' ) ); ?>"></div>
		</div>
		<?php endif; ?>
		<div class="field-full">
			<button class="btn btn-pink btn-lg btn-block" type="submit"><?php esc_html_e( 'Request Appointment', 'fuh' ); ?></button>
			<p class="form-note"><?php echo fuh_icon( 'alert', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'This is a request, not a confirmed booking. For emergencies call the hospital directly or Rescue 1122.', 'fuh' ); ?></p>
		</div>
	</form>
</div>
