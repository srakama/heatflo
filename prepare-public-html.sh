#!/bin/bash
# Move Laravel public/ assets to public_html root (run once from project root).
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

echo "▶ Preparing public_html layout in: $ROOT"

if [ ! -d "public" ]; then
    echo "❌ public/ folder not found. Run this from the Laravel project root."
    exit 1
fi

echo "  Copying public/* → project root..."
shopt -s dotglob nullglob
for item in public/*; do
    name="$(basename "$item")"
    if [ "$name" = "index.php" ] || [ "$name" = "storage" ]; then
        continue
    fi
    if [ -e "./$name" ] && [ "$item" -ef "./$name" ]; then
        continue
    fi
    cp -R "$item" "./$name" 2>/dev/null || cp -R "$item" "./"
done

echo "  Installing flat index.php..."
cp -f index.public_html.php index.php

echo "  Installing root .htaccess (with security rules)..."
cp -f htaccess.public_html .htaccess

# Ensure .env enables flat public path for asset() and storage:link
if [ -f .env ]; then
    if grep -q '^PUBLIC_AT_DOCUMENT_ROOT=' .env; then
        sed -i 's/^PUBLIC_AT_DOCUMENT_ROOT=.*/PUBLIC_AT_DOCUMENT_ROOT=true/' .env
    else
        echo "PUBLIC_AT_DOCUMENT_ROOT=true" >> .env
    fi
else
    echo "  (Tip: after creating .env, set PUBLIC_AT_DOCUMENT_ROOT=true)"
fi

echo "✓ public_html layout ready."
echo "  You can remove the empty public/ folder later if you want (optional)."
