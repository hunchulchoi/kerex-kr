<?php
/**
 * Reusable presentation helpers.
 *
 * @package Kerex_Ecotec
 */

/**
 * Returns featured equipment imagery, a local product image, or the branded fallback image.
 *
 * @param int    $post_id Equipment post ID.
 * @param string $size    Registered WordPress image size.
 */
function kerex_equipment_image( int $post_id, string $size = 'large' ): string {
	if ( has_post_thumbnail( $post_id ) ) {
		return wp_kses_post(
			get_the_post_thumbnail(
				$post_id,
				$size,
				array( 'alt' => get_the_title( $post_id ) )
			)
		);
	}

	$product_images = array(
		'tbg-630'      => 'product-tbg-630.png',
		'phoenix-2100t' => 'product-phoenix-2100t.png',
		'twh-220'      => 'product-handling.webp',
		'tsc-80t'      => 'product-conveying.webp',
		'tms-320'      => 'product-separating.webp',
	);
	$product_slug   = (string) get_post_field( 'post_name', $post_id );

	if ( isset( $product_images[ $product_slug ] ) ) {
		return sprintf(
			'<img src="%1$s" alt="%2$s" class="equipment-image">',
			esc_url( get_template_directory_uri() . '/assets/images/' . $product_images[ $product_slug ] ),
			esc_attr( get_the_title( $post_id ) )
		);
	}

	return sprintf(
		'<img src="%1$s" alt="%2$s" class="equipment-image equipment-image--placeholder">',
		esc_url( get_template_directory_uri() . '/assets/images/equipment-placeholder.svg' ),
		esc_attr__( '장비 이미지 준비 중', 'kerex-ecotec' )
	);
}
