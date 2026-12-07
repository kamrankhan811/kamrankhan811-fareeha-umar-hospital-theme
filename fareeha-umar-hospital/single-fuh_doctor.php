<?php
/**
 * Single doctor profile.
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	$fuh_id = get_the_ID();
	$fuh_m  = function ( $k ) use ( $fuh_id ) {
		return get_post_meta( $fuh_id, '_fuh_' . $k, true );
	};
	get_template_part( 'template-parts/page-hero' );
	?>
	<div class="section">
		<div class="container doctor-profile">
			<aside class="doctor-side">
				<div class="doctor-photo large">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'fuh-portrait', array( 'loading' => 'eager', 'alt' => get_the_title() ) );
					} else {
						echo '<span class="initials">' . esc_html( fuh_initials( get_the_title() ) ) . '</span>';
					}
					?>
				</div>
				<?php if ( $fuh_m( 'bookable' ) ) : ?>
				<a class="btn btn-pink btn-block" href="<?php echo esc_url( add_query_arg( 'doctor', $fuh_id, fuh_url( fuh_mod( 'hero_btn1_url' ) ) ) ); ?>"><?php echo fuh_icon( 'calendar-check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Request Appointment', 'fuh' ); ?></a>
				<?php endif; ?>
			</aside>
			<article class="entry-content">
				<?php if ( $fuh_m( 'role_label' ) ) : ?>
				<span class="badge"><?php echo esc_html( $fuh_m( 'role_label' ) ); ?></span>
				<?php endif; ?>
				<?php if ( $fuh_m( 'designation' ) ) : ?>
				<p class="lead"><?php echo esc_html( $fuh_m( 'designation' ) ); ?></p>
				<?php endif; ?>
				<dl class="doctor-facts">
					<?php
					$fuh_facts = array(
						'specialty'      => __( 'Specialty', 'fuh' ),
						'qualifications' => __( 'Qualifications', 'fuh' ),
						'pmdc'           => __( 'PMDC registration', 'fuh' ),
						'timings'        => __( 'Consultation timings', 'fuh' ),
					);
					foreach ( $fuh_facts as $fuh_k => $fuh_label ) {
						if ( $fuh_m( $fuh_k ) ) {
							echo '<div><dt>' . esc_html( $fuh_label ) . '</dt><dd>' . esc_html( $fuh_m( $fuh_k ) ) . '</dd></div>';
						}
					}
					?>
				</dl>
				<?php the_content(); ?>
			</article>
		</div>
	</div>
	<?php
endwhile;
get_footer();
