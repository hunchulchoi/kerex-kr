#!/usr/bin/env bash
set -euo pipefail

compose_config="$(docker compose config)"
grep -q 'traefik.enable: "true"' <<<"$compose_config"
grep -q 'traefik.http.routers.terex.rule: Host(`terex.devfor.link`)' <<<"$compose_config"
grep -q 'traefik.http.routers.terex.entrypoints: web,websecure' <<<"$compose_config"
grep -q 'traefik.http.services.terex.loadbalancer.server.port: "80"' <<<"$compose_config"
grep -q 'traefik.docker.network: traefik_default' <<<"$compose_config"
grep -q 'name: traefik_default' <<<"$compose_config"
docker compose run --rm wpcli core is-installed
docker compose run --rm wpcli theme is-active kerex-ecotec
docker compose run --rm wpcli eval 'exit(function_exists("kerex_equipment_image") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(post_type_exists("ke_product") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(taxonomy_exists("ke_product_family") ? 0 : 1);'
docker compose run --rm wpcli eval '$q=kerex_product_list(); exit($q instanceof WP_Query ? 0 : 1);'
docker compose run --rm wpcli eval '$id=wp_insert_post(array("post_type"=>"ke_product","post_status"=>"draft","post_title"=>"Test product")); wp_set_current_user(1); $_POST=array("kerex_product_meta_nonce"=>wp_create_nonce("kerex_save_product_meta"),"ke_specs"=>"드럼 직경|<b>1.94 m</b>\n드럼 길이|6.45 m","ke_features"=>"<strong>견고한 구조</strong>\n쉬운 유지보수","ke_applications"=>"퇴비 선별\n골재 선별","ke_brochure_url"=>"https://example.test/brochure.pdf"); do_action("save_post_ke_product",$id,get_post($id),true); $specs=get_post_meta($id,"_ke_specs",true); $valid=is_array($specs) && array(array("label"=>"드럼 직경","value"=>"1.94 m"),array("label"=>"드럼 길이","value"=>"6.45 m")) === $specs && array("견고한 구조","쉬운 유지보수") === get_post_meta($id,"_ke_features",true) && array("퇴비 선별","골재 선별") === get_post_meta($id,"_ke_applications",true) && "https://example.test/brochure.pdf" === get_post_meta($id,"_ke_brochure_url",true); wp_delete_post($id,true); exit($valid ? 0 : 1);'
docker compose run --rm wpcli eval '$legacy=get_page_by_path("tc-424x",OBJECT,"ke_product"); if (!$legacy) { $result=wp_insert_post(array("post_type"=>"ke_product","post_status"=>"publish","post_title"=>"TC 424X","post_name"=>"tc-424x"),true); exit(is_wp_error($result) ? 1 : 0); }'
docker compose run --rm wpcli kerex seed
docker compose run --rm wpcli kerex seed
docker compose run --rm wpcli option update blogname 'Ecotec 한국어 안내'
docker compose run --rm wpcli eval '$product_images=array("tbg-630"=>"product-tbg-630.png","phoenix-2100t"=>"product-phoenix-2100t.png","twh-220"=>"product-handling.webp","tsc-80t"=>"product-conveying.webp","tms-320"=>"product-separating.webp"); foreach ($product_images as $slug=>$image) { $product=get_page_by_path($slug,OBJECT,"ke_product"); if (!$product || has_post_thumbnail($product->ID)) { exit(1); } $markup=kerex_equipment_image($product->ID); if (!str_contains($markup,$image) || str_contains($markup,"equipment-placeholder.svg")) { exit(1); } } exit(0);'
test "$(docker compose run --rm wpcli option get home | tr -d '\r')" = 'https://terex.devfor.link'
test "$(docker compose run --rm wpcli option get siteurl | tr -d '\r')" = 'https://terex.devfor.link'
site_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/)"
grep -q 'Ecotec 한국어 안내' <<<"$site_html"
grep -q 'rel="icon" type="image/png" sizes="32x32" href="https://www.terex.com/Assets/Icons/ecotec/favicon-32x32.png"' <<<"$site_html"
grep -q 'rel="icon" type="image/png" sizes="16x16" href="https://www.terex.com/Assets/Icons/ecotec/favicon-16x16.png"' <<<"$site_html"
grep -q 'rel="apple-touch-icon" sizes="180x180" href="https://www.terex.com/Assets/Icons/ecotec/apple-touch-icon.png"' <<<"$site_html"
test "$(docker compose run --rm wpcli post list --post_type=ke_product --format=count | tr -d '\r')" = '5'
test "$(docker compose run --rm wpcli term list ke_product_family --format=count | tr -d '\r')" = '6'
docker compose run --rm wpcli option get page_on_front | grep -Eq '^[1-9][0-9]*$'
docker compose run --rm wpcli eval '$front=(int)get_option("page_on_front"); $phoenix=get_page_by_path("phoenix-2100t",OBJECT,"ke_product"); $specs=get_post_meta((int)$phoenix->ID,"_ke_specs",true); $features=get_post_meta((int)$phoenix->ID,"_ke_features",true); $applications=get_post_meta((int)$phoenix->ID,"_ke_applications",true); $expected_specs=array(array("label"=>"드럼 직경","value"=>"1.94 m"),array("label"=>"드럼 길이","value"=>"6.45 m"),array("label"=>"장비 중량","value"=>"31,000 kg (옵션에 따라 상이)")); $expected_features=array("대형 투입 호퍼와 고성능 트롬멜이 연속 작업에서 안정적인 처리량을 제공합니다.","독립형 트랙 서브프레임으로 현장 기동성이 뛰어나며, 180° 방사형 미세물 컨베이어를 운전 중 원격 제어할 수 있습니다.","측면 드럼 접근 구조와 스윙아웃 엔진 크래들로 지상에서 일상 점검과 정비를 편리하게 수행할 수 있습니다."); $expected_applications=array("퇴비·바이오매스·토양 선별","임목·조경 폐기물 및 건설·철거(C&D) 폐기물 선별","골재 선별"); $tbg=get_page_by_path("tbg-630",OBJECT,"ke_product"); $tsc=get_page_by_path("tsc-80t",OBJECT,"ke_product"); $tms=get_page_by_path("tms-320",OBJECT,"ke_product"); $valid="page"===get_option("show_on_front") && "home"===get_post_field("post_name",$front) && "1"===get_option("kerex_demo_seed_version") && $expected_specs===$specs && $expected_features===$features && $expected_applications===$applications && $tbg && "중대형 바이오매스 및 임목·조경 폐기물 처리 현장을 위한 고성능 고속 파쇄기로, 높은 생산성과 편리한 정비성을 제공합니다."===get_the_excerpt($tbg) && $tsc && "TSC 80T"===$tsc->post_title && "현장 내 휠로더 사용과 자재 재취급을 줄이면서 대용량 스톡파일을 형성하는 Ecotec 트랙 장착형 컨베이어입니다."===get_the_excerpt($tsc) && !get_page_by_path("tc-424x",OBJECT,"ke_product") && $tms && "희토류 드럼 자석과 와전류 선별기를 이용해 혼합 폐기물에서 철·비철 금속을 효율적으로 회수하는 이동식 금속 선별기입니다."===get_the_excerpt($tms) && has_nav_menu("primary") && has_nav_menu("footer"); exit($valid ? 0 : 1);'
if ! docker compose run --rm wpcli user get seed-viewer >/dev/null 2>&1; then
	docker compose run --rm wpcli user create seed-viewer seed-viewer@example.test --role=subscriber --porcelain >/dev/null
fi
if docker compose run --rm wpcli --user=seed-viewer kerex seed; then
	echo 'Expected kerex seed to reject a non-administrator.' >&2
	exit 1
fi
docker compose run --rm wpcli user delete seed-viewer --yes >/dev/null
home_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/)"
grep -q 'class="skip-link' <<<"$home_html"
grep -q 'href="#main-content"' <<<"$home_html"
grep -q '<main id="main-content"' <<<"$home_html"
grep -q 'id="site-navigation"' <<<"$home_html"
grep -q 'class="header-utilities"' <<<"$home_html"
test "$(grep -o 'class="header-utility-icon"' <<<"$home_html" | wc -l)" -eq 4
test "$(grep -o 'class="mobile-navigation-icon"' <<<"$home_html" | wc -l)" -eq 4
for navigation_label in '제품' '적용 분야' '고객 지원' '회사 소개' '문의'; do grep -q ">$navigation_label<" <<<"$home_html"; done
for standardized_family in '선별 장비 (Screening Equipment)' '파쇄기 (Shredders)' '금속 선별기 (Metal Separator)' '퇴비 교반기 (Windrow Turners)' '머티리얼 핸들러 (Waste Handlers)' '이송 및 적치 컨베이어 (Conveyors)'; do grep -q ">$standardized_family<" <<<"$home_html"; done
grep -q 'aria-label="검색"' <<<"$home_html"
grep -q 'aria-label="언어 선택"' <<<"$home_html"
grep -q 'aria-label="계정"' <<<"$home_html"
grep -q 'aria-expanded="false"' <<<"$home_html"
grep -q 'aria-controls="primary-menu"' <<<"$home_html"
grep -q 'class="site-footer"' <<<"$home_html"
test "$(grep -o 'class="social-icon"' <<<"$home_html" | wc -l)" -eq 4
grep -q '딜러 찾기' <<<"$home_html"
grep -q '<h2>제품</h2>' <<<"$home_html"
grep -q '<h2>적용 분야</h2>' <<<"$home_html"
grep -q '<h2>고객 지원</h2>' <<<"$home_html"
grep -q '<h2>회사 소개</h2>' <<<"$home_html"
grep -q "$(date +%Y) Terex Corporation" <<<"$home_html"
grep -q '모든 권리 보유.' <<<"$home_html"
! grep -q 'Terex Ecotec Korea' <<<"$home_html"
grep -q '가까운 딜러를 찾으시나요?' <<<"$home_html"
grep -q '개인정보 처리방침' <<<"$home_html"
grep -q '이용약관' <<<"$home_html"
grep -q 'href="https://www.terex.com/ecotec/en/find-a-dealer" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
grep -q 'href="https://www.terex.com/en/terms-and-privacy/privacy-policy" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
grep -q 'href="https://www.terex.com/en/terms-and-privacy/terms-of-use" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
! grep -q '친환경 재활용 솔루션의 글로벌 리더' <<<"$home_html"
! grep -q '전문가와 상담하기' <<<"$home_html"
grep -q 'hero-ecotec.webp' <<<"$home_html"
grep -q 'hero-ecotec-mobile-425.jpg' <<<"$home_html"
grep -q 'Ecotec에 오신 것을 환영합니다' <<<"$home_html"
grep -q '제품 라인업' <<<"$home_html"
grep -q 'Phoenix 2100T 현장 작업 영상' <<<"$home_html"
grep -q '목재 가공·바이오매스·재활용 장비의 설계 및 제조 분야를 선도합니다.' <<<"$home_html"
grep -q '머티리얼 핸들러, 금속 선별기 및 모바일 컨베이어' <<<"$home_html"
grep -q '뛰어난 정비성을 제공하여 현장 작업 조건에 최적화된 장비를 선택할 수 있습니다.' <<<"$home_html"
! grep -q 'Waste Handler' <<<"$home_html"
grep -q 'ecotec-tbg-530t.png' <<<"$home_html"
test "$(grep -o 'class="product-family-card' <<<"$home_html" | wc -l)" -eq 6
grep -q '>퇴비 교반기 (Windrow Turners)<' <<<"$home_html"
grep -q 'tct630_01-(1).png' <<<"$home_html"
grep -q 'href="https://terex.devfor.link/products/#family-composting"' <<<"$home_html"
test "$(grep -o 'class="product-range-title-card' <<<"$home_html" | wc -l)" -eq 1
grep -q 'site-brand__logo' <<<"$home_html"
grep -q 'site-header--overlay' <<<"$home_html"
grep -q 'ecotec-logo-full-colour.png' <<<"$home_html"
grep -q 'ecotec-logo-all-white.png' <<<"$home_html"
grep -q 'class="mobile-bottom-navigation"' <<<"$home_html"
grep -q '>적용 분야<' <<<"$home_html"
grep -q 'class="video-modal"' <<<"$home_html"
grep -q 'role="dialog"' <<<"$home_html"
grep -q 'data-video-modal-open' <<<"$home_html"
grep -q 'youtube-logo.png' <<<"$home_html"
grep -q '지금 구독하기' <<<"$home_html"
grep -q 'https://www.youtube.com/user/TerexEnviroEquip' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/support/parts' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/support/warranty' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/sitemap-links/support/t-link-telematics' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/terms-privacy/preferences' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/terms-privacy/sitemap' <<<"$home_html"
grep -q 'https://www.terex.com/ecotec/en/terms-privacy/cookie-notice' <<<"$home_html"
test "$(grep -o 'id="about"' <<<"$home_html" | wc -l)" -eq 1
grep -q '<section id="home"' <<<"$home_html"
grep -q '<section id="about"' <<<"$home_html"
grep -q '<section id="products"' <<<"$home_html"
grep -q '<section id="video"' <<<"$home_html"
grep -q 'id="support"' <<<"$home_html"
grep -q 'href="https://terex.devfor.link/#about"' <<<"$home_html"
for family in shredding screening handling conveying separating; do
	grep -q "href=\"https://terex.devfor.link/products/?family=${family}\"" <<<"$home_html"
done

image_source_urls=(
	'https://www.terex.com/images/librariesprovider6/default-album/txs-350_hero-image.tmb-1920x.jpg?sfvrsn=7361eecf_6'
	'https://www.terex.com/images/librariesprovider6/default-album/tds-v20-card-image.png?sfvrsn=115d9686_2'
	'https://www.terex.com/images/librariesprovider6/default-album/phoenix-3300-card-image.png?sfvrsn=2439e186_2'
	'https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-main.png?sfvrsn=1806f3fe_5'
	'https://www.terex.com/images/librariesprovider6/default-album/ecotec-phoenix-2100t-trommel-screener-main.png?sfvrsn=f7099a03_3'
	'https://www.terex.com/images/librariesprovider6/default-album/twh_220_01-(2).png?sfvrsn=d3955214_2'
	'https://www.terex.com/images/librariesprovider6/default-album/tsc-80t-card-image.png?sfvrsn=89fac527_2'
	'https://www.terex.com/images/librariesprovider6/default-album/tms-320-card-image.png?sfvrsn=6385bdb_2'
	'https://www.terex.com/images/librariesprovider6/default-album/phoenix-2100t-hero-image75f4e9a14ccc4100b757c62605fd4c56.tmb-1920x.png?sfvrsn=58edb8b4_9'
)
for image_source_url in "${image_source_urls[@]}"; do
	test "$(grep -Fc "$image_source_url" README.md)" -eq 1
done
test "$(grep -Fc '본 데모의 Terex Ecotec 브랜드 및 제품 이미지는 제안 시연 목적으로만 사용되었습니다. 운영 배포 전 딜러 계약상 상표·콘텐츠·미디어 사용 권한을 반드시 확인해야 합니다.' README.md)" -eq 1

products_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/products/)"
! grep -q 'site-header--overlay' <<<"$products_html"
grep -q 'ecotec-logo-all-white.png' <<<"$products_html"
grep -q 'class="mobile-bottom-navigation"' <<<"$products_html"
grep -q 'product-overview-banner' <<<"$products_html"
grep -q '제품 개요' <<<"$products_html"
grep -q 'class="product-family-section' <<<"$products_html"
grep -q 'class="product-family-rail"' <<<"$products_html"
grep -q 'href="#main-content"' <<<"$products_html"
grep -q '<main id="main-content"' <<<"$products_html"
for family_heading in '선별 장비 (Screening Equipment)' '파쇄기 (Shredders)' '금속 선별기 (Metal Separator)' '퇴비 교반기 (Windrow Turners)' '머티리얼 핸들러 (Waste Handlers)' '이송 및 적치 컨베이어 (Conveyors)'; do
	grep -q ">$family_heading<" <<<"$products_html"
done
for family_slug in screening shredding separating composting handling conveying; do grep -q "id=\"family-$family_slug\"" <<<"$products_html"; done
test "$(grep -o 'class="official-product-card' <<<"$products_html" | wc -l)" -ge 12
test -z "$(grep -oE 'id="[^"]+"' <<<"$products_html" | sort | uniq -d)"
grep -q 'TSC 80T' <<<"$products_html"
! grep -q 'TC 424X' <<<"$products_html"

detail_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/products/phoenix-2100t/)"
grep -Eq '<h1[^>]*>Phoenix 2100T</h1>' <<<"$detail_html"
grep -q 'product-breadcrumbs' <<<"$detail_html"
grep -q '>트롬멜 스크린<' <<<"$detail_html"
grep -q 'product-family-intro' <<<"$detail_html"
grep -q 'product-presentation' <<<"$detail_html"
grep -q 'class="product-gallery"' <<<"$detail_html"
grep -q 'data-gallery-dialog' <<<"$detail_html"
grep -q 'data-gallery-expand' <<<"$detail_html"
grep -q '>등록<' <<<"$detail_html"
grep -q 'product-documentation' <<<"$detail_html"
grep -q '기술 문서' <<<"$detail_html"
grep -q 'class="unit-toggle"' <<<"$detail_html"
grep -q '미터법' <<<"$detail_html"
grep -q 'data-unit="imperial"' <<<"$detail_html"
grep -q 'data-unit="metric"' <<<"$detail_html"
grep -q 'CAT C4.4 102 kW' <<<"$detail_html"
grep -q 'CAT C4.4 137 HP' <<<"$detail_html"
grep -q 'data-gallery-select' <<<"$detail_html"
test "$(grep -o 'data-gallery-select' <<<"$detail_html" | wc -l)" -ge 4
grep -q 'class="product-spec-accordion"' <<<"$detail_html"
grep -q 'data-expand-specs' <<<"$detail_html"
grep -q '>동력<' <<<"$detail_html"
grep -q '>치수<' <<<"$detail_html"
grep -q '>드럼 직경<' <<<"$detail_html"
grep -q '>1.94 m<' <<<"$detail_html"
grep -q '>드럼 길이<' <<<"$detail_html"
grep -q '>6.45 m<' <<<"$detail_html"
grep -q '>27,500 kg<' <<<"$detail_html"
! grep -q '250 tph' <<<"$detail_html"
grep -q 'class="product-downloads"' <<<"$detail_html"
grep -q '>다운로드<' <<<"$detail_html"
! grep -q '관련 제품' <<<"$detail_html"
grep -q '중규모 작업에 적합하며' <<<"$detail_html"
! grep -q '까다로운 재활용 현장' <<<"$detail_html"
grep -q 'href="#support"' <<<"$detail_html"
grep -q 'href="https://www.terex.com/docs/librariesprovider6/default-document-library/phoenix-2100t_brochure_web_en_r0.pdf?sfvrsn=39528475_1" target="_blank" rel="noopener noreferrer"' <<<"$detail_html"
grep -q 'href="#main-content"' <<<"$detail_html"
grep -q '<main id="main-content"' <<<"$detail_html"
! grep -q 'class="product-hero' <<<"$detail_html"
! grep -q 'class="feature-list' <<<"$detail_html"

tbg_detail_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/products/tbg-630/)"
grep -Eq '<h1[^>]*>TBG 630</h1>' <<<"$tbg_detail_html"
grep -q '>고속 파쇄기<' <<<"$tbg_detail_html"
grep -q '중대형 바이오매스 및 녹지 폐기물 처리 업체를 위한' <<<"$tbg_detail_html"
grep -q 'Scania DC16 493 kW' <<<"$tbg_detail_html"
grep -q 'Scania DC16 661 HP' <<<"$tbg_detail_html"
grep -q '>35,600 kg<' <<<"$tbg_detail_html"
grep -q '>78,485 lbs<' <<<"$tbg_detail_html"
grep -q 'data-gallery-select' <<<"$tbg_detail_html"
test "$(grep -o 'data-gallery-select' <<<"$tbg_detail_html" | wc -l)" -eq 12
grep -q '정비용 점검 통로(워크웨이)' <<<"$tbg_detail_html"
grep -q '엔진(Tier 4 Final)' <<<"$tbg_detail_html"
grep -q '1IYQ5DaYUUw' <<<"$tbg_detail_html"
grep -q 'tbg-630_brochure_web_en_r1.pdf?sfvrsn=72afe795_5' <<<"$tbg_detail_html"
grep -q 'product-hotspots' <<<"$tbg_detail_html"
for hotspot in '컨베이어' '오버밴드 마그넷' '정비 접근성' '피드 휠' '로터·챔버 접근' '피더·호퍼' '디스플레이' '파워 유닛'; do
	grep -q ">$hotspot<" <<<"$tbg_detail_html"
done
! grep -q '중대형 바이오매스 및 임목·조경 폐기물 처리 현장을 위한' <<<"$tbg_detail_html"
grep -q 'overflow-wrap: anywhere;' themes/kerex-ecotec/assets/css/components.css
grep -q 'min-width: 0;' themes/kerex-ecotec/assets/css/components.css
grep -q -- '--color-green-accessible:' themes/kerex-ecotec/assets/css/components.css
grep -A5 '^\.eyebrow {' themes/kerex-ecotec/assets/css/components.css | grep -q 'color: var(--color-green-accessible);'
grep -A5 '^\.equipment-card__family {' themes/kerex-ecotec/assets/css/components.css | grep -q 'color: var(--color-green-accessible);'
grep -A4 '^\.home-intro__body {' themes/kerex-ecotec/assets/css/components.css | grep -q 'border-left: 3px solid var(--color-green);'
grep -q '^\.family-card__media::after {' themes/kerex-ecotec/assets/css/components.css
grep -A5 '^\.family-card__media::after {' themes/kerex-ecotec/assets/css/components.css | grep -q 'linear-gradient'
grep -A5 '^\.product-family-card:hover \.circle-arrow {' themes/kerex-ecotec/assets/css/components.css | grep -q 'translateX(0.25rem)'
grep -A3 '^\.home-video {' themes/kerex-ecotec/assets/css/components.css | grep -q 'background: #464648;'
! grep -A4 '^\.container {' themes/kerex-ecotec/assets/css/components.css | grep -q '73.75rem'
grep -q 'background: var(--color-green);' themes/kerex-ecotec/assets/css/components.css
grep -q 'height: 3.5rem;' themes/kerex-ecotec/assets/css/components.css
grep -q '^\.mobile-bottom-navigation {' themes/kerex-ecotec/assets/css/components.css
grep -q 'grid-template-columns: repeat(7, minmax(0, 1fr));' themes/kerex-ecotec/assets/css/components.css
grep -A8 '^\.family-card__media img {' themes/kerex-ecotec/assets/css/components.css | grep -q 'object-fit: contain;'
grep -A5 '^\.site-header--overlay {' themes/kerex-ecotec/assets/css/components.css | grep -q 'background: transparent;'
grep -A3 '^\.site-header--overlay + \.site-main {' themes/kerex-ecotec/assets/css/components.css | grep -q 'padding-top: 0;'
grep -A12 '^\.official-primary-menu summary {' themes/kerex-ecotec/assets/css/components.css | grep -q 'padding: 1rem;'
grep -A12 '^\.official-primary-menu summary {' themes/kerex-ecotec/assets/css/components.css | grep -q 'font-size: 0.875rem;'
grep -A12 '^\.official-primary-menu summary {' themes/kerex-ecotec/assets/css/components.css | grep -q 'color: inherit;'
grep -q '^\.official-primary-menu summary::after {' themes/kerex-ecotec/assets/css/components.css
grep -A4 '^\.main-navigation \.mega-panel a {' themes/kerex-ecotec/assets/css/components.css | grep -q 'color: var(--color-black);'
grep -A6 '^\.main-navigation \.mega-panel a:hover,' themes/kerex-ecotec/assets/css/components.css | grep -q 'color: var(--color-black);'
grep -A6 '^\.main-navigation \.mega-panel a:hover,' themes/kerex-ecotec/assets/css/components.css | grep -q 'background: var(--color-gray-100);'
grep -q '^\.mega-panel { position: absolute; top: 100%;' themes/kerex-ecotec/assets/css/components.css
grep -A8 '^\.header-utility-icon {' themes/kerex-ecotec/assets/css/components.css | grep -q 'width: 1.25rem;'
grep -A3 '^  \.navigation-ready \.main-navigation \.primary-menu {' themes/kerex-ecotec/assets/css/components.css | grep -q 'background: transparent;'
grep -A4 '^\.site-brand--header {' themes/kerex-ecotec/assets/css/components.css | grep -q 'left: 2rem;'
! grep -q '\.home \.' themes/kerex-ecotec/assets/css/components.css
grep -A4 '^\.container {' themes/kerex-ecotec/assets/css/components.css | grep -q 'max-width: 120rem;'
grep -A3 '^\.product-detail > article {' themes/kerex-ecotec/assets/css/components.css | grep -q 'width: 100%;'
grep -q 'URLSearchParams' themes/kerex-ecotec/assets/js/product-filter.js
grep -q 'allowedFamilies.has' themes/kerex-ecotec/assets/js/product-filter.js
grep -q 'add_query_arg' themes/kerex-ecotec/front-page.php
grep -q 'cleanup_conditional_product' tests/smoke.sh
grep -q 'filemtime( \$asset )' themes/kerex-ecotec/inc/setup.php
grep -q "kerex-video-modal" themes/kerex-ecotec/inc/setup.php
grep -q 'Escape' themes/kerex-ecotec/assets/js/video-modal.js
grep -q 'mouseenter' themes/kerex-ecotec/assets/js/navigation.js
grep -q 'mouseleave' themes/kerex-ecotec/assets/js/navigation.js
grep -q "matchMedia('(min-width: 64rem)')" themes/kerex-ecotec/assets/js/navigation.js

empty_product_id=''
cleanup_conditional_product() {
	if [[ "${empty_product_id:-}" =~ ^[1-9][0-9]*$ ]]; then
		docker compose run --rm wpcli post delete "$empty_product_id" --force >/dev/null 2>&1 || true
	fi
}
trap cleanup_conditional_product EXIT

empty_product_id="$(docker compose run --rm wpcli post create --post_type=ke_product --post_status=publish --post_title='Conditional product' --post_name='conditional-product' --porcelain | tr -d '\r')"
docker compose run --rm wpcli post meta update "$empty_product_id" _ke_specs 'not-an-array'
docker compose run --rm wpcli post meta update "$empty_product_id" _ke_features 'not-an-array'
docker compose run --rm wpcli post meta update "$empty_product_id" _ke_applications 'not-an-array'
docker compose run --rm wpcli post meta update "$empty_product_id" _ke_brochure_url 'javascript:alert(1)'
empty_detail_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/products/conditional-product/)"
grep -Eq '<h1[^>]*>Conditional product</h1>' <<<"$empty_detail_html"
! grep -q 'class="feature-list' <<<"$empty_detail_html"
! grep -q 'class="spec-table' <<<"$empty_detail_html"
! grep -q 'class="application-list' <<<"$empty_detail_html"
! grep -q '브로셔 보기' <<<"$empty_detail_html"
! grep -q 'javascript:alert' <<<"$empty_detail_html"
docker compose run --rm wpcli post delete "$empty_product_id" --force >/dev/null
empty_product_id=''
bash bin/package-theme.sh
test -f dist/kerex-ecotec.zip
unzip -Z1 dist/kerex-ecotec.zip | grep -Fx 'kerex-ecotec/style.css'
unzip -Z1 dist/kerex-ecotec.zip | grep -Fx 'kerex-ecotec/functions.php'
grep -Fq '**장비**' README.md
grep -Fq '**장비 분류**' README.md
grep -Fq 'docker network create traefik_default' README.md
grep -Fq 'hosts entry alone is insufficient' README.md
grep -Fq 'WebP and PNG' README.md
