#!/usr/bin/env bash
# Simple helper to add remote and push to GitHub.
# Usage: ./push-to-github.sh git@github.com:RAKAMATECH/heatflo_fullstack.git main

set -euo pipefail

if [ "$#" -lt 1 ]; then
  echo "Usage: $0 <remote-repo-url> [branch]"
  exit 1
fi

REMOTE_URL=$1
BRANCH=${2:-main}

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

if [ ! -d .git ]; then
  echo "No git repo found — initializing..."
  git init
fi

if git remote get-url origin >/dev/null 2>&1; then
  echo "Remote 'origin' exists. Updating URL to: $REMOTE_URL"
  git remote set-url origin "$REMOTE_URL"
else
  git remote add origin "$REMOTE_URL"
fi

git branch -M "$BRANCH" || true
echo "Pushing to $REMOTE_URL (branch: $BRANCH). You will be prompted for credentials if required."
git push -u origin "$BRANCH"

echo "Push complete. Visit: $REMOTE_URL"
