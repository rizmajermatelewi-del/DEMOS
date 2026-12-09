<?php
/**
 * Parázs Kávépörkölő child theme (Hello Elementor).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/referenciak.php';

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parazs', get_stylesheet_uri(), [ 'hello-elementor-theme-style' ], filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_enqueue_script( 'parazs', get_stylesheet_directory_uri() . '/parazs.js', [], filemtime( get_stylesheet_directory() . '/parazs.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'parazs-woo', get_stylesheet_directory_uri() . '/woo.css', [ 'parazs' ], filemtime( get_stylesheet_directory() . '/woo.css' ) );
	}
}, 20 );

// ponytail: header/footer.css styles Hello's own header markup, which this theme replaces.
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'hello-elementor-header-footer' );
}, 30 );

// Product images are flat bag illustrations: hover-zoom adds nothing and its 1200px layer overflows on phones.
add_action( 'after_setup_theme', function () {
	remove_theme_support( 'wc-product-gallery-zoom' );
}, 20 );

function parazs_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

// Keep the header cart count right after AJAX add-to-cart.
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$fragments['span.pz-cart__count'] = '<span class="pz-cart__count">' . (int) parazs_cart_count() . '</span>';
	return $fragments;
} );

// Hello Elementor has no hu_HU language pack; translate the one string it prints on every page.
add_filter( 'gettext_hello-elementor', function ( $translation, $text ) {
	return 'Skip to content' === $text ? 'Ugrás a tartalomhoz' : $translation;
}, 10, 2 );

// WooCommerce styles only where Woo renders; the cart-count fragment script stays everywhere (cached pages need it).
add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'is_woocommerce' ) && ! ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		foreach ( [ 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'wc-blocks-style' ] as $handle ) {
			wp_dequeue_style( $handle );
		}
		wp_dequeue_script( 'wc-add-to-cart' );
		wp_dequeue_script( 'woocommerce' );
	}
}, 99 );

// Skip link: Elementor pages have no #content, so point it at a target placed right after the header.
add_filter( 'hello_elementor_skip_link_url', fn() => '#pz-main' );

// No emoji script/styles: the site uses none, and it costs a request on every page.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// Self-hosted Hungarian subsets (fonts/, built by agency-outreach/wp-showcase/fonts/subset.py); Elementor's Google loader is off.
// Preload the heading fonts: the H1 is the LCP element.
add_action( 'wp_head', function () {
	foreach ( [ 'fraunces', 'fraunces-italic' ] as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_stylesheet_directory_uri() . "/fonts/$font.woff2" ) );
	}
}, 2 );
