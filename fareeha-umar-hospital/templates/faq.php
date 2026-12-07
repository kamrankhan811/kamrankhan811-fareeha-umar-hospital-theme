<?php
/**
 * Template Name: FAQ
 *
 * Write each question as a Details block (summary = question). They render as an
 * accordion and are output as FAQPage schema automatically.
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
			<article class="entry-content narrow faq-list"><?php the_content(); ?></article>
		</div>
	</div>
	<?php
	get_template_part( 'template-parts/appointment-band' );
endwhile;
get_footer();
