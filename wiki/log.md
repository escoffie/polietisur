---
title: "Polietisur Wiki Operations Log"
updated: "2026-12-29"
sources: ["AGENTS.md"]
status: "verified"
---

# Operations Log

Append-only chronological record of ingests, queries, and lint checks (`grep "^## \[" wiki/log.md` for recent entries).

## [2026-12-04] init | Project & LLM Wiki Initialization
- Established Karpathy-style LLM Wiki structure (`AGENTS.md`, `raw/`, `wiki/`) paired with Engram (`project: polietisur`).
- Recorded confirmed architectural decisions: clean WordPress Block Theme (FSE, minimal plugins, Gutenberg-first), `prototype/` deployed to GitHub Pages via GitHub Actions before WordPress build, Polietisur B2B parent brand + Súper Rollito spotlight/landing, informative catalog with extensible action slots.

## [2026-12-04] ingest | Client Material Bundle (docs/material)
- Extracted and compiled `docs/material/ContenidoPolietisur.docx` and `docs/material/PRODUCTOS Y ESPECIFICACIONES..docx`.
- Inspected all 9 image assets in `docs/material/` (8 PNGs at `1000x1000` px and 1 aerial solar JPEG at `1080x910` px).
- Flagged copy/filename discrepancies in `wiki/products.md` and `wiki/assets.md`, and `[TBD]` contact fields in `wiki/sitemap-and-copy.md`.

## [2026-12-04] ingest | Reference Sites & Grupo AES Patterns
- Audited metadata and platform stack for `plademo.com.mx/inicio`, `rybisa.mx`, `plasticosbeda.com`, and `progrupack.mx`.
- Recorded Súper Rollito Facebook profile URL for pending social/copy audit.
- Recalled reusable editorial/parallax/contrast patterns from Grupo AES memories (`#42`, `#43`, `#44`) in Engram.

## [2026-12-04] build | Phase 1 Home & Super Rollito Prototype
- Pushed initial repository scaffold (`c7c7f9a`) to `origin/main`.
- Generated 9 web-optimized image assets in `prototype/assets/images/` from `docs/material/` (fixing `90x129` and `690x120` filename typos in copies while leaving `docs/material/` untouched).
- Built Gutenberg-first `prototype/index.html` (Home B2B + Súper Rollito spotlight + interactive 6-product catalog + solar sustainability cover with passive parallax + processes + sectors + about + 7-field quote form) and `prototype/super-rollito.html` (dedicated landing with 60x90 / 90x120 presentation switcher, Black vs Golden comparison, and Facebook link).

## [2026-12-04] ingest | Official Polietisur Facebook Page Audit
- Inspected `https://www.facebook.com/profile.php?id=61596699660494&ref=1` in browser: confirmed it is the official **Polietisur** corporate page (featuring corporate posts plus Súper Rollito as main visual product), not exclusive to Súper Rollito.
- Extracted and compiled public contact details (`999 218 3842` phone/WhatsApp, `ventas@polietisur.com.mx`, `Calle 29 #240, Kanasín, Yucatán, C.P. 97370`, `polietisur.com.mx`) into `wiki/sitemap-and-copy.md`, `wiki/references.md`, and `wiki/overview.md` (business hours remain `[TBD]`).

## [2026-12-08] build | Sector Card Watermark Background Images
- Generated and optimized 4 editorial `800×600` JPEG watermark images in `prototype/assets/images/` (`sector-hoteleria.jpg`, `sector-comercios.jpg`, `sector-industria.jpg`, `sector-distribuidores.jpg`) for the 4 cards in `#sectores` (*Sectores que atendemos*).
- Implemented a Gutenberg `core/cover`-compatible decorative `<img class="pol-sector-card__bg" alt="" aria-hidden="true">` layer in `prototype/index.html` and refined `prototype/css/styles.css` to a 2×2 wide editorial grid on desktop with full-color directional watermarks (`90deg` left-to-right white fade on desktop/tablet, `180deg` top-to-bottom fade below `540px` on mobile), subtle hover saturation/zoom, and `prefers-reduced-motion` support.
- Verified visual contrast, cropping, hover states, and image loading across desktop (`1280×800`) and mobile (`390×844`) viewports; documented new prototype assets in `wiki/assets.md`.

## [2026-12-10] build | Hero Photorealistic Cross-Fade & Mobile Background
- Generated 3 cohesive photorealistic commercial images featuring Yucatecan personnel in regional hospitality, commercial kitchen, and B2B supply settings (`hero-hoteleria`, `hero-cocina`, `hero-almacen`), cropped to `1200×1000` (`6:5`) and exported as WebP + JPEG in `prototype/assets/images/` (leaving `planta-paneles-solares.jpg` exclusively in `#sustentabilidad`).
- Updated `prototype/index.html` with `data-wp-interactive="polietisur-hero"`, `<picture>` cross-fade stack (`fetchpriority="high"` on slide 0, `fetchpriority="low" loading="lazy"` on slides 1–2), synchronized caption bar, and WCAG 2.2.2 pause/play control (`aria-label` toggle without `aria-pressed`).
- Updated `prototype/css/styles.css` to keep the desktop 2-column composition unchanged while converting `.pol-hero__media-frame` into a full-bleed background with a dark directional scrim and high-contrast typography/buttons at `<= 1024px`, opting opacity transitions into `@media (prefers-reduced-motion: no-preference)`.
- Added `initHeroCrossfade()` in `prototype/js/main.js` (6200 ms interval, `IntersectionObserver` + `visibilitychange` auto-pause, `setAttribute`/`removeAttribute('hidden')` for SVG icon switching, reduced-motion pause default) and verified across desktop (`1280×800`) and mobile (`390×844`) viewports; documented assets in `wiki/assets.md`.
- Regenerated `hero-cocina` (`1200×1000`, ~76 KB WebP / ~150 KB JPEG) with mirrored left-angled pose, direct camera gaze, active commercial kitchen context, and fresh empty black PEBD bag lining a stainless bin; updated Slide 1 caption/alt in `prototype/index.html` and `wiki/assets.md`.
- Regenerated `hero-hoteleria` (`1200×1000`, ~68 KB WebP / ~140 KB JPEG) with candid mid-rounds stance, subtle shy natural smile, natural one-handed bag carry beside the towel cart, and lived-in hotel corridor artwork/sconces/doors; updated `wiki/assets.md`.

## [2026-12-10] ingest | Client Product Photography Bundle (docs/material/fotos-nuevas)
- Ingested 6 high-resolution `3750×3750` RGBA client cutouts from `docs/material/fotos-nuevas/` without modifying the immutable raw sources.
- Trimmed transparent margins, resized, and exported alpha-preserving WebP + PNG assets into `prototype/assets/images/` (`producto-bolsa-negra`, `producto-bolsa-dorada`, `producto-bolsa-natural`, `producto-rollo-tubular`, plus refreshed `rollito-60x90-duo` and `rollito-90x120-duo`).
- Replaced all 4 SVG technical placeholder diagrams in `prototype/index.html` (`#productos`), upgraded `#super-rollito-destacado` to `<picture>`, added `.pol-product-card__media--contrast` studio backdrop + drop-shadow polish in `prototype/css/styles.css`, and checked off bulk bag & tubular roll photography items in `wiki/assets.md`.

## [2026-12-17] ingest | Client Feedback Round 1 (docs/feedback-01)
- Ingested `docs/feedback-01/ANOTACIONES PAGINA WEB.docx`, `docs/feedback-01/PolietisurRetroPaguinaWeb01.pdf`, and confirmed client WhatsApp decisions (`polpusa.com` multipage tabs, explicit placeholders for pending 25 kg package photos, solar array photo in Home Hero and temporarily retained in Sustentabilidad).
- Updated `wiki/sitemap-and-copy.md`, `wiki/products.md`, `wiki/assets.md`, `wiki/overview.md`, and `wiki/index.md` to reflect the 7-page architecture, removal of *Procesos y calidad*, removal of product overlay badges, official catalog names, and pending 25 kg package photography.

## [2026-12-17] build | Multipage Prototype & Feedback-01 Revisions
- Restructured `prototype/` on branch `feedback-01` from a single-page layout into 7 separate HTML pages (`index.html`, `productos.html`, `super-rollito.html`, `sustentabilidad.html`, `sectores.html`, `nosotros.html`, `contacto.html`) with unified header/footer navigation and `aria-current="page"` indicators.
- Replaced the Home Hero market cross-fade with the real aerial solar array photo (`planta-paneles-solares.jpg`), removed *Procesos y calidad* across HTML/CSS, removed `.pol-product-card__tag` overlays, restored official product names, and added explicit *"Fotografía pendiente de entrega"* placeholders for the 3 × 25 kg bulk bag lines.
- Expanded `prototype/js/main.js` `slugMap` to support `?producto=<slug>&medida=<size>` pre-fill across all 6 product lines into `contacto.html`.

## [2026-12-29] ingest | Client Feedback Round 2 (docs/feedback-02)
- Ingested `docs/feedback-02/cambios.pdf` (6 annotated pages; page 7 blank) covering solar photo crop bounds, updated Home Hero copy, `Bolsa negra o azul para basura reciclada` rename + gardening/heavy-duty uses, `Bolsa natural` expanded food-grade/industrial applications, unified 6-seal star-seal messaging across all Súper Rollito placements, updated Súper Rollito Hero paragraph, and embedded star-seal reference photo (`xref=30`).
- Updated `wiki/products.md`, `wiki/sitemap-and-copy.md`, `wiki/assets.md`, and `wiki/index.md`.

## [2026-12-29] build | Feedback-02 Image Crops, Retouching & Copy Updates
- Straightened (`-15°`) and cropped immutable `docs/material/WhatsApp Image 2026-12-02 at 10.53.24.jpeg` to `prototype/assets/images/planta-paneles-solares.jpg` (`797×338`), removing both neighboring lots masked in blue ovals; updated image dimensions in `prototype/index.html` and `prototype/sustentabilidad.html`.
- Extracted star-seal photo (`xref=30`) from `docs/feedback-02/cambios.pdf` page 6, retouched it to remove flyer banners/bars/text/hand onto a clean studio backdrop, and saved `prototype/assets/images/super-rollito-sello-estrella.webp` and `.jpg` (`960×720`).
- Applied updated neutral Mexican Spanish copy across `prototype/index.html`, `prototype/productos.html`, `prototype/super-rollito.html`, `prototype/contacto.html`, and `prototype/js/main.js`, and added the responsive Gutenberg-compatible `.pol-starseal-showcase` split layout in `prototype/css/styles.css`.

## [2026-12-30] build | Phase 3 WordPress FSE Theme, CPT & 11 Custom Gutenberg Blocks
- Built and verified the containerized WordPress `7.1.1` FSE stack on branch `feat/wordpress-fse` (`127.0.0.1:28480` WordPress, `28425` Mailpit UI, `28406` MySQL 8.0) with `polietisur-theme` (`theme.json` v3 parity with `tokens.css`) and minimal `polietisur-core` plugin.
- Implemented `Ajustes → Polietisur` (`polietisur/site-settings` Block Bindings), 3 DB-backed `wp_navigation` menus, CPT `polietisur_product` + taxonomy `polietisur_line` (`polietisur/product-meta` Block Bindings, 6 seeded products, default-expanded Meta Boxes), REST quote endpoint (`POST /wp-json/polietisur/v1/quote` → SMTP/Mailpit), and 11 zero-build custom Gutenberg blocks with `ServerSideRender` (`hero-editorial`, `super-rollito-spotlight`, `card-grid`, `media-benefits`, `solar-cover`, `sectors-grid`, `about-sections`, `cta-band`, `product-catalog`, `super-rollito-showcase`, `quote-form`).
- Completed E2E browser QA across all 7 pages plus `/producto/super-rollito-negro/` on desktop (`1280×800`) and mobile (`390×844`): 0 console errors, 0 horizontal overflow, equal card heights, interactive catalog filter (`6/2/3/1`) and Súper Rollito `90 × 120 cm` switcher verified, quote form → Mailpit delivery confirmed and cleared, and `debug.log` clean.
- Fixed `\u0026` query-string escaping in `patterns/super-rollito-starseal.php` and set `scale: "contain"` on `single-polietisur_product.html` featured image; synced `wp/README.md`, `odd/tasks/wordpress-migration.md`, and `wiki/architecture-gutenberg.md`.
