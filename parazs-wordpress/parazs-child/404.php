<?php
/**
 * 404: Hungarian, on-brand (Hello Elementor ships no hu_HU translation).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<main id="content" class="site-main pz-404">
	<p class="pz-404__code">404 · túlpörkölve</p>
	<h1>Ez az oldal <em>nem került a dobba.</em></h1>
	<p>A keresett oldal nem létezik, vagy elköltözött. A friss kávé viszont megvan.</p>
	<p class="pz-404__actions">
		<a class="pz-404__btn" href="<?php echo esc_url( $shop ); ?>">Kávék a boltban</a>
		<a class="pz-404__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">Vissza a főoldalra</a>
	</p>
</main>
<?php
get_footer();
