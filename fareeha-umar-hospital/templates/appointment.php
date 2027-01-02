<?php
/**
 * Template Name: Appointment
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero' );
	?>
	<div class="section">
		<div class="container appt-grid">
			<div class="appt-copy">
				<div class="entry-content"><?php the_content(); ?></div>
				<div class="side-card">
					<h2><?php echo fuh_icon( 'clock', 22 ); // phpcs:ignore ?> <?php echo esc_html( __( 'OPD Timings', 'fuh' ) . ( fuh_mod( 'opd_days' ) ? ' (' . fuh_mod( 'opd_days' ) . ')' : '' ) ); ?></h2>
					<p><strong><?php echo fuh_opd_hours_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per slot. ?></strong><?php if ( fuh_mod( 'opd_closed' ) ) : ?><br><?php echo esc_html( fuh_mod( 'opd_closed' ) ); ?><?php endif; ?></p>
				</div>
				<div class="side-card emergency-card">
					<h2><?php echo fuh_icon( 'heart-pulse', 22 ); // phpcs:ignore ?> <?php echo esc_html( sprintf( /* translators: %s: availability, e.g. 24/7 */ __( 'Emergency %s', 'fuh' ), fuh_mod( 'availability' ) ) ); ?></h2>
					<p><?php esc_html_e( 'Do not wait for an online reply. Call the hospital now or Rescue 1122 for an ambulance.', 'fuh' ); ?></p>
					<a class="btn btn-pink" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo fuh_icon( 'phone', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a>
				</div>
			</div>
			<div><?php get_template_part( 'template-parts/appointment-form' ); ?></div>
		</div>
	</div>
	<?php
endwhile;
get_footer();
