#!/usr/bin/env bash
set -eu
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

major="${NODE_MAJOR:-$(node -pe "process.versions.node.split('.')[0]")}"

if [ "$major" -lt 20 ]; then
  echo "Node $(node -v) is too old for Vite 8 — building via Docker (Node 22)…"
  exec "$ROOT/scripts/frontend-build.sh"
fi

exec node ./node_modules/vite/bin/vite.js build