<?php
/**
 * "Referenciák": partner cafés, edited by the owner in wp-admin (CPT + ACF fields).
 * Output: [parazs_referenciak limit="3"] on the home page and on /referenciak.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type( 'referencia', [
		'labels'       => [
			'name'          => 'Referenciák',
			'singular_name' => 'Referencia',
			'add_new'       => 'Új partner',
			'add_new_item'  => 'Új partnerkávézó hozzáadása',
			'edit_item'     => 'Partner szerkesztése',
			'all_items'     => 'Összes partner',
			'menu_name'     => 'Referenciák',
		],
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-coffee',
		'supports'     => [ 'title', 'thumbnail', 'page-attributes' ],
	] );
} );

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( [
		'key'      => 'group_parazs_referencia',
		'title'    => 'Partner adatai',
		'location' => [ [ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'referencia' ] ] ],
		'fields'   => [
			[ 'key' => 'field_pz_hely', 'name' => 'hely', 'label' => 'Település / kerület', 'type' => 'text', 'required' => 1, 'placeholder' => 'Dunaharaszti' ],
			[ 'key' => 'field_pz_idezet', 'name' => 'idezet', 'label' => 'Idézet a partnertől', 'type' => 'textarea', 'rows' => 3, 'required' => 1, 'maxlength' => 220,
				'instructions' => 'Egy-két mondat, idézőjel nélkül; az oldal teszi ki.' ],
			[ 'key' => 'field_pz_mioota', 'name' => 'mioota', 'label' => 'Partner mióta (év)', 'type' => 'number', 'min' => 2019, 'max' => 2100 ],
			[ 'key' => 'field_pz_kavek', 'name' => 'kavek', 'label' => 'Milyen kávét visznek', 'type' => 'text', 'placeholder' => 'Ház blend, Etiópia Guji' ],
			[ 'key' => 'field_pz_kiemelt', 'name' => 'kiemelt', 'label' => 'Kiemelt (a főoldalon is látszik)', 'type' => 'true_false', 'ui' => 1 ],
			[ 'key' => 'field_pz_web', 'name' => 'weboldal', 'label' => 'Weboldal', 'type' => 'url' ],
		],
	] );
} );

add_shortcode( 'parazs_referenciak', function ( $atts ) {
	$atts  = shortcode_atts( [ 'limit' => -1, 'kiemelt' => '' ], $atts );
	$args  = [ 'post_type' => 'referencia', 'posts_per_page' => (int) $atts['limit'], 'orderby' => [ 'menu_order' => 'ASC', 'date' => 'DESC' ], 'no_found_rows' => true ];
	if ( $atts['kiemelt'] ) {
		$args['meta_query'] = [ [ 'key' => 'kiemelt', 'value' => '1' ] ];
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$out = '<ul class="pz-refs">';
	foreach ( $q->posts as $p ) {
		$meta = array_filter( [
			get_field( 'mioota', $p->ID ) ? get_field( 'mioota', $p->ID ) . ' óta partner' : '',
			get_field( 'kavek', $p->ID ),
		] );
		$name = esc_html( get_the_title( $p ) );
		$web  = get_field( 'weboldal', $p->ID );
		$out .= '<li class="pz-quote"><blockquote>„' . esc_html( get_field( 'idezet', $p->ID ) ) . '”</blockquote>'
			. '<p class="pz-ref__who">' . ( $web ? '<a href="' . esc_url( $web ) . '" rel="noopener">' . $name . '</a>' : $name ) . ' · ' . esc_html( get_field( 'hely', $p->ID ) ) . '</p>'
			. ( $meta ? '<p class="pz-ref__meta">' . esc_html( implode( ' · ', $meta ) ) . '</p>' : '' )
			. '</li>';
	}
	return $out . '</ul>';
} );
