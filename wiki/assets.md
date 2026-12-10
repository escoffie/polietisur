---
title: "Visual Assets Inventory"
updated: "2026-12-10"
sources: ["docs/material/"]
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

## Missing Photography Checklist (To Request from Client)

- [ ] **Bulk Bag Products (Items 1–3)**: Photo or mockup of bulk `25 kg` bultos / loose `Bolsa para basura reciclada` (negra), `Bolsa dorada`, and `Bolsa natural`.
- [ ] **Rollo Tubular (Item 6)**: Photo of `50 kg` tubular rolls (black and transparent) and/or construction/industrial application shot.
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

## Generated Editorial Hero Cross-Fade Assets (`prototype/assets/images/`)

Created for the Home hero (`pol-hero`, `1200×1000` `6:5`) in both WebP (`-q 82`) and progressive JPEG fallbacks, featuring Yucatecan/regional personnel and opaque matte-satin black **Súper Rollito Negro** / bulk Polietisur presentations with safe margins for desktop overlays and mobile full-bleed background framing. Intended to be swapped with on-site Yucatán client photography in Phase 2 / WordPress Media Library when supplied:

| File | Dimensions | Size | Hero Slide & Context |
|------|------------|------|----------------------|
| `hero-hoteleria.webp` / `.jpg` | `1200×1000` | ~68 KB / ~140 KB | Slide 0 (LCP): Yucatán boutique hotel housekeeper with candid mid-rounds stance and natural modest smile resting one hand on towel cart and carrying opaque black `60×90` Súper Rollito bag at her side in lived-in corridor |
| `hero-cocina.webp` / `.jpg` | `1200×1000` | ~76 KB / ~150 KB | Slide 1: Yucatán commercial kitchen staff facing camera while fitting fresh opaque black `90×120` Súper Rollito bag into stainless bin in active kitchen |
| `hero-almacen.webp` / `.jpg` | `1200×1000` | ~70 KB / ~139 KB | Slide 2: Yucatán operations coordinator inspecting unbranded black/amber bag rolls and wrapped bulk packs in warehouse |
