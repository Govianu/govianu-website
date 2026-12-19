#!/usr/bin/env bash
# Put the plain-HTML govianu.com live in place of WordPress (run as root on the server):
#   bash /home/govianu/govianu-site/static/go-live.sh
# Safe to run again to publish an update (git pull + rebuild); WordPress is only moved aside the first time.
# Undo at any time:  bash /home/govianu/govianu-site/static/rollback.sh
set -euo pipefail

DOCROOT=/home/govianu/public_html
SRC=/home/govianu/govianu-site            # this repo, built here (outside the web folder)
THEME=$DOCROOT/wp-content/themes/govianu  # the WordPress theme checkout, used once to get the repo
MARK=/home/govianu/.wordpress-off-path    # remembers where WordPress was moved, for rollback.sh
HUB=/backup/nodejsfiles/rentmysite-app
STAMP=$(date +%Y-%m-%d-%H%M)

[ "$(id -u)" = 0 ] || { echo "Run as root"; exit 1; }
command -v node >/dev/null || { echo "node is not installed"; exit 1; }

# 1. get / update the code
if [ ! -d "$SRC/.git" ]; then
  [ -d "$THEME/.git" ] || { echo "No $SRC and no theme checkout to copy it from"; exit 1; }
  git clone -q "$THEME" "$SRC"
  git -C "$SRC" remote set-url origin "$(git -C "$THEME" remote get-url origin)"
fi
git -C "$SRC" fetch -q origin main
git -C "$SRC" reset -q --hard origin/main

# 2. build the pages
node "$SRC/static/build.js" "$SRC/site"
[ -f "$SRC/site/index.html" ] && [ -f "$SRC/site/projects/index.html" ] || { echo "Build failed - nothing changed"; exit 1; }

# 3. first run only: move WordPress out of the web folder (kept whole, so rollback.sh can bring it back)
if [ ! -s "$MARK" ]; then
  OFF=/home/govianu/wordpress-off-$STAMP
  mkdir -p "$OFF"
  cd "$DOCROOT"
  shopt -s dotglob nullglob
  for f in *; do
    case "$f" in
      .well-known|cgi-bin) continue ;;   # SSL renewal / host files stay
      wp-*|xmlrpc.php|license.txt|readme.html|.htaccess|.user.ini|php.ini|error_log|*.php|.maintenance|wordfence-waf.php) mv "$f" "$OFF/" ;;
      *) echo "kept in place (not WordPress): $f" ;;
    esac
  done
  shopt -u dotglob nullglob
  echo "$OFF" > "$MARK"
  chmod 700 "$OFF"
  echo "WordPress moved to $OFF"
fi

# 4. publish: copy the new site in (pages, assets, .htaccess); files an earlier build put there and this one dropped are removed
OWNER=$(stat -c '%U:%G' "$DOCROOT")
if [ -f "$DOCROOT/.static-files" ]; then
  (cd "$DOCROOT" && while IFS= read -r f; do [ -e "$SRC/site/$f" ] || rm -f "./$f"; done < .static-files)
fi
cp -a "$SRC/site/." "$DOCROOT/"
(cd "$SRC/site" && find . -type f | sed 's#^\./##') > "$DOCROOT/.static-files"
(cd "$SRC/site" && find . -mindepth 1 -maxdepth 1 | sed 's#^\./##') > "$DOCROOT/.static-top"
(cd "$SRC/site" && find . -mindepth 1 -print0) | (cd "$DOCROOT" && xargs -0 chown "$OWNER")
(cd "$SRC/site" && find . -mindepth 1 -type d -print0) | (cd "$DOCROOT" && xargs -0 chmod 755)
(cd "$SRC/site" && find . -type f -print0) | (cd "$DOCROOT" && xargs -0 chmod 644)
chown "$OWNER" "$DOCROOT/.static-files" "$DOCROOT/.static-top"; chmod 644 "$DOCROOT/.static-files" "$DOCROOT/.static-top"

# 5. the hub handles the website's forms: make sure it knows where to email them, then restart it
if [ -d "$HUB/.git" ]; then
  git -C "$HUB" pull -q origin main
  TO=$(grep -oP "define\('GV_EMAIL', '\K[^']+" "$SRC/functions.php")
  grep -q '^SITE_ENQUIRY_TO=' "$HUB/govianu-hub/.env" 2>/dev/null || echo "SITE_ENQUIRY_TO=$TO" >> "$HUB/govianu-hub/.env"
  pm2 restart govianu-hub >/dev/null && echo "hub restarted"
fi

# 6. check
sleep 2
for u in / /projects/ /projects/earthis/ /about-us/ /jv-property/ /wp-login.php /wp-admin/ /no-such-page/; do
  printf '%-22s %s\n' "$u" "$(curl -s -o /dev/null -w '%{http_code}' "https://govianu.com$u")"
done
printf '%-22s %s\n' "form endpoint" "$(curl -s -o /dev/null -w '%{http_code}' -X POST https://hub.govianu.com/site/enquiry)"
echo "Done. Expect 200 for pages, 403/404/410 for wp-login and wp-admin, 404 for no-such-page, 303 for the form endpoint."
