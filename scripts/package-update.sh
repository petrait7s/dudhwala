#!/usr/bin/env bash
# Build a small code-only update for a host that already runs the app (vendor, .env, uploads and logs stay as they are).
#   dudhwala-update.zip  unzip into /home/USER/dudhwala/ and overwrite, then on the server:
#                        cd ~/dudhwala/app && php artisan migrate --force && php artisan optimize:clear && php artisan optimize
# Use scripts/package-app.sh instead when composer.lock changed (new or updated packages need the vendor folder).
# Usage: scripts/package-update.sh [output.zip]
# Needs: rsync, zip
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="${1:-$ROOT/dudhwala-update.zip}"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

rsync -a \
  --exclude '/vendor' --exclude 'node_modules' --exclude '.git' --exclude '/tests' --exclude '/storage' \
  --exclude '.env' --exclude '.env.*' --exclude '.public_path' --exclude 'database/*.sqlite' \
  --exclude 'bootstrap/cache/*.php' --exclude 'public/storage' --exclude 'public/hot' \
  --exclude '.phpunit.cache' --exclude '.phpunit.result.cache' --exclude 'phpunit.xml' \
  "$ROOT/app/" "$TMP/app/"

rm -f "$OUT"
( cd "$TMP" && zip -qr "$OUT" app )
echo "Wrote $OUT ($(du -h "$OUT" | cut -f1))"
