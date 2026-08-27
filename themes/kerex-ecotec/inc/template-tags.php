<?php
/**
 * Reusable presentation helpers.
 *
 * @package Kerex_Ecotec
 */

/**
 * Returns featured equipment imagery or the branded fallback image.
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

	return sprintf(
		'<img src="%1$s" alt="%2$s" class="equipment-image equipment-image--placeholder">',
		esc_url( get_template_directory_uri() . '/assets/images/equipment-placeholder.svg' ),
		esc_attr__( '장비 이미지 준비 중', 'kerex-ecotec' )
	);
}
