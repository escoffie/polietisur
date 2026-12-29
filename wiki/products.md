---
title: "Products & Specifications"
updated: "2026-12-29"
sources: ["docs/material/PRODUCTOS Y ESPECIFICACIONES..docx", "docs/material/ContenidoPolietisur.docx", "docs/feedback-01/ANOTACIONES PAGINA WEB.docx", "docs/feedback-01/PolietisurRetroPaguinaWeb01.pdf", "docs/feedback-02/cambios.pdf"]
status: "needs-client-input"
---

# Products & Specifications

Catalog compiled from `PRODUCTOS Y ESPECIFICACIONES..docx` (6 product lines). Phase 1–3 launches as an **informative catalog** (no prices, no online checkout), while maintaining modular metadata and action slots for future evolution.

## Product Catalog

| # | Product Name | Material | Dimensions / Variants | Pack / Weight | Primary Applications |
|---|--------------|----------|-----------------------|---------------|----------------------|
| 1 | **Bolsa negra o azul para basura reciclada** | 100% recycled LDPE, black or blue pigmented | `60x90`, `75x90`, `90x120` cm | 25 kg / bulto | Homes, businesses, offices, gardening & heavy-duty (*uso rudo*); discreet waste containment |
| 2 | **Bolsa dorada** | 100% recycled LDPE, golden translucent finish | `60x90`, `75x90`, `90x120` cm | 25 kg / bulto | Hotels & restaurants; visual content inspection in rooms/bathrooms/common areas |
| 3 | **Bolsa natural** | 100% virgin LDPE, natural transparent finish | `60x90`, `75x90`, `90x120` cm | 25 kg / bulto | Food-grade packaging, textile industry, agroindustry, laundries, hotels, warehouses & bulky items; transparent finish for visual content identification |
| 4 | **Bolsa para basura en rollo sello estrella (Súper Rollito Negro)** | 100% recycled LDPE, black pigmented, 6-seal star seal | `60x90` (20 bags/roll), `90x120` (10 bags/roll) | 20 rolls / bulto | Homes, businesses, offices; maximum tear & elongation resistance; 6-seal star seal adapts to bin bottom, distributes weight & prevents liquid leaks |
| 5 | **Bolsa dorada en rollo sello estrella oxo biodegradable (Súper Rollito Dorado)** | 100% recycled LDPE + oxo-biodegradable additives, 6-seal star seal | `60x90` (20 bags/roll), `90x120` (10 bags/roll) | 20 rolls / bulto | Hotels & restaurants; visual content inspection; maximum tear & elongation resistance; 6-seal star seal adapts to bin bottom, distributes weight & prevents liquid leaks |
| 6 | **Rollo tubular** | 100% recycled or virgin LDPE, open on 1 side (black or transparent) | Width `75 cm` (opens to `150 cm`) up to `300 cm` (opens to `600 cm`) | ~50 kg / roll | Construction moisture barrier (foundations/floors), covering materials, painting protection, privacy barriers, gardening, freight |

## Client Feedback Round 1 Rules (`docs/feedback-01/`, 2026-12-17)

1. **No overlay category tags above product photos**: Removed `.pol-product-card__tag` badges (*"Hotelería · 25 kg"*, *"Resina Virgen · 25 kg"*, *"Línea por bulto · 25 kg"*, *"Súper Rollito"*, *"Construcción e Industria"*). Only the official product name is shown in the card body.
2. **Exact official catalog titles**:
   - `Bolsa para basura en rollo sello estrella (Súper Rollito)`
   - `Bolsa dorada en rollo sello estrella oxo biodegradable (Súper Rollito)`
   - `Bolsa para basura reciclada`
   - `Bolsa dorada`
   - `Bolsa natural`
   - `Rollo tubular`
3. **25 kg products are packages, NOT rolls**: Items 1–3 (`BOL-NEG-25`, `BOL-DOR-25`, `BOL-NAT-25`) must NOT display roll photos. Until the client delivers physical samples or package photographs, `prototype/productos.html` displays explicit *"Fotografía pendiente de entrega"* placeholders stating package/bulto de 25 kg so the client can supply and upload them in WordPress.

## Client Feedback Round 2 Rules (`docs/feedback-02/cambios.pdf`, 2026-12-29)

1. **Item 1 (`BOL-NEG-25`) renamed**: Official title is now `Bolsa negra o azul para basura reciclada`, material reflects black or blue pigment (`PEBD 100% reciclado, pigmentada negro o azul`), and copy explicitly adds gardening and heavy-duty use (*jardinería y uso rudo*). Synced across `productos.html`, `contacto.html`, and `main.js` (`slugMap["bolsa-negra"]`).
2. **Item 3 (`BOL-NAT-25`) applications expanded**: Copy now covers food-grade packaging (*empaque grado alimenticio*), textile industry, agroindustry, laundries, hotels, warehouses, and transparency for identifying inner contents.
3. **Súper Rollito (`SR-NEGRO` & `SR-DORADO`) 6-seal star seal messaging**: Every Súper Rollito mention across `index.html`, `productos.html`, and `super-rollito.html` must highlight the **6 sellos en forma de estrella** that adapt to the bin bottom, distribute weight, and help contain/prevent liquid leaks.
4. **Súper Rollito Hero lead**: Highlights roll quality, maximum tear and elongation resistance (*máxima resistencia al rasgado y elongación*), 100% recycled materials, and the 6-seal star seal.
5. **Retouched star-seal photo**: Embedded flyer graphic from `cambios.pdf` page 6 was retouched into a clean 4:3 studio photograph (`super-rollito-sello-estrella.webp`/`.jpg`) and integrated into `super-rollito.html` (`#starseal-title`).

## Documented Discrepancies to Verify with Client

1. **Bolsa dorada vs. "Bolsa hotelera natural reciclada"**:
   - `ContenidoPolietisur.docx` (Pestaña 03) names *"Bolsa hotelera natural reciclada"*, whereas `PRODUCTOS Y ESPECIFICACIONES..docx` defines item 2 as **BOLSA DORADA** (100% recycled LDPE for hotels & restaurants) and item 3 as **BOLSA NATURAL** (100% virgin LDPE). Use `PRODUCTOS Y ESPECIFICACIONES..docx` as technical authority and confirm naming in Phase 2.
2. **Rollo tubular width range & color**:
   - `ContenidoPolietisur.docx` states *"Rollo negro: desde 50 cm hasta 3 m"*.
   - `PRODUCTOS Y ESPECIFICACIONES..docx` states *"Rollo tubular: desde 75 cm abre a 150 cm hasta 300 cm abre a 600 cm, pigmentado negro o transparente"*.
   - Confirm whether 50 cm is also manufactured or if 75–300 cm (150–600 cm open) is the official range.
3. **Typography error in spec sheet (Item 5)**:
   - Source `.docx` reads `90x12010 bolsas por rollo`; physical packaging label (`Rollitos690x120112026.png`) confirms `10 pzs. 90x120`.
4. **Environmental / Oxo-biodegradable claims**:
   - Per editorial note in `ContenidoPolietisur.docx`, validate technical backing/certifications for *"100% reciclado"*, *"oxo biodegradable"*, and *"energías limpias"* before final production release.

## Extensible Catalog Block Design (Future-Ready)

Every product card and product detail view in `prototype/` and WordPress must separate:
1. **Header & Visual Slot** (`img`, category badge, sub-brand tag for Súper Rollito)
2. **Specification Table / Attributes** (`Material`, `Medidas`, `Presentación / Bulto`, `Usos`)
3. **Isolated Action Slot** (`data-product-sku`, `data-product-variants`):
   - **Phase 1–3 Launch**: `Solicitar cotización` (pre-fills contact form or modal) + `Cotizar por WhatsApp`.
   - **Future Evolution**: Swappable for a persistent quote-cart drawer (`Agregar a cotización`) or WooCommerce catalog/checkout block without altering card markup.
