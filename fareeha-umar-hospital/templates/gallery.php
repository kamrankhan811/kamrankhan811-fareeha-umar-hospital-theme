<?php
/**
 * Template Name: Gallery
 *
 * Add a Gallery block to the page content and upload hospital photos.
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
			<article class="entry-content gallery-page"><?php the_content(); ?></article>
		</div>
	</div>
	<?php
endwhile;
get_footer();
