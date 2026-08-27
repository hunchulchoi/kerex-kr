#!/usr/bin/env bash
set -euo pipefail

docker compose config --quiet
docker compose run --rm wpcli core is-installed
curl --fail --silent http://localhost:8080/ | grep -q 'TEREX ECOTEC KOREA'
