<?php
/**
 * Parázs showcase: WooCommerce store settings, shipping, payments, attributes and the coffee catalogue
 * (with generated bag images). Re-runnable: products are matched by SKU and updated.
 * Run: php wp-cli.phar --path=C:/xampp/htdocs/parazs --skip-plugins=elementor --user=mate eval-file setup-shop.php
 */

$FONT = [ 'display' => __DIR__ . '/fonts/Fraunces.ttf', 'mono' => __DIR__ . '/fonts/JetBrainsMono.ttf', 'sans' => __DIR__ . '/fonts/InstrumentSans.ttf' ];

// ---------- Store settings ----------
foreach ( [
	'woocommerce_store_address'           => 'Malom utca 4.',
	'woocommerce_store_city'              => 'Ócsa',
	'woocommerce_store_postcode'          => '2364',
	'woocommerce_default_country'         => 'HU',
	'woocommerce_allowed_countries'       => 'specific',
	'woocommerce_specific_allowed_countries' => [ 'HU' ],
	'woocommerce_ship_to_countries'       => '',
	'woocommerce_currency'                => 'HUF',
	'woocommerce_currency_pos'            => 'right_space',
	'woocommerce_price_thousand_sep'      => ' ',
	'woocommerce_price_decimal_sep'       => ',',
	'woocommerce_price_num_decimals'      => 0,
	'woocommerce_weight_unit'             => 'g',
	'woocommerce_calc_taxes'              => 'yes',
	'woocommerce_prices_include_tax'      => 'yes',
	'woocommerce_tax_display_shop'        => 'incl',
	'woocommerce_tax_display_cart'        => 'incl',
	'woocommerce_tax_based_on'            => 'base',
	'woocommerce_enable_guest_checkout'   => 'yes',
	'woocommerce_default_customer_address' => 'base', // no geolocation lookup: every visitor starts in Hungary
	'woocommerce_enable_reviews'          => 'no',
	'woocommerce_coming_soon'             => 'no',
	'woocommerce_show_marketplace_suggestions' => 'no',
	'woocommerce_allow_tracking'          => 'no',
	'woocommerce_email_from_name'         => 'Parázs Kávépörkölő',
	'woocommerce_email_from_address'      => 'rendeles@parazs.example',
	'woocommerce_email_base_color'        => '#a8380f',
	'woocommerce_email_background_color'  => '#f1e6d2',
	'woocommerce_email_body_background_color' => '#faf4ea',
	'woocommerce_email_text_color'        => '#1b1410',
	'woocommerce_email_footer_text'       => 'Parázs Kávépörkölő · 2364 Ócsa, Malom utca 4. · Bemutató webáruház, valódi rendelés nem jön létre.',
] as $k => $v ) {
	update_option( $k, $v );
}

// 27% ÁFA (coffee is in the standard rate in Hungary).
global $wpdb;
if ( ! $wpdb->get_var( "SELECT tax_rate_id FROM {$wpdb->prefix}woocommerce_tax_rates WHERE tax_rate_country = 'HU'" ) ) {
	WC_Tax::_insert_tax_rate( [ 'tax_rate_country' => 'HU', 'tax_rate' => '27.0000', 'tax_rate_name' => 'ÁFA', 'tax_rate_priority' => 1, 'tax_rate_shipping' => 1, 'tax_rate_class' => '' ] );
}

// ---------- Shipping ----------
foreach ( WC_Shipping_Zones::get_zones() as $z ) {
	if ( 'Magyarország' === $z['zone_name'] ) {
		( new WC_Shipping_Zone( $z['id'] ) )->delete();
	}
}
$zone = new WC_Shipping_Zone();
$zone->set_zone_name( 'Magyarország' );
$zone->add_location( 'HU', 'country' );
$zone->save();
// Costs are net: Woo adds the 27% ÁFA on top (1015.75 → 1 290 Ft, 1566.93 → 1 990 Ft gross).
$methods = [
	[ 'flat_rate', [ 'title' => 'Foxpost csomagautomata (1–2 munkanap)', 'cost' => '1015.75', 'tax_status' => 'taxable' ] ],
	[ 'flat_rate', [ 'title' => 'GLS házhozszállítás (1–2 munkanap)', 'cost' => '1566.93', 'tax_status' => 'taxable' ] ],
	[ 'free_shipping', [ 'title' => 'Ingyenes szállítás 15 000 Ft felett (GLS)', 'requires' => 'min_amount', 'min_amount' => '15000' ] ],
	[ 'local_pickup', [ 'title' => 'Személyes átvétel az ócsai műhelyben (sze–szo)', 'cost' => '0' ] ],
];
foreach ( $methods as [ $type, $settings ] ) {
	$instance = $zone->add_shipping_method( $type );
	$method   = WC_Shipping_Zones::get_shipping_method( $instance );
	update_option( $method->get_instance_option_key(), array_merge( (array) get_option( $method->get_instance_option_key(), [] ), $settings ) );
}

// ---------- Payments (no keys needed; Stripe/Barion need the client's own sandbox account) ----------
update_option( 'woocommerce_bacs_settings', [
	'enabled' => 'yes', 'title' => 'Banki átutalás', 'description' => 'A rendelés után e-mailben küldjük a számlaszámot. A csomagot a jóváírás után adjuk fel.',
	'instructions' => 'Kérjük, a közleményben tüntesse fel a rendelésszámot. Bemutató áruház: ide valódi utalást ne küldjön.',
] );
update_option( 'woocommerce_bacs_accounts', [ [ 'account_name' => 'Parázs Kávépörkölő (bemutató)', 'account_number' => '00000000-00000000-00000000', 'bank_name' => 'Minta Bank', 'sort_code' => '', 'iban' => '', 'bic' => '' ] ] );
update_option( 'woocommerce_cod_settings', [
	'enabled' => 'yes', 'title' => 'Utánvét', 'description' => 'Fizetés a futárnál készpénzzel vagy kártyával.', 'instructions' => 'A futárnál fizethet készpénzzel vagy bankkártyával.',
	'enable_for_methods' => [], 'enable_for_virtual' => 'no',
] );
update_option( 'woocommerce_cheque_settings', [ 'enabled' => 'no' ] );

// ---------- Attributes ----------
function pz_attribute( $slug, $name, $terms ) {
	$id = wc_attribute_taxonomy_id_by_name( $slug );
	if ( ! $id ) {
		$id = wc_create_attribute( [ 'name' => $name, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order' ] );
	}
	$tax = 'pa_' . $slug;
	if ( ! taxonomy_exists( $tax ) ) {
		register_taxonomy( $tax, 'product', [ 'hierarchical' => false ] );
	}
	foreach ( $terms as $t ) {
		if ( ! term_exists( $t, $tax ) ) {
			wp_insert_term( $t, $tax );
		}
	}
	return $id;
}
$attr_ids = [
	'kiszereles' => pz_attribute( 'kiszereles', 'Kiszerelés', [ '250 g', '1 kg' ] ),
	'orles'      => pz_attribute( 'orles', 'Őrlés', [ 'Szemes', 'Eszpresszó', 'Filter', 'Kotyogós' ] ),
];

// ---------- Categories ----------
$cats = [];
foreach ( [ 'Egyeredetű kávék' => 'egyeredetu', 'Blendek' => 'blendek', 'Kóstolócsomagok' => 'kostolo' ] as $name => $slug ) {
	$t = term_exists( $slug, 'product_cat' ) ?: wp_insert_term( $name, 'product_cat', [ 'slug' => $slug ] );
	$cats[ $slug ] = (int) $t['term_id'];
}
$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
if ( $uncat ) {
	wp_update_term( $uncat->term_id, 'product_cat', [ 'name' => 'Egyéb', 'slug' => 'egyeb' ] );
}

// ---------- Bag image (GD) ----------
function pz_hex( $im, $hex, $alpha = 0 ) {
	return imagecolorallocatealpha( $im, hexdec( substr( $hex, 1, 2 ) ), hexdec( substr( $hex, 3, 2 ) ), hexdec( substr( $hex, 5, 2 ) ), $alpha );
}
function pz_text_center( $im, $size, $font, $color, $y, $text, $cx ) {
	$b = imagettfbbox( $size, 0, $font, $text );
	imagettftext( $im, $size, 0, (int) ( $cx - ( $b[2] - $b[0] ) / 2 ), $y, $color, $font, $text );
}
function pz_bag_image( $file, $p, $FONT ) {
	$im = imagecreatetruecolor( 1200, 1500 );
	imagealphablending( $im, true );
	imagefill( $im, 0, 0, pz_hex( $im, '#F1E6D2' ) );
	for ( $i = 0; $i < 6; $i++ ) { // soft floor shadow: a few faint stacked ellipses
		imagefilledellipse( $im, 600, 1330, 820 - $i * 70, 70 - $i * 8, pz_hex( $im, '#1B1410', 118 ) );
	}
	imagefilledrectangle( $im, 270, 250, 930, 1320, pz_hex( $im, $p['color'] ) ); // bag
	imagefilledrectangle( $im, 250, 190, 950, 270, pz_hex( $im, $p['color2'] ) ); // crimped top
	for ( $x = 262; $x < 945; $x += 22 ) {
		imageline( $im, $x, 196, $x, 264, pz_hex( $im, '#000000', 100 ) );
	}
	imagefilledrectangle( $im, 270, 270, 310, 1320, pz_hex( $im, '#000000', 105 ) ); // fold shading
	imagefilledrectangle( $im, 890, 270, 930, 1320, pz_hex( $im, '#FFFFFF', 112 ) );
	imagefilledellipse( $im, 600, 340, 46, 46, pz_hex( $im, '#000000', 90 ) ); // valve
	imagefilledellipse( $im, 600, 340, 22, 22, pz_hex( $im, $p['color2'] ) );

	$ink   = pz_hex( $im, '#1B1410' );
	$deep  = pz_hex( $im, '#A8380F' );
	$muted = pz_hex( $im, '#6B5A4B' );
	imagefilledrectangle( $im, 350, 430, 850, 1190, pz_hex( $im, '#FAF4EA' ) ); // label
	imagerectangle( $im, 366, 446, 834, 1174, pz_hex( $im, '#1B1410', 95 ) );
	pz_text_center( $im, 22, $FONT['mono'], $deep, 515, 'PARÁZS · ÓCSA', 600 );
	$lines = explode( '|', $p['label'] );
	$y     = 640;
	foreach ( $lines as $l ) {
		pz_text_center( $im, 56, $FONT['display'], $ink, $y, $l, 600 );
		$y += 78;
	}
	pz_text_center( $im, 20, $FONT['mono'], $muted, $y + 6, mb_strtoupper( $p['sub'] ), 600 );
	imageline( $im, 420, $y + 50, 780, $y + 50, pz_hex( $im, '#1B1410', 100 ) );
	pz_text_center( $im, 27, $FONT['sans'], $ink, $y + 115, $p['notes'], 600 );
	pz_text_center( $im, 17, $FONT['mono'], $muted, 1051, 'PÖRKÖLÉS', 600 );
	for ( $i = 0; $i < 5; $i++ ) {
		imagefilledellipse( $im, 520 + $i * 40, 1085, 22, 22, $i < $p['roast'] ? $deep : pz_hex( $im, '#1B1410', 105 ) );
	}
	pz_text_center( $im, 17, $FONT['mono'], $muted, 1150, 'PÖRKÖLVE: KEDDEN', 600 );
	imagewebp( $im, $file, 82 );
	imagedestroy( $im );
}

function pz_image_for( $p, $FONT ) {
	$upload = wp_upload_dir();
	$file   = $upload['path'] . '/tasak-' . sanitize_title( $p['sku'] ) . '.webp';
	pz_bag_image( $file, $p, $FONT );
	$existing = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_pz_sku', 'meta_value' => $p['sku'], 'fields' => 'ids' ] );
	$att      = $existing ? $existing[0] : wp_insert_attachment( [ 'post_mime_type' => 'image/webp', 'post_title' => $p['name'] . ' kávé tasakja', 'post_status' => 'inherit' ], $file );
	wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $file ) );
	update_post_meta( $att, '_wp_attachment_image_alt', $p['name'] . ' – Parázs Kávépörkölő tasak' );
	update_post_meta( $att, '_pz_sku', $p['sku'] );
	return $att;
}
require_once ABSPATH . 'wp-admin/includes/image.php';

// ---------- Catalogue ----------
$coffees = [
	[ 'sku' => 'PZ-ETI', 'name' => 'Etiópia Guji', 'label' => 'Etiópia|Guji', 'sub' => 'mosott · heirloom', 'notes' => 'bergamott, barack, jázmin', 'roast' => 2, 'cat' => 'egyeredetu',
	  'color' => '#9CAB7E', 'color2' => '#7D8C60', 'price' => 4290, 'origin' => 'Etiópia, Guji zóna, Uraga', 'process' => 'Mosott', 'alt' => '1950–2200 m',
	  'desc' => 'Virágos, tiszta csésze bergamottal és fehér őszibarackkal. Filterben a legszebb, de világos eszpresszóként is meglep.' ],
	[ 'sku' => 'PZ-KEN', 'name' => 'Kenya Nyeri', 'label' => 'Kenya|Nyeri', 'sub' => 'mosott · SL28, SL34', 'notes' => 'feketeribizli, grapefruit', 'roast' => 2, 'cat' => 'egyeredetu',
	  'color' => '#B0413E', 'color2' => '#8E302E', 'price' => 4690, 'origin' => 'Kenya, Nyeri megye', 'process' => 'Mosott', 'alt' => '1700–1900 m',
	  'desc' => 'Élénk, lédús savak, feketeribizli és grapefruit. Azoknak, akik szeretik, ha a kávé gyümölcsre emlékeztet.' ],
	[ 'sku' => 'PZ-COL', 'name' => 'Kolumbia Huila', 'label' => 'Kolumbia|Huila', 'sub' => 'mosott · caturra', 'notes' => 'piros alma, karamell', 'roast' => 3, 'cat' => 'egyeredetu',
	  'color' => '#D99A3D', 'color2' => '#B87E2B', 'price' => 3890, 'origin' => 'Kolumbia, Huila, Pitalito', 'process' => 'Mosott', 'alt' => '1600–1800 m',
	  'desc' => 'Kerek, édes, könnyen szerethető: piros alma és karamell. Minden főzési módhoz jó választás.' ],
	[ 'sku' => 'PZ-BRA', 'name' => 'Brazília Cerrado', 'label' => 'Brazília|Cerrado', 'sub' => 'natúr · mundo novo', 'notes' => 'mogyoró, étcsokoládé', 'roast' => 4, 'cat' => 'egyeredetu',
	  'color' => '#6E4B33', 'color2' => '#573A27', 'price' => 3490, 'origin' => 'Brazília, Cerrado Mineiro', 'process' => 'Natúr', 'alt' => '1000–1200 m',
	  'desc' => 'Testes, alacsony savú kávé mogyoróval és étcsokoládéval. Tejjel is erős marad.' ],
	[ 'sku' => 'PZ-GUA', 'name' => 'Guatemala Huehuetenango', 'label' => 'Guatemala|Huehue', 'sub' => 'mosott · bourbon', 'notes' => 'szilva, kakaó, nádcukor', 'roast' => 3, 'cat' => 'egyeredetu',
	  'color' => '#3F6E6A', 'color2' => '#2F5652', 'price' => 4190, 'origin' => 'Guatemala, Huehuetenango', 'process' => 'Mosott', 'alt' => '1700–1900 m',
	  'desc' => 'Sötét gyümölcsök és kakaó, hosszú, édes lecsengéssel. Kotyogósban is kiválóan működik.' ],
	[ 'sku' => 'PZ-MEX', 'name' => 'Mexikó Chiapas koffeinmentes', 'label' => 'Mexikó|Decaf', 'sub' => 'hegyi víz · koffeinmentes', 'notes' => 'tejcsokoládé, dió', 'roast' => 3, 'cat' => 'egyeredetu',
	  'color' => '#5B5F8C', 'color2' => '#474A70', 'price' => 4090, 'origin' => 'Mexikó, Chiapas', 'process' => 'Mosott, Mountain Water koffeinmentesítés', 'alt' => '1200–1500 m',
	  'desc' => 'Vegyszer nélkül, vízzel koffeinmentesítve. Este is nyugodtan ihatja, és az ízéből sem kell engednie.' ],
	[ 'sku' => 'PZ-HAZ', 'name' => 'Ház blend', 'label' => 'Ház|blend', 'sub' => 'brazília · kolumbia', 'notes' => 'karamell, kakaó, mandula', 'roast' => 3, 'cat' => 'blendek',
	  'color' => '#E8592A', 'color2' => '#C4471E', 'price' => 3290, 'origin' => 'Brazília Cerrado 60%, Kolumbia Huila 40%', 'process' => 'Natúr és mosott', 'alt' => '–',
	  'desc' => 'A partnerkávézóink kedvence: kiegyensúlyozott, édes eszpresszó, amely tejjel is megállja a helyét.' ],
	[ 'sku' => 'PZ-HAJ', 'name' => 'Hajnal eszpresszó', 'label' => 'Hajnal|eszpresszó', 'sub' => 'brazília · guatemala · etiópia', 'notes' => 'étcsoki, meggy, fahéj', 'roast' => 4, 'cat' => 'blendek',
	  'color' => '#2A1E17', 'color2' => '#16100C', 'price' => 3490, 'origin' => 'Brazília 50%, Guatemala 30%, Etiópia 20%', 'process' => 'Natúr és mosott', 'alt' => '–',
	  'desc' => 'Sötétebb, testes eszpresszó egy csipet etióp gyümölccsel. Klasszikus olasz stílus, frissen.' ],
];

$size_mult = [ '250 g' => 1, '1 kg' => 3.4 ];
$grinds    = [ 'Szemes', 'Eszpresszó', 'Filter', 'Kotyogós' ];

foreach ( $coffees as $i => $p ) {
	$id      = wc_get_product_id_by_sku( $p['sku'] );
	$product = $id ? wc_get_product( $id ) : new WC_Product_Variable();
	$product->set_name( $p['name'] );
	$product->set_sku( $p['sku'] );
	$product->set_status( 'publish' );
	$product->set_menu_order( $i );
	$product->set_short_description( '<p>' . $p['desc'] . '</p>' );
	$product->set_description( "<p>{$p['desc']}</p><p>Keddenként pörköljük, és csütörtökön adjuk fel. A tasakon szerepel a pörkölés napja; a kávé a pörkölés utáni 7. és 30. nap között a legjobb.</p>" );
	$product->set_category_ids( [ $cats[ $p['cat'] ] ] );
	$product->set_image_id( pz_image_for( $p, $FONT ) );

	$attrs = [];
	foreach ( [ 'kiszereles' => array_keys( $size_mult ), 'orles' => $grinds ] as $slug => $values ) {
		$a = new WC_Product_Attribute();
		$a->set_id( $attr_ids[ $slug ] );
		$a->set_name( 'pa_' . $slug );
		$a->set_options( array_map( fn( $v ) => get_term_by( 'name', $v, 'pa_' . $slug )->term_id, $values ) );
		$a->set_visible( true );
		$a->set_variation( true );
		$attrs[] = $a;
	}
	foreach ( [ 'Származás' => $p['origin'], 'Feldolgozás' => $p['process'], 'Magasság' => $p['alt'], 'Ízjegyek' => $p['notes'], 'Pörkölés' => str_repeat( '●', $p['roast'] ) . str_repeat( '○', 5 - $p['roast'] ) ] as $label => $value ) {
		$a = new WC_Product_Attribute();
		$a->set_name( $label );
		$a->set_options( [ $value ] );
		$a->set_visible( true );
		$a->set_variation( false );
		$attrs[] = $a;
	}
	$product->set_attributes( $attrs );
	$product->set_default_attributes( [ 'pa_kiszereles' => get_term_by( 'name', '250 g', 'pa_kiszereles' )->slug, 'pa_orles' => get_term_by( 'name', 'Szemes', 'pa_orles' )->slug ] );
	$pid = $product->save();

	$have = [];
	foreach ( $product->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		$have[ $v->get_attribute( 'pa_kiszereles' ) . '|' . $v->get_attribute( 'pa_orles' ) ] = $v;
	}
	foreach ( $size_mult as $size => $mult ) {
		foreach ( $grinds as $grind ) {
			$v = $have[ "$size|$grind" ] ?? new WC_Product_Variation();
			$v->set_parent_id( $pid );
			$v->set_attributes( [ 'pa_kiszereles' => get_term_by( 'name', $size, 'pa_kiszereles' )->slug, 'pa_orles' => get_term_by( 'name', $grind, 'pa_orles' )->slug ] );
			$v->set_regular_price( (string) ( round( $p['price'] * $mult / 10 ) * 10 ) );
			$v->set_sku( $p['sku'] . '-' . ( '1 kg' === $size ? '1000' : '250' ) . '-' . strtoupper( substr( sanitize_title( $grind ), 0, 3 ) ) );
			$v->set_weight( '1 kg' === $size ? '1000' : '250' );
			$v->set_manage_stock( false );
			$v->set_stock_status( 'instock' );
			$v->save();
		}
	}
	WC_Product_Variable::sync( $pid );
	WP_CLI::log( "{$p['sku']} -> $pid" );
}

// Tasting box: simple product.
$box = [ 'sku' => 'PZ-KOST', 'name' => 'Kóstolócsomag – 4 × 100 g', 'label' => 'Kóstoló-|csomag', 'sub' => '4 × 100 g · szemes', 'notes' => 'a hét négy kávéja', 'roast' => 3, 'color' => '#16100C', 'color2' => '#2A1E17' ];
$id  = wc_get_product_id_by_sku( $box['sku'] );
$p   = $id ? wc_get_product( $id ) : new WC_Product_Simple();
$p->set_name( $box['name'] );
$p->set_sku( $box['sku'] );
$p->set_status( 'publish' );
$p->set_menu_order( 20 );
$p->set_regular_price( '5490' );
$p->set_weight( '400' );
$p->set_category_ids( [ $cats['kostolo'] ] );
$p->set_short_description( '<p>Négy 100 grammos tasak az aktuális heti pörkölésből, kóstolójeggyel. Jó belépő, és jó ajándék.</p>' );
$p->set_description( '<p>Nem tudja, melyik kávé az igazi? A kóstolócsomagban négy kávét küldünk 100–100 grammos tasakban, szemesen, mindegyikhez kóstolójeggyel és főzési javaslattal.</p>' );
$p->set_image_id( pz_image_for( $box, $FONT ) );
$p->save();
WP_CLI::log( 'PZ-KOST -> ' . $p->get_id() );

wc_delete_product_transients();
WP_CLI::success( 'Shop set up.' );

// Hungarian date/time, term order (250 g before 1 kg; Szemes first), shop page title.
update_option( 'date_format', 'Y. F j.' );
update_option( 'time_format', 'H:i' );
update_option( 'timezone_string', 'Europe/Budapest' );
update_option( 'start_of_week', 1 );
foreach ( [ 'pa_kiszereles' => [ '250 g', '1 kg' ], 'pa_orles' => [ 'Szemes', 'Eszpresszó', 'Filter', 'Kotyogós' ] ] as $tax => $names ) {
	foreach ( $names as $i => $n ) {
		update_term_meta( get_term_by( 'name', $n, $tax )->term_id, 'order', $i + 1 );
	}
}
wp_update_post( [ 'ID' => wc_get_page_id( 'shop' ), 'post_title' => 'Kávék' ] );

// The demo admin (Playground visitors arrive logged in as this user) checks out from Hungary.
foreach ( [ 'billing_country', 'shipping_country' ] as $key ) {
	update_user_meta( 1, $key, 'HU' );
}
