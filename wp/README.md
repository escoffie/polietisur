# WordPress Phase 3 Workspace

Local containerized WordPress Full Site Editing (FSE) workspace for **Polietisur**.

## Current Status

- **Step 1 (done):** Docker Compose stack on dedicated `284xx` ports, blank `polietisur-theme` FSE skeleton, minimal `polietisur-core` plugin skeleton with env-based SMTP (`Mailpit`), and idempotent WP-CLI bootstrap script.
- **Step 2 (done):** Full `theme.json` v3 design tokens (`tokens.css` parity), Gutenberg block styles (`is-style-pol-*`), shared frontend/editor `assets/css/theme.css`, progressive `assets/js/motion.js`, editable `header`/`footer` patterns, and FSE templates (`front-page`, `page`, `page-with-title`, `single-polietisur_product`, `index`, `404`).
- **Step 2.5 (done):** 7 starter pages (`inicio` as static front page), native `site_logo`, 3 DB-backed `wp_navigation` menus (`menu-principal`, `menu-pie-navegacion`, `menu-pie-empresa`) editable in **Apariencia → Editor → Navegación**, structural `lock` on header/footer containers, and centralized contact settings in **Ajustes → Polietisur** synced via the **Block Bindings API** (`polietisur/site-settings`).
- **Step 3 (done):** `polietisur_product` CPT (`/producto/<slug>/`), `polietisur_line` taxonomy, structured spec meta + meta box + admin list columns, `polietisur/product-meta` Block Bindings source, single product FSE template, and idempotent `wp polietisur seed-products` (6 products, 3 lines, 3 seeded photos). Also removed orphan `navigation` menu and widened long inputs in **Ajustes → Polietisur**.
- **Step 4 (done):** 3 custom Gutenberg blocks with live `ServerSideRender` previews and zero build step (`polietisur/product-catalog`, `polietisur/super-rollito-showcase`, `polietisur/quote-form`), REST quote endpoint (`POST /wp-json/polietisur/v1/quote` with honeypot + IP rate limit + SMTP), and default-expanded Meta Boxes preference (`core/preferences` `setDefaults`) on `polietisur_product`.
- **Step 5 (done):** 8 editable Gutenberg block patterns (`polietisur/*`, zero `core/html`), 8 editorial images in `polietisur-theme/assets/images/`, and all 7 site pages populated (`Inicio`, `Productos`, `Súper Rollito`, `Sustentabilidad`, `Sectores`, `Nosotros`, `Contacto`).
- **Next steps:**
  - Step 6: End-to-end visual/functional parity verification & wiki/docs update.
  - Step 6: Visual/functional parity verification and docs sync.

## Dedicated Local Ports (`127.0.0.1` only)

Configured in `wp/.env` (see `wp/.env.example`) to avoid colliding with EMTEC (`80`, `1025`, `3307`, `5173`, `8025`, `8080`), Escuela-App, Finanzas, Angular (`4200`), or Local by Flywheel (`10000–10100`):

| Service | Host Port | Container Port | Notes |
|---------|-----------|----------------|-------|
| WordPress | `28480` | `80` | `http://localhost:28480` |
| Mailpit Web UI | `28425` | `8025` | `http://localhost:28425` (SMTP `1025` stays internal) |
| MySQL 8.0 | `28406` | `3306` | Optional local DB client access |

## Quickstart

```bash
cp wp/.env.example wp/.env   # only if wp/.env does not exist
docker compose -f wp/docker-compose.yml up -d
bash wp/scripts/init-wp.sh
```

To run WP-CLI commands manually:

```bash
docker compose -f wp/docker-compose.yml --profile cli run --rm wpcli wp core version
```

## Structure

```text
wp/
├── .env.example                    # Port and local dev configuration template
├── docker-compose.yml              # wordpress + mysql 8.0 + mailpit + wp-cli profile
├── scripts/
│   └── init-wp.sh                  # Idempotent WP install, es_MX, cleanup, activation
└── wp-content/
    ├── themes/
    │   └── polietisur-theme/       # Blank FSE Block Theme (theme.json, parts, templates)
    └── plugins/
        └── polietisur-core/        # Env-driven SMTP; future CPT, meta & custom blocks
```

## Strategy

- **Zero Page Builders**: WordPress Full Site Editing (FSE) with native and minimal custom Gutenberg blocks.
- **Minimal Plugins**: Domain logic lives in `polietisur-core`; no bundled clutter plugins (`akismet`, `hello`).
- **1:1 Token & Block Parity**: `theme.json` will mirror the `--wp--preset--*` definitions from `../prototype/css/tokens.css`.
