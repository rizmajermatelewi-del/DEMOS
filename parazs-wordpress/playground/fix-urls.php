<?php
// Runs inside Playground after runSql: point every stored URL at this visitor's Playground site.
require_once '/wordpress/wp-load.php';
global $wpdb;
$from = 'http://localhost/parazs';
$to   = untrailingslashit( home_url() );

function pz_swap( $v, $from, $to ) {
	if ( is_array( $v ) ) {
		return array_map( fn( $x ) => pz_swap( $x, $from, $to ), $v );
	}
	if ( ! is_string( $v ) || ! str_contains( $v, $from ) ) {
		return $v;
	}
	$un = @unserialize( $v, [ 'allowed_classes' => false ] );
	return ( false !== $un && is_array( $un ) ) ? serialize( pz_swap( $un, $from, $to ) ) : str_replace( $from, $to, $v );
}

$targets = [
	[ $wpdb->posts, 'ID', [ 'post_content', 'post_excerpt', 'guid' ] ],
	[ $wpdb->postmeta, 'meta_id', [ 'meta_value' ] ],
	[ $wpdb->options, 'option_id', [ 'option_value' ] ],
	[ $wpdb->termmeta, 'meta_id', [ 'meta_value' ] ],
	[ $wpdb->usermeta, 'umeta_id', [ 'meta_value' ] ],
];
$n = 0;
foreach ( $targets as [ $table, $pk, $cols ] ) {
	foreach ( $cols as $col ) {
		foreach ( $wpdb->get_results( "SELECT $pk AS id, $col AS v FROM $table WHERE $col LIKE '%localhost/parazs%'" ) as $r ) {
			$wpdb->update( $table, [ $col => pz_swap( $r->v, $from, $to ) ], [ $pk => $r->id ] );
			$n++;
		}
	}
}
// Elementor regenerates its CSS for the new URL; WooCommerce/rewrite caches start clean.
delete_post_meta_by_key( '_elementor_css' );
// Playground's WooCommerce never creates the HPOS order tables, so the demo stores orders as posts.
update_option( 'woocommerce_custom_orders_table_enabled', 'no' );
update_option( 'woocommerce_custom_orders_table_data_sync_enabled', 'no' );
// Product caches built while the import was half done would hide the variation dropdowns.
if ( function_exists( 'wc_delete_product_transients' ) ) {
	wc_delete_product_transients();
}
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_%' OR option_name LIKE '\_site\_transient\_%'" );
delete_option( '_elementor_global_css' );
wp_cache_flush();
flush_rewrite_rules( false );
echo "Parázs: $n values pointed at $to\n";
