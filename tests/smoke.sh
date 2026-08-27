#!/usr/bin/env bash
set -euo pipefail

docker compose config --quiet
docker compose run --rm wpcli core is-installed
curl --fail --silent http://localhost:8080/ | grep -q 'TEREX ECOTEC KOREA'
docker compose run --rm wpcli theme is-active kerex-ecotec
docker compose run --rm wpcli eval 'exit(function_exists("kerex_equipment_image") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(has_nav_menu("primary") ? 0 : 1);'
