# WordPress Phase 3 Workspace

This directory is reserved for **Phase 3** (after client approval of the static HTML/CSS/JS prototype in `../prototype/`).

## Planned Structure

```text
wp/
├── README.md
├── docker-compose.yml              # wordpress + mariadb + wp-cli
└── wp-content/
    ├── themes/
    │   └── polietisur-theme/       # Clean FSE Block Theme (theme.json, templates, parts, patterns)
    └── plugins/
        └── polietisur-core/        # Product CPT, specs meta + Block Bindings, custom blocks
```

## Strategy

- **Zero Page Builders**: Built exclusively with WordPress Full Site Editing (FSE) and Gutenberg blocks/patterns.
- **Minimal Plugins**: Keep custom domain logic in `polietisur-core` and limit third-party plugins to essential operational tooling (e.g., transactional SMTP).
- **1:1 Token & Block Parity**: `theme.json` inherits the exact `--wp--preset--*` color, typography, spacing, and layout definitions validated in `../prototype/css/tokens.css`.
- **Container Prerequisite**: `docker` is not currently installed/on `PATH` on this workstation; verify Docker Desktop or OrbStack availability before spinning up the local container stack.
