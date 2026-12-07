<?php
/**
 * Default page.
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
			<article <?php post_class( 'entry-content narrow' ); ?>>
				<?php
				the_content();
				wp_link_pages();
				?>
			</article>
		</div>
	</div>
	<?php
endwhile;
get_footer();
