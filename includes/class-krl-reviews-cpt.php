<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class KLRV_Reviews_CPT {

	public static function register() {
		$labels = [
			'name'               => __( 'Palautteet', 'koiranloma-reviews' ),
			'singular_name'      => __( 'Palaute', 'koiranloma-reviews' ),
			'add_new'            => __( 'Lisää uusi', 'koiranloma-reviews' ),
			'add_new_item'       => __( 'Lisää uusi palaute', 'koiranloma-reviews' ),
			'edit_item'          => __( 'Muokkaa palautetta', 'koiranloma-reviews' ),
			'new_item'           => __( 'Uusi palaute', 'koiranloma-reviews' ),
			'all_items'          => __( 'Kaikki palautteet', 'koiranloma-reviews' ),
			'view_item'          => __( 'Näytä palaute', 'koiranloma-reviews' ),
			'search_items'       => __( 'Etsi palautetta', 'koiranloma-reviews' ),
			'not_found'          => __( 'Ei palautteita', 'koiranloma-reviews' ),
			'not_found_in_trash' => __( 'Ei palautteita roskakorissa', 'koiranloma-reviews' ),
			'menu_name'          => __( 'Palautteet', 'koiranloma-reviews' ),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_icon'          => 'dashicons-format-status',
			'supports'           => [ 'title', 'editor', 'excerpt', 'thumbnail' ],
			'has_archive'        => true,
			// Красивый URL архива: /palautteet
			'rewrite'            => [ 'slug' => 'palautteet', 'with_front' => false ],
			'show_in_rest'       => true, // пригодится на будущее/Гутенберг
		];

		register_post_type( 'krl_review', $args );
	}
}
