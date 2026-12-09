<?php
/**
 * Richt een lege WordPress (Playground) in voor het bekijken van het thema:
 * testinhoud uit de overnametool, en een klein stukje NextGEN-fotoarchief met de tien foto's
 * (plus een paar uit Gala foto's 2026) uit lokaal/playground-fotos (die eerst naar wp-content/gallery/ zijn geschreven).
 * Wordt in de blueprint lokaal/playground.json als runPHP-stap uitgevoerd.
 * Alleen voor de test: dit bestand gaat niet mee in de themazip.
 */
require_once ( defined( 'ABSPATH' ) ? ABSPATH : '/wordpress/' ) . 'wp-load.php';
require_once ABSPATH . 'wp-admin/includes/admin.php';
wp_set_current_user( 1 );

update_option( 'timezone_string', 'Europe/Amsterdam' );
update_option( 'permalink_structure', '/%postname%/' );
foreach ( array( 'hello-world', 'sample-page' ) as $slug ) {
	$p = get_page_by_path( $slug, OBJECT, array( 'post', 'page' ) );
	if ( $p ) {
		wp_delete_post( $p->ID, true );
	}
}
if ( function_exists( 'dw_import_inhoud' ) ) {
	dw_import_inhoud();
}

// NextGEN-galerijen zoals op de live site (galerij-ID => map), alleen voor de meegeleverde foto's.
global $wpdb;
$p = $wpdb->prefix;
$wpdb->query( "CREATE TABLE IF NOT EXISTS {$p}ngg_gallery ( gid bigint(20) NOT NULL AUTO_INCREMENT, name varchar(255) NOT NULL, slug varchar(255) NOT NULL, path mediumtext, title mediumtext, galdesc mediumtext, previewpic bigint(20) DEFAULT 0, PRIMARY KEY (gid) )" );
$wpdb->query( "CREATE TABLE IF NOT EXISTS {$p}ngg_pictures ( pid bigint(20) NOT NULL AUTO_INCREMENT, galleryid bigint(20) DEFAULT 0, filename varchar(255) NOT NULL, alttext mediumtext, description mediumtext, meta_data longtext, sortorder bigint(20) DEFAULT 0, exclude tinyint DEFAULT 0, PRIMARY KEY (pid) )" );
$galerijen = array(
	8  => 'receptiealbergen-2013',
	19 => 'albergen-2015',
	21 => 'deurningen-2015',
	22 => 'opkomst-2016',
	23 => 'gevelversiering',
	24 => 'receptie-albergen',
	29 => 'optocht-albergen-2017',
	30 => 'gala',
	31 => 'gala-2022',
	33 => 'optocht-langeveen-2024',
	35 => 'gala-fotos-2026',
);
foreach ( $galerijen as $gid => $map ) {
	$dir = ABSPATH . "wp-content/gallery/$map/";
	if ( ! is_dir( $dir ) || $wpdb->get_var( $wpdb->prepare( "SELECT gid FROM {$p}ngg_gallery WHERE gid = %d", $gid ) ) ) {
		continue;
	}
	$wpdb->insert( "{$p}ngg_gallery", array( 'gid' => $gid, 'name' => $map, 'slug' => $map, 'path' => "/wp-content/gallery/$map/", 'title' => $map, 'galdesc' => '' ) );
	$eerste = 0;
	foreach ( glob( $dir . '*.jpg' ) as $i => $bestand ) {
		$is = getimagesize( $bestand );
		$wpdb->insert( "{$p}ngg_pictures", array( 'galleryid' => $gid, 'filename' => basename( $bestand ), 'alttext' => '', 'description' => '', 'meta_data' => serialize( array( 'width' => $is[0], 'height' => $is[1] ) ), 'sortorder' => $i ) );
		$eerste = $eerste ? $eerste : $wpdb->insert_id;
	}
	$wpdb->update( "{$p}ngg_gallery", array( 'previewpic' => $eerste ), array( 'gid' => $gid ) );
}
if ( function_exists( 'dw_import_albums' ) ) {
	dw_import_albums();
}
flush_rewrite_rules( false );
