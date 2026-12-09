#!/bin/bash
# Deploys wordpress/mu-plugins/turning-point-seo.php to the live site without a broken moment.
# Uploading a big PHP file in place lets visitors load it half-written for a few seconds, and
# WordPress shows a blank white page. So the code goes up under a new name first
# (tph-assets/tph-core-<hash>.php), then a tiny loader that points at it replaces
# turning-point-seo.php in one small write.
# usage: deploy-seo.sh <uploader script: up.sh LOCAL REMOTE>
set -e
UP="$1"; cd "$(dirname "$0")/../wordpress/mu-plugins"
php -l turning-point-seo.php >/dev/null
H=$(sha1sum turning-point-seo.php | cut -c1-10)
TMP=$(mktemp -d)
cp turning-point-seo.php "$TMP/tph-core-$H.php"
J=$(sha1sum tph-assets/tph-form.js | cut -c1-10)
cp tph-assets/tph-form.js "$TMP/tph-form-$J.js"
cat > "$TMP/loader.php" <<PHP
<?php
/**
 * Plugin Name: Turning Point Homes - SEO fixes and lead form
 * Description: Loads tph-assets/tph-core-$H.php (the code from turning-point-seo.php in the repo).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'TPH_MU_DIR', __DIR__ );
define( 'TPH_FORM_JS', 'tph-form-$J.js' );
if ( is_readable( __DIR__ . '/tph-assets/tph-core-$H.php' ) ) {
	require __DIR__ . '/tph-assets/tph-core-$H.php';
}
PHP
php -l "$TMP/loader.php" >/dev/null
bash "$UP" "$TMP/tph-form-$J.js" "wp-content/mu-plugins/tph-assets/tph-form-$J.js"
bash "$UP" "$TMP/tph-core-$H.php" "wp-content/mu-plugins/tph-assets/tph-core-$H.php"
# The core must be fully on the server before the loader points at it.
code=$(curl -s -o /dev/null -w '%{http_code}' "https://investturningpoint.com/wp-content/mu-plugins/tph-assets/tph-core-$H.php")
echo "core reachable: $code (200 = uploaded; it prints nothing on its own)"
[ "$code" = "200" ] || { echo "core not uploaded, loader not switched"; exit 1; }
bash "$UP" "$TMP/loader.php" "wp-content/mu-plugins/turning-point-seo.php"
echo "deployed tph-core-$H.php"
