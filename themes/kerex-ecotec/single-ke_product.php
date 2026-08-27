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
	$product_slug = get_post_field( 'post_name', $product_id );
	$is_phoenix = 'phoenix-2100t' === $product_slug;
	$is_tbg = 'tbg-630' === $product_slug;
	$has_official_units = $is_phoenix || $is_tbg;
	$display_family_name = $is_phoenix ? __( '트롬멜 스크린', 'kerex-ecotec' ) : ( $is_tbg ? __( '고속 파쇄기', 'kerex-ecotec' ) : $family_name );
	$primary_images = array(
		'phoenix-2100t' => 'product-phoenix-2100t.png',
		'tbg-630' => 'product-tbg-630.png',
		'twh-220' => 'product-handling.webp',
		'tsc-80t' => 'product-conveying.webp',
		'tms-320' => 'product-separating.webp',
	);
	$primary_image_url = get_template_directory_uri() . '/assets/images/' . ( $primary_images[ $product_slug ] ?? 'equipment-placeholder.svg' );
	$gallery_media = array();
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
		$gallery_media = array(
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-phoenix-2100t-tracked-trommel-static-02.jpg?sfvrsn=eee6d0ab_2' ),
			array( 'type' => 'video', 'src' => 'https://www.youtube-nocookie.com/embed/9e2AUw0VRN0', 'thumb' => 'https://img.youtube.com/vi/9e2AUw0VRN0/hqdefault.jpg' ),
			array( 'type' => 'video', 'src' => 'https://www.youtube-nocookie.com/embed/BinIZXTxJjg', 'thumb' => 'https://img.youtube.com/vi/BinIZXTxJjg/hqdefault.jpg' ),
		);
	} elseif ( $is_tbg ) {
		$specifications = array(
			array( 'label' => '엔진(Tier 4 Final)', 'value' => 'Scania DC16 493 kW', 'imperial' => 'Scania DC16 661 HP' ),
			array( 'label' => '작업 치수', 'value' => '길이 14,740 mm | 호퍼 길이 3,800 mm | 너비 3,000 mm | 호퍼 너비 1,700 mm | 최대 배출 높이 5,065 mm', 'imperial' => '길이 48 ft 4 in | 호퍼 길이 12 ft 6 in | 너비 9 ft 10 in | 호퍼 너비 5 ft 7 in | 최대 배출 높이 16 ft 7 in' ),
			array( 'label' => '엔진(Stage V)', 'value' => 'Scania DC16 500 kW', 'imperial' => 'Scania DC16 670 HP' ),
			array( 'label' => '엔진(Stage II)', 'value' => 'Scania DC16 515 kW', 'imperial' => 'Scania DC16 690 HP' ),
			array( 'label' => '운송 치수', 'value' => '길이 13,580 mm | 너비 3,000 mm | 높이 3,350 mm', 'imperial' => '길이 44 ft 7 in | 너비 9 ft 10 in | 높이 10 ft 12 in' ),
			array( 'label' => '장비 중량', 'value' => '35,600 kg', 'imperial' => '78,485 lbs' ),
			array( 'label' => '투입구', 'value' => '1,700 mm × 780 mm', 'imperial' => '5 ft 7 in × 2 ft 7 in' ),
			array( 'label' => '로터 너비', 'value' => '1,750 mm', 'imperial' => '5 ft 9 in' ),
		);
		$brochure_url = 'https://www.terex.com/docs/librariesprovider6/default-document-library/tbg-630_brochure_web_en_r1.pdf?sfvrsn=72afe795_5';
		$gallery_media = array(
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/product-images/ecote-tbg-630-high-speed-shredder-green-waste.jpg?sfvrsn=db167a73_6' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/product-images/ecotec-tbg-630-high-speed-shredder-wood.jpg?sfvrsn=2f24e56f_7' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder.png?sfvrsn=743f76c_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(2).png?sfvrsn=5be65539_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(3).png?sfvrsn=e71c65ae_4' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(4).png?sfvrsn=f8dc9df9_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(6).png?sfvrsn=60fbe4cd_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(7).png?sfvrsn=31f10b88_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(5).png?sfvrsn=16db282f_3' ),
			array( 'type' => 'image', 'src' => 'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-(8).png?sfvrsn=db3812b4_3' ),
			array( 'type' => 'video', 'src' => 'https://www.youtube-nocookie.com/embed/1IYQ5DaYUUw', 'thumb' => 'https://img.youtube.com/vi/1IYQ5DaYUUw/hqdefault.jpg' ),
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
			<?php elseif ( $is_tbg ) : ?>
				<p><?php esc_html_e( '고속 파쇄기 제품군은 유연성, 내구성과 지속가능성에 중점을 두고 설계·제조됩니다. TBG 530T는 정확하고 균일한 최종 생산물이 필요한 중규모 작업자를 위한 견고한 트랙 장착형 고속 파쇄기로, 특히 폐목재 처리와 조경 폐기물 파쇄에 적합합니다. TBG 630은 중대형 바이오매스 및 녹지 폐기물 처리 업체를 위한 고성능 처리 장비입니다.', 'kerex-ecotec' ); ?></p>
			<?php elseif ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</div></section>

		<section class="container product-presentation" aria-labelledby="product-title"><div class="product-presentation__grid">
			<div class="product-gallery" role="group" aria-label="<?php esc_attr_e( '제품 미디어', 'kerex-ecotec' ); ?>">
				<div class="product-gallery__stage" data-gallery-stage><?php echo wp_kses_post( kerex_equipment_image( $product_id, 'ke-hero' ) ); ?><button class="product-gallery__expand" type="button" data-gallery-expand aria-label="<?php esc_attr_e( '전체 화면으로 보기', 'kerex-ecotec' ); ?>">⤢</button></div>
				<div class="product-gallery__thumbs"><button class="product-gallery__thumb is-active" type="button" data-gallery-select data-type="image" data-src="<?php echo esc_url( $primary_image_url ); ?>" aria-label="<?php esc_attr_e( '제품 이미지 보기', 'kerex-ecotec' ); ?>"><?php echo wp_kses_post( kerex_equipment_image( $product_id, 'thumbnail' ) ); ?></button>
				<?php foreach ( $gallery_media as $media ) : ?>
				<button class="product-gallery__thumb<?php echo 'video' === $media['type'] ? ' product-gallery__video' : ''; ?>" type="button" data-gallery-select data-type="<?php echo esc_attr( $media['type'] ); ?>" data-src="<?php echo esc_url( $media['src'] ); ?>" aria-label="<?php echo esc_attr( get_the_title() . ( 'video' === $media['type'] ? ' 영상 보기' : ' 이미지 보기' ) ); ?>"><img src="<?php echo esc_url( $media['thumb'] ?? $media['src'] ); ?>" alt="" loading="lazy"><?php if ( 'video' === $media['type'] ) : ?><span aria-hidden="true">▶</span><?php endif; ?></button>
				<?php endforeach; ?>
				</div>
			</div>
			<div class="product-presentation__copy"><h1 id="product-title"><?php echo esc_html( get_the_title() ); ?></h1><div class="product-presentation__body">
			<?php if ( $is_phoenix ) : ?>
				<p>중규모 작업에 적합하며 퇴비, 바이오매스, 토양, 녹지 폐기물, 건설·철거 폐기물 및 골재 등 다양한 원료를 정밀하게 선별합니다.</p>
				<p>별도의 공구 없이 수분 내에 작업을 준비할 수 있습니다. 버튼식 시동·정지 기능을 갖춘 사용자 친화적 제어 시스템은 간편한 운전과 진단을 지원합니다. 지능형 제어 시스템을 결합한 완전 비례제어 유압 피더가 장비를 지속적으로 모니터링하고 피더 속도를 조정해 선별 성능과 처리량을 최적화합니다.</p>
				<p>1.94m × 6.45m 선별 드럼에 고강도 메시 또는 펀칭 플레이트를 선택할 수 있습니다. 강력한 유압식 4륜 구동 시스템이 높은 초기 토크와 선별 효율을 제공하며, 독립형 트랙 서브프레임으로 작업 중에도 드럼 각도를 0°에서 7°까지 조정할 수 있습니다.</p>
				<p>102kW(137HP) CAT C4.4 Stage V/Tier 4 Final 엔진은 출력과 효율의 균형을 제공하며 낮은 엔진 RPM으로 소음과 배출가스를 줄입니다. 스윙아웃 파워 유닛으로 지상에서 일상 점검과 정비를 수행할 수 있고, 최대 5.3m의 가변 배출 높이를 갖는 180° 방사형 미세물 컨베이어를 운전 중 원격 제어할 수 있습니다.</p>
			<?php elseif ( $is_tbg ) : ?>
				<p>Ecotec TBG 630 고속 파쇄기는 중대형 바이오매스 및 녹지 폐기물 처리 업체를 위한 고성능 처리 장비입니다. 661HP V8 Scania 엔진을 탑재해 탁월한 생산성과 편리한 정비성을 제공하도록 설계되었습니다.</p>
				<p>개방형 프런트 피더는 고강도 드래그 체인, 강력한 피드 휠과 막힘 없는 개방형 피더 구조를 통해 직경 1,100mm, 너비 1,750mm의 스윙형 해머 로터를 효과적으로 활용합니다. 다양한 해머 설계와 맞춤형 스크린을 선택할 수 있어 요구되는 최종 생산물 규격을 맞출 수 있습니다.</p>
				<p>지능형 스크린 개방 시스템은 금속 이물질을 신속하게 배출해 예기치 않은 손상 위험을 낮추어 줍니다. 고유한 장비 배치와 정비용 점검 통로(워크웨이)를 통해 엔진 양쪽에 제한 없이 접근할 수 있어 정비가 간편합니다. 업계 선도적인 5.1m 컨베이어 배출 높이는 적치 용량을 극대화하고 로더 운전자가 처리된 자재를 손쉽게 반출할 수 있게 합니다.</p>
			<?php else : echo wp_kses_post( apply_filters( 'the_content', get_the_content() ) ); endif; ?>
			</div><div class="product-presentation__actions"><a class="button button--outline" href="#support"><?php esc_html_e( '문의하기', 'kerex-ecotec' ); ?></a><a class="button button--outline" href="https://www.terex.com/ecotec/en/about/newsletter" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '등록', 'kerex-ecotec' ); ?></a></div></div>
		</div></section>
		<dialog class="product-gallery-dialog" data-gallery-dialog><button type="button" data-gallery-close aria-label="<?php esc_attr_e( '닫기', 'kerex-ecotec' ); ?>">×</button><div data-gallery-dialog-content></div></dialog>

		<?php if ( $is_tbg ) : $hotspots = array(
			'컨베이어' => '제품 컨베이어 배출 높이 5.06m, 최대 벨트 속도 220m/min으로 제어판에서 속도를 조정할 수 있습니다.',
			'오버밴드 마그넷' => '높이 조정이 가능한 고강도 오버밴드 마그넷을 선택할 수 있으며 장비 양쪽으로 배출할 수 있습니다.',
			'정비 접근성' => '엔진 양쪽에 제한 없이 접근하고 한쪽에서 일상 점검을 수행할 수 있습니다.',
			'피드 휠' => '엔진 부하와 RPM에 연동된 가변속 지능형 피드 휠을 원격으로 상하 조정할 수 있습니다.',
			'로터·챔버 접근' => '1,000RPM 업턴 로터와 36개의 스윙 해머, 안전 인터록 도어를 제공합니다.',
			'피더·호퍼' => '6열 체인을 갖춘 개방형 드래그 체인 피더가 엔진 부하에 따라 투입 속도를 조절합니다.',
			'디스플레이' => '사용자 친화적인 컬러 디스플레이가 운전과 진단, 작업별 파쇄 프로그램을 지원합니다.',
			'파워 유닛' => '500kW(670HP) Scania V8 DC16 Stage V 엔진과 클러치 제어 직결식 로터를 탑재합니다.',
		); ?>
		<section class="container product-hotspots" aria-labelledby="hotspots-title"><h2 id="hotspots-title" class="screen-reader-text"><?php esc_html_e( '주요 기능', 'kerex-ecotec' ); ?></h2><div class="product-hotspots__visual"><img src="https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-main.png?sfvrsn=1806f3fe_5" alt="TBG 630"><?php foreach ( $hotspots as $label => $description ) : ?><button type="button" data-hotspot aria-expanded="false"><span>+</span><strong><?php echo esc_html( $label ); ?></strong><small><?php echo esc_html( $description ); ?></small></button><?php endforeach; ?></div></section>
		<?php endif; ?>

		<?php if ( ! empty( $specifications ) || '' !== $brochure_url ) : ?>
		<section class="container product-documentation" aria-labelledby="documentation-title">
			<h2 id="documentation-title"><?php esc_html_e( '기술 문서', 'kerex-ecotec' ); ?></h2>
			<?php if ( $has_official_units ) : ?><div class="unit-toggle" role="group" aria-label="<?php esc_attr_e( '단위', 'kerex-ecotec' ); ?>"><button type="button" data-unit="imperial" aria-pressed="false"><?php esc_html_e( '야드파운드법', 'kerex-ecotec' ); ?></button><button class="is-active" type="button" data-unit="metric" aria-pressed="true"><?php esc_html_e( '미터법', 'kerex-ecotec' ); ?></button></div><?php endif; ?>
			<div class="product-documentation__toolbar"><span><?php esc_html_e( '사양', 'kerex-ecotec' ); ?></span><button type="button" data-expand-specs aria-expanded="false"><?php esc_html_e( '모두 펼치기', 'kerex-ecotec' ); ?> ⌄</button></div><div class="product-documentation__grid">
			<?php if ( ! empty( $specifications ) ) : ?><div class="product-spec-accordion"><?php foreach ( array( '동력' => true, '치수' => false ) as $group_label => $power_group ) : ?><details<?php echo $power_group ? ' open' : ''; ?>><summary><?php echo esc_html( $group_label ); ?></summary><dl><?php foreach ( $specifications as $spec ) : $is_power = str_contains( $spec['label'], 'Engine' ) || str_contains( $spec['label'], '엔진' ); if ( $is_power !== $power_group ) continue; ?><div><dt><?php echo esc_html( $spec['label'] ); ?></dt><dd><?php if ( isset( $spec['imperial'] ) ) : ?><span data-spec-unit="metric"><?php echo esc_html( $spec['value'] ); ?></span><span data-spec-unit="imperial" hidden><?php echo esc_html( $spec['imperial'] ); ?></span><?php else : echo esc_html( $spec['value'] ); endif; ?></dd></div><?php endforeach; ?></dl></details><?php endforeach; ?></div><?php endif; ?>
			<?php if ( '' !== $brochure_url ) : ?><div class="product-downloads"><details open><summary><?php esc_html_e( '다운로드', 'kerex-ecotec' ); ?></summary><a href="<?php echo esc_url( $brochure_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( get_the_title() ); ?> <?php esc_html_e( '브로셔', 'kerex-ecotec' ); ?> ↓</a></details></div><?php endif; ?>
			</div>
		</section><?php endif; ?>

	</article></main>
	<?php
endwhile;
get_footer();
