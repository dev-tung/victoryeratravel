<?php
// TEMPORARY import verifier. Delete after use.
if ( ( $_POST['token'] ?? '' ) !== 'dbx_4b8e1f9c2a7d6e03' ) {
	http_response_code( 403 );
	exit( 'forbidden' );
}
@set_time_limit( 0 );
@ini_set( 'memory_limit', '2048M' );
header( 'Content-Type: application/json; charset=utf-8' );

$file = basename( $_POST['file'] );
$path = __DIR__ . '/backup/export/' . $file;
$db   = 'verify_' . preg_replace( '/\W/', '_', pathinfo( $file, PATHINFO_FILENAME ) );
$m    = new mysqli( 'db', 'root', 'root' );
$m->set_charset( 'utf8mb4' );
$m->query( "DROP DATABASE IF EXISTS `$db`" );
$m->query( "CREATE DATABASE `$db` CHARACTER SET utf8mb4" );
$m->select_db( $db );

$out    = array( 'file' => $file );
$errors = array();
$fh     = fopen( $path, 'r' );
$stmt   = '';
$count  = 0;
while ( ( $line = fgets( $fh ) ) !== false ) {
	if ( $stmt === '' && strncmp( $line, '--', 2 ) === 0 ) {
		continue;
	}
	$stmt .= $line;
	if ( substr( rtrim( $line, "\n" ), -1 ) === ';' ) {
		if ( ! $m->query( $stmt ) ) {
			$errors[] = $m->errno . ': ' . $m->error . ' :: ' . substr( $stmt, 0, 120 );
		}
		$stmt = '';
		$count++;
	}
}
fclose( $fh );
$out['statements']    = $count;
$out['max_stmt_note'] = 'executed one statement at a time';
$out['import_errors'] = $errors;

$tables = array();
foreach ( $m->query( 'SHOW TABLES' )->fetch_all() as $t ) {
	$tables[ $t[0] ] = (int) $m->query( "SELECT COUNT(*) FROM `{$t[0]}`" )->fetch_row()[0];
}
$out['table_count'] = count( $tables );
$out['rows']        = array_intersect_key( $tables, array_flip( array( 'wp_posts', 'wp_postmeta', 'wp_options', 'wp_users', 'wp_wc_orders' ) ) );
$out['siteurl']     = $m->query( "SELECT option_name, option_value FROM wp_options WHERE option_name IN ('siteurl','home')" )->fetch_all();

$left = array();
foreach ( $tables as $t => $n ) {
	foreach ( $m->query( "SHOW COLUMNS FROM `$t`" )->fetch_all( MYSQLI_ASSOC ) as $c ) {
		if ( preg_match( '/char|text|blob/i', $c['Type'] ) ) {
			$cnt = (int) $m->query( "SELECT COUNT(*) FROM `$t` WHERE `{$c['Field']}` LIKE '%localhost:180%'" )->fetch_row()[0];
			if ( $cnt ) {
				$left[] = "$t.{$c['Field']} = $cnt";
			}
		}
	}
}
$out['localhost_left'] = $left;

$bad = array();
foreach ( array( array( 'wp_options', 'option_name', 'option_value' ), array( 'wp_postmeta', 'meta_id', 'meta_value' ) ) as $spec ) {
	list( $t, $id, $col ) = $spec;
	$res = $m->query( "SELECT `$id`, `$col` FROM `$t` WHERE `$col` REGEXP '^(a|O|s|i|b|d):[0-9:]'" );
	while ( $row = $res->fetch_row() ) {
		if ( @unserialize( $row[1], array( 'allowed_classes' => false ) ) === false && $row[1] !== 'b:0;' ) {
			$bad[] = "$t.$row[0]";
		}
	}
}
$out['broken_serialized'] = $bad;

$gw = $m->query( "SELECT option_value FROM wp_options WHERE option_name = 'woocommerce_ninepay-gateway_settings'" )->fetch_row();
if ( $gw ) {
	$s              = unserialize( $gw[0], array( 'allowed_classes' => false ) );
	$out['ninepay'] = array(
		'enabled'      => $s['enabled'],
		'is_testing'   => $s['is_testing'],
		'merchant_key' => $s['merchant_key'],
		'has_secret'   => ! empty( $s['merchant_secret_key'] ),
		'has_checksum' => ! empty( $s['checksum_secret_key'] ),
	);
}
$out['active_plugins'] = unserialize( $m->query( "SELECT option_value FROM wp_options WHERE option_name='active_plugins'" )->fetch_row()[0], array( 'allowed_classes' => false ) );

$m->query( "DROP DATABASE `$db`" );
echo json_encode( $out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
