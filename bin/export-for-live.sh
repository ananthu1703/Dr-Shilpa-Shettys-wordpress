#!/bin/bash
# Packages the local site for upload to the live server.
#
# Usage: bin/export-for-live.sh yourdomain.com
#
# Creates three files in dist/:
#   site.zip       WordPress files with the fresh wp-config.php (no logs or caches)
#   database.sql   Database with every localhost address changed to https://yourdomain.com
#   wp-config.php  Fresh config with new security keys; fill in the 3 database values on the server
#
# The local site and database are not changed.
#
# Author: Ananthakrishnan A <ananthakrishnan.ajayan@gmail.com>

set -euo pipefail

domain="${1:-}"
domain="${domain#http://}"
domain="${domain#https://}"
domain="${domain%/}"

if [ -z "$domain" ]; then
	echo "Usage: bin/export-for-live.sh yourdomain.com" >&2
	exit 1
fi

cd "$(dirname "$0")/.."

php=/opt/homebrew/opt/php/bin/php
wp="$php bin/wp --path=public"
dist=dist

rm -rf "$dist"
mkdir -p "$dist"

echo "Exporting database for https://$domain ..."
$wp search-replace 'http://localhost:8080' "https://$domain" --all-tables-with-prefix --precise --quiet --export="$dist/database.sql"
# Drop Wordfence's cached local server address so it looks it up again on the live server.
echo "DELETE FROM \`dssdc_wfconfig\` WHERE \`name\` = 'serverDNS';" >> "$dist/database.sql"

echo "Packing files ..."
(
	cd public
	zip -rq "../$dist/site.zip" . \
		-x 'wp-config.php' '.htaccess' '.htaccess.bk' \
		'wp-content/debug.log' 'wp-content/wflogs/*' 'wp-content/litespeed/*' \
		'wp-content/updraft/*' 'wp-content/upgrade/*' '*.DS_Store'
)

echo "Writing wp-config.php ..."
$php -r '
$keys = "";
foreach ( array( "AUTH_KEY", "SECURE_AUTH_KEY", "LOGGED_IN_KEY", "NONCE_KEY", "AUTH_SALT", "SECURE_AUTH_SALT", "LOGGED_IN_SALT", "NONCE_SALT" ) as $name ) {
	$keys .= sprintf( "define( %-20s %s );\n", var_export( $name, true ) . ",", var_export( bin2hex( random_bytes( 32 ) ), true ) );
}
echo "<?php
/**
 * Live server configuration. Fill in the three database values from Hostinger.
 */

define( \"DB_NAME\", \"PUT_DATABASE_NAME_HERE\" );
define( \"DB_USER\", \"PUT_DATABASE_USER_HERE\" );
define( \"DB_PASSWORD\", \"PUT_DATABASE_PASSWORD_HERE\" );
define( \"DB_HOST\", \"localhost\" );
define( \"DB_CHARSET\", \"utf8mb4\" );
define( \"DB_COLLATE\", \"\" );

" . $keys . "
\$table_prefix = \"dssdc_\";

define( \"WP_DEBUG\", false );
define( \"WP_ENVIRONMENT_TYPE\", \"production\" );
define( \"DISALLOW_FILE_EDIT\", true );

if ( ! defined( \"ABSPATH\" ) ) {
	define( \"ABSPATH\", __DIR__ . \"/\" );
}

require_once ABSPATH . \"wp-settings.php\";
";
' > "$dist/wp-config.php"
(cd "$dist" && zip -q site.zip wp-config.php)

echo
echo "Done. Upload these from $(pwd)/$dist:"
ls -lh "$dist" | tail -n +2
