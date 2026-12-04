#!/usr/bin/env bash
# Builds a deploy-ready zip (no Node needed on the server).
# Usage: scripts/build-release.sh   ->  dist/aibt-release.zip
set -euo pipefail
cd "$(dirname "$0")/.."

echo "==> Frontend build"
npm ci
npm run build

echo "==> Production PHP dependencies (staging copy)"
STAGE=$(mktemp -d)
rsync -a --exclude-from=<(cat <<'X'
.git
node_modules
vendor
tests
dist
.env
.env.*
storage/logs/*
storage/framework/cache/data/*
storage/framework/sessions/*
storage/framework/views/*
database/*.sqlite
public/hot
public/storage
docker
Dockerfile
docker-compose*.yml
X
) ./ "$STAGE/"
mkdir -p "$STAGE/storage/framework/"{cache/data,sessions,views} "$STAGE/storage/logs" "$STAGE/storage/app/public"
cp .env.example "$STAGE/.env.example"
(cd "$STAGE" && composer install --no-dev -o --no-interaction --no-scripts)

echo "==> Zip"
mkdir -p dist
rm -f dist/aibt-release.zip
(cd "$STAGE" && zip -qr "$OLDPWD/dist/aibt-release.zip" . -x '.git/*')
rm -rf "$STAGE"
echo "Done: dist/aibt-release.zip ($(du -h dist/aibt-release.zip | cut -f1))"
