#!/usr/bin/env bash
# Safe repo cleanup before publishing to GitHub.
# Usage: bash REPO_CLEANUP.sh [--yes]

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

echo "Repository cleanup helper — project root: $ROOT"

if [ ! -d .git ]; then
  echo "No .git directory found. Initializing git repository..."
  git init
fi

DRY_RUN=${1:-}
CONFIRM=false
if [ "$DRY_RUN" = "--yes" ]; then
  CONFIRM=true
fi

echo "This script will:
- Ensure .gitignore contains common patterns
- Remove sensitive or large files from the index (but keep them locally)
- Create a commit 'chore: tidy repo before public push'"

if ! $CONFIRM; then
  read -p "Proceed? (type 'yes' to continue): " ans
  if [ "$ans" != "yes" ]; then
    echo "Aborting."; exit 1
  fi
fi

# Ensure .gitignore entries
cat >> .gitignore <<'EOF'
/vendor
/node_modules
/public/storage
/storage/*.key
.env
.env.*
/.idea
.vscode
EOF

echo "Updating git index (removing tracked files that should be ignored)..."
git add .gitignore || true

# Patterns to untrack
patterns=("vendor" "node_modules" "public/storage" "storage/*.key" ".env")
for p in "${patterns[@]}"; do
  if git ls-files --error-unmatch $p >/dev/null 2>&1; then
    echo "Removing tracked $p from index..."
    git rm -r --cached $p || true
  fi
done

echo "Staging and committing changes..."
git add -A
git commit -m "chore: tidy repo before public push" || echo "No changes to commit."

echo "Cleanup complete. Review the commit, then add your GitHub remote and push (see push-to-github.sh)."
