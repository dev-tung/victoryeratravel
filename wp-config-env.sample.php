<?php
/**
 * Per-environment configuration template.
 *
 * ON PRODUCTION: copy this file to wp-config-env.php (same folder) and fill
 * in the real values below. wp-config-env.php is listed in .gitignore, so
 * git pulls / deployments will NEVER overwrite it.
 *
 * Do NOT put real credentials in this sample file â€” it is committed to git.
 */

define( 'DB_NAME', 'mtapdhmghosting_victoryeratravel' );
define( 'DB_USER', 'your-db-user' );
define( 'DB_PASSWORD', 'your-db-password' );
define( 'DB_HOST', 'localhost' );

define( 'WP_HOME', 'https://victoryeratravel.com' );
define( 'WP_SITEURL', 'https://victoryeratravel.com' );

/** Enable page caching on production (used by W3 Total Cache). */
define( 'WP_CACHE', true );
