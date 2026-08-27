#!/usr/bin/env bash
set -euo pipefail

compose_config="$(docker compose config)"
grep -q 'traefik.enable: "true"' <<<"$compose_config"
grep -q 'traefik.http.routers.kerex.rule: Host(`kerex.devfor.link`)' <<<"$compose_config"
grep -q 'traefik.http.routers.kerex.entrypoints: web,websecure' <<<"$compose_config"
grep -q 'traefik.http.services.kerex.loadbalancer.server.port: "80"' <<<"$compose_config"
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
test "$(docker compose run --rm wpcli option get home | tr -d '\r')" = 'https://kerex.devfor.link'
test "$(docker compose run --rm wpcli option get siteurl | tr -d '\r')" = 'https://kerex.devfor.link'
site_html="$(curl --fail --silent -H 'Host: kerex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/)"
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
home_html="$(curl --fail --silent -H 'Host: kerex.devfor.link' -H 'X-Forwarded-Proto: https' http://localhost:8081/)"
grep -q 'class="skip-link' <<<"$home_html"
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
grep -q '<main id="home"' <<<"$home_html"
grep -q '<section id="about"' <<<"$home_html"
grep -q '<section id="products"' <<<"$home_html"
grep -q '<section id="video"' <<<"$home_html"
grep -q 'id="support"' <<<"$home_html"
grep -q 'href="https://kerex.devfor.link/#about"' <<<"$home_html"
