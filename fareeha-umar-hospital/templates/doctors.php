<?php
/**
 * Template Name: Doctors
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero' );
	$fuh_docs = fuh_get_doctors();
	?>
	<div class="section doctors-page">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
			<div class="entry-content intro-block"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php if ( $fuh_docs ) : ?>
			<h2 class="section-title left doctors-heading"><?php esc_html_e( 'Meet Our Medical Team', 'fuh' ); ?></h2>
			<div class="doctors-grid">
				<?php
				foreach ( $fuh_docs as $fuh_d ) {
					get_template_part( 'template-parts/doctor-card', null, array( 'post' => $fuh_d ) );
				}
				?>
			</div>
			<?php endif; ?>
			<p class="notice notice-info"><?php echo fuh_icon( 'phone', 20 ); // phpcs:ignore ?> <span><?php esc_html_e( 'Contact the hospital for current consultant availability and timings:', 'fuh' ); ?> <a href="<?php echo esc_url( fuh_tel( fuh_mod( 'phone_primary' ) ) ); ?>"><?php echo esc_html( fuh_mod( 'phone_primary' ) ); ?></a></span></p>
		</div>
	</div>
	<?php
endwhile;
get_footer();
