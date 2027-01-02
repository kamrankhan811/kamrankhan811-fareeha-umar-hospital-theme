<?php
/**
 * Doctor / leader card. Expects $args['post'].
 *
 * @package FUH
 */

$fuh_doc   = $args['post'];
$fuh_badge = get_post_meta( $fuh_doc->ID, '_fuh_role_label', true );
$fuh_desig = get_post_meta( $fuh_doc->ID, '_fuh_designation', true );
$fuh_quals = get_post_meta( $fuh_doc->ID, '_fuh_qualifications', true );
?>
<article class="doctor-card reveal">
	<a class="doctor-photo" href="<?php echo esc_url( get_permalink( $fuh_doc ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail( $fuh_doc ) ) {
			echo get_the_post_thumbnail( $fuh_doc, 'fuh-portrait', array( 'alt' => get_the_title( $fuh_doc ), 'loading' => 'lazy' ) );
		} else {
			echo '<span class="initials">' . esc_html( fuh_initials( get_the_title( $fuh_doc ) ) ) . '</span>';
		}
		?>
	</a>
	<div class="doctor-info">
		<h3><a href="<?php echo esc_url( get_permalink( $fuh_doc ) ); ?>"><?php echo esc_html( get_the_title( $fuh_doc ) ); ?></a><?php if ( $fuh_badge ) : ?> <span class="role-tag">(<?php echo esc_html( $fuh_badge ); ?>)</span><?php endif; ?></h3>
		<?php if ( $fuh_desig ) : ?>
		<p class="designation"><?php echo esc_html( $fuh_desig ); ?></p>
		<?php endif; ?>
		<?php if ( $fuh_quals ) : ?>
		<p class="quals"><?php echo esc_html( $fuh_quals ); ?></p>
		<?php endif; ?>
	</div>
</article>
