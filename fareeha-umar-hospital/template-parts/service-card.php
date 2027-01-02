<?php
/**
 * One service card. Expects $args['post'] and $args['index'].
 *
 * @package FUH
 */

$fuh_post = $args['post'];
$fuh_tone = ( $args['index'] % 2 ) ? 'blue' : 'pink';
$fuh_icon = get_post_meta( $fuh_post->ID, '_fuh_icon', true );
?>
<li class="service-card tone-<?php echo esc_attr( $fuh_tone ); ?> reveal">
	<a href="<?php echo esc_url( get_permalink( $fuh_post ) ); ?>">
		<span class="service-icon"><?php echo fuh_icon( $fuh_icon ? $fuh_icon : 'heart', 44 ); // phpcs:ignore ?></span>
		<h3><?php echo esc_html( get_the_title( $fuh_post ) ); ?></h3>
		<p><?php echo esc_html( get_the_excerpt( $fuh_post ) ); ?></p>
		<span class="card-more"><?php echo esc_html( sprintf( /* translators: %s: service name */ __( '%s in Lodhran', 'fuh' ), get_the_title( $fuh_post ) ) ); ?> <?php echo fuh_icon( 'arrow-right', 16 ); // phpcs:ignore ?></span>
	</a>
</li>
