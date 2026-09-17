# Kerex Ecotec Korean WordPress MVP

Korean-language WordPress proposal MVP for Terex Ecotec equipment. It provides a local Docker Compose environment, an editable Ecotec theme, product archive/detail pages, and a distributable theme ZIP.

## Prerequisites

- Docker Engine with the Docker Compose plugin
- Bash, `curl`, `zip`, and `unzip`
- Traefik configured for the external `traefik_default` Docker network, plus DNS and TLS for `terex.devfor.link`

### Fresh-host Traefik setup

The Compose labels discover the WordPress route only when Traefik and this project share the external network. On a new host, create it before bootstrapping:

```bash
docker network create traefik_default
```

Attach the Traefik container to `traefik_default`. The labels in `compose.yaml` then let Traefik discover the `terex.devfor.link` route and forward it to WordPress. Configure public DNS for `terex.devfor.link` to reach that Traefik host and configure TLS in Traefik. A hosts entry alone is insufficient: it changes name resolution but does not create the Docker network, attach Traefik, or configure a TLS route.

For direct backend verification without Traefik, use port `8081` with the canonical Host header, for example `curl -H 'Host: terex.devfor.link' http://localhost:8081/`.

## Start the MVP

1. Create local environment settings:

   ```bash
   cp .env.example .env
   ```

2. Install WordPress, activate the theme, and seed the Korean demo content:

   ```bash
   bash bin/bootstrap.sh
   ```

3. Open the site at `https://terex.devfor.link`. For direct local verification, send the canonical host header to the backend at `http://localhost:8081`.

The WordPress admin is `https://terex.devfor.link/wp-admin/`.

- Username: `admin`
- Password: `kerex-demo-2026`

## Edit content

In WordPress admin, use **장비** to edit the equipment custom posts and **장비 분류** to manage their categories. Each product supports a title, excerpt, featured image, body content, feature list, applications, brochure URL, and newline-delimited specification rows in `label|value` format. Use **Appearance → Menus** for the primary and footer navigation.

To restore the deterministic demo content after editing, sign in as an administrator and run:

```bash
docker compose run --rm wpcli kerex seed
```

## Reset a local installation

This removes the local Docker volumes for this project, including the database:

```bash
docker compose down -v
bash bin/bootstrap.sh
bash tests/smoke.sh
```

## Package the theme

Create a fresh WordPress-installable archive:

```bash
bash bin/package-theme.sh
```

The command recreates `dist/kerex-ecotec.zip` from `themes/kerex-ecotec`, excluding editor, OS, and test artifacts. Upload that ZIP from **Appearance → Themes → Add New → Upload Theme** on another WordPress installation.

## Project layout

```text
bin/                       Bootstrap and package commands
compose.yaml               WordPress and WP-CLI services (uses shared MariaDB)
themes/kerex-ecotec/       Installable WordPress theme
tests/smoke.sh             Docker-backed functional checks
artifacts/screenshots/     Reserved visual verification evidence
dist/                      Generated theme ZIP (ignored by Git)
```

## MVP scope

This is a proposal demonstration, not a production deployment. It includes a Korean marketing home page, product-family filtering, product details, administrative editing, idempotent demo seeding, and a theme package. Production work still requires domain/TLS configuration, a dealer-approved content review, proper credential management, backups, security hardening, analytics/privacy decisions, and accessibility and browser QA against the target deployment.

## Proposal imagery and rights

The theme serves optimized local WebP and PNG copies of publicly available imagery from the official Ecotec website. It does not hotlink these source assets.

- `hero-ecotec.webp`: `https://www.terex.com/images/librariesprovider6/default-album/txs-350_hero-image.tmb-1920x.jpg?sfvrsn=7361eecf_6`
- `product-shredding.webp`: `https://www.terex.com/images/librariesprovider6/default-album/tds-v20-card-image.png?sfvrsn=115d9686_2`
- `product-screening.webp`: `https://www.terex.com/images/librariesprovider6/default-album/phoenix-3300-card-image.png?sfvrsn=2439e186_2`
- `product-tbg-630.png`: `https://www.terex.com/images/librariesprovider6/default-album/ecotec-tbg-630-high-speed-shredder-main.png?sfvrsn=1806f3fe_5`
- `product-phoenix-2100t.png`: `https://www.terex.com/images/librariesprovider6/default-album/ecotec-phoenix-2100t-trommel-screener-main.png?sfvrsn=f7099a03_3`
- `product-handling.webp`: `https://www.terex.com/images/librariesprovider6/default-album/twh_220_01-(2).png?sfvrsn=d3955214_2`
- `product-conveying.webp`: `https://www.terex.com/images/librariesprovider6/default-album/tsc-80t-card-image.png?sfvrsn=89fac527_2`
- `product-separating.webp`: `https://www.terex.com/images/librariesprovider6/default-album/tms-320-card-image.png?sfvrsn=6385bdb_2`
- `phoenix-video.webp`: `https://www.terex.com/images/librariesprovider6/default-album/phoenix-2100t-hero-image75f4e9a14ccc4100b757c62605fd4c56.tmb-1920x.png?sfvrsn=58edb8b4_9`

> 본 데모의 Terex Ecotec 브랜드 및 제품 이미지는 제안 시연 목적으로만 사용되었습니다. 운영 배포 전 딜러 계약상 상표·콘텐츠·미디어 사용 권한을 반드시 확인해야 합니다.
