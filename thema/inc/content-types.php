<?php
/**
 * Inhoudstypen: alles wat het bestuur zelf beheert.
 *
 * - Evenementen       (feestkalender, /agenda/)
 * - Fotoalbums        (/fotoalbum/)
 * - Bestuursleden     (/bestuur/)
 * - Gouden Dwarsbalk  (/dwarsbalk/)
 * - Sponsoren         (/sponsoren/)
 * - Vrienden          (/vrienden-van-dwarsliggers/)
 * - Magazines         (/magazine/)
 * - Inzendingen       (formulieren, alleen zichtbaar in het beheer)
 * Nieuws gebruikt de standaard WordPress-berichten.
 */

defined( 'ABSPATH' ) || exit;

function dw_labels( $enkel, $meervoud, $nieuw = 'Nieuw' ) {
	return array(
		'name'               => $meervoud,
		'singular_name'      => $enkel,
		'add_new'            => $nieuw . ' toevoegen',
		'add_new_item'       => $nieuw . ' ' . strtolower( $enkel ) . ' toevoegen',
		'edit_item'          => ucfirst( strtolower( $enkel ) ) . ' bewerken',
		'new_item'           => $nieuw . ' ' . strtolower( $enkel ),
		'view_item'          => ucfirst( strtolower( $enkel ) ) . ' bekijken',
		'search_items'       => $meervoud . ' zoeken',
		'not_found'          => 'Nog niets gevonden',
		'not_found_in_trash' => 'Niets in de prullenbak',
		'all_items'          => 'Alle ' . strtolower( $meervoud ),
		'menu_name'          => $meervoud,
	);
}

add_action( 'init', function () {

	register_post_type( 'evenement', array(
		'labels'        => dw_labels( 'Evenement', 'Feestkalender', 'Nieuw' ),
		'public'        => true,
		'has_archive'   => 'agenda',
		'rewrite'       => array( 'slug' => 'agenda', 'with_front' => false ),
		'menu_icon'     => 'dashicons-calendar-alt',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'evenement_type', 'evenement', array(
		'labels'            => array( 'name' => 'Soorten evenement', 'singular_name' => 'Soort evenement', 'add_new_item' => 'Nieuwe soort toevoegen', 'menu_name' => 'Soorten' ),
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'agenda/soort', 'with_front' => false ),
	) );

	register_post_type( 'album', array(
		'labels'        => dw_labels( 'Fotoalbum', 'Fotoalbums', 'Nieuw' ),
		'public'        => true,
		'has_archive'   => 'fotoalbum',
		'rewrite'       => array( 'slug' => 'fotoalbum', 'with_front' => false ),
		'menu_icon'     => 'dashicons-format-gallery',
		'menu_position' => 6,
		'supports'      => array( 'title', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'album_categorie', 'album', array(
		'labels'            => array( 'name' => 'Albumcategorieën', 'singular_name' => 'Albumcategorie', 'add_new_item' => 'Nieuwe categorie toevoegen', 'menu_name' => 'Categorieën' ),
		'hierarchical'      => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'fotoalbum/categorie', 'with_front' => false ),
	) );

	register_post_type( 'bestuurslid', array(
		'labels'             => dw_labels( 'Bestuurslid', 'Bestuur' ),
		'public'             => false,
		'show_ui'            => true,
		'menu_icon'          => 'dashicons-groups',
		'menu_position'      => 7,
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'dwarsbalk', array(
		'labels'             => dw_labels( 'Winnaar', 'Gouden Dwarsbalk' ),
		'public'             => false,
		'show_ui'            => true,
		'menu_icon'          => 'dashicons-awards',
		'menu_position'      => 8,
		'supports'           => array( 'title', 'thumbnail' ),
	) );

	register_post_type( 'sponsor', array(
		'labels'             => dw_labels( 'Sponsor', 'Sponsoren' ),
		'public'             => false,
		'show_ui'            => true,
		'menu_icon'          => 'dashicons-heart',
		'menu_position'      => 9,
		'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
	) );

	register_post_type( 'vriend', array(
		'labels'             => dw_labels( 'Vriend', 'Vrienden' ),
		'public'             => false,
		'show_ui'            => true,
		'menu_icon'          => 'dashicons-smiley',
		'menu_position'      => 10,
		'supports'           => array( 'title', 'page-attributes' ),
	) );

	register_post_type( 'magazine', array(
		'labels'        => dw_labels( 'Magazine', 'Magazines' ),
		'public'        => true,
		'has_archive'   => 'magazine',
		'rewrite'       => array( 'slug' => 'magazine', 'with_front' => false ),
		'menu_icon'     => 'dashicons-book-alt',
		'menu_position' => 11,
		'supports'      => array( 'title', 'thumbnail', 'excerpt' ),
		'exclude_from_search' => false,
	) );

	register_post_type( 'inzending', array(
		'labels'          => dw_labels( 'Inzending', 'Inzendingen' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** Berichten heten in het beheer "Nieuws". */
add_action( 'admin_menu', function () {
	global $menu, $submenu;
	foreach ( (array) $menu as $k => $item ) {
		if ( isset( $item[2] ) && 'edit.php' === $item[2] ) {
			$menu[ $k ][0] = 'Nieuws'; // phpcs:ignore
		}
	}
	if ( isset( $submenu['edit.php'][5][0] ) ) {
		$submenu['edit.php'][5][0] = 'Alle nieuwsberichten'; // phpcs:ignore
	}
} );

/** Na het activeren van het thema de permalinks vernieuwen (inhoudstypen zijn dan al geregistreerd). */
add_action( 'after_switch_theme', function () {
	flush_rewrite_rules();
} );

/** Zorg dat de standaardcategorieën bestaan. */
function dw_standaard_termen() {
	foreach ( array( 'Gala', 'Optocht', 'Opkomst', 'Night Before', 'Receptie', 'Overig' ) as $t ) {
		if ( ! term_exists( $t, 'album_categorie' ) ) {
			wp_insert_term( $t, 'album_categorie' );
		}
	}
	foreach ( array( 'Optocht', 'Gala', 'Opkomst', 'Feestavond', 'Night Before', 'Receptie', 'Verenigingsactiviteit' ) as $t ) {
		if ( ! term_exists( $t, 'evenement_type' ) ) {
			wp_insert_term( $t, 'evenement_type' );
		}
	}
}
add_action( 'after_switch_theme', 'dw_standaard_termen', 20 );

/** Evenementen ophalen: aankomend (oplopend) of afgelopen (aflopend). */
function dw_evenementen( $soort = 'aankomend', $aantal = -1 ) {
	$nu = current_time( 'Y-m-d' );
	return get_posts( array(
		'post_type'      => 'evenement',
		'posts_per_page' => $aantal,
		'meta_key'       => 'dw_datum',
		'orderby'        => 'meta_value',
		'order'          => 'aankomend' === $soort ? 'ASC' : 'DESC',
		'meta_query'     => array(
			array(
				'key'     => 'dw_datum_eind_sort',
				'value'   => $nu,
				'compare' => 'aankomend' === $soort ? '>=' : '<',
				'type'    => 'CHAR', // Y-m-d sorteert correct als tekst (en werkt op elke database).
			),
		),
	) );
}

/** Tijdstempel van een evenement (begin). */
function dw_evenement_ts( $post_id ) {
	$d = get_post_meta( $post_id, 'dw_datum', true );
	$t = get_post_meta( $post_id, 'dw_tijd', true );
	if ( ! $d ) {
		return 0;
	}
	$dt = date_create( $d . ' ' . ( $t ? $t : '00:00' ), wp_timezone() );
	return $dt ? $dt->getTimestamp() : 0;
}

/** Bewaar een sorteerdatum (einddatum of begindatum) zodat afgelopen evenementen automatisch archiveren. */
add_action( 'save_post_evenement', function ( $post_id ) {
	$begin = get_post_meta( $post_id, 'dw_datum', true );
	$eind  = get_post_meta( $post_id, 'dw_datum_eind', true );
	update_post_meta( $post_id, 'dw_datum_eind_sort', $eind ? $eind : $begin );
}, 30 );

/** Standaardvolgorde in de lijsten. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'album' ) || $q->is_tax( 'album_categorie' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', 'date' );
		$q->set( 'order', 'DESC' );
	}
	if ( $q->is_post_type_archive( 'evenement' ) || $q->is_tax( 'evenement_type' ) ) {
		$q->set( 'posts_per_page', -1 );
	}
	if ( $q->is_post_type_archive( 'magazine' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', 'date' );
		$q->set( 'order', 'DESC' );
	}
} );

/** Bestuursleden, sponsoren, vrienden, winnaars in de juiste volgorde. */
function dw_lijst( $type, $extra = array() ) {
	$args = array(
		'post_type'      => $type,
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	);
	if ( 'dwarsbalk' === $type ) {
		$args['meta_key'] = 'dw_jaar';
		$args['orderby']  = 'meta_value_num';
		$args['order']    = 'DESC';
	}
	return get_posts( array_merge( $args, $extra ) );
}
