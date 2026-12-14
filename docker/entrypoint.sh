#!/bin/sh
# Prepares the folders the site writes to, then starts Apache.
set -e
cd /var/www/html

# Folders the app saves uploads and thumbnails into (not part of the repo).
mkdir -p asset/realassetfrfr Thumbs/USERS Thumbs/CATALOG
chmod 777 asset/realassetfrfr Thumbs/USERS Thumbs/CATALOG 2>/dev/null || true

# Throwaway signing key for local development (never used in production).
if [ -n "$SIGNING_KEY_PATH" ] && [ ! -f "$SIGNING_KEY_PATH" ]; then
    mkdir -p "$(dirname "$SIGNING_KEY_PATH")"
    openssl genrsa -out "$SIGNING_KEY_PATH" 2048 2>/dev/null
    chown www-data:www-data "$SIGNING_KEY_PATH"
    chmod 600 "$SIGNING_KEY_PATH"
fi

# Default avatar images for the seeded dev admin (user id 1).
for pair in "prerender.png:1.png" "prerendersmall.png:1-small.png" "prerendersquare.png:1-square.png"; do
    src="images/${pair%%:*}"
    dst="Thumbs/USERS/${pair##*:}"
    if [ -f "$src" ] && [ ! -f "$dst" ]; then
        cp "$src" "$dst" || true
    fi
done

exec docker-php-entrypoint "$@"
