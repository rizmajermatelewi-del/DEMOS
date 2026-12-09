<?php
// Runs inside Playground: import parazs.sql statement by statement through $wpdb (SQLite translator),
// collecting failures instead of stopping at the first one.
require_once '/wordpress/wp-load.php';
global $wpdb;
$ok = 0;
$fail = [];
foreach ( new SplFileObject( '/tmp/parazs.sql' ) as $line ) {
	$line = trim( $line );
	if ( '' === $line || str_starts_with( $line, '--' ) ) {
		continue;
	}
	$wpdb->suppress_errors( true );
	if ( false === $wpdb->query( $line ) ) {
		$fail[] = substr( $line, 0, 90 ) . ' => ' . $wpdb->last_error;
	} else {
		$ok++;
	}
}
$report = "ok=$ok failed=" . count( $fail ) . "\n" . implode( "\n", array_slice( $fail, 0, 15 ) ) . "\n";
if ( is_dir( '/out' ) ) {
	file_put_contents( '/out/import-report.txt', $report );
}
echo $report;
