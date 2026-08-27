# Ecotec Visual Parity Design

## Goal

Bring the Korean WordPress MVP materially closer to the current official Ecotec pages for the home, product archive, Phoenix 2100T, and TBG 630 at 1440px and 390px.

## Source of truth

- Home: `https://www.terex.com/ecotec/en`
- Archive: `https://www.terex.com/ecotec/en/products`
- Phoenix: the official Phoenix 2100T product page
- TBG: the official TBG 630 product page

Only official text, media, links, and verified specifications may be used. No new product claims or functionality may be invented.

## Architecture

The archive changes from a five-card filter page to official-style product-family sections. Existing seeded products remain the local destinations; additional official products are presentation cards linking to their official pages. Product detail media stays data-driven inside the theme template. TBG receives an official hotspot module. The shared header and footer gain the official navigation hierarchy and utility affordances without implementing account authentication or search indexing.

## Components

1. Product archive: breadcrumb, official overview banner, six family sections, horizontal card rails and family controls.
2. Detail gallery: official media counts, full-screen dialog, Contact and Sign Up actions.
3. Technical documentation: Power and Measurements accordions plus expand/collapse controls.
4. TBG hotspots: official machine visual with eight labelled feature disclosures.
5. Global chrome: official menu labels, mega panel presentation, utility icons, footer link hierarchy and social icon treatment.

## Responsive behavior

Desktop uses the official 16px outer gutter and wide two-column detail layout. Product families show three cards at a time. Mobile uses one-column details, horizontally scrollable product rails, and the existing fixed bottom navigation. No copied page may overflow the viewport.

## Verification

Shell smoke tests assert structure and official content. Browser checks cover 1440x1000 and 390x844, horizontal overflow, gallery dialog, unit switching, technical accordions, hotspots, and navigation. Final screenshots are compared with the official pages.
