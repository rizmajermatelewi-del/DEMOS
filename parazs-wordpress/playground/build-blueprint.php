<?php
/**
 * Build the Playground blueprint. Run: php build-blueprint.php <base url of dist/> <out.json>
 * Versions are pinned to what the site was built and tested on.
 */
$base = rtrim( $argv[1], '/' );
$wporg = fn( $type, $slug, $ver ) => [ 'resource' => 'url', 'url' => "https://downloads.wordpress.org/$type/$slug.$ver.zip" ];
$plugins = [ 'woocommerce' => '11.3.1', 'elementor' => '4.4.3', 'advanced-custom-fields' => '6.8.12', 'wpforms-lite' => '2.0.5.3', 'wordpress-seo' => '29.0' ];

$steps = [ [ 'step' => 'installTheme', 'themeData' => $wporg( 'theme', 'hello-elementor', '3.5.2' ), 'options' => [ 'activate' => false ] ] ];
foreach ( $plugins as $slug => $ver ) {
	$steps[] = [ 'step' => 'installPlugin', 'pluginData' => $wporg( 'plugin', $slug, $ver ), 'options' => [ 'activate' => true ] ];
}
$steps[] = [ 'step' => 'unzip', 'zipFile' => [ 'resource' => 'url', 'url' => "$base/parazs-wp-content.zip" ], 'extractToPath' => '/wordpress/wp-content' ];
// Own importer instead of runSql: it reports failing statements (see import-sql.php).
$steps[] = [ 'step' => 'writeFile', 'path' => '/tmp/parazs.sql', 'data' => [ 'resource' => 'url', 'url' => "$base/parazs.sql" ] ];
$steps[] = [ 'step' => 'runPHP', 'code' => file_get_contents( __DIR__ . '/import-sql.php' ) ];
$steps[] = [ 'step' => 'runPHP', 'code' => file_get_contents( __DIR__ . '/fix-urls.php' ) ];
$steps[] = [ 'step' => 'setSiteLanguage', 'language' => 'hu_HU' ];

$bp = [
	'$schema'           => 'https://playground.wordpress.net/blueprint-schema.json',
	'meta'              => [ 'title' => 'Parázs Kávépörkölő – WordPress bemutató', 'author' => 'RizmajerDev', 'description' => 'Elementor + WooCommerce + ACF bemutató oldal egy kitalált kávépörkölőnek.' ],
	'landingPage'       => '/',
	'preferredVersions' => [ 'php' => '8.3', 'wp' => 'latest' ],
	'login'             => true,
	'steps'             => $steps,
];
file_put_contents( $argv[2], json_encode( $bp, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
echo "blueprint: " . count( $steps ) . " steps -> {$argv[2]}\n";
