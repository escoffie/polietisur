# Polietisur — Corporate Website & Súper Rollito Showcase

Corporate B2B website for **Polietisur** (polyethylene bags, plastic films, and flexible packaging manufactured in Yucatán, Mexico with recycled materials and clean energy) and its flagship commercial sub-brand **Súper Rollito**.

## Three-Phase Delivery Workflow

1. **Phase 1 — Static HTML Prototype (GitHub Pages)**: Design and validate the responsive HTML/CSS/JS prototype in `prototype/`, deployed automatically to GitHub Pages for client review and approval.
2. **Phase 2 — Client Approval & Asset Completion**: Incorporate client feedback, confirmed contact details, verified technical/environmental claims, and missing plant/product photography.
3. **Phase 3 — WordPress FSE Block Theme**: Translate approved `prototype/` templates, CSS tokens, and progressive vanilla JS 1:1 into a minimal-plugin WordPress Block Theme (`theme.json`, patterns, Block Bindings, Interactivity API) developed locally inside containers (`wp/`).

## Repository Structure

| Path | Purpose |
|------|---------|
| `AGENTS.md` | Schema and engineering rules for the LLM Wiki and Gutenberg-first architecture |
| `docs/material/` | Immutable initial client bundle (`.docx` copy/specs, logos, product & solar photos) |
| `raw/` | Immutable folder for future client feedback, clippings, and source assets |
| `wiki/` | LLM-compiled persistent knowledge base (`index.md`, `log.md`, domain & architecture pages) |
| `prototype/` | Gutenberg-aligned static HTML/CSS/JS prototype published to GitHub Pages |
| `wp/` | Phase 3 containerized WordPress setup, custom Block Theme, and core plugin |
| `.github/workflows/pages.yml` | GitHub Pages workflow publishing only `./prototype` |

## Persistent Memory Strategy

This project combines two complementary memory layers:
- **Repository LLM Wiki (`wiki/` + `AGENTS.md`)**: Version-controlled, human-readable domain knowledge, brand/product specs, asset inventory, and Gutenberg mapping decisions following the [Karpathy LLM Wiki pattern](https://gist.github.com/karpathy/442a6bf555914893e9891c11519de94f).
- **Engram (`project: polietisur`)**: Cross-session operational memory for decisions, bugfixes, discoveries, and session summaries.
