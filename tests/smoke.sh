#!/usr/bin/env bash
set -euo pipefail

docker compose config --quiet
docker compose run --rm wpcli core is-installed
site_html="$(curl --fail --silent http://localhost:8081/)"
grep -q 'TEREX ECOTEC KOREA' <<<"$site_html"
docker compose run --rm wpcli theme is-active kerex-ecotec
docker compose run --rm wpcli eval 'exit(function_exists("kerex_equipment_image") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(has_nav_menu("primary") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(post_type_exists("ke_product") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(taxonomy_exists("ke_product_family") ? 0 : 1);'
docker compose run --rm wpcli eval '$q=kerex_product_list(); exit($q instanceof WP_Query ? 0 : 1);'
docker compose run --rm wpcli eval '$id=wp_insert_post(array("post_type"=>"ke_product","post_status"=>"draft","post_title"=>"Test product")); wp_set_current_user(1); $_POST=array("kerex_product_meta_nonce"=>wp_create_nonce("kerex_save_product_meta"),"ke_specs"=>"처리 용량|<b>Up to 250 tph</b>\n스크린 길이|6.1 m","ke_features"=>"<strong>견고한 구조</strong>\n쉬운 유지보수","ke_applications"=>"폐기물 처리\n재활용","ke_brochure_url"=>"https://example.test/brochure.pdf"); do_action("save_post_ke_product",$id,get_post($id),true); $specs=get_post_meta($id,"_ke_specs",true); $valid=is_array($specs) && array(array("label"=>"처리 용량","value"=>"Up to 250 tph"),array("label"=>"스크린 길이","value"=>"6.1 m")) === $specs && array("견고한 구조","쉬운 유지보수") === get_post_meta($id,"_ke_features",true) && array("폐기물 처리","재활용") === get_post_meta($id,"_ke_applications",true) && "https://example.test/brochure.pdf" === get_post_meta($id,"_ke_brochure_url",true); wp_delete_post($id,true); exit($valid ? 0 : 1);'
