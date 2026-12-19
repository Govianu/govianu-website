#!/usr/bin/env bash
# Switch govianu.com back to WordPress (run as root):  bash /home/govianu/govianu-site/static/rollback.sh
# The plain-HTML files are moved to /home/govianu/static-off-<date>; go-live.sh can put them back again later.
set -euo pipefail
DOCROOT=/home/govianu/public_html
MARK=/home/govianu/.wordpress-off-path
[ "$(id -u)" = 0 ] || { echo "Run as root"; exit 1; }
OFF=$(cat "$MARK" 2>/dev/null || true)
[ -n "$OFF" ] && [ -d "$OFF/wp-includes" ] || { echo "No WordPress backup found (looked in: ${OFF:-nothing recorded})"; exit 1; }

AWAY=/home/govianu/static-off-$(date +%Y-%m-%d-%H%M)
mkdir -p "$AWAY"
if [ -f "$DOCROOT/.static-top" ]; then
  # move away only what the static site put there (its top-level files and folders)
  while IFS= read -r f; do [ -n "$f" ] && [ -e "$DOCROOT/$f" ] && mv "$DOCROOT/$f" "$AWAY/"; done < "$DOCROOT/.static-top"
  mv "$DOCROOT/.static-top" "$DOCROOT/.static-files" "$AWAY/" 2>/dev/null || true
fi

shopt -s dotglob nullglob
for f in "$OFF"/*; do
  n=$(basename "$f")
  if [ -e "$DOCROOT/$n" ]; then echo "already there, left in backup: $n"; else mv "$f" "$DOCROOT/"; fi
done
shopt -u dotglob nullglob
rmdir "$OFF" 2>/dev/null || true
: > "$MARK"
echo "WordPress is back. Static files moved to $AWAY"
for u in / /projects/ /wp-login.php; do printf '%-16s %s\n' "$u" "$(curl -s -o /dev/null -w '%{http_code}' "https://govianu.com$u")"; done
