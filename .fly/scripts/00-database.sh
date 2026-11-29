#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure SQLite file exists when using default sqlite driver
if [ -z "${DB_CONNECTION:-}" ] || [ "${DB_CONNECTION}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    touch "$DB_FILE"
    chown www-data:www-data "$DB_FILE"
fi

# Run migrations
/usr/bin/php /var/www/html/artisan migrate --force --no-interaction

# Seed initial public/demo content only if users table is empty
USER_COUNT=$(/usr/bin/php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    echo (int) \Illuminate\Support\Facades\DB::table("users")->count();
} catch (\Throwable $e) {
    echo -1;
}
' 2>/dev/null || echo -1)

if [ "$USER_COUNT" = "0" ]; then
    /usr/bin/php /var/www/html/artisan db:seed --force --no-interaction
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chmod 775 /var/www/html/database
chmod 664 /var/www/html/database/database.sqlite* 2>/dev/null || true
