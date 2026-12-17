<?php
/**
 * Oude links blijven werken.
 *
 * De pagina's Bestuur, Dwarsbalk, Sponsoren, Contact en Vrienden houden hun bestaande
 * adres. Alleen de oude NextGEN-albumlinks (bv. /fotoalbum/?album=all&gallery=34)
 * worden permanent (301) doorgestuurd naar het nieuwe albumadres, zodat gedeelde
 * links in WhatsApp en zoekresultaten blijven werken.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore
	$gid = 0;
	if ( isset( $_GET['gallery'] ) && is_numeric( $_GET['gallery'] ) ) { // phpcs:ignore
		$gid = (int) $_GET['gallery']; // phpcs:ignore
	} elseif ( preg_match( '#/(?:nggallery/)?(?:album/[^/]+/)?gallery/(\d+)/?#', $uri, $m ) ) {
		$gid = (int) $m[1];
	}
	if ( $gid ) {
		$album = get_posts( array( 'post_type' => 'album', 'posts_per_page' => 1, 'meta_key' => 'dw_ngg_gid', 'meta_value' => $gid, 'fields' => 'ids' ) );
		if ( $album ) {
			wp_safe_redirect( get_permalink( $album[0] ), 301 );
			exit;
		}
	}
	// /695: de oude knop "Download het Dwarsliggers magazine!" -> het overzicht van de boekjes.
	if ( preg_match( '#^' . preg_quote( untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ), '#' ) . '/695/?(\?|$)#', $uri ) ) {
		wp_safe_redirect( get_post_type_archive_link( 'magazine' ), 301 );
		exit;
	}
	// /fotoalbum/?album=all (oud overzicht) -> nieuw overzicht.
	if ( isset( $_GET['album'] ) && ! $gid && preg_match( '#/fotoalbum/?(\?|$)#', $uri ) ) { // phpcs:ignore
		wp_safe_redirect( get_post_type_archive_link( 'album' ), 301 );
		exit;
	}
}, 20 );

/** Overzicht voor de migratiehandleiding: Gereedschap > Dwarsliggers-overname toont deze tabel. */
function dw_url_overzicht() {
	$rijen = array(
		array( '/', '/', 'Homepage (vernieuwd)' ),
		array( '/fotoalbum/', '/fotoalbum/', 'Fotoarchief (nieuw overzicht, zelfde adres)' ),
		array( '/fotoalbum/?album=all&gallery=N', '/fotoalbum/{albumnaam}/', '301-doorverwijzing per album' ),
		array( '/bestuur/', '/bestuur/', 'Zelfde adres, nieuw ontwerp' ),
		array( '/dwarsbalk/', '/dwarsbalk/', 'Zelfde adres, nieuw ontwerp' ),
		array( '/sponsoren/', '/sponsoren/', 'Zelfde adres, nieuw ontwerp' ),
		array( '/contact/', '/contact/', 'Zelfde adres, nieuw ontwerp + formulier' ),
		array( '/vrienden-van-dwarsliggers/', '/vrienden-van-dwarsliggers/', 'Zelfde adres, nieuw ontwerp + formulier' ),
		array( '/695', '/magazine/', 'Oude magazinelink (gaf op de oude site een 404): 301-doorverwijzing naar het overzicht van de boekjes' ),
		array( '(extern) app.clubcollect.com/ma/…', 'ongewijzigd', 'Ledenportaal ClubCollect' ),
		array( '—', '/over-ons/', 'Nieuw' ),
		array( '—', '/agenda/', 'Nieuw: feestkalender' ),
		array( '—', '/magazine/', 'Nieuw: overzicht van de boekjes (menukopje "Boekje")' ),
		array( '—', '/nieuws/', 'Nieuw: nieuws (alleen als er berichten zijn)' ),
		array( '—', '/privacyverklaring/', 'Nieuw' ),
	);
	return $rijen;
}
