---
title: "Project Overview & Roadmap"
updated: "2026-12-17"
sources: ["docs/material/ContenidoPolietisur.docx", "docs/material/PRODUCTOS Y ESPECIFICACIONES..docx", "docs/feedback-01/ANOTACIONES PAGINA WEB.docx", "docs/feedback-01/PolietisurRetroPaguinaWeb01.pdf"]
status: "needs-client-input"
---

# Project Overview & Roadmap

## Business Goal
Build the corporate B2B website for **Polietisur** (Yucatán, Mexico) to present manufacturing capabilities in polyethylene bags, plastic films, and flexible packaging—highlighting recycled LDPE, clean solar energy, and circular economy—while showcasing its flagship commercial product line **Súper Rollito** and converting visits into quote requests.

## Confirmed Architectural Decisions

| Area | Decision | Rationale |
|------|----------|-----------|
| **Brand Hierarchy** | Polietisur as B2B parent brand; Súper Rollito highlighted on Home + dedicated landing page | Balances industrial B2B credibility with Súper Rollito's commercial appeal |
| **Delivery Workflow** | Phase 1: HTML/CSS/JS prototype on GitHub Pages (`prototype/`) → Client approval → Phase 3: WordPress FSE build (`wp/`) | Fast client iteration without WP deployment overhead while maintaining 1:1 Gutenberg compatibility |
| **WordPress Strategy** | Clean custom FSE Block Theme (`theme.json`), minimal plugins, Gutenberg-native blocks & patterns | Zero page-builder bloat, high performance, maintainable content |
| **Local WP Runtime** | Containerized WordPress (`wp/`) in Phase 3 | Clean, reproducible local dev environment decoupled from host PHP |
| **Catalog Scope** | Informative catalog now (specs, quote form, WhatsApp CTA, no prices); modular action slot for future quote cart / e-commerce | Matches current B2B sales process while avoiding future template rewrites |
| **Site Structure** | 7-page multipage architecture (`index`, `productos`, `super-rollito`, `sustentabilidad`, `sectores`, `nosotros`, `contacto`), styled after `polpusa.com` | Updated 2026-12-17 per client feedback (`docs/feedback-01/`); replaced single-page anchor layout and removed *"Procesos y calidad"* |
| **Persistent Memory** | Karpathy LLM Wiki (`wiki/` + `AGENTS.md`) + Engram (`project: polietisur`) | Keeps domain truth versioned in git and operational learnings across sessions |

## Delivery Phases

1. **Phase 1 — Gutenberg-Ready Static Prototype**: Build responsive pages in `prototype/` using `theme.json`-mirrored CSS tokens and vanilla JS; publish via `.github/workflows/pages.yml`.
2. **Phase 2 — Client Review & Content Closure**: Collect missing contact details, verify technical/environmental claims, resolve product discrepancies, and add missing plant/product photos.
3. **Phase 3 — Containerized WordPress Build**: Spin up local WordPress container in `wp/`, implement `polietisur-theme` + `polietisur-core` plugin, migrate approved patterns/copy, and verify parity.

## Open Questions / Missing Client Inputs

- [x] Initial public contact details extracted from official Polietisur Facebook page (`Calle 29 #240, Kanasín, Yucatán, C.P. 97370`, `999 218 3842`, `ventas@polietisur.com.mx`, `polietisur.com.mx`) — confirm final client sign-off and add business hours (`[TBD]`).
- [ ] Resolution of product discrepancies between the two `.docx` files (see [Products](products.md)).
- [ ] Verification of technical/environmental claims (solar capacity/share, oxo-biodegradable standard/certification, recycled resin percentage) per editorial note in `ContenidoPolietisur.docx`.
- [ ] Additional photography (25 kg bulk bag **package** photos/samples for `BOL-NEG-25`/`BOL-DOR-25`/`BOL-NAT-25`, Sustentabilidad cover replacement photo, plant exterior/interior, extrusion/conversion machinery, team) — see [Assets](assets.md).
- [ ] Target domain, hosting provider, and SMTP strategy for quote form delivery in WordPress.
