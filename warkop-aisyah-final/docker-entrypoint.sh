#!/usr/bin/env sh
set -eu

mkdir -p /tmp/framework/views \
         /tmp/framework/cache/data \
         /tmp/framework/sessions \
         /app/storage/framework/cache/data \
         /app/storage/framework/sessions \
         /app/storage/framework/views \
         /app/storage/logs \
         /app/storage/app/public/products \
         /app/bootstrap/cache 2>/dev/null || true

if [ -z "${APP_KEY:-}" ]; then
    SEED_SOURCE="${VERCEL_PROJECT_ID:-}${VERCEL_GIT_REPO_ID:-}${VERCEL_URL:-warkop-aisyah-fallback}"
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", $argv[1], true));' "$SEED_SOURCE")"
    echo "[WARN] APP_KEY is not set in Vercel Environment Variables. Using derived fallback key; set APP_KEY explicitly in Vercel Environment Variables for production security." >&2
fi

# Support standard Vercel / Neon / Supabase database environment variables
if [ -z "${DB_URL:-}" ]; then
    if [ -n "${DATABASE_URL:-}" ]; then
        export DB_URL="$DATABASE_URL"
    elif [ -n "${POSTGRES_URL:-}" ]; then
        export DB_URL="$POSTGRES_URL"
    fi
fi

# Infer DB_CONNECTION from DB_URL if DB_CONNECTION was not explicitly set
if [ -z "${DB_CONNECTION:-}" ] && [ -n "${DB_URL:-}" ]; then
    case "$DB_URL" in
        postgres://*|postgresql://*)
            export DB_CONNECTION="pgsql"
            ;;
        mysql://*)
            export DB_CONNECTION="mysql"
            ;;
        mariadb://*)
            export DB_CONNECTION="mariadb"
            ;;
    esac
fi

DB_CONN="${DB_CONNECTION:-sqlite}"

if [ "$DB_CONN" = "sqlite" ]; then
    export DB_CONNECTION="sqlite"
    # Ephemeral container SQLite is isolated per instance; use cookie sessions so CSRF & auth survive scaling/restarts.
    if [ -z "${SESSION_DRIVER:-}" ]; then
        export SESSION_DRIVER="cookie"
    fi
    if [ -z "${DB_DATABASE:-}" ]; then
        export DB_DATABASE="/tmp/database.sqlite"
    elif [ ! -f "$DB_DATABASE" ] && [ ! -w "$(dirname "$DB_DATABASE")" ]; then
        export DB_DATABASE="/tmp/database.sqlite"
    elif [ -f "$DB_DATABASE" ] && [ ! -w "$DB_DATABASE" ]; then
        export DB_DATABASE="/tmp/database.sqlite"
    fi

    if [ ! -f "$DB_DATABASE" ]; then
        if [ -f "/app/database/database.sqlite" ]; then
            cp /app/database/database.sqlite "$DB_DATABASE"
        else
            touch "$DB_DATABASE"
        fi
    fi
    echo "[WARN] Using ephemeral SQLite at $DB_DATABASE with SESSION_DRIVER=${SESSION_DRIVER}. Data will reset when Vercel recycles this container. Configure PostgreSQL/MySQL (DB_CONNECTION + DB_URL or DATABASE_URL) in Vercel Environment Variables for persistent data." >&2
fi

echo "[INFO] Preparing Laravel database (connection: ${DB_CONNECTION:-sqlite})..." >&2
php artisan migrate --force --no-interaction
php artisan app:bootstrap --no-interaction

exec "$@"
