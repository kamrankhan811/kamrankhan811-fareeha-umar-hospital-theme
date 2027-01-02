<?php
/**
 * Homepage appointment section: text + form.
 *
 * @package FUH
 */

?>
<section class="section appt-section" aria-label="<?php esc_attr_e( 'Online appointment', 'fuh' ); ?>">
	<div class="container appt-head reveal">
		<p class="eyebrow"><?php esc_html_e( 'Online appointment', 'fuh' ); ?></p>
		<h2 class="section-title appt-heading"><?php esc_html_e( 'Request a visit in under a minute', 'fuh' ); ?></h2>
	</div>
	<div class="container appt-grid">
		<div class="appt-copy reveal">
			<p><?php esc_html_e( 'Send your preferred date and department. Our front desk will call you to confirm the time and the doctor available.', 'fuh' ); ?></p>
			<ul class="check-list">
				<li><?php echo fuh_icon( 'check', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'opd_days' ) . ': ' . fuh_mod( 'opd_hours' ) ); ?></li>
				<?php if ( fuh_mod( 'opd_closed' ) ) : ?>
				<li><?php echo fuh_icon( 'check', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'opd_closed' ) ); ?></li>
				<?php endif; ?>
				<li><?php echo fuh_icon( 'check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Emergency care 24/7, no appointment needed', 'fuh' ); ?></li>
			</ul>
			<p class="btn-row">
				<a class="btn btn-blue" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo fuh_icon( 'phone', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a>
			</p>
		</div>
		<div class="reveal"><?php get_template_part( 'template-parts/appointment-form' ); ?></div>
	</div>
</section>
