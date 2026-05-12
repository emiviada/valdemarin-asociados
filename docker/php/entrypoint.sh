#!/bin/bash
set -e

# parameters.yml is injected via Docker volume mount (docker/parameters.yml).

# ── Open app_dev.php to all IPs (Docker bridge is never 127.0.0.1) ──────────
# The IP restriction block has been removed directly from web/app_dev.php.

# ── 3. composer install ───────────────────────────────────────────────────────
# Use --no-scripts because the old sensio/distribution-bundle ScriptHandler
# expects Composer 1.x CommandEvent objects, which Composer 2.x no longer passes.
echo "==> Running composer install..."
cd /var/www/html
SYMFONY_ENV=dev composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# ── 3b. Bootstrap cache (replaces ScriptHandler::buildBootstrap) ──────────────
echo "==> Building bootstrap cache..."
php vendor/sensio/distribution-bundle/Sensio/Bundle/DistributionBundle/Resources/bin/build_bootstrap.php app vendor

# ── 3c. Clear Symfony cache ───────────────────────────────────────────────────
echo "==> Clearing Symfony cache..."
SYMFONY_ENV=dev php app/console cache:clear --no-debug || true

# ── 3d. Install assets ────────────────────────────────────────────────────────
echo "==> Installing assets..."
SYMFONY_ENV=dev php app/console assets:install --symlink web || true

# ── 3e. Create DB schema (safe: skips if tables already exist) ────────────────
echo "==> Creating database schema (if needed)..."
SYMFONY_ENV=dev php app/console doctrine:schema:update --force --env=dev 2>/dev/null || true

# ── 4. Permissions ────────────────────────────────────────────────────────────
echo "==> Setting permissions..."
mkdir -p app/cache app/logs
chmod -R 777 app/cache app/logs

# ── 5. Start Apache ───────────────────────────────────────────────────────────
echo "==> Starting Apache..."
source /etc/apache2/envvars
rm -f /var/run/apache2/apache2.pid
exec apache2 -D FOREGROUND
