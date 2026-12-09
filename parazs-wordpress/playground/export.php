<?php
/**
 * Export the local Parázs showcase DB as Playground-ready SQL (one statement per line, for the runSql step).
 * Only the tables the site needs; no transients, sessions, logs or orders. The admin becomes
 * Playground's admin/password, and the owner's real e-mail is replaced before anything leaves this machine.
 *
 * Run: php export.php <out.sql>
 */

const DEMO_EMAIL = 'demo@parazs.example';
// wp_hash_password( 'password' ) from the local WP 7.2 (Playground logs in as admin/password).
const ADMIN_HASH = '$wp$2y$10$YWK7KmfMCh0CNA7KQX8dVuZKkBKQHX1aQwzNRS/tY2vWaOILKjuM2';

$tables = [
	'options', 'posts', 'postmeta', 'terms', 'term_taxonomy', 'term_relationships', 'termmeta', 'users', 'usermeta',
	'woocommerce_attribute_taxonomies', 'woocommerce_shipping_zones', 'woocommerce_shipping_zone_locations',
	'woocommerce_shipping_zone_methods', 'woocommerce_tax_rates', 'woocommerce_tax_rate_locations', 'wc_tax_rate_classes',
	'wc_product_meta_lookup', 'wc_product_attributes_lookup', 'wc_category_lookup',
];
$skip_options = '/^(_site_transient_|_transient_|siteurl$|home$|cron$|elementor_log$|_elementor_global_css$|recently_edited$|elementor_connect_)/';

$db = new mysqli( '127.0.0.1', 'root', '', 'wp_showcase' );
$db->set_charset( 'utf8mb4' );
$real_email = $db->query( 'SELECT user_email FROM wp_users WHERE ID = 1' )->fetch_row()[0];

// MySQL-style literal on one physical line (the SQLite translator reads MySQL escapes).
function lit( $v ) {
	if ( null === $v ) {
		return 'NULL';
	}
	return "'" . strtr( $v, [ '\\' => '\\\\', "'" => "\\'", "\n" => '\\n', "\r" => '\\r', "\0" => '\\0', "\x1a" => '\\Z' ] ) . "'";
}

// Replace inside plain or serialized values (serialized strings carry byte lengths).
function swap( $v, $from, $to ) {
	if ( is_array( $v ) ) {
		return array_map( fn( $x ) => swap( $x, $from, $to ), $v );
	}
	if ( ! is_string( $v ) || ! str_contains( $v, $from ) ) {
		return $v;
	}
	$un = @unserialize( $v, [ 'allowed_classes' => false ] );
	if ( false !== $un && is_array( $un ) ) {
		return serialize( swap( $un, $from, $to ) );
	}
	return str_replace( $from, $to, $v );
}

$out  = [ '-- Parázs showcase, exported ' . date( 'Y-m-d H:i' ) . ' for WordPress Playground (runSql).' ];
$rows = 0;
foreach ( $tables as $t ) {
	$table = 'wp_' . $t;
	$where = [ 'users' => 'WHERE ID = 1', 'usermeta' => "WHERE user_id = 1 AND meta_key <> 'session_tokens'" ][ $t ] ?? '';
	// Keep Playground's own siteurl/home: without them is_blog_installed() fails ("Database Error").
	$out[] = 'options' === $t ? "DELETE FROM `$table` WHERE option_name NOT IN ('siteurl', 'home');" : "DELETE FROM `$table`;";
	$res   = $db->query( "SELECT * FROM `$table` $where" );
	while ( $row = $res->fetch_assoc() ) {
		if ( 'options' === $t && preg_match( $skip_options, $row['option_name'] ) ) {
			continue;
		}
		if ( 'users' === $t ) {
			$row = array_merge( $row, [ 'user_login' => 'admin', 'user_nicename' => 'admin', 'display_name' => 'Parázs admin', 'user_pass' => ADMIN_HASH ] );
		}
		$row   = array_map( fn( $v ) => swap( $v, $real_email, DEMO_EMAIL ), $row );
		$cols  = implode( ', ', array_map( fn( $c ) => "`$c`", array_keys( $row ) ) );
		$vals  = implode( ', ', array_map( 'lit', $row ) );
		$out[] = "INSERT INTO `$table` ($cols) VALUES ($vals);";
		$rows++;
	}
}
file_put_contents( $argv[1], implode( "\n", $out ) . "\n" );
fwrite( STDERR, sprintf( "%d rows, %d KB, real e-mail left: %d\n", $rows, filesize( $argv[1] ) / 1024, substr_count( file_get_contents( $argv[1] ), $real_email ) ) );
