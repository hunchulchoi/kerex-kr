<?php
/** Official Ecotec-style product detail. @package Kerex_Ecotec */
get_header();
while ( have_posts() ) :
	the_post();
	$product_id = get_the_ID();
	$raw_specs = get_post_meta( $product_id, '_ke_specs', true );
	$raw_brochure = get_post_meta( $product_id, '_ke_brochure_url', true );
	$specifications = array();
	$brochure_url = is_string( $raw_brochure ) ? esc_url_raw( $raw_brochure ) : '';
	$product_terms = get_the_terms( $product_id, 'ke_product_family' );
	$product_terms = is_array( $product_terms ) ? $product_terms : array();
	$family_name = ! empty( $product_terms ) ? $product_terms[0]->name : __( '제품', 'kerex-ecotec' );
	$is_phoenix = 'phoenix-2100t' === get_post_field( 'post_name', $product_id );
	$display_family_name = $is_phoenix ? __( '트롬멜 스크린', 'kerex-ecotec' ) : $family_name;
	if ( is_array( $raw_specs ) ) {
		foreach ( $raw_specs as $spec ) {
			if ( is_array( $spec ) && isset( $spec['label'], $spec['value'] ) && is_scalar( $spec['label'] ) && is_scalar( $spec['value'] ) ) {
				$label = sanitize_text_field( (string) $spec['label'] );
				$value = sanitize_text_field( (string) $spec['value'] );
				if ( '' !== $label && '' !== $value ) {
					$specifications[] = array( 'label' => $label, 'value' => $value );
				}
			}
		}
	}
	if ( $is_phoenix ) {
		$specifications = array(
			array( 'label' => 'Engine Stage V / Tier 4 Final', 'value' => 'CAT C4.4 102 kW', 'imperial' => 'CAT C4.4 137 HP' ),
			array( 'label' => 'Engine Stage IIIA', 'value' => 'CAT C4.4 98 kW', 'imperial' => 'CAT C4.4 131 HP' ),
			array( 'label' => '장비 중량', 'value' => '27,500 kg', 'imperial' => '68,380 lbs' ),
			array( 'label' => '작업 치수', 'value' => '길이 26.77 m | 너비 15.9 m | 투입 높이 5.4 m', 'imperial' => '길이 87 ft 10 in | 너비 52 ft 2 in | 투입 높이 17 ft 9 in' ),
			array( 'label' => '운송 치수', 'value' => '길이 17.5 m | 너비 2.94 m | 높이 3.38 m', 'imperial' => '길이 57 ft 5 in | 너비 9 ft 8 in | 높이 11 ft 1 in' ),
			array( 'label' => '드럼 길이', 'value' => '6.45 m', 'imperial' => '21 ft 2 in' ),
			array( 'label' => '드럼 직경', 'value' => '1.94 m', 'imperial' => '6 ft 4 in' ),
		);
	}
	?>
	<main id="main-content" class="site-main product-detail"><article <?php post_class(); ?>>
		<nav class="container product-breadcrumbs" aria-label="<?php esc_attr_e( '현재 페이지 경로', 'kerex-ecotec' ); ?>"><ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '홈', 'kerex-ecotec' ); ?></a></li>
			<li><a href="<?php echo esc_url( get_post_type_archive_link( 'ke_product' ) ); ?>"><?php esc_html_e( '제품', 'kerex-ecotec' ); ?></a></li>
			<li><?php echo esc_html( $family_name ); ?></li>
			<li aria-current="page"><?php echo esc_html( $display_family_name ); ?></li>
		</ol></nav>

		<section class="container product-family-intro" aria-labelledby="product-family-title"><div class="product-family-intro__card">
			<h2 id="product-family-title"><?php echo esc_html( $display_family_name ); ?></h2>
			<?php if ( $is_phoenix ) : ?>
				<p><?php esc_html_e( '트롬멜 스크린은 목재칩, 표토, 퇴비, 경량 철거 폐기물, 생활 폐기물 및 골재를 효율적으로 분리하고 처리합니다. 회전 드럼이 큰 자재를 굴려 미세물이 트롬멜 스크린 판을 통과하도록 합니다.', 'kerex-ecotec' ); ?></p>
			<?php elseif ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div></section>

		<section class="container product-presentation" aria-labelledby="product-title"><div class="product-presentation__grid">
			<div class="product-gallery" role="group" aria-label="<?php esc_attr_e( '제품 미디어', 'kerex-ecotec' ); ?>">
				<div class="product-gallery__stage" data-gallery-stage><?php echo wp_kses_post( kerex_equipment_image( $product_id, 'ke-hero' ) ); ?></div>
				<div class="product-gallery__thumbs"><button class="product-gallery__thumb is-active" type="button" data-gallery-select data-type="image" data-src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/product-phoenix-2100t.png' ); ?>" aria-label="<?php esc_attr_e( '제품 이미지 보기', 'kerex-ecotec' ); ?>"><?php echo wp_kses_post( kerex_equipment_image( $product_id, 'thumbnail' ) ); ?></button>
				<?php if ( $is_phoenix ) : ?>
				<button class="product-gallery__thumb" type="button" data-gallery-select data-type="image" data-src="https://www.terex.com/images/librariesprovider6/default-album/ecotec-phoenix-2100t-tracked-trommel-static-02.jpg?sfvrsn=eee6d0ab_2" aria-label="<?php esc_attr_e( 'Phoenix 2100T 현장 이미지 보기', 'kerex-ecotec' ); ?>"><img src="https://www.terex.com/images/librariesprovider6/default-album/ecotec-phoenix-2100t-tracked-trommel-static-02.jpg?sfvrsn=eee6d0ab_2" alt="" loading="lazy"></button>
				<button class="product-gallery__thumb product-gallery__video" type="button" data-gallery-select data-type="video" data-src="https://www.youtube-nocookie.com/embed/9e2AUw0VRN0" aria-label="<?php esc_attr_e( 'Phoenix 2100T 영상 보기', 'kerex-ecotec' ); ?>"><img src="https://img.youtube.com/vi/9e2AUw0VRN0/hqdefault.jpg" alt="" loading="lazy"><span aria-hidden="true">▶</span></button>
				<button class="product-gallery__thumb product-gallery__video" type="button" data-gallery-select data-type="video" data-src="https://www.youtube-nocookie.com/embed/BinIZXTxJjg" aria-label="<?php esc_attr_e( 'Phoenix 2100T 애니메이션 영상 보기', 'kerex-ecotec' ); ?>"><img src="https://img.youtube.com/vi/BinIZXTxJjg/hqdefault.jpg" alt="" loading="lazy"><span aria-hidden="true">▶</span></button>
				<?php endif; ?>
				</div>
			</div>
			<div class="product-presentation__copy"><h1 id="product-title"><?php echo esc_html( get_the_title() ); ?></h1><div class="product-presentation__body">
			<?php if ( $is_phoenix ) : ?>
				<p>중규모 작업에 적합하며 퇴비, 바이오매스, 토양, 녹지 폐기물, 건설·철거 폐기물 및 골재 등 다양한 원료를 정밀하게 선별합니다.</p>
				<p>별도의 공구 없이 수분 내에 작업을 준비할 수 있습니다. 버튼식 시동·정지 기능을 갖춘 사용자 친화적 제어 시스템은 간편한 운전과 진단을 지원합니다. 지능형 제어 시스템을 결합한 완전 비례제어 유압 피더가 장비를 지속적으로 모니터링하고 피더 속도를 조정해 선별 성능과 처리량을 최적화합니다.</p>
				<p>1.94m × 6.45m 선별 드럼에 고강도 메시 또는 펀칭 플레이트를 선택할 수 있습니다. 강력한 유압식 4륜 구동 시스템이 높은 초기 토크와 선별 효율을 제공하며, 독립형 트랙 서브프레임으로 작업 중에도 드럼 각도를 0°에서 7°까지 조정할 수 있습니다.</p>
				<p>102kW(137HP) CAT C4.4 Stage V/Tier 4 Final 엔진은 출력과 효율의 균형을 제공하며 낮은 엔진 RPM으로 소음과 배출가스를 줄입니다. 스윙아웃 파워 유닛으로 지상에서 일상 점검과 정비를 수행할 수 있고, 최대 5.3m의 가변 배출 높이를 갖는 180° 방사형 미세물 컨베이어를 운전 중 원격 제어할 수 있습니다.</p>
			<?php else : echo wp_kses_post( apply_filters( 'the_content', get_the_content() ) ); endif; ?>
			</div><div class="product-presentation__actions"><a class="button button--outline" href="#support"><?php esc_html_e( '문의하기', 'kerex-ecotec' ); ?></a></div></div>
		</div></section>

		<?php if ( ! empty( $specifications ) || '' !== $brochure_url ) : ?>
		<section class="container product-documentation" aria-labelledby="documentation-title">
			<h2 id="documentation-title"><?php esc_html_e( '기술 문서', 'kerex-ecotec' ); ?></h2>
			<?php if ( $is_phoenix ) : ?><div class="unit-toggle" role="group" aria-label="<?php esc_attr_e( '단위', 'kerex-ecotec' ); ?>"><button type="button" data-unit="imperial" aria-pressed="false"><?php esc_html_e( '야드파운드법', 'kerex-ecotec' ); ?></button><button class="is-active" type="button" data-unit="metric" aria-pressed="true"><?php esc_html_e( '미터법', 'kerex-ecotec' ); ?></button></div><?php endif; ?>
			<div class="product-documentation__grid">
			<?php if ( ! empty( $specifications ) ) : ?><div class="product-spec-accordion"><details open><summary><?php esc_html_e( '사양', 'kerex-ecotec' ); ?></summary><dl><?php foreach ( $specifications as $spec ) : ?><div><dt><?php echo esc_html( $spec['label'] ); ?></dt><dd><?php if ( isset( $spec['imperial'] ) ) : ?><span data-spec-unit="metric"><?php echo esc_html( $spec['value'] ); ?></span><span data-spec-unit="imperial" hidden><?php echo esc_html( $spec['imperial'] ); ?></span><?php else : echo esc_html( $spec['value'] ); endif; ?></dd></div><?php endforeach; ?></dl></details></div><?php endif; ?>
			<?php if ( '' !== $brochure_url ) : ?><div class="product-downloads"><details open><summary><?php esc_html_e( '다운로드', 'kerex-ecotec' ); ?></summary><a href="<?php echo esc_url( $brochure_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( get_the_title() ); ?> <?php esc_html_e( '브로셔', 'kerex-ecotec' ); ?> ↓</a></details></div><?php endif; ?>
			</div>
		</section><?php endif; ?>

	</article></main>
	<?php
endwhile;
get_footer();
