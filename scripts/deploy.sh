#!/usr/bin/env bash
# Deploy to the live Hostinger site. Usage: bash scripts/deploy.sh "message"
# Logs in with the SSH key ~/.ssh/hostinger_ed25519 (or GST_SSH_KEY); GST_SSH_PASSWORD='...' still works as a fallback.
# Server details come from .deploy.env (git-ignored). Neither the key nor a password is ever stored in the repo.
set -euo pipefail
cd "$(dirname "$0")/.."
source .deploy.env   # GST_SSH_HOST, GST_SSH_PORT, GST_SSH_USER, GST_REMOTE_APP, GST_URL

KEY="${GST_SSH_KEY:-$HOME/.ssh/hostinger_ed25519}"; ASK=""; trap '[ -n "$ASK" ] && rm -f "$ASK" || true' EXIT
if [ -n "${GST_SSH_PASSWORD:-}" ]; then
  ASK="$(mktemp)"; printf '#!/bin/sh\necho "$GST_SSH_PASSWORD"\n' > "$ASK"; chmod +x "$ASK"
  export SSH_ASKPASS="$ASK" SSH_ASKPASS_REQUIRE=force DISPLAY=x GST_SSH_PASSWORD
  SSH=(ssh -p "$GST_SSH_PORT" -o PubkeyAuthentication=no "$GST_SSH_USER@$GST_SSH_HOST")
elif [ -f "$KEY" ]; then
  SSH=(ssh -p "$GST_SSH_PORT" -i "$KEY" -o IdentitiesOnly=yes -o BatchMode=yes "$GST_SSH_USER@$GST_SSH_HOST")
else
  echo "No SSH key at $KEY and no GST_SSH_PASSWORD set" >&2; exit 1
fi
PHP=/opt/alt/php84/usr/bin/php

echo "== build assets"; npm run build >/dev/null
if [ -n "$(git status --porcelain)" ]; then git add -A && git commit -q -m "${1:-Update site}

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>"; fi
echo "== push"; git push -q origin main
REPO_URL="$(git remote get-url origin | sed -E 's#//[^/@]+@#//#')"   # the server pulls from the same repo
echo "== upload build + pull + migrate"
tar czf - public/build | "${SSH[@]}" "set -e; cd $GST_REMOTE_APP && git remote set-url origin $REPO_URL && git pull -q && tar xzf - && $PHP \$(which composer) install --no-dev -o -n -q && $PHP artisan migrate --force && $PHP artisan images:import-seed && $PHP artisan optimize >/dev/null && (pkill -f '[l]sphp' || true) && (setsid nohup $PHP artisan source:import < /dev/null >> storage/logs/source-import.log 2>&1 &)"
echo "== live check"; curl -s -o /dev/null -w "%{http_code}\n" "$GST_URL"
