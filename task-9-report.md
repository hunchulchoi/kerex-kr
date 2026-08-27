# Task 9 report

## Delivered

- Added deterministic `bin/package-theme.sh`, which recreates `dist/kerex-ecotec.zip` from the theme in sorted order and excludes editor, OS, dependency, and test artifacts.
- Added package acceptance checks to `tests/smoke.sh`.
- Expanded `README.md` with setup, canonical host and backend port, administration, editing, reset, packaging, layout, scope, imagery sources, and the required rights warning.
- Added `artifacts/screenshots/.gitkeep` for controller-owned browser evidence.

## Verification

- Package acceptance checks passed: the archive contains `kerex-ecotec/style.css` and `kerex-ecotec/functions.php`.
- `bash -n bin/package-theme.sh`, `bash -n tests/smoke.sh`, and `git diff --check` passed.
- `timeout 120 bash tests/smoke.sh` could not run in this worker because access to `/var/run/docker.sock` was denied; it did not time out.

## Deferred

- Chromium/Playwright visual and keyboard verification was intentionally not run; it is assigned to the controller.

## Visual fix round 1

- Added seeded-product image fallbacks for TBG 630, Phoenix 2100T, TWH 220, TSC 80T, and TMS 320. Featured images still take precedence, and the generic SVG remains the fallback for unknown products.
- Made specification tables fit narrow viewports and wrap long values.
- Added focused smoke assertions for the image fallback mapping and responsive specification-table declarations.
- Shell syntax, JavaScript syntax, package checks, static assertions, and `git diff --check` passed. Host PHP is unavailable and Docker socket access was denied, so container PHP lint and the Docker-backed smoke test remain controller verification items.

## Visual fix round 2

- Corrected the package root so ZIP entries start with `kerex-ecotec/`, with exact-path smoke assertions for `style.css` and `functions.php`.
- Added the official local TBG 630 and Phoenix 2100T PNG assets (67 KB and 53 KB), updated their fallback mappings, and documented their exact source URLs.
- Updated the admin editing workflow labels to **장비** and **장비 분류**.
- Package, ZIP-path, asset-size, shell syntax, JavaScript syntax, README, and static mapping checks passed. Docker-backed smoke remains blocked by denied Docker socket access in this worker.

## Final whole-branch fixes

- Product-family cards now link to the product archive with an allowlisted `family` query parameter; JavaScript applies that filter on load while the no-JavaScript archive remains unfiltered.
- Added an accessible green token for small text on light surfaces, retaining bright green overrides on dark surfaces.
- Expanded fresh-host Traefik documentation, clarified direct `8081` backend verification, and documented local WebP and PNG imagery.
- Asset cache versions now use the mtime of each stylesheet or script, and the conditional smoke product is protected by an ID-validated EXIT cleanup trap.
- Compose config, container PHP lint, full smoke test, shell syntax, Node syntax, package checks, static assertions, and `git diff --check` passed. Browser testing remains assigned to the controller.
