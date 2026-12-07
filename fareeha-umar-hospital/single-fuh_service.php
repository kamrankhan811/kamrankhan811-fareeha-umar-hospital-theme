<?php
/**
 * Single service / department.
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'intro' => has_excerpt() ? get_the_excerpt() : '' ) );
	$fuh_current = get_the_ID();
	?>
	<div class="section">
		<div class="container with-sidebar">
			<article <?php post_class( 'entry-content' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-thumb"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure>
				<?php endif; ?>
				<?php the_content(); ?>
				<p class="medical-note"><?php echo fuh_icon( 'alert', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Please call the hospital to confirm the availability of this service and the responsible clinician before visiting.', 'fuh' ); ?></p>
			</article>
			<aside class="sidebar">
				<div class="side-card cta-card">
					<h2><?php esc_html_e( 'Book a consultation', 'fuh' ); ?></h2>
					<p><?php echo esc_html( fuh_mod( 'opd_days' ) ); ?><br><strong><?php echo esc_html( fuh_mod( 'opd_hours' ) ); ?></strong></p>
					<a class="btn btn-pink btn-block" href="<?php echo esc_url( add_query_arg( 'service', $fuh_current, fuh_url( fuh_mod( 'hero_btn1_url' ) ) ) ); ?>"><?php echo fuh_icon( 'calendar-check', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Request Appointment', 'fuh' ); ?></a>
					<a class="btn btn-outline btn-block" href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo fuh_icon( 'phone', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a>
				</div>
				<nav class="side-card" aria-label="<?php esc_attr_e( 'Other services', 'fuh' ); ?>">
					<h2><?php esc_html_e( 'Our Services', 'fuh' ); ?></h2>
					<ul class="side-links">
						<?php foreach ( fuh_get_services() as $fuh_s ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $fuh_s ) ); ?>" <?php echo $fuh_s->ID === $fuh_current ? 'aria-current="page"' : ''; ?>><?php echo fuh_icon( 'chevron-right', 16 ); // phpcs:ignore ?> <?php echo esc_html( get_the_title( $fuh_s ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</aside>
		</div>
	</div>
	<?php
endwhile;
get_footer();
