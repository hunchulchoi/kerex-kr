# Ecotec Visual Parity Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reproduce the official Ecotec archive, product-detail interactions, header, and footer more faithfully in the Korean WordPress MVP.

**Architecture:** Keep the custom WordPress theme and vanilla JavaScript. Add focused template sections and scripts rather than external plugins, and preserve the live bind-mounted deployment workflow.

**Tech Stack:** WordPress PHP, CSS, vanilla JavaScript, Bash smoke tests, Playwright.

**Spec:** `docs/superpowers/specs/2026-08-28-ecotec-visual-parity-design.md`

## Global Constraints

- Use only official verified text, images, links, and specifications.
- Do not add non-source functionality.
- Preserve PC and mobile behavior without horizontal overflow.
- Keep the existing custom theme and zero active-plugin architecture.

---

### Task 1: Official product archive

**Files:**
- Modify: `tests/smoke.sh`
- Modify: `themes/kerex-ecotec/archive-ke_product.php`
- Modify: `themes/kerex-ecotec/assets/css/components.css`

**Interfaces:**
- Consumes: official product names, families, image URLs, and page URLs.
- Produces: `.product-overview-banner`, `.product-family-section`, and `.product-family-rail` markup.

- [ ] Add smoke assertions for the overview banner and six official family sections.
- [ ] Run `env COMPOSE_PROJECT_NAME=ecotec-mvp bash tests/smoke.sh` and confirm failure at the new assertion.
- [ ] Replace the archive hero/filter/grid with official family rails and official cards.
- [ ] Add responsive archive CSS with three-card desktop and horizontal mobile rails.
- [ ] Run the full smoke test and confirm exit 0.

### Task 2: Product-detail controls

**Files:**
- Modify: `tests/smoke.sh`
- Modify: `themes/kerex-ecotec/single-ke_product.php`
- Modify: `themes/kerex-ecotec/assets/js/product-detail.js`
- Modify: `themes/kerex-ecotec/assets/css/components.css`

**Interfaces:**
- Consumes: existing gallery arrays and official spec arrays.
- Produces: `[data-gallery-dialog]`, `[data-expand-specs]`, and separate Power/Measurements accordions.

- [ ] Add failing assertions for fullscreen gallery, Contact/Sign Up, Power, Measurements, and expand/collapse.
- [ ] Implement the dialog and split verified specifications into groups.
- [ ] Implement keyboard-safe dialog and expand/collapse behavior in `product-detail.js`.
- [ ] Add CSS matching official round controls and accordion spacing.
- [ ] Run PHP, JS, and smoke verification.

### Task 3: TBG hotspot module

**Files:**
- Modify: `tests/smoke.sh`
- Modify: `themes/kerex-ecotec/single-ke_product.php`
- Modify: `themes/kerex-ecotec/assets/js/product-detail.js`
- Modify: `themes/kerex-ecotec/assets/css/components.css`

**Interfaces:**
- Consumes: the official TBG machine image and eight official feature labels/descriptions.
- Produces: `.product-hotspots`, `[data-hotspot]`, and `[data-hotspot-panel]`.

- [ ] Add failing assertions for all eight hotspot labels.
- [ ] Add official hotspot data and accessible disclosure buttons.
- [ ] Implement one-active-hotspot behavior and responsive styling.
- [ ] Run smoke and browser interaction checks.

### Task 4: Official global chrome

**Files:**
- Modify: `tests/smoke.sh`
- Modify: `themes/kerex-ecotec/header.php`
- Modify: `themes/kerex-ecotec/footer.php`
- Modify: `themes/kerex-ecotec/assets/js/navigation.js`
- Modify: `themes/kerex-ecotec/assets/css/components.css`

**Interfaces:**
- Produces: official five-item desktop navigation, utility icon links, presentational mega panels, and expanded footer columns.

- [ ] Add failing assertions for the five official labels, utilities, support/footer links, and icon labels.
- [ ] Implement the desktop navigation and keyboard-operable mega panels using official destinations.
- [ ] Expand the footer to the official link hierarchy and icon-style social links.
- [ ] Preserve the existing mobile bottom-navigation behavior.
- [ ] Run smoke and browser navigation checks.

### Task 5: Final parity verification

**Files:**
- Modify: `tests/smoke.sh` only if a verified regression is missing.

**Interfaces:**
- Consumes: all preceding deliverables.
- Produces: verified live pages and screenshot evidence.

- [ ] Run PHP lint, JS syntax checks, `git diff --check`, and the full smoke suite.
- [ ] Capture official and copied pages at 1440x1000 and 390x844.
- [ ] Verify no horizontal overflow and exercise gallery, units, accordions, hotspots, and navigation.
- [ ] Commit and push the verified changes to Forgejo `main`.
