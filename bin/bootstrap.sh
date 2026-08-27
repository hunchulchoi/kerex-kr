#!/usr/bin/env bash
set -euo pipefail

docker compose up -d db wordpress
docker compose run --rm wpcli core install \
  --url=https://terex.devfor.link --title='Ecotec 한국어 안내' \
  --admin_user=admin --admin_password=kerex-demo-2026 \
  --admin_email=admin@example.test --skip-email
docker compose run --rm wpcli option update blogname 'Ecotec 한국어 안내'
docker compose run --rm wpcli theme activate kerex-ecotec
docker compose run --rm wpcli rewrite structure '/%postname%/' --hard
docker compose run --rm wpcli kerex seed
