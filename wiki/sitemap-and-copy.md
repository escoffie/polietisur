---
title: "Sitemap & Editorial Copy"
updated: "2026-12-29"
sources: ["docs/material/ContenidoPolietisur.docx", "docs/material/PRODUCTOS Y ESPECIFICACIONES..docx", "docs/feedback-01/ANOTACIONES PAGINA WEB.docx", "docs/feedback-01/PolietisurRetroPaguinaWeb01.pdf", "docs/feedback-02/cambios.pdf"]
status: "verified"
---

# Sitemap & Editorial Copy

## Approved Multipage Route Map (7 Pages — Feedback Round 1, 2026-12-17)

Following client feedback (`docs/feedback-01/`, requesting dedicated pages per menu tab like `polpusa.com` and removing *"Procesos y calidad"*), the prototype and WordPress target architecture use **7 separate pages**:

| # | Prototype File | WP Route | Nav Label | Purpose |
|---|----------------|----------|-----------|---------|
| 01 | `index.html` | `/` | Inicio | B2B value proposition with aerial solar array Hero, **Súper Rollito** flagship spotlight, concise 4-card editorial summary (`Explora Polietisur`), and closing quote CTA |
| 02 | `productos.html` | `/productos` | Productos | Interactive/filterable 6-product catalog with official spec-sheet names, zero overlay tags, explicit placeholders for the 3 × 25 kg package lines, and quote/WhatsApp action slots |
| 03 | `super-rollito.html` | `/super-rollito` | Súper Rollito | Dedicated commercial landing for Súper Rollito (60×90 & 90×120 size switcher, star-seal benefits, Black vs. Golden Oxo-biodegradable, wholesale 20-roll bultos, Facebook link) |
| 04 | `sustentabilidad.html` | `/sustentabilidad` | Sustentabilidad | Circular economy, recycled resin transformation, real solar array showcase (kept temporarily alongside Home Hero pending replacement photo), verifiable commitments |
| 05 | `sectores.html` | `/sectores` | Sectores | Sector-specific solutions: Hotelería y servicios, Comercios y empresas, Industria y construcción, Distribuidores y mayoristas |
| 06 | `nosotros.html` | `/nosotros` | Nosotros | Company background in Yucatán, Mission, Vision, 6 Values |
| 07 | `contacto.html` | `/contacto` | Solicita una cotización | Authorized contact details, direct WhatsApp, 10-field quote request form with `?producto=<slug>&medida=<size>` pre-fill |

*Removed per client feedback 2026-12-17*: `/procesos-y-calidad` (*Procesos y calidad*) was dropped from navigation, footer, and page content.

## Key Copy Anchors (`ContenidoPolietisur.docx` + Feedback Round 2, 2026-12-29)

- **Hero Eyebrow**: *"Fabricación hecha en Yucatán, México"*
- **Hero H1**: *"Soluciones en empaques para tu negocio y hogar."*
- **Hero Lead**: *"Fabricamos bolsas y empaques flexibles a tu medida, aprovechando materiales 100% reciclados e impulsando procesos productivos con energías limpias."*
- **Note**: The Hero pillars strip retains `100% PEBD — Resina reciclada y virgen según aplicación` for consistency with `Bolsa natural` (virgin LDPE).
- **Primary / Secondary Hero CTAs**: `Solicita una cotización` / `Conoce nuestros productos`
- **Differentiators (5)**:
  1. Fabricación nacional con presencia en Yucatán.
  2. Aprovechamiento de materiales plásticos reciclados en productos seleccionados.
  3. Procesos productivos impulsados por energías limpias.
  4. Opciones de medidas y anchos para diferentes aplicaciones.
  5. Atención comercial para solicitudes de información y cotización.

## Quote Request Form Fields (Refactored from Pestaña 07)

1. Nombre completo (`required`)
2. Empresa o negocio
3. Correo electrónico (`required`)
4. Teléfono / WhatsApp (`required`)
5. Producto de interés (pre-selectable via query param / JS when coming from a product card)
6. Medidas y especificaciones requeridas (calibre, color, presentación)
7. Cantidad estimada
8. Frecuencia de compra (`Por definir`, `Compra única`, `Semanal`, `Quincenal`, `Mensual`)
9. Ciudad o estado de entrega
10. Mensaje adicional / requerimiento técnico

## Contact Data Checklist (Verified Publicly via Official Polietisur Facebook Page, 2026-12-04)

- `Nombre comercial`: Polietisur (confirm full legal Razón social for fiscal footer if needed)
- `Dirección`: `Calle 29 #240, Kanasín, Yucatán, C.P. 97370` (FB cover also references `Leona Vicario`)
- `Teléfono / WhatsApp`: `999 218 3842` (`tel:+529992183842` / `https://wa.me/529992183842`)
- `Correo de ventas`: `ventas@polietisur.com.mx`
- `Sitio web`: `polietisur.com.mx`
- `Horario de atención`: `[TBD]` (not listed on Facebook page)
- `Redes sociales`:
  - Official Polietisur Facebook Page: `https://www.facebook.com/profile.php?id=61596699660494&ref=1` (corporate page featuring Súper Rollito as primary visual showcase)
