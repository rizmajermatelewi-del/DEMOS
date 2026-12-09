<?php
/**
 * Parázs showcase: sets the Elementor kit globals and (re)builds the 5 Elementor pages + menu.
 * Run: php wp-cli.phar --path=C:/xampp/htdocs/parazs --skip-plugins=woocommerce eval-file build-pages.php
 * Re-runnable: pages are matched by slug and overwritten.
 */
use Elementor\Plugin;

$IMG = [ 'dob' => 14, 'hutotalca' => 15, 'sotet' => 16, 'zoldkave' => 17 ];

function pz_id() { return substr( md5( uniqid( '', true ) ), 0, 7 ); }
function g( $type, $id ) { return "globals/$type?id=$id"; }
function pad( $t, $r, $b, $l ) { return [ 'unit' => 'px', 'top' => "$t", 'right' => "$r", 'bottom' => "$b", 'left' => "$l", 'isLinked' => false ]; }
function gap( $n ) { return [ 'unit' => 'px', 'size' => $n, 'column' => "$n", 'row' => "$n", 'isLinked' => true ]; }

function box( $settings, $children, $inner = false ) {
	return [ 'id' => pz_id(), 'elType' => 'container', 'isInner' => $inner, 'settings' => $settings, 'elements' => $children ];
}
// Full-width section with a boxed inner column.
function section( $bg, $children, $extra = [] ) {
	$s = array_merge( [
		'content_width'  => 'boxed',
		'boxed_width'    => [ 'unit' => 'px', 'size' => 1200 ],
		'flex_direction' => 'column',
		'flex_gap'       => gap( 32 ),
		'padding'        => pad( 112, 24, 112, 24 ),
		'padding_mobile' => pad( 72, 16, 72, 16 ),
		'html_tag'       => 'section',
		'background_background' => 'classic',
		'__globals__'    => [ 'background_color' => g( 'colors', $bg ) ],
	], $extra );
	return box( $s, $children );
}
function row( $children, $extra = [] ) {
	return box( array_merge( [ 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_gap' => gap( 48 ), 'flex_align_items' => 'center', 'padding' => pad( 0, 0, 0, 0 ) ], $extra ), $children, true );
}
function col( $w, $children, $extra = [] ) {
	return box( array_merge( [ 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => gap( 20 ), 'width' => [ 'unit' => '%', 'size' => $w ], 'width_mobile' => [ 'unit' => '%', 'size' => 100 ], 'padding' => pad( 0, 0, 0, 0 ) ], $extra ), $children, true );
}
function w( $type, $settings ) { return [ 'id' => pz_id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => [] ]; }

function h( $text, $tag, $color, $typo, $class = '' ) {
	return w( 'heading', [ 'title' => $text, 'header_size' => $tag, '_css_classes' => $class,
		'__globals__' => [ 'title_color' => g( 'colors', $color ), 'typography_typography' => g( 'typography', $typo ) ] ] );
}
function eyebrow( $text, $color = 'accent' ) { return h( $text, 'p', $color, 'pzmono1', 'pz-eyebrow' ); }
function p( $html, $color, $class = '' ) {
	return w( 'text-editor', [ 'editor' => $html, '_css_classes' => $class,
		'__globals__' => [ 'text_color' => g( 'colors', $color ), 'typography_typography' => g( 'typography', 'text' ) ] ] );
}
function btn( $text, $url, $class = '' ) { return w( 'button', [ 'text' => $text, 'link' => [ 'url' => $url, 'is_external' => '', 'nofollow' => '' ], '_css_classes' => $class ] ); }
function img( $id, $class ) { return w( 'image', [ 'image' => [ 'id' => $id, 'url' => wp_get_attachment_url( $id ) ], 'image_size' => 'large', '_css_classes' => 'pz-photo ' . $class ] ); }
function html( $code ) { return w( 'html', [ 'html' => $code ] ); }
function buttons( $items, $justify = 'flex-start' ) { return row( $items, [ 'flex_gap' => gap( 12 ), 'flex_direction_mobile' => 'row', 'flex_wrap' => 'wrap', 'flex_align_items' => 'flex-start', 'flex_justify_content' => $justify, 'padding' => pad( 12, 0, 0, 0 ) ] ); }
function card( $num, $title, $text, $dark = false ) {
	return col( 33, [
		h( $num, 'p', $dark ? 'accent' : 'pzdeep', 'pzmono1', 'pz-num' ),
		h( $title, 'h3', $dark ? 'pzcrema' : 'secondary', 'secondary' ),
		p( "<p>$text</p>", $dark ? 'pzmuted' : 'text' ),
	], [ 'css_classes' => 'pz-card' . ( $dark ? ' pz-card--dark' : '' ), 'flex_gap' => gap( 12 ), 'flex_align_items' => 'stretch' ] );
}
function u( $slug ) { return home_url( "/$slug/" ); }

// ---------- Kit globals ----------
$kit = Plugin::$instance->documents->get( (int) get_option( 'elementor_active_kit' ) );
$typo = function ( $id, $title, $family, $weight, $size, $mobile, $lh = null, $ls = null ) {
	$t = [ '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => $family, 'typography_font_weight' => $weight,
		'typography_font_size' => [ 'unit' => 'custom', 'size' => $size ], 'typography_font_size_mobile' => [ 'unit' => 'custom', 'size' => $mobile ] ];
	if ( $lh ) { $t['typography_line_height'] = [ 'unit' => 'em', 'size' => $lh ]; }
	if ( null !== $ls ) { $t['typography_letter_spacing'] = [ 'unit' => 'em', 'size' => $ls ]; }
	return $t;
};
$kit->save( [ 'settings' => array_merge( $kit->get_settings(), [
	'site_name' => 'Parázs Kávépörkölő',
	'system_colors' => [
		[ '_id' => 'primary', 'title' => 'Espresso (sötét háttér)', 'color' => '#16100C' ],
		[ '_id' => 'secondary', 'title' => 'Tinta (cím világoson)', 'color' => '#1B1410' ],
		[ '_id' => 'text', 'title' => 'Szöveg világoson', 'color' => '#4A3B30' ],
		[ '_id' => 'accent', 'title' => 'Parázs (kiemelés)', 'color' => '#E8592A' ],
	],
	'custom_colors' => [
		[ '_id' => 'pzcrema', 'title' => 'Krém (szöveg sötéten)', 'color' => '#F1E6D2' ],
		[ '_id' => 'pzmuted', 'title' => 'Halvány szöveg sötéten', 'color' => '#B9A893' ],
		[ '_id' => 'pzpaper', 'title' => 'Papír', 'color' => '#FAF4EA' ],
		[ '_id' => 'pzcream', 'title' => 'Krém háttér', 'color' => '#F1E6D2' ],
		[ '_id' => 'pzroast', 'title' => 'Pörkölt (sötét felület)', 'color' => '#2A1E17' ],
		[ '_id' => 'pzdeep', 'title' => 'Mély parázs (kiemelés világoson)', 'color' => '#A8380F' ],
		[ '_id' => 'pzgreen', 'title' => 'Zöld kávé', 'color' => '#9CAB7E' ],
	],
	'system_typography' => [
		$typo( 'primary', 'Nagy cím', 'Fraunces', '500', 'clamp(2.6rem, 5.4vw, 4.6rem)', '2.5rem', 1.02, -0.02 ),
		$typo( 'secondary', 'Alcím', 'Fraunces', '500', 'clamp(1.35rem, 2vw, 1.6rem)', '1.3rem', 1.2, -0.01 ),
		$typo( 'text', 'Szöveg', 'Instrument Sans', '400', '1.06rem', '1rem', 1.65 ),
		$typo( 'accent', 'Gomb', 'Instrument Sans', '600', '0.95rem', '0.95rem' ),
	],
	'custom_typography' => [
		$typo( 'pzh2', 'Szekciócím', 'Fraunces', '500', 'clamp(2rem, 3.6vw, 3.1rem)', '2rem', 1.08, -0.015 ),
		$typo( 'pzmono1', 'Címke (mono)', 'JetBrains Mono', '500', '0.75rem', '0.72rem', 1.4, 0.14 ),
		$typo( 'pzstat', 'Szám', 'Fraunces', '500', 'clamp(2.4rem, 4vw, 3.4rem)', '2.2rem', 1 ),
	],
	'body_background_background'    => 'classic',
	'body_background_color'         => '#16100C',
	'body_color'                    => '#F1E6D2',
	'body_typography_typography'    => 'custom',
	'body_typography_font_family'   => 'Instrument Sans',
	'link_normal_color'             => '', // link colours live in the theme CSS (kit CSS prints after it)
	'link_hover_color'              => '',
	'container_width'               => [ 'unit' => 'px', 'size' => 1200 ],
	'button_typography_typography'  => 'custom',
	'button_typography_font_family' => 'Instrument Sans',
	'button_typography_font_weight' => '600',
	'button_typography_font_size'   => [ 'unit' => 'px', 'size' => 15 ],
	'button_text_color'             => '#16100C',
	'button_background_color'       => '#E8592A',
	'button_hover_text_color'       => '#16100C',
	'button_hover_background_color' => '#F1E6D2',
	'button_border_radius'          => [ 'unit' => 'px', 'top' => '999', 'right' => '999', 'bottom' => '999', 'left' => '999', 'isLinked' => true ],
	'button_padding'                => [ 'unit' => 'px', 'top' => '15', 'right' => '26', 'bottom' => '15', 'left' => '26', 'isLinked' => false ],
] ) ] );

// ---------- Roast card (hero HTML widget) ----------
$roast = <<<'SVG'
<div class="pz-roast" role="img" aria-label="Pörkölési görbe: fordulópont 1:30-nál, első roppanás 9:12-nél, ejtés 11:40-nél 213 fokon.">
  <div class="pz-roast__top"><span class="pz-live">Pörkölés · 49. heti adag</span><span>Etiópia · Guji</span></div>
  <svg viewBox="0 0 400 220" aria-hidden="true">
    <defs><linearGradient id="pzGlow" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#E8592A" stop-opacity=".35"/><stop offset="1" stop-color="#E8592A" stop-opacity="0"/></linearGradient></defs>
    <g class="grid"><line x1="0" y1="40" x2="400" y2="40"/><line x1="0" y1="90" x2="400" y2="90"/><line x1="0" y1="140" x2="400" y2="140"/><line x1="0" y1="190" x2="400" y2="190"/></g>
    <text class="axis" x="0" y="34">220°</text><text class="axis" x="0" y="134">120°</text><text class="axis" x="0" y="212">0:00</text><text class="axis" x="364" y="212">12:00</text>
    <path class="glow" d="M0,46 C22,150 42,176 62,178 S150,140 210,108 S310,62 388,50 L388,200 L0,200 Z"/>
    <path class="ror" d="M62,70 C120,92 200,120 260,140 S350,160 388,166"/>
    <path class="bt" d="M0,46 C22,150 42,176 62,178 S150,140 210,108 S310,62 388,50"/>
    <g class="mark m-tp"><line x1="62" y1="178" x2="62" y2="200"/><text x="68" y="196">fordulópont</text></g>
    <g class="mark m-fc"><line x1="306" y1="66" x2="306" y2="200"/><text x="244" y="58">1. roppanás · 9:12</text></g>
    <g class="mark m-drop"><circle cx="388" cy="50" r="5"/></g>
  </svg>
  <dl class="pz-roast__stats"><div><dt>Ejtés</dt><dd>11:40</dd></div><div><dt>Szemhő</dt><dd>213 °C</dd></div><div><dt>Fejlődés</dt><dd>21 %</dd></div></dl>
</div>
SVG;

// Partner cafés come from the "Referenciák" CPT (child theme inc/referenciak.php), edited in wp-admin.
$refs = fn( $atts = '' ) => w( 'shortcode', [ 'shortcode' => "[parazs_referenciak $atts]" ] );

// ---------- Pages ----------
$pages = [];

$pages['fooldal'] = [ 'Főoldal', [
	section( 'primary', [ row( [
		col( 54, [
			eyebrow( 'Ócsa · kistételes pörkölés · 2019 óta' ),
			h( 'Kedden pörkölünk. Csütörtökön már <em>az Ön csészéjében</em> van.', 'h1', 'pzcrema', 'primary', 'pz-display' ),
			p( '<p>Hetente egyszer, 12 kilós adagokban pörkölünk az ócsai műhelyben. Minden csomagon ott a pörkölés napja, így pontosan tudja, mennyire friss, amit iszik.</p>', 'pzmuted' ),
			buttons( [ btn( 'Kávék a boltban', u( 'bolt' ) ), btn( 'Kávézóknak', u( 'kavezoknak' ), 'pz-btn-ghost' ) ] ),
		] ),
		col( 46, [ html( $roast ) ] ),
	] ) ], [ 'padding' => pad( 96, 24, 120, 24 ), 'padding_mobile' => pad( 48, 16, 72, 16 ) ] ),

	section( 'pzcream', [
		row( [
			col( 50, [ eyebrow( 'A folyamat', 'pzdeep' ), h( 'Így lesz a zöld szemből <em>friss kávé</em>', 'h2', 'secondary', 'pzh2', 'pz-display pz-on-light' ) ] ),
			col( 50, [ p( '<p>Nincs raktárban porosodó tasak. Annyit pörkölünk, amennyi a következő héten elfogy; a többi zöld kávéként várja a sorát.</p>', 'text' ) ] ),
		], [ 'flex_align_items' => 'flex-end' ] ),
		row( [
			card( '01 · Zöld kávé', 'Kóstolás után vásárolunk', 'Évente kétszer választunk új tételeket importőröktől. Minden zsákból először mintát pörkölünk és kóstolunk.' ),
			card( '02 · Pörkölés', 'Keddenként, saját görbével', 'Minden tételnek saját pörkölési profilja van. Az adagokat naplózzuk, és kóstolás nélkül egy sem kerül csomagba.' ),
			card( '03 · Csomagolás', 'Csütörtökön már úton van', 'Szerdán csomagolunk szelepes tasakba, csütörtökön adjuk fel. A pörkölés napja minden tasakon rajta van.' ),
		], [ 'flex_align_items' => 'stretch', 'flex_gap' => gap( 32 ), 'padding' => pad( 24, 0, 0, 0 ) ] ),
	] ),

	section( 'primary', [ row( [
		col( 50, [ img( $IMG['dob'], 'pz-photo--wide' ) ] ),
		col( 50, [
			eyebrow( 'Kávézóknak' ),
			h( 'Saját pörkölés, <em>a házuk táján</em>', 'h2', 'pzcrema', 'pzh2', 'pz-display' ),
			p( '<p>Budapest déli kerületeibe és Pest megye déli részére hetente szállítunk. Nem kell nagy tételt vállalniuk, és a beállításban is segítünk.</p>', 'pzmuted' ),
			p( '<ul><li>Heti friss szállítás, akár 3 kilótól</li><li>Ingyenes betanítás a baristáknak</li><li>Saját blend az Önök ízlése szerint</li></ul>', 'pzcrema', 'pz-facts' ),
			buttons( [ btn( 'Együttműködést kérek', u( 'kavezoknak' ) ) ] ),
		] ),
	] ) ] ),

	section( 'pzcream', [
		eyebrow( 'Referenciák', 'pzdeep' ),
		h( 'Ők már <em>tőlünk</em> kérik a kávét', 'h2', 'secondary', 'pzh2', 'pz-display pz-on-light' ),
		$refs( 'kiemelt="1" limit="3"' ),
		buttons( [ btn( 'Összes partnerünk', u( 'referenciak' ), 'pz-btn-ink' ) ] ),
	] ),

	section( 'primary', [
		eyebrow( 'Rendelés' ),
		h( 'Szerda éjfélig rendel, <em>csütörtökön</em> már Önnél van.', 'h2', 'pzcrema', 'pzh2', 'pz-display' ),
		buttons( [ btn( 'Irány a bolt', u( 'bolt' ) ) ], 'center' ),
	], [ 'flex_align_items' => 'center', 'background_image' => [ 'id' => $IMG['sotet'], 'url' => wp_get_attachment_url( $IMG['sotet'] ) ], 'background_size' => 'cover', 'background_position' => 'center center',
		'background_overlay_background' => 'classic', 'background_overlay_color' => '#16100C', 'background_overlay_opacity' => [ 'unit' => 'px', 'size' => 0.78 ], 'css_classes' => 'pz-cta' ] ),
] ];

$pages['rolunk'] = [ 'Rólunk', [
	section( 'pzcream', [ row( [
		col( 55, [
			eyebrow( 'Rólunk', 'pzdeep' ),
			h( 'Két ember, egy dobpörkölő és <em>egy ócsai műhely</em>', 'h1', 'secondary', 'primary', 'pz-display pz-on-light' ),
			p( '<p>2019-ben egy 1 kilós pörkölővel kezdtük a garázsban, mert a környéken nem kaptunk olyan friss kávét, amilyet inni szerettünk volna. Ma egy 12 kilós dobpörkölővel dolgozunk Ócsán, de a módszer ugyanaz maradt: kis adag, sok kóstolás, pontos napló.</p><p>A zöld kávét kóstolás után vesszük, minden tételnek saját pörkölési görbét írunk, és csak azt csomagoljuk, amit mi is szívesen meginnánk.</p>', 'text' ),
		] ),
		col( 45, [ img( $IMG['hutotalca'], 'pz-photo--tall' ) ] ),
	] ) ], [ 'padding' => pad( 88, 24, 112, 24 ) ] ),
	section( 'primary', [ row( [
		col( 33, [ h( '2019', 'p', 'accent', 'pzstat', 'pz-stat' ), h( 'óta pörkölünk', 'p', 'pzmuted', 'pzmono1', 'pz-stat-label' ) ] ),
		col( 33, [ h( '12 kg', 'p', 'accent', 'pzstat', 'pz-stat' ), h( 'egy adag a dobban', 'p', 'pzmuted', 'pzmono1', 'pz-stat-label' ) ] ),
		col( 33, [ h( '14', 'p', 'accent', 'pzstat', 'pz-stat' ), h( 'partnerkávézó', 'p', 'pzmuted', 'pzmono1', 'pz-stat-label' ) ] ),
	], [ 'flex_align_items' => 'flex-start' ] ) ], [ 'padding' => pad( 80, 24, 40, 24 ) ] ),
	section( 'primary', [
		h( 'Amit <em>mindig</em> betartunk', 'h2', 'pzcrema', 'pzh2', 'pz-display' ),
		row( [
			card( 'Frissesség', 'A pörkölés napja a tasakon', 'Nem lejárati időt írunk a tasakra, hanem azt, ami számít: mikor pörköltük.', true ),
			card( 'Átláthatóság', 'Tudjuk, honnan jön', 'Minden kávénál megadjuk a farmot vagy a szövetkezetet, a feldolgozást és a pörkölési profilt.', true ),
			card( 'Kis tétel', 'Annyit, amennyi elfogy', 'Hetente pörkölünk, így a polcon nincs régi kávé. Ha elfogy, a következő kedden jön az új.', true ),
		], [ 'flex_align_items' => 'stretch', 'flex_gap' => gap( 32 ) ] ),
	], [ 'padding' => pad( 40, 24, 112, 24 ) ] ),
] ];

$pages['kavezoknak'] = [ 'Kávézóknak', [
	section( 'primary', [ row( [
		col( 58, [
			eyebrow( 'Kávézóknak, bisztróknak, irodáknak' ),
			h( 'Friss pörkölés <em>minden héten</em>, a beállításban is segítünk', 'h1', 'pzcrema', 'primary', 'pz-display' ),
			p( '<p>Kisebb kávézóknak dolgozunk, ahol számít, mi kerül a csészébe. Nem kérünk éves szerződést, és nem kell raklapszámra rendelni.</p>', 'pzmuted' ),
			buttons( [ btn( 'Kóstolót kérek', u( 'kapcsolat' ) ) ] ),
		] ),
		col( 42, [ img( $IMG['zoldkave'], 'pz-photo--tall' ) ] ),
	] ) ], [ 'padding' => pad( 88, 24, 112, 24 ) ] ),
	section( 'pzcream', [
		h( 'Amit <em>vállalunk</em>', 'h2', 'secondary', 'pzh2', 'pz-display pz-on-light' ),
		row( [
			card( '01', 'Heti friss szállítás', 'Csütörtökönként szállítunk Budapest déli kerületeibe és Pest megye déli részére, akár 3 kilótól.' ),
			card( '02', 'Saját blend', 'Két-három kóstolón összerakjuk az Önök házi blendjét eszpresszóhoz vagy tejes italokhoz.' ),
			card( '03', 'Betanítás és beállítás', 'Kimegyünk, beállítjuk a darálót és a gépet, és megmutatjuk a csapatnak, hogyan tartsák stabilan.' ),
		], [ 'flex_align_items' => 'stretch', 'flex_gap' => gap( 32 ) ] ),
	] ),
	section( 'primary', [ row( [
		col( 45, [ eyebrow( 'Így indulunk' ), h( 'Három lépés az <em>első szállításig</em>', 'h2', 'pzcrema', 'pzh2', 'pz-display' ) ] ),
		col( 55, [ p( '<ul><li>Kóstoló a műhelyben vagy Önöknél, díjmentesen</li><li>Kéthetes próbaszállítás, kötöttség nélkül</li><li>Utána heti rendelés, bármikor módosítható</li></ul>', 'pzcrema', 'pz-facts' ), buttons( [ btn( 'Időpontot kérek kóstolóra', u( 'kapcsolat' ) ) ] ) ] ),
	], [ 'flex_align_items' => 'flex-start' ] ) ] ),
] ];

$pages['referenciak'] = [ 'Referenciák', [
	section( 'pzcream', [
		eyebrow( 'Referenciák', 'pzdeep' ),
		h( 'Kávézók, akiknek <em>hetente</em> pörkölünk', 'h1', 'secondary', 'primary', 'pz-display pz-on-light' ),
		p( '<p>Néhány partnerünk a 14-ből, és amit a közös munkáról mondanak.</p>', 'text' ),
		$refs(),
	], [ 'padding' => pad( 88, 24, 112, 24 ) ] ),
] ];

$contact = '<div class="pz-contact"><dl><div><dt>Műhely és bolt</dt><dd>2364 Ócsa, Malom utca 4.</dd></div><div><dt>Nyitvatartás</dt><dd>Szerda–péntek 9–17, szombat 9–12</dd></div><div><dt>Telefon</dt><dd><a href="tel:+36301234567">+36 30 123 4567</a></dd></div><div><dt>E-mail</dt><dd><a href="mailto:hello@parazs.example">hello@parazs.example</a></dd></div></dl></div>';
// WPForms Lite form, created once by hand (CF7 6.2 needs PHP 8.3, XAMPP has 8.2).
$form_id = (int) get_option( 'parazs_form_id' );
$pages['kapcsolat'] = [ 'Kapcsolat', [
	section( 'pzcream', [ row( [
		col( 42, [
			eyebrow( 'Kapcsolat', 'pzdeep' ),
			h( 'Kóstoljon bele, vagy <em>kérdezzen</em> bátran', 'h1', 'secondary', 'primary', 'pz-display pz-on-light' ),
			p( '<p>Egy munkanapon belül válaszolunk. Kávézóként kóstolót is kérhet: kimegyünk, vagy várjuk a műhelyben.</p>', 'text' ),
			html( $contact ),
		] ),
		col( 58, $form_id ? [ w( 'shortcode', [ 'shortcode' => "[wpforms id=\"$form_id\" title=\"false\"]" ] ) ] : [], [ 'css_classes' => 'pz-form-wrap' ] ),
	], [ 'flex_align_items' => 'flex-start' ] ) ], [ 'padding' => pad( 88, 24, 112, 24 ) ] ),
] ];

$ids = [];
foreach ( $pages as $slug => [ $title, $elements ] ) {
	$existing = get_page_by_path( $slug );
	$id = $existing ? $existing->ID : wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug ] );
	wp_update_post( [ 'ID' => $id, 'post_title' => $title, 'post_status' => 'publish' ] );
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	Plugin::$instance->documents->get( $id, false )->save( [ 'elements' => $elements, 'settings' => [ 'hide_title' => 'yes' ] ] );
	$ids[ $slug ] = $id;
	WP_CLI::log( "$slug -> $id" );
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['fooldal'] );

// ---------- Menu ----------
$menu = wp_get_nav_menu_object( 'Fő menü' );
$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( 'Fő menü' );
foreach ( wp_get_nav_menu_items( $menu_id ) ?: [] as $item ) {
	wp_delete_post( $item->ID, true );
}
$shop = get_page_by_path( 'bolt' );
foreach ( [ [ 'Kávék', $shop ? $shop->ID : 0 ], [ 'Kávézóknak', $ids['kavezoknak'] ], [ 'Referenciák', $ids['referenciak'] ], [ 'Rólunk', $ids['rolunk'] ], [ 'Kapcsolat', $ids['kapcsolat'] ] ] as [ $label, $pid ] ) {
	wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $pid, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ] );
}
$locations = get_theme_mod( 'nav_menu_locations', [] );
$locations['menu-1'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( 'Kit, pages and menu built.' );
