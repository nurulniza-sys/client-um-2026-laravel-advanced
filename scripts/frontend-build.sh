#!/usr/bin/env bash
# Build Vite assets without using Windows npm on WSL (avoids \\wsl.localhost EPERM errors).
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if command -v npm >/dev/null && npm config get prefix 2>/dev/null | grep -qi 'Program Files'; then
  echo "Note: your shell is using Windows npm. This script uses Docker Node instead."
fi

docker run --rm \
  -e "HOST_UID=$(id -u)" \
  -e "HOST_GID=$(id -g)" \
  -v "$ROOT:/app" \
  -w /app \
  node:22-bookworm-slim \
  sh /app/docker/npm-build.sh

echo "Done: public/build/"