# AGENTS.md — Polietisur Knowledge & Engineering Schema

This repository uses the **LLM Wiki** pattern ([Karpathy gist 442a6bf555914893e9891c11519de94f](https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f)) paired with **Engram** persistent memory and a **Gutenberg-first** delivery workflow.

---

## 1. Three-Layer LLM Wiki Architecture

1. **Layer 1 — Immutable Raw Sources (`docs/material/` and `raw/`)**
   - `docs/material/` holds the initial client bundle (`.docx` copy/specs, logos, product cutouts, aerial solar-array photo).
   - `raw/` holds all subsequent incoming sources (client feedback, revised technical sheets, new photography, competitor clippings, social media audits).
   - **Rule:** Agents read from `docs/material/` and `raw/` but **never modify, rename, or delete** original source files.
2. **Layer 2 — Compiled Wiki (`wiki/`)**
   - Owned and maintained entirely by the LLM: structured, cross-linked Markdown files representing the compiled truth of the project.
   - Every content page in `wiki/` MUST include YAML frontmatter:
     ```yaml
     ---
     title: "<Page Title>"
     updated: "YYYY-MM-DD"
     sources: ["path/to/source1", "path/to/source2"]
     status: "draft | verified | needs-client-input"
     ---
     ```
   - `wiki/index.md` is the content-oriented catalog of all wiki pages with links and one-line summaries.
   - `wiki/log.md` is the chronological, append-only record of wiki operations.
3. **Layer 3 — Schema (`AGENTS.md`)**
   - Defines directory boundaries, wiki workflows, dual-memory coordination, and technical standards.

### Wiki Operations

- **Ingest**: When a new source arrives in `raw/` (or a URL/reference is audited):
  1. Read the source carefully.
  2. Create or update the relevant entity, product, asset, or architecture pages in `wiki/`.
  3. Flag any contradictions or discrepancies with existing wiki claims rather than silently overwriting.
  4. Update `wiki/index.md` with new pages or revised summaries.
  5. Append a parseable entry to `wiki/log.md`:
     `## [YYYY-MM-DD] ingest | <Short Title>`
- **Query**: Before answering domain, copy, asset, or architecture questions:
  1. Read `wiki/index.md` first, then drill into the relevant `wiki/*.md` pages.
  2. If synthesis produces durable insight (e.g., a design comparison or technical decision), file it back into `wiki/` and log `## [YYYY-MM-DD] query | <Short Title>`.
- **Lint**: Periodically audit `wiki/` for contradictions, stale `[TBD]` placeholders, orphan pages without inbound links, unverified claims, and missing cross-references. Log `## [YYYY-MM-DD] lint | <Short Title>`.

### Dual Memory Coordination (LLM Wiki + Engram)

- **`wiki/` (Git-versioned)**: Source of truth for project domain facts, brand voice, product specifications, asset inventory, sitemap/copy, reference audits, and Gutenberg mapping rules.
- **Engram (`project: polietisur`)**: Cross-session memory for architectural decisions, environment setup, debugging discoveries, user preferences, and session summaries (`mem_save`, `mem_session_summary`).
- When an architectural decision or discovery affects project design or specs, record it in **both** `wiki/` and Engram.

---

## 2. Gutenberg-First HTML/CSS/JS Contract (`prototype/` → `wp/`)

Every line of HTML, CSS, and JavaScript in `prototype/` MUST be authored so it translates cleanly into a **clean WordPress Full Site Editing (FSE) Block Theme** (`polietisur-theme`) with **minimal plugins** and zero page builders.

1. **Design Tokens (`prototype/css/tokens.css` ↔ `theme.json`)**
   - Define palette, typography, spacing, and layout widths using WordPress `theme.json` CSS custom property naming (`--wp--preset--color--*`, `--wp--preset--font-family--*`, `--wp--preset--font-size--*`, `--wp--preset--spacing--*`, `--wp--style--global--content-size`, `--wp--style--global--wide-size`).
   - Expose thin semantic aliases (`--pol-*`) mapped to those `--wp--preset--*` variables so moving to WordPress requires zero CSS refactoring.
2. **Block-Compatible Markup & Editorial Layout**
   - Structure sections using semantic containers matching native Gutenberg blocks: `wp-block-group`, `wp-block-columns`, `wp-block-cover`, `wp-block-media-text`, `wp-block-buttons`, `wp-block-details`, and clean CSS Grid/Flex cards.
   - Avoid rigid "PowerPoint slide" symmetry; favor editorial visual rhythm, clear typography hierarchy, high-contrast light backgrounds behind dark brand marks, and real plant/product photography.
   - Never rely on external CSS frameworks (no Tailwind CDN, no Bootstrap) or JS frameworks (no React/jQuery on the frontend).
3. **Lightweight Progressive JavaScript**
   - Use vanilla, passive, accessible JS (`IntersectionObserver` reveals, lightweight scroll parallax with reduced-motion fallback, accessible mobile menu/filters, form validation).
   - Design interactive behaviors to map cleanly to the WordPress Interactivity API (`data-wp-interactive`-friendly state boundaries) or small custom blocks.
4. **Extensible Product Catalog Architecture**
   - Phase 1/2 catalog is **informative only** (no prices, no checkout).
   - Product cards and spec sheets MUST keep product metadata (`data-product-sku`, `data-product-category`, `data-product-variants`) and the action bar (`Solicitar cotización` / `WhatsApp`) isolated in a dedicated slot so future evolution (quote-request cart or WooCommerce/CPT actions) drops in without reworking page layouts.

---

## 3. Language & Repository Conventions

- **Technical artifacts** (`AGENTS.md`, `README.md`, `wiki/*.md`, `wp/README.md`, code identifiers, CSS classes, comments, commit messages): **English**.
- **Website copy & UI labels** (`prototype/`, WordPress templates/content): **Neutral Mexican Spanish**, faithful to client documents unless revised in `raw/`.
- **Commits**: Conventional Commits (`feat:`, `fix:`, `docs:`, `chore:`, `refactor:`). Never include `Co-Authored-By` or AI attribution. Never run `git push` without explicit user confirmation.
- **GitHub Pages Boundary**: `.github/workflows/pages.yml` deploys **only** `./prototype` so raw `.docx` files and internal docs in `docs/material/` and `wiki/` are never published.
