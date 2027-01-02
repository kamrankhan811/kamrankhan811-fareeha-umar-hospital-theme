<?php
/**
 * Blog (Health Articles), search results and fallback.
 *
 * @package FUH
 */

defined( 'ABSPATH' ) || exit;

get_header();
$fuh_title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : ( is_search() ? sprintf( /* translators: %s query */ __( 'Search results for “%s”', 'fuh' ), get_search_query() ) : wp_strip_all_tags( get_the_archive_title() ) );
get_template_part( 'template-parts/page-hero', null, array( 'title' => $fuh_title ) );
?>
<div class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
			<article <?php post_class( 'post-card reveal' ); ?>>
				<a class="post-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'fuh-card' );
					} else {
						echo '<span class="thumb-ph">' . fuh_icon( 'heart', 40 ) . '</span>'; // phpcs:ignore
					}
					?>
				</a>
				<div class="post-body">
					<p class="post-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				</div>
			</article>
			<?php endwhile; ?>
		</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
		<div class="empty-state narrow">
			<?php echo fuh_icon( 'clipboard', 40 ); // phpcs:ignore ?>
			<h2><?php esc_html_e( 'Articles coming soon', 'fuh' ); ?></h2>
			<p><?php esc_html_e( 'Medically reviewed health articles will be published here. Meanwhile, contact the hospital with your questions.', 'fuh' ); ?></p>
		</div>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
