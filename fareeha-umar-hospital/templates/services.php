<?php
/**
 * Template Name: Services
 *
 * @package FUH
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero' );
	?>
	<div class="section">
		<div class="container">
			<?php if ( trim( get_the_content() ) ) : ?>
			<div class="entry-content narrow intro-block"><?php the_content(); ?></div>
			<?php endif; ?>
			<h2 class="screen-reader-text"><?php esc_html_e( 'All services', 'fuh' ); ?></h2>
			<ul class="services-grid services-grid-wide">
				<?php
				foreach ( fuh_get_services() as $fuh_i => $fuh_s ) {
					get_template_part( 'template-parts/service-card', null, array( 'post' => $fuh_s, 'index' => $fuh_i ) );
				}
				?>
			</ul>
		</div>
	</div>
	<?php
	get_template_part( 'template-parts/appointment-band' );
endwhile;
get_footer();
