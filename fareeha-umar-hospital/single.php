<?php
/**
 * Single health article.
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
			<article <?php post_class( 'article narrow' ); ?>>
				<p class="post-meta">
					<?php echo fuh_icon( 'user', 16 ); // phpcs:ignore ?> <?php the_author(); ?> ·
					<?php esc_html_e( 'Published', 'fuh' ); ?> <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php if ( get_the_modified_date( 'Ymd' ) !== get_the_date( 'Ymd' ) ) : ?>
						· <?php esc_html_e( 'Reviewed', 'fuh' ); ?> <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time>
					<?php endif; ?>
				</p>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="article-thumb"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<aside class="medical-note"><?php echo fuh_icon( 'alert', 18 ); // phpcs:ignore ?> <?php echo esc_html( fuh_mod( 'disclaimer' ) ); ?></aside>
				<nav class="post-nav"><?php the_post_navigation(); ?></nav>
			</article>
		</div>
	</div>
	<?php
endwhile;
get_footer();
