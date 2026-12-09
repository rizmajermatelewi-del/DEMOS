<?php
/**
 * Parázs showcase: legal pages (ÁSZF, Adatkezelési tájékoztató, Elállás). Sample texts for a FICTIONAL business,
 * marked as such; a real client's version needs their data and a lawyer's review.
 * Run: php wp-cli.phar --path=C:/xampp/htdocs/parazs --skip-plugins=elementor --user=mate eval-file setup-legal.php
 */

$ceg = [
	'nev'      => 'Parázs Kávé Kft. (kitalált vállalkozás)',
	'szekhely' => '2364 Ócsa, Malom utca 4.',
	'cegj'     => '13-09-000000 (minta)',
	'ado'      => '00000000-2-13 (minta)',
	'email'    => 'hello@parazs.example',
	'tel'      => '+36 30 123 4567',
	'tarhely'  => 'a mindenkori tárhelyszolgáltató (minta: Példa Tárhely Kft., 1234 Budapest, Minta utca 1.)',
];
$minta = '<div class="pz-legal-note"><p><strong>Bemutató oldal.</strong> A Parázs Kávépörkölő kitalált vállalkozás; ez a szöveg minta, nem valódi szerződési feltétel. Valódi webáruházhoz a saját adatokkal, jogi átnézés után használható.</p></div>';
$elallas_url = esc_url( home_url( "/elallas-visszakuldes/" ) );
$upd   = '<p class="pz-legal-date">Hatályos: 2026. december 9.</p>';

$aszf = $minta . $upd . <<<HTML
<h2>1. A szolgáltató adatai</h2>
<ul><li>Név: {$ceg['nev']}</li><li>Székhely és üzlet: {$ceg['szekhely']}</li><li>Cégjegyzékszám: {$ceg['cegj']}</li><li>Adószám: {$ceg['ado']}</li><li>E-mail: {$ceg['email']}, telefon: {$ceg['tel']}</li><li>Tárhelyszolgáltató: {$ceg['tarhely']}</li></ul>

<h2>2. A szerződés tárgya és nyelve</h2>
<p>A webáruházban pörkölt kávét és kóstolócsomagot értékesítünk. A szerződés magyar nyelven, elektronikus úton jön létre, nem minősül írásba foglalt szerződésnek, és nem iktatjuk. A megrendelés adatait e-mailben visszaigazoljuk.</p>

<h2>3. Árak</h2>
<p>Az árak forintban értendők, és tartalmazzák a 27% áfát. A szállítási díjat a pénztárban, a rendelés elküldése előtt mutatjuk. Nyilvánvalóan hibás ár (például 0 Ft) esetén nem vagyunk kötelesek a terméket az adott áron szállítani; ilyenkor felajánljuk a helyes áron történő teljesítést, vagy Ön elállhat a rendeléstől.</p>

<h2>4. A rendelés menete</h2>
<ol><li>Válassza ki a kávét, a kiszerelést és az őrlést, majd tegye a kosárba.</li><li>A pénztárban adja meg a számlázási és szállítási adatait, válassza ki a szállítási és fizetési módot.</li><li>Ellenőrizze az adatokat; a „Megrendelés” gombbal fizetési kötelezettséggel járó ajánlatot tesz.</li><li>Rendelését e-mailben azonnal visszaigazoljuk; a szerződés ezzel jön létre.</li></ol>
<p>Az adatbeviteli hibákat a rendelés elküldése előtt a pénztárban javíthatja; elküldés után írjon nekünk e-mailt.</p>

<h2>5. Fizetés</h2>
<ul><li><strong>Utánvét:</strong> készpénzzel vagy kártyával a futárnál.</li><li><strong>Banki átutalás:</strong> a jóváírás után adjuk fel a csomagot.</li></ul>
<p>A számlát elektronikusan, e-mailben küldjük.</p>

<h2>6. Szállítás</h2>
<p>Keddenként pörkölünk, szerdán csomagolunk, csütörtökön adjuk fel a szerda éjfélig beérkezett rendeléseket.</p>
<ul><li>Foxpost csomagautomata: 1 290 Ft</li><li>GLS házhozszállítás: 1 990 Ft</li><li>15 000 Ft feletti rendelésnél a GLS-szállítás ingyenes.</li><li>Személyes átvétel az ócsai műhelyben (szerda–szombat): ingyenes.</li></ul>

<h2>7. Elállás</h2>
<p>Fogyasztóként a termék átvételétől számított 14 napon belül indoklás nélkül elállhat a szerződéstől. A részleteket, a kivételeket és a nyilatkozatmintát az <a href="{$elallas_url}">Elállás és visszaküldés</a> oldalon találja.</p>

<h2>8. Szavatosság</h2>
<p>Hibás teljesítés esetén kellékszavatossági vagy termékszavatossági igényt érvényesíthet a Polgári Törvénykönyv szerint. Ha a kávé sérült csomagolásban érkezik, kérjük, a futár jelenlétében vegyen fel jegyzőkönyvet, vagy küldjön fotót e-mailben; pótoljuk vagy visszatérítjük az árát.</p>

<h2>9. Panaszkezelés és jogorvoslat</h2>
<p>Panaszát e-mailben vagy telefonon jelezheti; írásbeli panaszra 30 napon belül érdemben válaszolunk. Ha a panaszt elutasítjuk, a lakóhelye vagy tartózkodási helye szerint illetékes békéltető testülethez vagy bírósághoz fordulhat, illetve a fogyasztóvédelmi hatóságnál tehet panaszt.</p>

<h2>10. Irányadó jog</h2>
<p>A szerződésre a magyar jog, különösen a Polgári Törvénykönyvről szóló 2013. évi V. törvény, az elektronikus kereskedelmi szolgáltatásokról szóló 2001. évi CVIII. törvény és a fogyasztó és a vállalkozás közötti szerződések részletes szabályairól szóló 45/2014. (II. 26.) Korm. rendelet az irányadó.</p>
HTML;

$adat = $minta . $upd . <<<HTML
<h2>1. Az adatkezelő</h2>
<p>{$ceg['nev']}, {$ceg['szekhely']}, e-mail: {$ceg['email']}, telefon: {$ceg['tel']}.</p>

<h2>2. Milyen adatokat, miért és meddig kezelünk</h2>
<figure class="wp-block-table"><table><thead><tr><th>Cél</th><th>Adatok</th><th>Jogalap</th><th>Időtartam</th></tr></thead><tbody>
<tr><td>Rendelés teljesítése, kiszállítás</td><td>név, cím, e-mail, telefonszám, a rendelés tartalma</td><td>szerződés teljesítése (GDPR 6. cikk (1) b))</td><td>a teljesítés és az igényérvényesítési idő (5 év) végéig</td></tr>
<tr><td>Számlázás</td><td>név, számlázási cím, adószám (cégnél), összeg</td><td>jogi kötelezettség (GDPR 6. cikk (1) c), Számv. tv. 169. §)</td><td>8 év</td></tr>
<tr><td>Kapcsolatfelvételi űrlap, e-mail</td><td>név, e-mail, telefonszám (nem kötelező), üzenet</td><td>hozzájárulás (GDPR 6. cikk (1) a))</td><td>a megkeresés lezárásától számított 1 év, vagy a hozzájárulás visszavonásáig</td></tr>
<tr><td>Vásárlói fiók (nem kötelező)</td><td>név, e-mail, címek, korábbi rendelések</td><td>hozzájárulás (GDPR 6. cikk (1) a))</td><td>a fiók törléséig</td></tr>
</tbody></table></figure>

<h2>3. Kik férnek hozzá az adatokhoz (adatfeldolgozók)</h2>
<ul><li>Tárhelyszolgáltató: {$ceg['tarhely']}, a weboldal és az adatbázis tárolása.</li><li>Foxpost Zrt. és GLS General Logistics Systems Hungary Kft.: a csomag kiszállítása (név, cím, telefonszám, e-mail).</li><li>Könyvelő és számlázóprogram: a számla kiállítása és megőrzése.</li></ul>
<p>Adatot harmadik országba nem továbbítunk, és nem adunk el.</p>

<h2 id="sutik">4. Sütik</h2>
<p>Az oldal csak a működéshez szükséges sütiket használja, ezekhez nem kell hozzájárulás. Analitikát, hirdetési vagy követő sütit nem használunk, és a betűtípusokat is a saját tárhelyünkről töltjük be.</p>
<figure class="wp-block-table"><table><thead><tr><th>Süti</th><th>Mire való</th><th>Élettartam</th></tr></thead><tbody>
<tr><td>woocommerce_cart_hash, woocommerce_items_in_cart</td><td>a kosár tartalmának megőrzése</td><td>munkamenet</td></tr>
<tr><td>wp_woocommerce_session_*</td><td>a kosár és a pénztár munkamenete</td><td>2 nap</td></tr>
<tr><td>wordpress_logged_in_*, wordpress_sec_*</td><td>bejelentkezés a vásárlói fiókba</td><td>munkamenet vagy 14 nap</td></tr>
<tr><td>pz_suti_info</td><td>megjegyzi, hogy a sütitájékoztatót bezárta</td><td>1 év</td></tr>
</tbody></table></figure>

<h2>5. Az Ön jogai</h2>
<p>Kérhet tájékoztatást az adatairól, kérheti a helyesbítésüket, törlésüket, kezelésük korlátozását, és élhet az adathordozhatósághoz való jogával. A hozzájáruláson alapuló adatkezelésnél a hozzájárulását bármikor visszavonhatja. Kérését e-mailben küldje el; 30 napon belül válaszolunk.</p>

<h2>6. Jogorvoslat</h2>
<p>Panaszával a Nemzeti Adatvédelmi és Információszabadság Hatósághoz fordulhat (NAIH, 1055 Budapest, Falk Miksa utca 9–11., ugyfelszolgalat@naih.hu, www.naih.hu), vagy bírósághoz fordulhat.</p>
HTML;

$elall = $minta . $upd . <<<HTML
<h2>Elállási jog</h2>
<p>Fogyasztóként a termék átvételétől számított 14 napon belül indoklás nélkül elállhat a vásárlástól. Az elállási jog határidőben gyakoroltnak minősül, ha a nyilatkozatát 14 napon belül elküldi.</p>

<h2>Mikor nem lehet elállni</h2>
<p>A 45/2014. (II. 26.) Korm. rendelet 29. §-a alapján nem gyakorolható az elállási jog:</p>
<ul><li>az Ön kérésére megőrölt kávé esetén, mert az az Ön utasítása alapján, személyre szabottan készül;</li><li>felbontott, zárt csomagolású kávé esetén, mert az élelmiszer egészségvédelmi és higiéniai okokból felbontás után nem küldhető vissza.</li></ul>
<p>Bontatlan, szemes kávé és bontatlan kóstolócsomag visszaküldhető.</p>

<h2>Az elállás menete</h2>
<ol><li>Küldjön e-mailt a <a href="mailto:{$ceg['email']}">{$ceg['email']}</a> címre a lenti nyilatkozatmintával vagy egy egyértelmű nyilatkozattal.</li><li>A terméket a nyilatkozattól számított 14 napon belül küldje vissza a {$ceg['szekhely']} címre; a visszaküldés költsége Önt terheli.</li><li>A termék árát és az alap szállítási díjat a nyilatkozattól számított 14 napon belül visszatérítjük, ugyanazzal a fizetési móddal; a visszatérítést visszatarthatjuk, amíg a terméket vissza nem kaptuk.</li></ol>

<h2>Elállási nyilatkozatminta</h2>
<blockquote><p>Címzett: {$ceg['nev']}, {$ceg['szekhely']}, {$ceg['email']}</p><p>Alulírott kijelentem, hogy gyakorlom elállási jogomat az alábbi termék(ek) adásvételére irányuló szerződés tekintetében: …</p><p>Rendelés száma, átvétel dátuma: …<br>A fogyasztó neve és címe: …<br>Kelt: …</p></blockquote>
HTML;

$pages = [
	[ 'aszf', 'Általános szerződési feltételek', $aszf, 0 ],
	[ 'adatkezeles', 'Adatkezelési tájékoztató', $adat, (int) get_option( 'wp_page_for_privacy_policy' ) ],
	[ 'elallas-visszakuldes', 'Elállás és visszaküldés', $elall, (int) get_option( 'woocommerce_refund_returns_page_id' ) ],
];
foreach ( $pages as [ $slug, $title, $content, $reuse ] ) {
	$found = get_page_by_path( $slug );
	$id    = wp_insert_post( [ 'ID' => $reuse ?: ( $found ? $found->ID : 0 ), 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ] );
	update_post_meta( $id, '_wp_page_template', 'default' );
	WP_CLI::log( "$slug -> $id" );
	if ( 'aszf' === $slug ) {
		update_option( 'woocommerce_terms_page_id', $id );
	}
}
update_option( 'woocommerce_checkout_terms_and_conditions_checkbox_text', 'Elolvastam és elfogadom az [terms]et.' );
update_option( 'woocommerce_checkout_privacy_policy_text', 'Személyes adatait a rendelés teljesítéséhez kezeljük; részletek az [privacy_policy]ban.' );
WP_CLI::success( 'Legal pages ready.' );
