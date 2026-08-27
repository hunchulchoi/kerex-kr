# Task 4 Report: Idempotent Korean Demo Content

## Status

DONE

## Delivered

- Added the administrator-only `wp kerex seed` command, registered only in a WP-CLI request.
- A default trusted CLI invocation adopts the first site administrator; an explicitly selected non-administrator is rejected.
- Upserted the `home` front page, five Korean product-family terms, and five representative products by stable slug.
- Added the required Phoenix 2100T specifications plus fuller Korean features and applications.
- Upserted seed-owned primary and footer menu items by stable keys and assigned both registered theme locations.
- Kept `8081:80` for local access while attaching WordPress to the external `traefik_default` network with Docker-provider labels for `terex.devfor.link` on `web,websecure`.
- Made `https://terex.devfor.link` the canonical WordPress `home` and `siteurl` in both clean bootstrap and repeat seed flows.
- Set `show_on_front=page`, `page_on_front` to the `home` page, and `kerex_demo_seed_version=1` only after successful content/menu writes.
- Extended the smoke suite to run the seed twice, assert 5/5 product and family counts, verify front-page/menu/Phoenix metadata, exercise the administrator boundary, and remove its test-only subscriber.

## Test-first Evidence

1. Added the seed/idempotency smoke checks before production code.
2. Reset only the `ecotec-mvp` Compose project and its named volumes, then installed WordPress at `http://localhost:8081` and activated the theme.
3. Ran `bash tests/smoke.sh`; it failed at the new boundary with `Error: 'kerex' is not a registered wp command.`
4. Implemented the minimal seed command and reran the same smoke suite through green.
5. After the routing ruling, added focused Compose/canonical-URL checks first; `bash -x tests/smoke.sh` stopped at the absent `traefik.enable: "true"` label.
6. Added the external network, requested labels, and canonical URL writes; the expanded suite then passed.

## Cross-task Runtime Correction

The clean reset first reproduced a Task 1 interface defect: `docker compose run --rm wpcli core is-installed` attempted to execute `core` as a binary because the image defaults to `Cmd=["wp","shell"]` and Compose overrides that command. The focused smoke boundary failed with `/usr/local/bin/docker-entrypoint.sh: exec: core: not found`.

Added `entrypoint: ["wp"]` to the `wpcli` service in commit `b3b54fd` (`fix: make wpcli compose commands executable`). The exact `core is-installed` interface then passed and allowed the required clean-stack Task 4 proof.

## Verification

- `bash tests/smoke.sh` — passed on the initialized 8081 stack; Compose labels/network, canonical URLs, both seed runs, Host-routed local content, and deliberate subscriber rejection were exercised.
- `curl --fail --location https://terex.devfor.link/` with a brand-content assertion — passed through the existing Traefik instance.
- Explicit post-suite counts — exactly 5 `ke_product` posts and 5 `ke_product_family` terms.
- Temporary authorization-test user lookup — absent after suite cleanup.
- All theme PHP files linted in the pinned PHP 8.2 WP-CLI container — no syntax errors.
- `docker compose config --quiet`, `bash -n tests/smoke.sh`, and `git diff --check` — passed.
- Modified runtime/test/theme paths contain no `localhost:8080` or `8080:80` references; host port `8081` remains available for local smoke requests.

## Self-review

- Stable post/term/menu keys prevent duplicate inserts while allowing seeded copy and metadata to be refreshed.
- Menu assignment now occurs before the smoke menu assertion, resolving Task 3's known early stop on a fresh database.
- Seed version/front-page options are written last, so an earlier WP error cannot mark a partial seed complete.
- User-entered product metadata behavior from Task 3 remains unchanged; seed values use WordPress post, term, option, and menu APIs.

## Concerns

The clean `wp core install` emitted a non-blocking warning that the CLI user could not pre-create the dated uploads directory. Task 4 does not seed media, and all required content/runtime checks passed; future media-seeding work should recheck volume ownership before adding attachments.
