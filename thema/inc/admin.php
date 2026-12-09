<?php
/**
 * Beheer zo eenvoudig mogelijk maken voor bestuursleden.
 */

defined( 'ABSPATH' ) || exit;

/** Dashboardblok met de meest gebruikte taken. */
add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'dw_snel', 'Dwarsliggers: snel aan de slag', function () {
		$knoppen = array(
			array( 'Nieuw evenement', admin_url( 'post-new.php?post_type=evenement' ), 'calendar-alt' ),
			array( 'Nieuw fotoalbum', admin_url( 'post-new.php?post_type=album' ), 'format-gallery' ),
			array( 'Nieuw nieuwsbericht', admin_url( 'post-new.php' ), 'megaphone' ),
			array( 'Nieuwe sponsor', admin_url( 'post-new.php?post_type=sponsor' ), 'heart' ),
			array( 'Dwarsbalk-winnaar', admin_url( 'post-new.php?post_type=dwarsbalk' ), 'awards' ),
			array( 'Bestuur aanpassen', admin_url( 'edit.php?post_type=bestuurslid' ), 'groups' ),
			array( 'Aftellen & openingsfoto', admin_url( 'customize.php?autofocus[panel]=dw' ), 'clock' ),
			array( 'Handleiding', admin_url( 'index.php?page=dw-handleiding' ), 'book' ),
		);
		echo '<div class="dw-snel">';
		foreach ( $knoppen as $k ) {
			echo '<a class="dw-snel__knop" href="' . esc_url( $k[1] ) . '"><span class="dashicons dashicons-' . esc_attr( $k[2] ) . '"></span>' . esc_html( $k[0] ) . '</a>';
		}
		echo '</div>';
		$nieuw = get_posts( array( 'post_type' => 'inzending', 'post_status' => 'private', 'posts_per_page' => 5, 'date_query' => array( array( 'after' => '14 days ago' ) ) ) );
		if ( $nieuw ) {
			echo '<h3 style="margin-top:16px">Nieuwe inzendingen (14 dagen)</h3><ul>';
			foreach ( $nieuw as $p ) {
				echo '<li><a href="' . esc_url( get_edit_post_link( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a> – ' . esc_html( dw_post_datum( $p, 'j M' ) ) . '</li>';
			}
			echo '</ul>';
		}
		echo '<p class="description">Het ledenportaal en de ledenadministratie staan bij ClubCollect en worden niet via deze website beheerd.</p>';
	} );
	// Bovenaan het dashboard zetten.
	global $wp_meta_boxes;
	$normaal = $wp_meta_boxes['dashboard']['normal']['core'];
	$eigen   = array( 'dw_snel' => $normaal['dw_snel'] );
	unset( $normaal['dw_snel'] );
	$wp_meta_boxes['dashboard']['normal']['core'] = array_merge( $eigen, $normaal ); // phpcs:ignore
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
} );

/** Handleiding in het beheer, zodat nieuwe bestuursleden hem altijd terugvinden. */
add_action( 'admin_menu', function () {
	add_dashboard_page( 'Handleiding website', 'Handleiding website', 'edit_posts', 'dw-handleiding', function () {
		echo '<div class="wrap dw-handleiding">';
		$f = DW_DIR . '/docs/beheerhandleiding.html';
		if ( file_exists( $f ) ) {
			echo wp_kses_post( file_get_contents( $f ) ); // phpcs:ignore
		} else {
			echo '<h1>Handleiding</h1><p>De handleiding staat in de map docs van het thema.</p>';
		}
		echo '</div>';
	} );
} );

/** Handige kolommen in de beheerlijsten. */
$dw_kolommen = array(
	'evenement'   => array( 'dw_datum' => 'Datum', 'dw_locatie' => 'Locatie' ),
	'album'       => array( 'dw_cover' => 'Cover', 'dw_datum' => 'Datum', 'dw_aantal' => 'Foto\'s' ),
	'bestuurslid' => array( 'dw_functie' => 'Functie', 'menu_order' => 'Volgorde' ),
	'dwarsbalk'   => array( 'dw_jaar' => 'Jaar' ),
	'sponsor'     => array( 'dw_logo' => 'Logo', 'dw_website' => 'Website' ),
	'magazine'    => array( 'dw_jaar' => 'Jaar' ),
);
foreach ( $dw_kolommen as $type => $extra ) {
	add_filter( "manage_{$type}_posts_columns", function ( $c ) use ( $extra ) {
		$nieuw = array();
		foreach ( $c as $k => $v ) {
			$nieuw[ $k ] = $v;
			if ( 'title' === $k ) {
				$nieuw = array_merge( $nieuw, $extra );
			}
		}
		return $nieuw;
	} );
	add_action( "manage_{$type}_posts_custom_column", function ( $col, $id ) {
		switch ( $col ) {
			case 'dw_datum':
				$d = get_post_meta( $id, 'dw_datum', true );
				echo $d ? esc_html( dw_datum( strtotime( $d ), 'j M Y' ) ) : '—';
				break;
			case 'dw_cover':
				$c = dw_album_cover( $id, 480 );
				echo $c ? '<img src="' . esc_url( $c['url'] ) . '" alt="" style="width:72px;height:48px;object-fit:cover;border-radius:3px">' : '—';
				break;
			case 'dw_aantal':
				echo (int) dw_album_aantal( $id );
				break;
			case 'dw_logo':
				echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, array( 80, 40 ), array( 'style' => 'max-height:40px;width:auto' ) ) : '<span class="description">Nog geen logo</span>';
				break;
			case 'menu_order':
				echo (int) get_post_field( 'menu_order', $id );
				break;
			default:
				$v = get_post_meta( $id, $col, true );
				echo $v ? esc_html( $v ) : '—';
		}
	}, 10, 2 );
}

/** Sorteer de beheerlijsten logisch. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || isset( $_GET['orderby'] ) ) { // phpcs:ignore
		return;
	}
	$t = $q->get( 'post_type' );
	if ( in_array( $t, array( 'bestuurslid', 'sponsor', 'vriend' ), true ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	} elseif ( 'dwarsbalk' === $t ) {
		$q->set( 'meta_key', 'dw_jaar' );
		$q->set( 'orderby', 'meta_value_num' );
		$q->set( 'order', 'DESC' );
	} elseif ( 'evenement' === $t ) {
		$q->set( 'meta_key', 'dw_datum' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
	}
} );

/** Duidelijke placeholder bij de titel. */
add_filter( 'enter_title_here', function ( $t, $post ) {
	$map = array(
		'evenement'   => 'Naam van het evenement, bv. Carnavalsoptocht Deurningen',
		'album'       => 'Naam van het album, bv. Gala 2025',
		'bestuurslid' => 'Voor- en achternaam',
		'dwarsbalk'   => 'Naam van de winnaar',
		'sponsor'     => 'Naam van het bedrijf',
		'vriend'      => 'Naam van de vriend',
		'magazine'    => 'Naam of editie, bv. Dwarsliggers-magazine 2026',
	);
	return isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : $t;
}, 10, 2 );

/** De blok-editor alleen voor nieuws en pagina's; de rest gebruikt eenvoudige formulieren. */
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array( 'post', 'page' ), true ) ? $use : false;
}, 10, 2 );
