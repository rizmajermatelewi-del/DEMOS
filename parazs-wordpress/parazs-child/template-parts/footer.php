<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$page = function ( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( '/' . $slug . '/' );
};
?>
<footer class="pz-footer">
	<div class="pz-footer__in">
		<div class="pz-footer__brand">
			<p class="pz-footer__name">Parázs Kávépörkölő</p>
			<p>2364 Ócsa, Malom utca 4.<br>Műhelybolt: szerda–péntek 9–17, szombat 9–12</p>
			<p><a href="tel:+36301234567">+36 30 123 4567</a><br><a href="mailto:hello@parazs.example">hello@parazs.example</a></p>
		</div>
		<nav class="pz-footer__col" aria-label="Lábléc menü">
			<p class="pz-footer__label">Oldalak</p>
			<a href="<?php echo esc_url( $page( 'bolt' ) ); ?>">Kávék</a>
			<a href="<?php echo esc_url( $page( 'kavezoknak' ) ); ?>">Kávézóknak</a>
			<a href="<?php echo esc_url( $page( 'referenciak' ) ); ?>">Referenciák</a>
			<a href="<?php echo esc_url( $page( 'rolunk' ) ); ?>">Rólunk</a>
			<a href="<?php echo esc_url( $page( 'kapcsolat' ) ); ?>">Kapcsolat</a>
		</nav>
		<nav class="pz-footer__col" aria-label="Jogi információk">
			<p class="pz-footer__label">Tudnivalók</p>
			<a href="<?php echo esc_url( $page( 'aszf' ) ); ?>">ÁSZF</a>
			<a href="<?php echo esc_url( $page( 'adatkezeles' ) ); ?>">Adatkezelési tájékoztató</a>
			<a href="<?php echo esc_url( $page( 'elallas-visszakuldes' ) ); ?>">Elállás és visszaküldés</a>
		</nav>
	</div>
	<div class="pz-footer__note">
		<p>Bemutató oldal: a Parázs Kávépörkölő kitalált vállalkozás, az adatai nem valósak. Készítette: <a href="https://rizmajerdev.com">RizmajerDev</a>.</p>
		<p>Fotók: Jkafader (CC BY-SA 3.0), Michael Allen Smith (CC BY-SA 2.0), A S M Jobaer (CC BY-SA 4.0), Wikimedia Commons.</p>
	</div>
</footer>
<div class="pz-suti" role="region" aria-label="Sütitájékoztató" hidden>
	<p>Csak a működéshez szükséges sütiket használunk (kosár, bejelentkezés). Nem követjük Önt, és nincs analitika. <a href="<?php echo esc_url( $page( 'adatkezeles' ) ); ?>#sutik">Részletek</a></p>
	<button type="button" class="pz-suti__ok">Rendben</button>
</div>
