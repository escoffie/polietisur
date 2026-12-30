#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
WP_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
ENV_FILE="${WP_DIR}/.env"
COMPOSE_FILE="${WP_DIR}/docker-compose.yml"

if [[ ! -f "${ENV_FILE}" ]]; then
  echo "Error: ${ENV_FILE} not found. Copy wp/.env.example to wp/.env first." >&2
  exit 1
fi

set -a
# shellcheck disable=SC1090
source "${ENV_FILE}"
set +a

wpcli() {
  docker compose -f "${COMPOSE_FILE}" --env-file "${ENV_FILE}" --profile cli run --rm -T \
    -e WP_CLI_PHP_ARGS="-d memory_limit=256M" \
    wpcli wp "$@"
}

echo "Waiting for WordPress files and database readiness..."
max_attempts=30
attempt=1
until docker compose -f "${COMPOSE_FILE}" --env-file "${ENV_FILE}" exec -T wordpress test -f /var/www/html/wp-config.php \
  && docker compose -f "${COMPOSE_FILE}" --env-file "${ENV_FILE}" exec -T db mysqladmin ping -h 127.0.0.1 -u"${DB_USER}" -p"${DB_PASSWORD}" --silent >/dev/null 2>&1; do
  if (( attempt >= max_attempts )); then
    echo "Error: WordPress or MySQL did not become ready in time." >&2
    exit 1
  fi
  sleep 2
  attempt=$((attempt + 1))
done

if ! wpcli core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress at ${WP_URL}..."
  wpcli core install \
    --url="${WP_URL}" \
    --title="${WP_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email
else
  echo "WordPress is already installed; enforcing baseline settings."
fi

echo "Configuring language, timezone, comments, tagline, and permalinks..."
wpcli language core install es_MX --activate >/dev/null 2>&1 || true
wpcli option update timezone_string "America/Merida"
wpcli option update default_comment_status "closed"
wpcli option update default_ping_status "closed"
wpcli option update blogdescription "Bolsas, películas plásticas y empaques flexibles en Yucatán"
wpcli rewrite structure '/%postname%/' --hard

echo "Removing bundled sample plugins if present..."
wpcli plugin delete akismet hello >/dev/null 2>&1 || true

echo "Activating blank FSE theme and polietisur-core plugin..."
wpcli theme activate polietisur-theme
wpcli plugin activate polietisur-core

echo "Bootstrapping Polietisur pages, site logo, wp_navigation menus, and settings..."
wpcli polietisur bootstrap-site

echo "Seeding Polietisur product lines and catalog..."
wpcli polietisur seed-products

echo ""
echo "Polietisur WordPress local environment ready:"
echo "  Site:     ${WP_URL}"
echo "  WP-Admin: ${WP_URL}/wp-admin (user: ${WP_ADMIN_USER})"
echo "  Mailpit:  http://localhost:${MAILPIT_UI_PORT}"
