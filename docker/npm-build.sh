#!/bin/sh
# Front-end builds must not use Windows npm on \\wsl$ paths — run this from WSL instead.
set -e
cd /app
npm install --no-bin-links
node ./node_modules/vite/bin/vite.js build
echo "Built assets in public/build/"
# When the container runs as root, hand node_modules back to the host user (see HOST_UID/HOST_GID).
if [ -n "${HOST_UID:-}" ] && [ -n "${HOST_GID:-}" ]; then
  chown -R "${HOST_UID}:${HOST_GID}" /app/node_modules /app/package-lock.json 2>/dev/null || true
fi