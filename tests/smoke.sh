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
docker compose run --rm wpcli eval '$id=wp_insert_post(array("post_type"=>"ke_product","post_status"=>"draft","post_title"=>"Test product")); wp_set_current_user(1); $_POST=array("kerex_product_meta_nonce"=>wp_create_nonce("kerex_save_product_meta"),"ke_specs"=>"처리 용량|<b>Up to 250 tph</b>\n스크린 길이|6.1 m","ke_features"=>"<strong>견고한 구조</strong>\n쉬운 유지보수","ke_applications"=>"폐기물 처리\n재활용","ke_brochure_url"=>"https://example.test/brochure.pdf"); do_action("save_post_ke_product",$id,get_post($id),true); $specs=get_post_meta($id,"_ke_specs",true); $valid=is_array($specs) && array(array("label"=>"처리 용량","value"=>"Up to 250 tph"),array("label"=>"스크린 길이","value"=>"6.1 m")) === $specs && array("견고한 구조","쉬운 유지보수") === get_post_meta($id,"_ke_features",true) && array("폐기물 처리","재활용") === get_post_meta($id,"_ke_applications",true) && "https://example.test/brochure.pdf" === get_post_meta($id,"_ke_brochure_url",true); wp_delete_post($id,true); exit($valid ? 0 : 1);'
docker compose run --rm wpcli kerex seed
docker compose run --rm wpcli kerex seed
test "$(docker compose run --rm wpcli option get home | tr -d '\r')" = 'https://terex.devfor.link'
test "$(docker compose run --rm wpcli option get siteurl | tr -d '\r')" = 'https://terex.devfor.link'
site_html="$(curl --fail --silent -H 'Host: terex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/)"
grep -q 'TEREX ECOTEC KOREA' <<<"$site_html"
test "$(docker compose run --rm wpcli post list --post_type=ke_product --format=count | tr -d '\r')" = '5'
test "$(docker compose run --rm wpcli term list ke_product_family --format=count | tr -d '\r')" = '5'
docker compose run --rm wpcli option get page_on_front | grep -Eq '^[1-9][0-9]*$'
docker compose run --rm wpcli eval '$front=(int)get_option("page_on_front"); $specs=get_post_meta((int)get_page_by_path("phoenix-2100t",OBJECT,"ke_product")->ID,"_ke_specs",true); $expected=array(array("label"=>"최대 처리 용량","value"=>"Up to 250 tph"),array("label"=>"트롬멜 직경","value"=>"1.95 m"),array("label"=>"스크린 길이","value"=>"6.1 m"),array("label"=>"총 중량","value"=>"27,500 kg")); exit("page"===get_option("show_on_front") && "home"===get_post_field("post_name",$front) && "1"===get_option("kerex_demo_seed_version") && $expected===$specs && has_nav_menu("primary") && has_nav_menu("footer") ? 0 : 1);'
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
grep -q 'aria-expanded="false"' <<<"$home_html"
grep -q 'aria-controls="primary-menu"' <<<"$home_html"
grep -q 'class="site-footer"' <<<"$home_html"
grep -q '딜러 찾기' <<<"$home_html"
grep -q 'Products' <<<"$home_html"
grep -q 'Applications' <<<"$home_html"
grep -q 'Support' <<<"$home_html"
grep -q 'About' <<<"$home_html"
grep -q "$(date +%Y) TEREX ECOTEC KOREA" <<<"$home_html"
grep -q '<h2>About</h2>' <<<"$home_html"
grep -q 'href="https://www.terex.com/ecotec/en/find-a-dealer" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
grep -q 'href="https://www.terex.com/en/terms-and-privacy/privacy-policy" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
grep -q 'href="https://www.terex.com/en/terms-and-privacy/terms-of-use" target="_blank" rel="noopener noreferrer"' <<<"$home_html"
grep -q '폐기물을 가치 있는 자원으로' <<<"$home_html"
grep -q 'Ecotec에 오신 것을 환영합니다' <<<"$home_html"
grep -q '제품 라인업' <<<"$home_html"
grep -q 'Phoenix 2100T의 현장 성능' <<<"$home_html"
test "$(grep -o 'class="product-family-card' <<<"$home_html" | wc -l)" -eq 5
test "$(grep -o 'id="about"' <<<"$home_html" | wc -l)" -eq 1
grep -q '<section id="home"' <<<"$home_html"
grep -q '<section id="about"' <<<"$home_html"
grep -q '<section id="products"' <<<"$home_html"
grep -q '<section id="video"' <<<"$home_html"
grep -q 'id="support"' <<<"$home_html"
grep -q 'href="https://terex.devfor.link/#about"' <<<"$home_html"

image_source_urls=(
	'https://www.terex.com/images/librariesprovider6/default-album/txs-350_hero-image.tmb-1920x.jpg?sfvrsn=7361eecf_6'
	'https://www.terex.com/images/librariesprovider6/default-album/tds-v20-card-image.png?sfvrsn=115d9686_2'
	'https://www.terex.com/images/librariesprovider6/default-album/phoenix-3300-card-image.png?sfvrsn=2439e186_2'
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
grep -q '장비 라인업' <<<"$products_html"
grep -q 'data-filter="all"' <<<"$products_html"
grep -q 'id="filter-status"' <<<"$products_html"
grep -q 'aria-live="polite"' <<<"$products_html"
grep -q 'href="#main-content"' <<<"$products_html"
grep -q '<main id="main-content"' <<<"$products_html"
grep -q 'data-filter="shredding"' <<<"$products_html"
grep -q 'data-filter="screening"' <<<"$products_html"
grep -q 'data-filter="handling"' <<<"$products_html"
grep -q 'data-filter="conveying"' <<<"$products_html"
grep -q 'data-filter="separating"' <<<"$products_html"
grep -q '>전체<' <<<"$products_html"
grep -q '>파쇄<' <<<"$products_html"
grep -q '>선별<' <<<"$products_html"
grep -q '>핸들링<' <<<"$products_html"
grep -q '>이송<' <<<"$products_html"
grep -q '>분리<' <<<"$products_html"
test "$(grep -o '<article class="equipment-card' <<<"$products_html" | wc -l)" -eq 5
test "$(grep -o 'data-family="[^"]*"' <<<"$products_html" | wc -l)" -eq 5
test -z "$(grep -oE 'id="[^"]+"' <<<"$products_html" | sort | uniq -d)"
