# Task 3 Report: Editable Product Content Model

## Delivered

- Registered the public `ke_product` post type, `/products/` archive, REST support, Korean labels, required editor supports, and the hierarchical `ke_product_family` taxonomy at `/product-family/`.
- Added a nonce-protected product-detail meta box and save handler for normalized specifications, feature and application lists, and a sanitized brochure URL.
- Added `kerex_product_list(int $limit = -1): WP_Query`, returning published equipment ordered by menu order then title.
- Added smoke assertions for registration, query helper, and sanitized metadata persistence.
- Moved the local WordPress endpoint from port 8080 to 8081 in Compose, bootstrap, and smoke scripts.

## Verification

- `docker compose config --quiet` — passed.
- `bash -n bin/bootstrap.sh tests/smoke.sh` — passed.
- `git diff --check` — passed.
- PHP lint in the `wordpress:cli-2.12-php8.2` container for every theme PHP file — passed.
- Focused WordPress assertions for post type, taxonomy, helper, and sanitized metadata persistence — passed.

## Concern

`bash tests/smoke.sh` currently exits at the existing `has_nav_menu('primary')` assertion: the local database has no assigned primary menu. The newly added product registration and metadata assertions pass when run directly. Assigning the primary menu is bootstrap setup and is intentionally deferred to Task 4.

## Self-review

The save path checks autosaves, revisions, capability, and nonce before writes; user-provided text is sanitized and URLs use `esc_url_raw`. No unrelated infrastructure changes were made beyond the requested port migration.
