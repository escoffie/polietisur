---
title: "Gutenberg-First WordPress Architecture"
updated: "2026-12-30"
sources: ["AGENTS.md", "wiki/overview.md", "wiki/products.md", "wp/README.md", "odd/tasks/wordpress-migration.md"]
status: "verified"
---

# Gutenberg-First WordPress Architecture

## Core Principle

Build `prototype/` as a **direct architectural blueprint** for a clean WordPress **Full Site Editing (FSE) Block Theme** (`polietisur-theme`) paired with a single small domain plugin (`polietisur-core`), minimizing third-party plugins and avoiding page builders (Elementor, Divi, etc.).

## 1:1 Mapping: `prototype/` → WordPress FSE

| Prototype (`prototype/`) | WordPress Phase 3 (`wp/`) | Notes |
|--------------------------|---------------------------|-------|
| `css/tokens.css` (`--wp--preset--*`) | `polietisur-theme/theme.json` v3 (`settings.color`, `typography`, `spacing`, `layout`) | Token names match WordPress's generated CSS custom properties 1:1 |
| Page sections (`<section class="wp-block-group ...">`) | 8 Block Patterns (`patterns/*.php`) + Template Parts (`parts/header.html`, `parts/footer.html`) + 8 editorial custom blocks | Editable directly in Gutenberg Site & Page Editors with zero `core/html` |
| `products` data & spec cards | `polietisur_product` CPT + `polietisur_line` taxonomy + 13 REST-exposed meta fields via **Block Bindings API** (`polietisur/product-meta`) | Keeps product specs structured, searchable, and decoupled from layout |
| Centralized contact details | `Ajustes → Polietisur` (`options-general.php?page=polietisur-settings`) + **Block Bindings API** (`polietisur/site-settings`) | Synchronizes phone, WhatsApp, email, address, and Facebook URL site-wide |
| Navigation menus | 3 DB-backed `wp_navigation` menus (`menu-principal`, `menu-pie-navegacion`, `menu-pie-empresa`) | Managed in **Apariencia → Editor → Navegación**; Súper Rollito highlighted via `pol-nav__link--rollito` |
| Catalog category filter & Súper Rollito switcher | Dynamic blocks `polietisur/product-catalog` & `polietisur/super-rollito-showcase` | Zero jQuery, zero external JS bundles, zero build step (`index.asset.php` / `view.asset.php`) |
| Contact / Quote Form | Dynamic block `polietisur/quote-form` + `POST /wp-json/polietisur/v1/quote` | Honeypot, IP rate limit (5/10 min), CR/LF sanitization, pre-fill via `?producto=&medida=`, `wp_mail()` via env SMTP |

## Custom Gutenberg Blocks (`polietisur-core/blocks/`, 11 total)

All blocks use zero-build vanilla JS (`window.wp.element.createElement`), companion `index.asset.php` files, `save: () => null`, and live `ServerSideRender` previews in the editor:

- **Editorial blocks (8):** `hero-editorial`, `super-rollito-spotlight`, `card-grid` (`overview` / `cycle` / `values` variants), `media-benefits`, `solar-cover` (with optional `data-parallax`), `sectors-grid` (per-card media picker), `about-sections` (`hero` / `manifesto-purpose` / `social-card` variations), and `cta-band`.
- **Interactive blocks (3):** `product-catalog`, `super-rollito-showcase`, and `quote-form`.

## Minimal Plugin Budget (Implemented)

1. **`polietisur-core`** (sole active plugin; `akismet` and `hello` removed): Env-driven SMTP (`phpmailer_init` + `wp_mail_from`/`wp_mail_from_name`), `Ajustes → Polietisur` + `polietisur/site-settings` Block Bindings, `polietisur_product` CPT + `polietisur_line` taxonomy + `polietisur/product-meta` Block Bindings, default-expanded Meta Boxes preference (`core/preferences`), WP-CLI commands (`bootstrap-site`, `seed-products`), quote REST endpoint, and all 11 custom Gutenberg blocks.

## Phase 3 Local Container Environment (`wp/`)

- Running stack in `wp/docker-compose.yml` (verified via OrbStack on collision-free `284xx` ports bound to `127.0.0.1`):
  - `wordpress:7.1-php8.3-apache` (`polietisur-wordpress`, `127.0.0.1:28480:80`, WP `7.1.1`, `es_MX`, `America/Merida`, `/%postname%/`)
  - `mysql:8.0` (`polietisur-db`, `127.0.0.1:28406:3306`, persistent volume)
  - `axllent/mailpit:latest` (`polietisur-mailpit`, `127.0.0.1:28425:8025`, SMTP `1025` internal only)
  - `wpcli` profile service for reproducible `bootstrap-site` and `seed-products` commands (invoke with explicit `wp` prefix).
- Volume mounts map `wp/wp-content/themes/polietisur-theme` and `wp/wp-content/plugins/polietisur-core` directly into `/var/www/html/wp-content/...`.
