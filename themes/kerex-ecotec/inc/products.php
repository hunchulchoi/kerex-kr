<?php
/**
 * Product content registration and editing controls.
 *
 * @package Kerex_Ecotec
 */

/**
 * Registers the equipment post type and its product family taxonomy.
 */
function kerex_register_product_content(): void {
	register_post_type(
		'ke_product',
		array(
			'labels'       => array(
				'name'               => __( '장비', 'kerex-ecotec' ),
				'singular_name'      => __( '장비', 'kerex-ecotec' ),
				'add_new'            => __( '새 장비 추가', 'kerex-ecotec' ),
				'add_new_item'       => __( '새 장비 추가', 'kerex-ecotec' ),
				'edit_item'          => __( '장비 편집', 'kerex-ecotec' ),
				'new_item'           => __( '새 장비', 'kerex-ecotec' ),
				'view_item'          => __( '장비 보기', 'kerex-ecotec' ),
				'search_items'       => __( '장비 검색', 'kerex-ecotec' ),
				'not_found'          => __( '장비를 찾을 수 없습니다.', 'kerex-ecotec' ),
				'not_found_in_trash' => __( '휴지통에 장비가 없습니다.', 'kerex-ecotec' ),
				'all_items'          => __( '모든 장비', 'kerex-ecotec' ),
				'menu_name'          => __( '장비', 'kerex-ecotec' ),
			),
			'public'       => true,
			'has_archive'  => 'products',
			'rewrite'      => array( 'slug' => 'products' ),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'menu_icon'    => 'dashicons-admin-tools',
		)
	);

	register_taxonomy(
		'ke_product_family',
		array( 'ke_product' ),
		array(
			'labels'       => array(
				'name'              => __( '장비 분류', 'kerex-ecotec' ),
				'singular_name'     => __( '장비 분류', 'kerex-ecotec' ),
				'search_items'      => __( '장비 분류 검색', 'kerex-ecotec' ),
				'all_items'         => __( '모든 장비 분류', 'kerex-ecotec' ),
				'parent_item'       => __( '상위 장비 분류', 'kerex-ecotec' ),
				'parent_item_colon' => __( '상위 장비 분류:', 'kerex-ecotec' ),
				'edit_item'         => __( '장비 분류 편집', 'kerex-ecotec' ),
				'update_item'       => __( '장비 분류 업데이트', 'kerex-ecotec' ),
				'add_new_item'      => __( '새 장비 분류 추가', 'kerex-ecotec' ),
				'new_item_name'     => __( '새 장비 분류 이름', 'kerex-ecotec' ),
				'menu_name'         => __( '장비 분류', 'kerex-ecotec' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'product-family' ),
		)
	);
}
add_action( 'init', 'kerex_register_product_content' );

/**
 * Adds the product information editor to product edit screens.
 */
function kerex_add_product_meta_box(): void {
	add_meta_box(
		'kerex-product-details',
		__( '장비 상세 정보', 'kerex-ecotec' ),
		'kerex_render_product_meta_box',
		'ke_product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_ke_product', 'kerex_add_product_meta_box' );

/**
 * Converts stored list metadata into lines suitable for a textarea.
 *
 * @param mixed $items Stored list metadata.
 */
function kerex_product_lines_for_editor( $items ): string {
	if ( ! is_array( $items ) ) {
		return '';
	}

	return implode( "\n", array_map( 'strval', $items ) );
}

/**
 * Displays the equipment-specific edit controls.
 *
 * @param WP_Post $post Current product post.
 */
function kerex_render_product_meta_box( WP_Post $post ): void {
	$specifications = get_post_meta( $post->ID, '_ke_specs', true );
	$specification_lines = array();

	if ( is_array( $specifications ) ) {
		foreach ( $specifications as $specification ) {
			if ( is_array( $specification ) && isset( $specification['label'], $specification['value'] ) ) {
				$specification_lines[] = $specification['label'] . '|' . $specification['value'];
			}
		}
	}

	wp_nonce_field( 'kerex_save_product_meta', 'kerex_product_meta_nonce' );
	?>
	<p>
		<label for="ke_specs"><strong><?php esc_html_e( '사양', 'kerex-ecotec' ); ?></strong></label><br>
		<textarea class="widefat" id="ke_specs" name="ke_specs" rows="6" placeholder="<?php esc_attr_e( '처리 용량|Up to 250 tph', 'kerex-ecotec' ); ?>"><?php echo esc_textarea( implode( "\n", $specification_lines ) ); ?></textarea>
		<span class="description"><?php esc_html_e( '한 줄에 “항목|값” 형식으로 입력하세요.', 'kerex-ecotec' ); ?></span>
	</p>
	<p>
		<label for="ke_features"><strong><?php esc_html_e( '주요 특징', 'kerex-ecotec' ); ?></strong></label><br>
		<textarea class="widefat" id="ke_features" name="ke_features" rows="4"><?php echo esc_textarea( kerex_product_lines_for_editor( get_post_meta( $post->ID, '_ke_features', true ) ) ); ?></textarea>
		<span class="description"><?php esc_html_e( '한 줄에 하나씩 입력하세요.', 'kerex-ecotec' ); ?></span>
	</p>
	<p>
		<label for="ke_applications"><strong><?php esc_html_e( '적용 분야', 'kerex-ecotec' ); ?></strong></label><br>
		<textarea class="widefat" id="ke_applications" name="ke_applications" rows="4"><?php echo esc_textarea( kerex_product_lines_for_editor( get_post_meta( $post->ID, '_ke_applications', true ) ) ); ?></textarea>
		<span class="description"><?php esc_html_e( '한 줄에 하나씩 입력하세요.', 'kerex-ecotec' ); ?></span>
	</p>
	<p>
		<label for="ke_brochure_url"><strong><?php esc_html_e( '브로셔 URL', 'kerex-ecotec' ); ?></strong></label><br>
		<input class="widefat" id="ke_brochure_url" name="ke_brochure_url" type="url" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_ke_brochure_url', true ) ); ?>">
	</p>
	<?php
}

/**
 * Sanitizes newline-delimited product list fields.
 *
 * @param mixed $value Submitted field value.
 * @return string[]
 */
function kerex_sanitize_product_lines( $value ): array {
	if ( ! is_string( $value ) ) {
		return array();
	}

	$lines = preg_split( '/\r\n|\r|\n/', wp_unslash( $value ) );

	return array_values(
		array_filter(
			array_map(
				static function ( string $line ): string {
					return sanitize_text_field( $line );
				},
				$lines ? $lines : array()
			),
			static function ( string $line ): bool {
				return '' !== $line;
			}
		)
	);
}

/**
 * Sanitizes and normalizes newline-delimited specification rows.
 *
 * @param mixed $value Submitted field value.
 * @return array<int, array{label: string, value: string}>
 */
function kerex_sanitize_product_specs( $value ): array {
	if ( ! is_string( $value ) ) {
		return array();
	}

	$specifications = array();
	$lines          = preg_split( '/\r\n|\r|\n/', wp_unslash( $value ) );

	foreach ( $lines ? $lines : array() as $line ) {
		$parts = explode( '|', $line, 2 );

		if ( 2 !== count( $parts ) ) {
			continue;
		}

		$label = sanitize_text_field( $parts[0] );
		$entry = sanitize_text_field( $parts[1] );

		if ( '' === $label || '' === $entry ) {
			continue;
		}

		$specifications[] = array(
			'label' => $label,
			'value' => $entry,
		);
	}

	return $specifications;
}

/**
 * Saves validated product detail metadata.
 *
 * @param int     $post_id Product post ID.
 * @param WP_Post $post    Product post.
 */
function kerex_save_product_meta( int $post_id, WP_Post $post ): void {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['kerex_product_meta_nonce'] ) || ! is_string( $_POST['kerex_product_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['kerex_product_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'kerex_save_product_meta' ) ) {
		return;
	}

	$specifications = isset( $_POST['ke_specs'] ) ? kerex_sanitize_product_specs( $_POST['ke_specs'] ) : array();
	$features       = isset( $_POST['ke_features'] ) ? kerex_sanitize_product_lines( $_POST['ke_features'] ) : array();
	$applications   = isset( $_POST['ke_applications'] ) ? kerex_sanitize_product_lines( $_POST['ke_applications'] ) : array();
	$brochure_url   = isset( $_POST['ke_brochure_url'] ) && is_string( $_POST['ke_brochure_url'] ) ? esc_url_raw( wp_unslash( $_POST['ke_brochure_url'] ) ) : '';

	update_post_meta( $post_id, '_ke_specs', $specifications );
	update_post_meta( $post_id, '_ke_features', $features );
	update_post_meta( $post_id, '_ke_applications', $applications );
	update_post_meta( $post_id, '_ke_brochure_url', $brochure_url );
}
add_action( 'save_post_ke_product', 'kerex_save_product_meta', 10, 2 );

/**
 * Returns published products in their editorial display order.
 *
 * @param int $limit Maximum number of products, or -1 for all products.
 */
function kerex_product_list( int $limit = -1 ): WP_Query {
	return new WP_Query(
		array(
			'post_type'      => 'ke_product',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
}
