---
title: "Gutenberg-First WordPress Architecture"
updated: "2026-12-04"
sources: ["AGENTS.md", "wiki/overview.md", "wiki/products.md"]
status: "draft"
---

# Gutenberg-First WordPress Architecture

## Core Principle

Build `prototype/` as a **direct architectural blueprint** for a clean WordPress **Full Site Editing (FSE) Block Theme** (`polietisur-theme`) paired with a single small domain plugin (`polietisur-core`), minimizing third-party plugins and avoiding page builders (Elementor, Divi, etc.).

## 1:1 Mapping: `prototype/` → WordPress FSE

| Prototype (`prototype/`) | WordPress Phase 3 (`wp/`) | Notes |
|--------------------------|---------------------------|-------|
| `css/tokens.css` (`--wp--preset--*`) | `theme.json` (`settings.color`, `typography`, `spacing`, `layout`) | Token names match WordPress's generated CSS custom properties 1:1 |
| Page sections (`<section class="wp-block-group ...">`) | Block Patterns (`patterns/*.php`) + Template Parts (`parts/header.html`, `parts/footer.html`) | Editable directly in Gutenberg Site & Page Editors |
| `products` data & spec cards | `polietisur_product` CPT + `polietisur_line` taxonomy + post meta via **Block Bindings API** | Keeps product specs structured, searchable, and decoupled from layout |
| Catalog category filter & quote pre-fill JS | **WordPress Interactivity API** (`data-wp-interactive`) or scoped dynamic block | Zero jQuery, zero external JS bundles |
| Product card CTA slot (`Solicitar cotización` / WhatsApp) | Template part / inner block slot | Ready to swap in a future quote-cart or WooCommerce action block |
| Contact / Quote Form | Custom lightweight REST/nonce form block (or minimal form plugin + SMTP) | Protected against spam; supports pre-selected product/measures |

## Minimal Plugin Budget (Target)

1. **`polietisur-core`** (custom plugin): Registers `polietisur_product` CPT, structured spec meta (`material`, `dimensions`, `pack_qty`, `sub_brand`, `applications`), Block Bindings source, and any bespoke interactive blocks (e.g., Catalog Filter / Quote Form block).
2. **SMTP / Mail delivery** (lightweight WP Mail SMTP or custom `phpmailer_init` config via env vars) so quote submissions deliver reliably.
3. **SEO** (optional lightweight metadata plugin or native theme meta tags) + security/cache handled cleanly at server/container level.

## Phase 3 Local Container Environment (`wp/`)

- Planned stack in `wp/docker-compose.yml`:
  - `wordpress` (official PHP-FPM/Apache image, WP 6.7+)
  - `mariadb` (persistent volume in `wp/db-data/`, gitignored)
  - `wpcli` service for reproducible setup, plugin activation, and pattern import
- Volume mounts map `wp/themes/polietisur-theme` and `wp/plugins/polietisur-core` directly into `/var/www/html/wp-content/...`.
- **Environment Check (2026-12-04)**: `docker` is not currently available on `PATH` in this workstation; install/start Docker Desktop or OrbStack before starting Phase 3.
