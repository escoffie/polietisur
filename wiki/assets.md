---
title: "Visual Assets Inventory"
updated: "2026-12-29"
sources: ["docs/material/", "docs/feedback-01/", "docs/feedback-02/cambios.pdf"]
status: "needs-client-input"
---

# Visual Assets Inventory (`docs/material/`)

All files in `docs/material/` are treated as immutable raw sources. Web-optimized copies (WebP/compressed PNG/JPEG) will be generated into `prototype/assets/images/` during Phase 1 prototype builds while leaving `docs/material/` untouched.

## Current Inventory (11 files)

| File | Type | Dimensions | Visual Content & Notes |
|------|------|------------|------------------------|
| `ContenidoPolietisur.docx` | Document | — | Site architecture proposal, 7-page draft copy, `[TBD]` contact template |
| `PRODUCTOS Y ESPECIFICACIONES..docx` | Document | — | Technical specifications for 6 product lines |
| `LogoPolietisurNegro112026.png` | PNG | `1000×1000` | Polietisur black wordmark with green/blue gear-leaf-drop icon; requires light background |
| `LogoRollito2026.png` | PNG | `1000×1000` | Súper Rollito mascot & colorful badge logo (`BOLSAS DE BASURA SUPER ROLLITO`) |
| `Rollito60x901Negro2026.png` | PNG | `1000×1000` | Single black roll, label `20 pzs. 60x90` |
| `Rollito60x90dorado2026.png` | PNG | `1000×1000` | Single golden/silver-translucent roll, label `20 pzs. 60x90` |
| `Rollitos60x90112026.png` | PNG | `1000×1000` | Side-by-side duo (golden + black rolls), label `20 pzs. 60x90` |
| `Rollito90x129Negro112026.png` | PNG | `1000×1000` | **Filename typo (`90x129`)** — actual label on photo reads `10 pzs. 90x120` (black roll) |
| `Rollito90x129dorado112026.png` | PNG | `1000×1000` | **Filename typo (`90x129`)** — actual label on photo reads `10 pzs. 90x120` (golden roll) |
| `Rollitos690x120112026.png` | PNG | `1000×1000` | **Filename typo (`690x120`)** — duo golden + black rolls, label `10 pzs. 90x120` |
| `WhatsApp Image 2026-12-02 at 10.53.24.jpeg` | JPEG | `1080×910` | Aerial photo of real solar panel array next to industrial warehouse/plant in Yucatán |

## New Client Product Photography (`docs/material/fotos-nuevas/`)

Immutable high-resolution RGBA cutouts supplied by the client on `2026-12-10` (6 files, all `3750×3750` px):

| File | Dimensions | Visual Content & Mapping |
|------|------------|--------------------------|
| `BolsaNegraBasura.png` | `3750×3750` (RGBA) | Two black LDPE bulk rolls → Catalog Item 1 (`BOL-NEG-25`) |
| `BolsaDorada.png` | `3750×3750` (RGBA) | Two golden translucent LDPE bulk rolls → Catalog Item 2 (`BOL-DOR-25`) |
| `BolsaNatural.png` | `3750×3750` (RGBA) | Two natural virgin LDPE bulk rolls → Catalog Item 3 (`BOL-NAT-25`) |
| `Rollito60x90.png` | `3750×3750` (RGBA) | Crisp duo `20 pzs. 60x90` Súper Rollito cutout (refreshes `rollito-60x90-duo`) |
| `Rollito90x120.png` | `3750×3750` (RGBA) | Crisp duo `10 pzs. 90x120` Súper Rollito cutout (refreshes `rollito-90x120-duo`) |
| `RolloTubular.png` | `3750×3750` (RGBA) | Black polyethylene tubular film roll unrolled → Catalog Item 6 (`ROL-TUB-50`) |

## Missing Photography Checklist (To Request from Client)

- [ ] **Bulk Bag Packages (Items 1–3 — 25 kg bultos)**: Client feedback (`docs/feedback-01/`, 2026-12-17) clarified that `BOL-NEG-25`, `BOL-DOR-25`, and `BOL-NAT-25` are sold in **packages (paquetes)**, not rolls, so the roll cutouts in `docs/material/fotos-nuevas/` (`BolsaNegraBasura.png`, `BolsaDorada.png`, `BolsaNatural.png`) were removed from `productos.html` and replaced with explicit *"Fotografía pendiente de entrega"* placeholders until the client provides package photos or physical samples.
- [x] **Rollo Tubular (Item 6)**: Supplied in `docs/material/fotos-nuevas/RolloTubular.png`.
- [ ] **Sustentabilidad Cover Replacement Photo**: Per 2026-12-17 feedback, `planta-paneles-solares.jpg` moved to the **Inicio** Hero (`index.html`), and is temporarily retained in `sustentabilidad.html` until a dedicated plant/circular-economy or product lineup photo is supplied/chosen.
- [ ] **Plant & Machinery**: Exterior/interior of manufacturing plant, extrusion/conversion lines, pelletized recycled resin, quality inspection, and dispatch.
- [ ] **Team & Hospitality Context**: Team portraits and real application photos (hotel housekeeping, warehouse, industrial use).
- [ ] **Light/Reversed Polietisur Logo** (optional): White-text SVG/PNG variant if dark hero or dark footer placement is desired.

## Generated Editorial Watermark Assets (`prototype/assets/images/`)

Created for the **"Sectores que atendemos"** (`#sectores`) cards using `core/cover`-compatible decorative `<img>` layers (`alt="" aria-hidden="true"`). Intended to be swapped with real Yucatán client photography in Phase 2 / WordPress Media Library when supplied:

| File | Dimensions | Size | Target Sector Card |
|------|------------|------|--------------------|
| `sector-hoteleria.jpg` | `800×600` (JPEG) | ~90 KB | Hotelería y servicios (housekeeping cart & folded linens) |
| `sector-comercios.jpg` | `800×600` (JPEG) | ~117 KB | Comercios y empresas (retail supply shelving & packing table) |
| `sector-industria.jpg` | `800×600` (JPEG) | ~109 KB | Industria y construcción (structural steel & protective polyethylene sheeting) |
| `sector-distribuidores.jpg` | `800×600` (JPEG) | ~160 KB | Distribuidores y mayoristas (wholesale racking & wrapped film rolls) |

## Generated Editorial Hero Cross-Fade Assets (`prototype/assets/images/` — Deactivated 2026-12-17)

Created originally for the Home hero (`pol-hero`, `1200×1000` `6:5`); **deactivated in `prototype/index.html` on 2026-12-17** per client feedback requesting the real solar panel array photo (`planta-paneles-solares.jpg`) in the Home Hero instead of market scenes. Files remain unused in `prototype/assets/images/` as reversible backups:

| File | Dimensions | Size | Hero Slide & Context |
|------|------------|------|----------------------|
| `hero-hoteleria.webp` / `.jpg` | `1200×1000` | ~68 KB / ~140 KB | Slide 0 (LCP): Yucatán boutique hotel housekeeper with candid mid-rounds stance and natural modest smile resting one hand on towel cart and carrying opaque black `60×90` Súper Rollito bag at her side in lived-in corridor |
| `hero-cocina.webp` / `.jpg` | `1200×1000` | ~76 KB / ~150 KB | Slide 1: Yucatán commercial kitchen staff facing camera while fitting fresh opaque black `90×120` Súper Rollito bag into stainless bin in active kitchen |
| `hero-almacen.webp` / `.jpg` | `1200×1000` | ~70 KB / ~139 KB | Slide 2: Yucatán operations coordinator inspecting unbranded black/amber bag rolls and wrapped bulk packs in warehouse |

## Optimized Product Catalog Cutouts (`prototype/assets/images/`)

Trimmed (4% padding), resized, and exported with alpha transparency from `docs/material/fotos-nuevas/`:

| File | Dimensions | Size | Target Product / Slot |
|------|------------|------|-----------------------|
| `producto-bolsa-negra.webp` / `.png` | `591×800` | ~45 KB / ~372 KB | **Inactive (2026-12-17)**: depicts rolls; `BOL-NEG-25` now uses a pending package placeholder |
| `producto-bolsa-dorada.webp` / `.png` | `596×800` | ~24 KB / ~312 KB | **Inactive (2026-12-17)**: depicts rolls; `BOL-DOR-25` now uses a pending package placeholder |
| `producto-bolsa-natural.webp` / `.png` | `634×800` | ~19 KB / ~252 KB | **Inactive (2026-12-17)**: depicts rolls; `BOL-NAT-25` now uses a pending package placeholder |
| `producto-rollo-tubular.webp` / `.png` | `800×460` | ~17 KB / ~127 KB | Catalog Item 6 (`ROL-TUB-50` — Rollo tubular) |
| `rollito-60x90-duo.webp` / `.png` | `763×900` | ~111 KB / ~885 KB | Súper Rollito spotlight (`index.html`) & `60×90` switcher (`super-rollito.html`) |
| `rollito-90x120-duo.webp` / `.png` | `515×900` | ~82 KB / ~591 KB | Súper Rollito `90×120` switcher (`super-rollito.html`) |

## Feedback Round 2 Updated & Retouched Assets (`prototype/assets/images/`, 2026-12-29)

| File | Dimensions | Size | Source & Notes |
|------|------------|------|----------------|
| `planta-paneles-solares.jpg` | `797×338` | ~102 KB | Straightened (`-15°` clockwise) and tightly cropped from immutable `docs/material/WhatsApp Image 2026-12-02 at 10.53.24.jpeg` to exclude both neighboring lots marked in blue ovals in `docs/feedback-02/cambios.pdf` page 1 (upper-right brown shed/trees and lower-right white corrugated-roof building/yard). Used in `index.html` Hero and `sustentabilidad.html` cover. |
| `super-rollito-sello-estrella.webp` / `.jpg` | `960×720` (`4:3`) | ~26 KB / ~60 KB | Extracted from `docs/feedback-02/cambios.pdf` page 6 (`xref=30`, `917×1223`) and retouched to remove black letterbox bars, yellow triangle banners, promotional text, and hand while preserving the real 6-fold black LDPE star-seal geometry on a clean `#f8fafc` studio sweep. Used in `super-rollito.html` (`#starseal-title`). |
