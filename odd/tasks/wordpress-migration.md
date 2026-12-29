# WordPress FSE Migration — Polietisur

Incremental migration of the approved Polietisur static prototype (`prototype/`) into a custom Gutenberg-first WordPress Full Site Editing (FSE) theme (`polietisur-theme`) and minimal domain plugin (`polietisur-core`).
Note: Working tree contains pre-existing uncommitted `feedback-02` changes in `prototype/`, `docs/feedback-02/`, and `wiki/`; leave them untouched.

## Specs

- `S1`: Local containerized WordPress stack using ports unlikely to collide with EMTEC, Escuela-App, Finanzas, or Local by Flywheel (`WP_PORT=28480`, `MAILPIT_UI_PORT=28425`, `DB_PORT=28406`, bound to `127.0.0.1`; Mailpit SMTP kept internal on `mailpit:1025`).
- `S2`: Start from a blank FSE Block Theme (`polietisur-theme`) with minimal plugins (`polietisur-core` only; zero page builders).
- `S3`: Easy section content management using native or custom Gutenberg blocks.
- `S4`: Custom Post Type (`polietisur_product`) for products with structured specs and taxonomy.
- `S5`: Incremental step-by-step delivery ("pasito a pasito").

## Tasks

- [x] `T1` (`S1`, `S2`, `S5`) — Docker stack (`284xx` ports), blank `polietisur-theme` & `polietisur-core` skeletons, idempotent WP-CLI init script, Mailpit smoke test | route: inline | evidence: WP `7.1.1` (`es_MX`, `America/Merida`, `/%postname%/`), HTTP `200` on `127.0.0.1:28480` and `127.0.0.1:28425`, `polietisur-theme` `0.1.0` active, only `polietisur-core` `0.1.0` active, `wp_mail()` → Mailpit `bool(true)` verified (`total: 1` then cleared)
- [x] `T2` (`S2`, `S3`) — Design System (`theme.json` from `tokens.css`), FSE templates/parts (`header`, `footer`), editor+frontend CSS & lightweight motion JS | route: inline | evidence: `theme.json` valid JSON, PHP lint clean on `functions.php` + `patterns/*.php`, HTTP `200` on `/` and all 3 assets (`theme.css`, `motion.js`, `logo-polietisur.png`), `--wp--preset--*` vars + `pol-nav__link--rollito` + footer address rendered, `/pagina-inexistente-test` returned HTTP `404` with `Página no encontrada`, no `debug.log`
- [x] `T2.5` (`S2`, `S3`, `S5`) — 7 starter pages (`inicio` as static front page), cleanup of sample WP content, native `site_logo`, 3 DB-backed `wp_navigation` menus, structural `lock` on header/footer, and `Ajustes → Polietisur` with `polietisur/site-settings` Block Bindings API | route: inline | evidence: PHP lint clean, `wp polietisur bootstrap-site` ran twice idempotently (7 pages IDs `7–13`, single attachment `14` Logo Polietisur, 3 menus IDs `15–17`, `show_on_front=page`, `page_on_front=7`), HTTP `200` on all 7 URLs (`/` via `localhost:28480`), `/productos/` renders `current-menu-item` + `wp-block-site-logo`, live Block Bindings round-trip `999 000 1234` → `999 218 3842` verified, no `debug.log`
- [x] `T3` (`S2`, `S4`) — `polietisur-core` CPT `polietisur_product`, taxonomy `polietisur_line`, structured meta + Gutenberg sidebar/metabox, idempotent WP-CLI seed of 6 products & media | route: inline | evidence: orphan `navigation` menu deleted (3 menus remain), `large-text` added to long settings inputs, PHP lint clean on 8 files, `wp polietisur seed-products` ran twice idempotently (6 products IDs `18, 20, 22, 23, 24, 25` in order `10..60`; 3 terms `super-rollito:2`, `bolsas-granel:3`, `pelicula-industrial:1`; 4 attachments total; 25 kg lines `thumb=NONE`), REST `/wp-json/wp/v2/polietisur_product` HTTP `200` (6 items + `_pol_sku`/`_pol_material`), `/producto/super-rollito-negro/` HTTP `200` with Block Bindings resolved, no `debug.log`
- [x] `T4` (`S3`, `S4`) — Minimal custom Gutenberg blocks (`product-catalog`, `super-rollito-showcase`, `quote-form` REST + `wp_mail`) + default-expanded Meta Boxes pref on `polietisur_product` | route: inline | evidence: 19 PHP files lint clean, all 3 blocks registered with `ServerSideRender` + `*.asset.php`, HTTP `200` on `/productos/`, `/super-rollito/`, `/contacto/` and all 6 block JS assets, REST quote invalid `400` / valid `200` delivered to Mailpit (`Subject: [Cotización Web] Súper Rollito Negro — Hotel Costa Sur`, `Reply-To: Laura Méndez <laura@costasur.mx>`) then cleared, no `debug.log`
- [x] `T5` (`S3`) — Editable Gutenberg Block Patterns & provisioning of the 7 site pages | route: inline | evidence: 12 PHP files lint clean, `wp_get_theme()->delete_pattern_cache()` cleared stale transient, all 8 patterns registered in `WP_Block_Patterns_Registry`, `PAGES=7 WP_HTML_PAGES=NONE`, HTTP `200` on all 7 URLs with `missing=[]`, 17 unique image URLs all HTTP `200` (`BROKEN_IMAGES: NONE`), no `debug.log`
- [ ] `T6` (`S1`–`S5`) — End-to-end visual/functional parity verification & wiki/docs update | route: pending

## Log

- `L1`: "Vamos a pasar esto a Wordpress. Si vas a usar contenedores, procura que los puertos que usen los diversos servicios sean tales que sea poco probable que otros servicios corriendo (como EMTEC, Escuela-App, Finanzas o sitios levantados con Local by Flywheel) los requieran. Vamos pasito a pasito. El objetivo a fin de cuentas es que usando componentes de Gutenberg, ya sea nativos o propios, se pueda gestionar el contenido de las secciones fácilmente y que tengamos CPT para los productos. Vamos a partir de un theme en blanco y usar plugins mínimos."
