<?php
/**
 * Testimonial Role markup.
 *
 * @package AvantisTheme
 */

$testimonial_role = get_post_meta( $block->context['postId'], 'testimonial_role', true );

if ( ! $testimonial_role ) {
	return '';
}
?>

<div <?php echo wp_kses_post( get_block_wrapper_attributes() ); ?>>
	<p class="has-text-align-center">
		<?php echo wp_kses_post( $testimonial_role ); ?>
	</p>
</div>
