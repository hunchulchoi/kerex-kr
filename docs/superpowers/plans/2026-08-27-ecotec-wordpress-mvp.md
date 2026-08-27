# TEREX ECOTEC KOREA WordPress MVP Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Deliver a submission-ready Korean Ecotec WordPress demonstration with a Docker runtime, an independently installable theme, and complete home, product archive, and Phoenix 2100T detail experiences.

**Architecture:** A custom classic WordPress theme owns markup, styling, content registration, and demo seeding without a page builder. WordPress stores products in `ke_product`, groups them with `ke_product_family`, and renders their specification metadata through focused templates; Docker Compose and WP-CLI make the same result reproducible from an empty database.

**Tech Stack:** WordPress 6.8 PHP 8.2 Apache image, MariaDB 11.4, WP-CLI 2, PHP, vanilla CSS and JavaScript, Docker Compose, Bash smoke tests, Playwright CLI for browser verification

**Spec:** `docs/superpowers/specs/2026-08-27-ecotec-wordpress-mvp-design.md`

## Global Constraints

- User-facing brand name is exactly `TEREX ECOTEC KOREA`.
- Include Korean home, product archive, and Phoenix 2100T representative detail page.
- Support desktop, tablet, and mobile without horizontal page overflow.
- Use no proprietary page builder, paid plugin, commerce, CRM, login, advanced search, or functionality absent from the source site.
- Keep product names and exact specification units in English where translation could reduce technical accuracy.
- Use source-site imagery only for proposal demonstration and document that production usage rights must be confirmed.
- Provide usable semantic landmarks, keyboard navigation, visible focus, alternative text, and sufficient contrast.
- Make the seed operation administrator-only and idempotent; sanitize stored values and escape rendered output.

## File Map

- `compose.yaml`: WordPress, MariaDB, and WP-CLI services and persistent volumes.
- `.env.example`: Non-secret local defaults used by Compose.
- `bin/bootstrap.sh`: Repeatable WordPress install, theme activation, and demo seed entry point.
- `bin/package-theme.sh`: Creates the independently installable theme ZIP.
- `tests/smoke.sh`: HTTP, route, Korean-content, and packaging acceptance checks.
- `themes/kerex-ecotec/style.css`: Theme metadata and global design system.
- `themes/kerex-ecotec/functions.php`: Loads focused theme modules and assets.
- `themes/kerex-ecotec/inc/setup.php`: Theme supports, menus, image sizes, and asset enqueueing.
- `themes/kerex-ecotec/inc/products.php`: Product type, taxonomy, specification metadata, save validation, and query helpers.
- `themes/kerex-ecotec/inc/seed.php`: Administrator WP-CLI command that creates repeatable Korean demo data.
- `themes/kerex-ecotec/inc/template-tags.php`: Reusable escaped presentation helpers and fallbacks.
- `themes/kerex-ecotec/header.php`: Utility bar, global navigation, and accessible mobile navigation.
- `themes/kerex-ecotec/footer.php`: Dealer CTA, sitemap-style footer, and legal notice.
- `themes/kerex-ecotec/front-page.php`: Home composition.
- `themes/kerex-ecotec/archive-ke_product.php`: Product family controls and grid.
- `themes/kerex-ecotec/single-ke_product.php`: Product hero, features, specifications, applications, and CTAs.
- `themes/kerex-ecotec/index.php`: Safe default template.
- `themes/kerex-ecotec/assets/css/components.css`: Component layouts and responsive behavior.
- `themes/kerex-ecotec/assets/js/navigation.js`: Menu open/close and focus behavior.
- `themes/kerex-ecotec/assets/js/product-filter.js`: Progressive product-family filtering.
- `themes/kerex-ecotec/assets/images/*`: Optimized proposal demonstration imagery and branded fallback.
- `README.md`: Setup, editing, packaging, page map, credentials, and rights notice.

---

### Task 1: Reproducible WordPress Runtime

**Files:**
- Create: `compose.yaml`
- Create: `.env.example`
- Create: `bin/bootstrap.sh`
- Create: `tests/smoke.sh`
- Create: `.gitignore`

**Interfaces:**
- Consumes: Docker Engine with Compose v2.
- Produces: services `db`, `wordpress`, and `wpcli`; executable `bin/bootstrap.sh`; site URL `http://localhost:8080`.

- [ ] **Step 1: Write the failing runtime smoke test**

```bash
#!/usr/bin/env bash
set -euo pipefail

docker compose config --quiet
docker compose run --rm wpcli core is-installed
curl --fail --silent http://localhost:8080/ | grep -q 'TEREX ECOTEC KOREA'
```

- [ ] **Step 2: Run the test to verify it fails**

Run: `bash tests/smoke.sh`

Expected: FAIL because `compose.yaml` and the services do not exist.

- [ ] **Step 3: Add pinned services and bootstrap command**

Create Compose services using `mariadb:11.4`, `wordpress:6.8.2-php8.2-apache`, and `wordpress:cli-2.12-php8.2`. Mount `./themes/kerex-ecotec` at `/var/www/html/wp-content/themes/kerex-ecotec`, expose `8080:80`, add a MariaDB health check, and make both WordPress services depend on the healthy database.

Implement `bin/bootstrap.sh` with these exact operations:

```bash
docker compose up -d db wordpress
docker compose run --rm wpcli core install \
  --url=http://localhost:8080 --title='TEREX ECOTEC KOREA' \
  --admin_user=admin --admin_password=kerex-demo-2026 \
  --admin_email=admin@example.test --skip-email
docker compose run --rm wpcli theme activate kerex-ecotec
docker compose run --rm wpcli rewrite structure '/%postname%/' --hard
docker compose run --rm wpcli kerex seed
```

Ignore `.env`, generated ZIP files, OS metadata, and editor metadata. Keep `.env.example` limited to non-production demo credentials.

- [ ] **Step 4: Validate Compose syntax**

Run: `docker compose config --quiet`

Expected: exit 0.

- [ ] **Step 5: Commit the runtime skeleton**

```bash
git add compose.yaml .env.example .gitignore bin/bootstrap.sh tests/smoke.sh
git commit -m "chore: add reproducible WordPress runtime"
```

### Task 2: Theme Foundation and Presentation Helpers

**Files:**
- Create: `themes/kerex-ecotec/style.css`
- Create: `themes/kerex-ecotec/functions.php`
- Create: `themes/kerex-ecotec/inc/setup.php`
- Create: `themes/kerex-ecotec/inc/template-tags.php`
- Create: `themes/kerex-ecotec/index.php`
- Create: `themes/kerex-ecotec/assets/images/equipment-placeholder.svg`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: WordPress hooks and standard template API.
- Produces: `kerex_asset_version(): string`, `kerex_equipment_image(int $post_id, string $size = 'large'): string`, and registered menu location `primary`.

- [ ] **Step 1: Add failing theme checks**

Append to `tests/smoke.sh`:

```bash
docker compose run --rm wpcli theme is-active kerex-ecotec
docker compose run --rm wpcli eval 'exit(function_exists("kerex_equipment_image") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(has_nav_menu("primary") ? 0 : 1);'
```

- [ ] **Step 2: Confirm the checks fail**

Run: `bash tests/smoke.sh`

Expected: FAIL because the theme and helper functions do not exist.

- [ ] **Step 3: Implement the minimal theme foundation**

Add valid theme headers to `style.css`. In `inc/setup.php`, register `title-tag`, `post-thumbnails`, HTML5 support, editor styles, a `ke-hero` image size, and `primary`/`footer` menu locations. Enqueue `style.css`, `assets/css/components.css`, and the two JavaScript files with `filemtime` versions through `kerex_asset_version()`.

In `inc/template-tags.php`, make `kerex_equipment_image()` return escaped featured-image markup when present and otherwise return the bundled SVG with descriptive Korean alternative text. Keep `index.php` as a semantic loop with a clear empty-state message.

- [ ] **Step 4: Run PHP lint**

Run: `find themes/kerex-ecotec -name '*.php' -print0 | xargs -0 -n1 php -l`

Expected: every file reports `No syntax errors detected`.

- [ ] **Step 5: Commit the theme foundation**

```bash
git add themes/kerex-ecotec tests/smoke.sh
git commit -m "feat: establish Ecotec theme foundation"
```

### Task 3: Editable Product Content Model

**Files:**
- Create: `themes/kerex-ecotec/inc/products.php`
- Modify: `themes/kerex-ecotec/functions.php`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: WordPress post, taxonomy, metadata, nonce, and capability APIs.
- Produces: post type `ke_product`, taxonomy `ke_product_family`, metadata keys `_ke_specs`, `_ke_features`, `_ke_applications`, `_ke_brochure_url`, and helper `kerex_product_list(int $limit = -1): WP_Query`.

- [ ] **Step 1: Add failing registration checks**

Append:

```bash
docker compose run --rm wpcli eval 'exit(post_type_exists("ke_product") ? 0 : 1);'
docker compose run --rm wpcli eval 'exit(taxonomy_exists("ke_product_family") ? 0 : 1);'
docker compose run --rm wpcli eval '$q=kerex_product_list(); exit($q instanceof WP_Query ? 0 : 1);'
```

- [ ] **Step 2: Confirm registration is absent**

Run: `bash tests/smoke.sh`

Expected: FAIL on `post_type_exists("ke_product")`.

- [ ] **Step 3: Register products and validated fields**

Register a public archive at `/products/`, REST support, title/editor/excerpt/thumbnail support, and Korean admin labels. Register the hierarchical taxonomy at `/product-family/`. Add a specification meta box that accepts newline-delimited `label|value` rows plus newline-delimited features and applications.

On `save_post_ke_product`, require `edit_post`, verify nonce, skip autosaves/revisions, sanitize labels with `sanitize_text_field`, values with `sanitize_text_field`, and the brochure link with `esc_url_raw`. Store normalized specification rows as:

```php
[
    ['label' => '처리 용량', 'value' => 'Up to 250 tph'],
    ['label' => '스크린 길이', 'value' => '6.1 m'],
]
```

Implement `kerex_product_list()` using `WP_Query`, published products, menu order, and title ordering.

- [ ] **Step 4: Run registration and lint checks**

Run: `bash tests/smoke.sh && find themes/kerex-ecotec -name '*.php' -print0 | xargs -0 -n1 php -l`

Expected: exit 0.

- [ ] **Step 5: Commit the product model**

```bash
git add themes/kerex-ecotec/inc/products.php themes/kerex-ecotec/functions.php tests/smoke.sh
git commit -m "feat: add editable equipment content model"
```

### Task 4: Idempotent Korean Demo Content

**Files:**
- Create: `themes/kerex-ecotec/inc/seed.php`
- Modify: `themes/kerex-ecotec/functions.php`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: `ke_product`, `ke_product_family`, and registered menu locations.
- Produces: WP-CLI command `wp kerex seed`, front page slug `home`, five family terms, five product records, primary/footer menus, and option `kerex_demo_seed_version=1`.

- [ ] **Step 1: Add failing idempotency and content checks**

Append:

```bash
docker compose run --rm wpcli kerex seed
docker compose run --rm wpcli kerex seed
test "$(docker compose run --rm wpcli post list --post_type=ke_product --format=count | tr -d '\r')" = '5'
test "$(docker compose run --rm wpcli term list ke_product_family --format=count | tr -d '\r')" = '5'
docker compose run --rm wpcli option get page_on_front | grep -Eq '^[1-9][0-9]*$'
```

- [ ] **Step 2: Verify the command is missing**

Run: `bash tests/smoke.sh`

Expected: FAIL with `kerex is not a registered wp command`.

- [ ] **Step 3: Implement deterministic seed data**

Register `Kerex_Seed_Command` only when `WP_CLI` is true. Require an administrator-capable execution context. Upsert content by slug rather than inserting blindly. Create these product families and representative products:

```text
shredding  | 파쇄 장비 | TBG 630
screening  | 선별 장비 | Phoenix 2100T
handling   | 핸들링 장비 | TWH 220
conveying  | 이송 장비 | TC 424X
separating | 분리 장비 | TMS 320
```

Set Phoenix 2100T metadata to include `최대 처리 용량|Up to 250 tph`, `트롬멜 직경|1.95 m`, `스크린 길이|6.1 m`, and `총 중량|27,500 kg`. Create concise Korean descriptions for all five products, fuller Korean features/applications for Phoenix, home page content, and menus. Set `show_on_front=page` and `page_on_front` to the created home ID.

- [ ] **Step 4: Prove a second seed creates no duplicates**

Run: `bash tests/smoke.sh`

Expected: exit 0 and counts remain five products/five families.

- [ ] **Step 5: Commit Korean demo data**

```bash
git add themes/kerex-ecotec/inc/seed.php themes/kerex-ecotec/functions.php tests/smoke.sh
git commit -m "feat: seed Korean Ecotec demonstration content"
```

### Task 5: Global Navigation and Responsive Design System

**Files:**
- Create: `themes/kerex-ecotec/header.php`
- Create: `themes/kerex-ecotec/footer.php`
- Create: `themes/kerex-ecotec/assets/css/components.css`
- Create: `themes/kerex-ecotec/assets/js/navigation.js`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: menu locations `primary` and `footer` and option `page_on_front`.
- Produces: `#site-navigation`, `.menu-toggle[aria-expanded]`, `.site-footer`, global `.container`, `.button`, `.section-heading`, and responsive layout primitives.

- [ ] **Step 1: Add failing semantic shell checks**

Append:

```bash
home_html="$(curl --fail --silent http://localhost:8080/)"
grep -q 'id="site-navigation"' <<<"$home_html"
grep -q 'aria-expanded="false"' <<<"$home_html"
grep -q 'class="site-footer"' <<<"$home_html"
grep -q '딜러 찾기' <<<"$home_html"
```

- [ ] **Step 2: Confirm the shell is absent**

Run: `bash tests/smoke.sh`

Expected: FAIL on the missing navigation identifier.

- [ ] **Step 3: Implement accessible header and footer**

Build a skip link, utility bar, text-based brand lockup, semantic navigation, and button with `aria-controls="primary-menu"`. Close the mobile menu on Escape, restore toggle focus, and close after a menu link is chosen. Add a dealer CTA before the footer and include Products, Applications, Support, About, legal links, and the current year.

Implement the global design tokens exactly around `#7ac143` green, `#111111` near-black, white, and neutral grays. Provide visible `:focus-visible` styling, `prefers-reduced-motion`, a 1180px content container, fluid typography, and navigation changes at 900px.

- [ ] **Step 4: Run semantic and syntax checks**

Run: `bash tests/smoke.sh && node --check themes/kerex-ecotec/assets/js/navigation.js`

Expected: exit 0.

- [ ] **Step 5: Commit the global shell**

```bash
git add themes/kerex-ecotec/header.php themes/kerex-ecotec/footer.php themes/kerex-ecotec/assets tests/smoke.sh
git commit -m "feat: build responsive Ecotec site shell"
```

### Task 6: Korean Home Experience

**Files:**
- Create: `themes/kerex-ecotec/front-page.php`
- Create: `themes/kerex-ecotec/assets/images/hero-ecotec.webp`
- Create: `themes/kerex-ecotec/assets/images/product-*.webp`
- Modify: `themes/kerex-ecotec/assets/css/components.css`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: `kerex_product_list()`, product-family taxonomy, and seeded Korean content.
- Produces: sections `#home`, `#about`, `#products`, `#video`, and `#support` with five linked product cards.

- [ ] **Step 1: Add failing home-content checks**

Append:

```bash
home_html="$(curl --fail --silent http://localhost:8080/)"
grep -q '폐기물을 가치 있는 자원으로' <<<"$home_html"
grep -q 'Ecotec에 오신 것을 환영합니다' <<<"$home_html"
grep -q '제품 라인업' <<<"$home_html"
grep -q 'Phoenix 2100T의 현장 성능' <<<"$home_html"
test "$(grep -o 'class="product-family-card' <<<"$home_html" | wc -l)" -eq 5
```

- [ ] **Step 2: Confirm the home sections are absent**

Run: `bash tests/smoke.sh`

Expected: FAIL on the hero copy.

- [ ] **Step 3: Build the full home template**

Render an image-backed hero with the eyebrow `SHREDDING · SCREENING · HANDLING · SEPARATING · CONVEYING`, title `폐기물을 가치 있는 자원으로`, and links to products and support. Follow with the translated Ecotec introduction, five taxonomy-driven product-family cards, the Phoenix 2100T video callout, and the footer dealer CTA.

Optimize proposal images to WebP at no more than 1920px wide and 350KB each. Record original source URLs and the proposal-only rights warning in README rather than embedding external hotlinks.

- [ ] **Step 4: Verify content and image sizes**

Run: `bash tests/smoke.sh && find themes/kerex-ecotec/assets/images -name '*.webp' -size +350k -print | tee /tmp/oversized-images.txt && test ! -s /tmp/oversized-images.txt`

Expected: smoke test passes and the oversized-image list is empty.

- [ ] **Step 5: Commit the home experience**

```bash
git add themes/kerex-ecotec/front-page.php themes/kerex-ecotec/assets tests/smoke.sh
git commit -m "feat: create Korean Ecotec home experience"
```

### Task 7: Progressive Product Archive

**Files:**
- Create: `themes/kerex-ecotec/archive-ke_product.php`
- Create: `themes/kerex-ecotec/assets/js/product-filter.js`
- Modify: `themes/kerex-ecotec/assets/css/components.css`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: five seeded families and products from `kerex_product_list()`.
- Produces: `.product-filter[data-filter]`, `.equipment-card[data-family]`, status region `#filter-status`, and keyboard-operable client filtering.

- [ ] **Step 1: Add failing archive checks**

Append:

```bash
products_html="$(curl --fail --silent http://localhost:8080/products/)"
grep -q '장비 라인업' <<<"$products_html"
grep -q 'data-filter="all"' <<<"$products_html"
grep -q 'id="filter-status"' <<<"$products_html"
test "$(grep -o 'class="equipment-card' <<<"$products_html" | wc -l)" -eq 5
```

- [ ] **Step 2: Confirm the archive lacks the design**

Run: `bash tests/smoke.sh`

Expected: FAIL on the archive title or filter control.

- [ ] **Step 3: Implement server-rendered grid and optional filtering**

Render every published product as an article with its escaped taxonomy slug in `data-family`. Use real buttons for `전체`, `파쇄`, `선별`, `핸들링`, `이송`, and `분리`. JavaScript toggles `hidden`, updates `aria-pressed`, and announces `N개의 장비가 표시되었습니다.` in the polite status region. Without JavaScript, every card remains visible and linked.

- [ ] **Step 4: Run archive and JavaScript checks**

Run: `bash tests/smoke.sh && node --check themes/kerex-ecotec/assets/js/product-filter.js`

Expected: exit 0.

- [ ] **Step 5: Commit the archive**

```bash
git add themes/kerex-ecotec/archive-ke_product.php themes/kerex-ecotec/assets tests/smoke.sh
git commit -m "feat: add progressive equipment archive"
```

### Task 8: Phoenix 2100T Product Detail

**Files:**
- Create: `themes/kerex-ecotec/single-ke_product.php`
- Modify: `themes/kerex-ecotec/assets/css/components.css`
- Test: `tests/smoke.sh`

**Interfaces:**
- Consumes: `_ke_specs`, `_ke_features`, `_ke_applications`, `_ke_brochure_url`, product taxonomy, and `kerex_equipment_image()`.
- Produces: `.product-hero`, `.feature-list`, `.spec-table`, `.application-list`, and inquiry/brochure actions; absent optional metadata suppresses its section.

- [ ] **Step 1: Add failing product-detail checks**

Append:

```bash
detail_html="$(curl --fail --silent http://localhost:8080/products/phoenix-2100t/)"
grep -q '<h1[^>]*>Phoenix 2100T</h1>' <<<"$detail_html"
grep -q '주요 특징' <<<"$detail_html"
grep -q '주요 사양' <<<"$detail_html"
grep -q 'Up to 250 tph' <<<"$detail_html"
grep -q '적용 분야' <<<"$detail_html"
```

- [ ] **Step 2: Confirm the detail template is absent**

Run: `bash tests/smoke.sh`

Expected: FAIL because the generic template lacks the required sections.

- [ ] **Step 3: Render safe, conditional product sections**

Build a two-column hero, intro, features, responsive specification table with `<th scope="row">`, application chips, related products, and inquiry CTA. Sanitize arrays defensively before rendering and wrap each output with `esc_html`, `esc_url`, or `wp_kses_post` according to its context. Only render brochure, specifications, features, or applications when the respective value is non-empty.

- [ ] **Step 4: Verify the representative route and lint**

Run: `bash tests/smoke.sh && find themes/kerex-ecotec -name '*.php' -print0 | xargs -0 -n1 php -l`

Expected: exit 0.

- [ ] **Step 5: Commit the product detail**

```bash
git add themes/kerex-ecotec/single-ke_product.php themes/kerex-ecotec/assets/css/components.css tests/smoke.sh
git commit -m "feat: present Phoenix 2100T product detail"
```

### Task 9: Browser Verification, Documentation, and Theme Package

**Files:**
- Create: `bin/package-theme.sh`
- Create: `README.md`
- Modify: `tests/smoke.sh`
- Create: `artifacts/screenshots/.gitkeep`

**Interfaces:**
- Consumes: completed Docker site and `themes/kerex-ecotec`.
- Produces: `dist/kerex-ecotec.zip`, documented admin workflow, and desktop/mobile visual evidence.

- [ ] **Step 1: Add failing package acceptance checks**

Append:

```bash
bash bin/package-theme.sh
test -f dist/kerex-ecotec.zip
unzip -l dist/kerex-ecotec.zip | grep -q 'kerex-ecotec/style.css'
unzip -l dist/kerex-ecotec.zip | grep -q 'kerex-ecotec/functions.php'
```

- [ ] **Step 2: Confirm packaging is unavailable**

Run: `bash tests/smoke.sh`

Expected: FAIL because `bin/package-theme.sh` does not exist.

- [ ] **Step 3: Implement deterministic packaging and documentation**

Make `bin/package-theme.sh` recreate `dist/kerex-ecotec.zip` from the theme directory while excluding editor, OS, and test artifacts. Document prerequisites, `cp .env.example .env`, `bash bin/bootstrap.sh`, admin URL/credentials, content editing, clean reset, theme ZIP creation, directory structure, known MVP scope, image source URLs, and this exact warning:

```text
본 데모의 Terex Ecotec 브랜드 및 제품 이미지는 제안 시연 목적으로만 사용되었습니다. 운영 배포 전 딜러 계약상 상표·콘텐츠·미디어 사용 권한을 반드시 확인해야 합니다.
```

- [ ] **Step 4: Run complete automated verification**

Run: `bash tests/smoke.sh`

Expected: exit 0 after Compose, seed idempotency, content, route, JavaScript syntax, and package checks.

- [ ] **Step 5: Verify desktop and mobile in Chromium**

Use Playwright CLI to visit `/`, `/products/`, and `/products/phoenix-2100t/` at 1440×1000 and 390×844. Save screenshots under `artifacts/screenshots/`. At each viewport, confirm no horizontal overflow with:

```js
document.documentElement.scrollWidth === document.documentElement.clientWidth
```

Keyboard through the skip link, primary navigation, filter buttons, and CTAs; confirm focus is visible and Escape closes the mobile menu. Check browser console output contains no uncaught errors.

- [ ] **Step 6: Test a clean installation**

Run: `docker compose down -v && bash bin/bootstrap.sh && bash tests/smoke.sh`

Expected: a clean database installs successfully and all checks pass.

- [ ] **Step 7: Commit release artifacts and documentation**

```bash
git add README.md bin/package-theme.sh tests/smoke.sh artifacts/screenshots/.gitkeep
git commit -m "docs: package and verify WordPress MVP"
```

- [ ] **Step 8: Push the verified main branch**

Run: `git push origin main`

Expected: Forgejo reports `main -> main` with no rejected commits.
