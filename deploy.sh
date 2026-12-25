#!/bin/bash

##
## deploy.sh — HIMASIKOM Profile Website Deployment Script (PHP 8.3+)
## Usage: bash deploy.sh [--skip-migrate] [--skip-npm]
##
## Run on VPS as: ssh user@yourserver "cd /var/www/himasikomapp/himasikomprofile && bash deploy.sh"
##

set -e

# ─── Config ───────────────────────────────────────────────────────────────────
APP_DIR="${APP_DIR:-/var/www/himasikomapp/himasikomprofile}"
PHP="${PHP_BIN:-$(command -v php8.3 || command -v php83 || command -v php)}"
COMPOSER="${COMPOSER_BIN:-composer}"
WEB_USER="${WEB_USER:-www-data}"

GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; NC='\033[0m'

log()  { echo -e "${GREEN}[✓]${NC} $1"; }
warn() { echo -e "${YELLOW}[!]${NC} $1"; }
err()  { echo -e "${RED}[✗]${NC} $1"; exit 1; }

SKIP_MIGRATE=false
SKIP_NPM=false
for arg in "$@"; do
    [[ "$arg" == "--skip-migrate" ]] && SKIP_MIGRATE=true
    [[ "$arg" == "--skip-npm" ]] && SKIP_NPM=true
done

# ─── Checks ───────────────────────────────────────────────────────────────────
[[ -d "$APP_DIR" ]] || err "App directory not found: $APP_DIR"
[[ -n "$PHP" ]] && command -v "$PHP" &>/dev/null || err "PHP 8.3 binary not found"
command -v git &>/dev/null || err "Git not installed"

$PHP -r 'exit(version_compare(PHP_VERSION, "8.3.0", ">=") ? 0 : 1);' \
    || err "PHP >= 8.3.0 is required (detected: $($PHP -r 'echo PHP_VERSION;'))"

cd "$APP_DIR"
log "Deploying HIMASIKOM Profile to: $APP_DIR (PHP $($PHP -r 'echo PHP_VERSION;'))"

# ─── Maintenance Mode ─────────────────────────────────────────────────────────
log "Enabling maintenance mode..."
$PHP artisan down --refresh=15 --retry=30 2>/dev/null || true

# ─── Git Pull ─────────────────────────────────────────────────────────────────
log "Pulling latest code from git..."
git pull origin main

# ─── Composer ─────────────────────────────────────────────────────────────────
log "Installing/updating composer dependencies..."
$PHP "$(command -v "$COMPOSER")" install --optimize-autoloader --no-dev --no-interaction --quiet

# ─── Environment ──────────────────────────────────────────────────────────────
[[ -f ".env" ]] || { warn ".env not found — copying from .env.example"; cp .env.example .env; $PHP artisan key:generate; }

# ─── Database ─────────────────────────────────────────────────────────────────
if [[ "$SKIP_MIGRATE" == false ]]; then
    log "Running database migrations..."
    $PHP artisan migrate --force --no-interaction
else
    warn "Skipping migrations (--skip-migrate)"
fi

# ─── Clear Caches ─────────────────────────────────────────────────────────────
log "Clearing application caches..."
$PHP artisan cache:clear
$PHP artisan config:clear
$PHP artisan route:clear
$PHP artisan view:clear

# ─── Re-cache for Production ──────────────────────────────────────────────────
log "Optimizing for production..."
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache
$PHP artisan event:cache

# ─── Storage Link ─────────────────────────────────────────────────────────────
log "Creating storage symlink..."
$PHP artisan storage:link 2>/dev/null || warn "Storage link already exists"

# ─── Permissions ──────────────────────────────────────────────────────────────
log "Setting file permissions..."
chown -R "$WEB_USER:$WEB_USER" storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
find storage -type f -exec chmod 664 {} \;

# ─── Restart Services ─────────────────────────────────────────────────────────
log "Reloading PHP 8.3-FPM..."
systemctl reload php8.3-fpm 2>/dev/null \
    || systemctl reload php-fpm83 2>/dev/null \
    || systemctl reload php-fpm 2>/dev/null \
    || service php8.3-fpm reload 2>/dev/null \
    || warn "Could not reload PHP-FPM automatically"

# ─── Up ───────────────────────────────────────────────────────────────────────
log "Taking application out of maintenance mode..."
$PHP artisan up

echo ""
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo -e "${GREEN}  ✅  Deployment completed successfully! ${NC}"
echo -e "${GREEN}════════════════════════════════════════${NC}"
echo ""
echo "  App URL:  $(grep '^APP_URL=' .env | cut -d= -f2-)"
echo "  PHP:      $($PHP -v | head -1)"
echo "  At:       $(date '+%Y-%m-%d %H:%M:%S WIB')"
echo ""
