<?php
/**
 * Home page: patient reviews from the hospital's Google listing, as a slider.
 * Quotes are copied word for word from Google (read 2 January 2027).
 * shortcut: reviews are a fixed list; update fuh_reviews() when new Google reviews should appear.
 *
 * @package FUH
 */

$fuh_reviews = fuh_reviews();
if ( ! $fuh_reviews ) {
	return;
}
$fuh_google = fuh_mod( 'google_business' );
?>
<section class="section reviews-section" aria-labelledby="reviews-title">
	<div class="container">
		<div class="section-head center">
			<p class="eyebrow center-eyebrow"><?php esc_html_e( 'Google Reviews', 'fuh' ); ?></p>
			<h2 id="reviews-title" class="section-title"><?php esc_html_e( 'What Our Patients Say', 'fuh' ); ?></h2>
			<p class="reviews-score"><span class="stars" aria-hidden="true">★★★★★</span> <strong>4.9</strong> <?php esc_html_e( 'on Google from 29 reviews', 'fuh' ); ?></p>
		</div>
		<div class="reviews-slider" data-reviews>
			<button class="slider-arrow reviews-prev" type="button" aria-label="<?php esc_attr_e( 'Previous reviews', 'fuh' ); ?>"><?php echo fuh_icon( 'chevron-right', 22, 'flip' ); // phpcs:ignore ?></button>
			<ul class="reviews-track" tabindex="0" aria-label="<?php esc_attr_e( 'Patient reviews', 'fuh' ); ?>">
				<?php foreach ( $fuh_reviews as $fuh_r ) : ?>
				<li class="review-card">
					<div class="review-top">
						<span class="review-avatar" aria-hidden="true"><?php echo esc_html( fuh_initials( $fuh_r[0] ) ); ?></span>
						<span><strong><?php echo esc_html( $fuh_r[0] ); ?></strong><small><?php esc_html_e( 'Google review', 'fuh' ); ?></small></span>
						<?php echo fuh_icon( 'google_business', 22, 'review-g' ); // phpcs:ignore ?>
					</div>
					<p class="stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'fuh' ); ?>">★★★★★</p>
					<blockquote><p><?php echo esc_html( $fuh_r[1] ); ?></p></blockquote>
				</li>
				<?php endforeach; ?>
			</ul>
			<button class="slider-arrow reviews-next" type="button" aria-label="<?php esc_attr_e( 'Next reviews', 'fuh' ); ?>"><?php echo fuh_icon( 'chevron-right', 22 ); // phpcs:ignore ?></button>
		</div>
		<?php if ( $fuh_google ) : ?>
		<p class="center reviews-more"><a class="btn btn-outline" href="<?php echo esc_url( $fuh_google ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Read all reviews on Google', 'fuh' ); ?> <?php echo fuh_icon( 'arrow-right', 18 ); // phpcs:ignore ?></a></p>
		<?php endif; ?>
	</div>
</section>
