<?php
// TEMPORARY local DB export helper. Delete after use.
if ( ( $_POST['token'] ?? '' ) !== 'dbx_4b8e1f9c2a7d6e03' ) {
	http_response_code( 403 );
	exit( 'forbidden' );
}
require __DIR__ . '/wp-load.php';
@set_time_limit( 0 );
@ini_set( 'memory_limit', '1024M' );
global $wpdb;
$dbh    = $wpdb->dbh;
$action = $_POST['action'] ?? '';
$from   = (array) ( $_POST['from'] ?? array() );
$to     = (array) ( $_POST['to'] ?? array() );

function dbx_tables() {
	global $wpdb;
	return $wpdb->get_col( 'SHOW TABLES' );
}

function dbx_replace( $value, $from, $to, &$err ) {
	if ( is_string( $value ) ) {
		if ( is_serialized( $value ) ) {
			$u = @unserialize( $value, array( 'allowed_classes' => false ) );
			if ( $u === false && $value !== serialize( false ) ) {
				$err = 'unserialize failed';
				return $value;
			}
			$r = dbx_replace( $u, $from, $to, $err );
			return serialize( $r );
		}
		return str_replace( $from, $to, $value );
	}
	if ( is_array( $value ) ) {
		$out = array();
		foreach ( $value as $k => $v ) {
			$out[ dbx_replace( $k, $from, $to, $err ) ] = dbx_replace( $v, $from, $to, $err );
		}
		return $out;
	}
	if ( is_object( $value ) ) {
		$ref = new ReflectionObject( $value );
		if ( $value instanceof __PHP_Incomplete_Class || $value instanceof stdClass ) {
			foreach ( (array) $value as $k => $v ) {
				if ( strpos( $k, "\0" ) !== false ) {
					$err = 'non-public property in ' . get_class( $value );
					continue;
				}
				$value->$k = dbx_replace( $v, $from, $to, $err );
			}
			return $value;
		}
		$err = 'object of class ' . get_class( $value );
	}
	return $value;
}

function dbx_json( $d ) {
	header( 'Content-Type: application/json; charset=utf-8' );
	echo wp_json_encode( $d, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	exit;
}

if ( $action === 'scan' ) {
	$needles = (array) $_POST['needles'];
	$hits    = array();
	foreach ( dbx_tables() as $t ) {
		foreach ( $wpdb->get_results( "SHOW COLUMNS FROM `$t`" ) as $c ) {
			if ( ! preg_match( '/char|text|blob/i', $c->Type ) ) {
				continue;
			}
			foreach ( $needles as $n ) {
				$cnt = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `$t` WHERE `{$c->Field}` LIKE %s", '%' . $wpdb->esc_like( $n ) . '%' ) );
				if ( $cnt ) {
					$hits[] = "$t.{$c->Field} [$n] = $cnt";
				}
			}
		}
	}
	$info = array(
		'db'         => DB_NAME,
		'prefix'     => $wpdb->prefix,
		'siteurl_db' => $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name='siteurl'" ),
		'home_db'    => $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name='home'" ),
		'server'     => $wpdb->db_server_info(),
		'tables'     => count( dbx_tables() ),
		'hpos'       => get_option( 'woocommerce_custom_orders_table_enabled' ),
		'hits'       => $hits,
	);
	dbx_json( $info );
}

if ( $action === 'cleanup_9pay_tests' ) {
	$done = array();
	foreach ( array_map( 'intval', (array) $_POST['order_ids'] ) as $id ) {
		$o = wc_get_order( $id );
		if ( $o ) {
			$o->delete( true );
			$done[] = "order $id deleted";
		}
	}
	$pid = (int) get_option( '_ninepay_e2e_product_id' );
	if ( $pid && ( $p = wc_get_product( $pid ) ) ) {
		$p->delete( true );
		$done[] = "product $pid deleted";
	}
	delete_option( '_ninepay_e2e_product_id' );
	$wpdb->query( "DELETE FROM {$wpdb->prefix}woocommerce_sessions" );
	$done[] = 'sessions cleared';
	dbx_json( $done );
}

if ( $action === 'peek_test_meta' ) {
	dbx_json( $wpdb->get_results( "SELECT pm.post_id, pm.meta_key, p.post_type, p.post_status, p.post_title FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_value LIKE '%e2e-test@example.com%'" ) );
}

if ( $action === 'delete_orphan_test_meta' ) {
	$n = $wpdb->query( "DELETE pm FROM {$wpdb->postmeta} pm LEFT JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.ID IS NULL AND pm.post_id IN (SELECT post_id FROM (SELECT post_id FROM {$wpdb->postmeta} WHERE meta_value LIKE '%e2e-test@example.com%') x)" );
	dbx_json( array( 'deleted_rows' => $n ) );
}

if ( $action === 'list_orders' ) {
	dbx_json( $wpdb->get_results( "SELECT id, type, status, total_amount, billing_email, payment_method, date_created_gmt FROM {$wpdb->prefix}wc_orders ORDER BY id" ) );
}

if ( $action === 'set_home' ) {
	$url = esc_url_raw( $_POST['url'] );
	$wpdb->update( $wpdb->options, array( 'option_value' => $url ), array( 'option_name' => 'siteurl' ) );
	$wpdb->update( $wpdb->options, array( 'option_value' => $url ), array( 'option_name' => 'home' ) );
	wp_cache_flush();
	dbx_json( $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name IN ('siteurl','home')" ) );
}

if ( $action === 'dump' ) {
	$skip_rows = (array) ( $_POST['skip_rows'] ?? array() );
	$errors    = array();
	header( 'Content-Type: application/sql; charset=utf-8' );
	echo "-- Export of " . DB_NAME . " generated " . gmdate( 'c' ) . "\n";
	echo "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nSET time_zone='+00:00';\n\n";
	foreach ( dbx_tables() as $t ) {
		$create = $wpdb->get_row( "SHOW CREATE TABLE `$t`", ARRAY_N );
		echo "DROP TABLE IF EXISTS `$t`;\n" . $create[1] . ";\n\n";
		if ( in_array( $t, $skip_rows, true ) ) {
			continue;
		}
		$where = '';
		if ( $t === $wpdb->options ) {
			$where = " WHERE option_name NOT LIKE '\\_transient\\_%' AND option_name NOT LIKE '\\_site\\_transient\\_%'";
		}
		$res = mysqli_query( $dbh, "SELECT * FROM `$t`$where", MYSQLI_USE_RESULT );
		$fields = mysqli_fetch_fields( $res );
		$cols   = '(`' . implode( '`,`', array_map( fn( $f ) => $f->name, $fields ) ) . '`)';
		$batch  = array();
		$size   = 0;
		while ( $row = mysqli_fetch_row( $res ) ) {
			$vals = array();
			foreach ( $row as $i => $v ) {
				if ( $v === null ) {
					$vals[] = 'NULL';
					continue;
				}
				if ( $from && is_string( $v ) && str_contains_any( $v, $from ) ) {
					$e = null;
					$v = dbx_replace( $v, $from, $to, $e );
					if ( $e ) {
						$errors[] = "$t.{$fields[$i]->name}: $e";
					}
				}
				$vals[] = "'" . mysqli_real_escape_string( $dbh, $v ) . "'";
			}
			$line    = '(' . implode( ',', $vals ) . ')';
			$batch[] = $line;
			$size   += strlen( $line );
			if ( $size > 500000 ) {
				echo "INSERT INTO `$t` $cols VALUES\n" . implode( ",\n", $batch ) . ";\n";
				$batch = array();
				$size  = 0;
			}
		}
		if ( $batch ) {
			echo "INSERT INTO `$t` $cols VALUES\n" . implode( ",\n", $batch ) . ";\n";
		}
		mysqli_free_result( $res );
		echo "\n";
	}
	echo "SET FOREIGN_KEY_CHECKS=1;\n";
	echo "-- replace-errors: " . ( $errors ? implode( ' | ', array_unique( $errors ) ) : 'none' ) . "\n";
	exit;
}

function str_contains_any( $h, $needles ) {
	foreach ( $needles as $n ) {
		if ( strpos( $h, $n ) !== false ) {
			return true;
		}
	}
	return false;
}

http_response_code( 400 );
dbx_json( array( 'error' => 'unknown action' ) );
