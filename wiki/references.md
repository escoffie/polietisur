---
title: "References & Design Patterns"
updated: "2026-12-04"
sources: ["https://plademo.com.mx/inicio", "https://rybisa.mx", "https://plasticosbeda.com", "https://progrupack.mx", "https://www.facebook.com/profile.php?id=61596699660494&ref=1", "Engram Grupo AES #42/#43/#44"]
status: "draft"
---

# References & Design Patterns

## Reference Websites Audit (2026-12-04)

| Site | Stack Observed | Strengths & Patterns to Borrow | What to Avoid |
|------|----------------|--------------------------------|---------------|
| `https://plademo.com.mx/inicio` | Custom/non-WP | Strong industrial B2B hero (*"Soluciones de empaque flexible para industria y comercio"*), *"Nuestra Planta"* section, clear custom-development CTA | — |
| `https://rybisa.mx` | WordPress (no Elementor, no WooCommerce) | Clean custom-WP corporate positioning (*"Soluciones en empaque y embalaje industrial"*), experience/trust framing | — |
| `https://plasticosbeda.com` | WordPress + Elementor | Clear visual product-category cards across hospitality, retail, and industrial applications | Heavy Elementor DOM/plugin footprint (we use native Gutenberg instead) |
| `https://progrupack.mx` | WordPress + WooCommerce | Direct B2B quote focus (*"¡Cotiza hoy!"*), clear manufacturer identity | Unnecessary WooCommerce overhead for an informative Phase 1–3 catalog |

## Súper Rollito Social Reference

- **Facebook Page**: `https://www.facebook.com/profile.php?id=61596699660494&ref=1`
- **Status**: Pending manual/browser inspection for additional product photos, promotional copy, or distribution claims.

## Reusable Patterns from Grupo AES (Engram `#42`, `#43`, `#44`)

1. **Dynamic Editorial Layout over Slide Symmetry (`#43`)**: Break out of rigid 3-column PowerPoint-like boxes; combine asymmetric media-text bands, clear visual hierarchy, and subtle hover elevation on capability/differentiator cards.
2. **Lightweight Passive Parallax (`#43`)**: Subtle vertical scroll transform on plant/solar banner images using passive scroll listeners (or CSS `prefers-reduced-motion` guarded), avoiding heavy third-party animation libraries.
3. **High-Contrast Light Surfaces for Dark Logos (`#42`)**: Polietisur's dark wordmark + gear/leaf/drop mark sits on clean light/pastel surfaces so contrast stays sharp without distorting brand colors.
4. **Unified Contact Endpoints (`#44`)**: Centralize phone, WhatsApp, and email links so updating a single token/partial updates every header, footer, CTA button, and `tel:`/`wa.me` link consistently.
