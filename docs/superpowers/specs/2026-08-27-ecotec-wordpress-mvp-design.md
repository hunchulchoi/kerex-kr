# TEREX ECOTEC KOREA WordPress MVP Design

## Purpose

Build a submission-ready Korean WordPress MVP that demonstrates the ability to translate and reproduce the official Terex Ecotec site. The MVP prioritizes visual fidelity, responsive behavior, editable product content, and straightforward evaluation over reproducing the entire global site.

## Deliverables

- A Docker Compose environment running WordPress and MariaDB
- A standalone, installable `kerex-ecotec` WordPress theme
- Korean home, product archive, and one representative product detail page
- Seed content and media required for the demonstration
- Setup, content-editing, and deployment documentation
- Theme source code without a proprietary page-builder dependency

## Scope

### Included

- Korean translation adapted to manufacturing and heavy-equipment terminology
- Responsive desktop, tablet, and mobile layouts
- Header utility navigation, global navigation, mobile navigation, and footer
- Home hero, company introduction, five product-family cards, video callout, and dealer callout
- Product-family filtering and responsive product cards on the archive
- Product hero, feature summary, specification table, applications, and inquiry call-to-action on the detail page
- Editable products, categories, descriptions, specifications, and images in WordPress admin
- Accessibility basics: semantic landmarks, keyboard-operable navigation, visible focus, image alternative text, and sufficient contrast

### Excluded

- Account registration or login
- Dealer portal integration
- Advanced search
- Quote, commerce, CRM, multilingual, analytics, and form-delivery integrations
- Full migration of every page and product on the source site
- Functionality not shown on the source site

## Technical Approach

Use a lightweight custom classic WordPress theme. PHP templates own the document structure; CSS implements the visual system and responsive layout; minimal vanilla JavaScript controls the mobile menu and product filter. No page builder is required.

Products use a `ke_product` custom post type and a hierarchical `ke_product_family` taxonomy. Product specifications are stored as sanitized post metadata. Theme setup registers menus, image sizes, title support, thumbnails, and editor styles. Demo seeding is implemented as an idempotent, administrator-triggered setup action so it does not duplicate content.

The Docker environment pins compatible WordPress and MariaDB image versions, persists site data in named volumes, mounts the local theme for development, and exposes the site on a documented local port. The same theme directory can be zipped and installed on another WordPress site.

## Information Architecture

- Home
- Products
  - Shredding / 파쇄
  - Screening / 선별
  - Handling / 핸들링
  - Conveying / 이송
  - Separating / 분리
- Product detail: Phoenix 2100T representative page
- About / 회사소개 (navigation placeholder to an on-page introduction for MVP)
- Support / 고객지원 (navigation placeholder to the dealer callout for MVP)
- Contact / 문의하기 (navigation placeholder to the dealer callout for MVP)

Placeholder navigation items scroll to relevant home sections rather than presenting unfinished pages or broken links.

## Screen Design

### Home

The home page follows the source site's rhythm: compact utility bar, white global header, full-width machinery hero, bold category statement, introductory copy, product-family grid, dark video callout, dealer callout, and dense dark footer. Korean headings are concise and English product-family terminology is retained where it improves recognition.

### Product Archive

The archive begins with a dark title band and short Korean introduction. Product-family controls filter a card grid without a full page reload. Each card contains equipment imagery, family label, product name, short description, and a clear detail link. With JavaScript unavailable, all products remain visible and navigable.

### Product Detail

The representative Phoenix 2100T page pairs a large equipment image with its category and summary. Sections below provide core features, a readable specification table, applications, and brochure/inquiry actions. Specification values keep original units and terminology where translation could reduce technical accuracy.

## Visual System

- Palette: near-black, white, restrained neutral grays, and an Ecotec-inspired bright green accent
- Typography: locally available system sans-serif stack with condensed, uppercase display treatment where appropriate
- Layout: wide editorial sections, strong grid alignment, large machinery imagery, clipped/angled accent treatments, and generous whitespace
- Motion: limited to menu transitions, hover feedback, and reduced-motion-safe reveals
- Breakpoints: mobile-first layouts with tablet and desktop enhancements

The MVP references the visual language of the official site but keeps theme code and UI components independently authored.

## Content and Assets

The user-facing brand is `TEREX ECOTEC KOREA`. Copy is translated into natural Korean suitable for recycling, biomass, and heavy-equipment customers. Product names remain in English; specialist terms use Korean with the original term where helpful.

Publicly presented source-site imagery may be used solely for the proposal demonstration. The README must state that production deployment requires confirmation of dealer brand and media usage rights. Where a reliable source asset cannot be obtained, the layout uses a deliberate neutral placeholder rather than an unrelated stock image.

## Data and Editing Flow

1. An administrator activates the theme.
2. Theme setup registers the product content model and menus.
3. The administrator runs the documented demo-content setup once.
4. Seed pages, product families, the representative product, menus, and theme settings are created.
5. Editors maintain content through standard WordPress screens and a focused product-specification meta box.
6. Frontend templates query WordPress data and render safe fallbacks for missing optional fields or images.

## Error Handling and Safety

- All saved metadata is nonce-protected, capability-checked, unslashed, and sanitized.
- Frontend output is escaped according to context.
- Missing images render a branded placeholder.
- Missing product specifications hide the empty section.
- Invalid filters fall back to the complete product grid.
- Seed operations are idempotent and available only to administrators.
- External links use safe target attributes where applicable.

## Verification

- Start from a clean Docker volume and complete the documented installation path.
- Confirm the home, archive, and product detail render with seeded Korean content.
- Test PHP syntax and WordPress coding-critical paths.
- Test navigation and filtering with JavaScript enabled and confirm usable fallback without it.
- Verify desktop and mobile layouts in Chromium at representative widths.
- Check keyboard navigation, focus visibility, headings, landmarks, alternative text, and contrast.
- Package the standalone theme and install it in a clean WordPress instance.
- Confirm no proprietary page-builder or paid plugin is required.

## Acceptance Criteria

- `docker compose up` provides a documented path to a working WordPress demonstration.
- The three agreed page types are complete, responsive, and linked through the global navigation.
- Korean sample copy reads naturally and technical names/specifications preserve source meaning.
- Products and their principal fields can be edited without source-code changes.
- The standalone theme installs and activates without fatal errors.
- The repository contains source, seed mechanism, and clear setup documentation.
- The MVP does not expose broken links or visibly unfinished sections.
