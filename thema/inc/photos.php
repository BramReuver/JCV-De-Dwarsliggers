<?php
/**
 * Fotoalbums.
 *
 * Een album kan foto's bevatten uit twee bronnen:
 *  1. De bestaande NextGEN-albums (oude site, 2011–2024). De originele bestanden
 *     blijven onaangeroerd in /wp-content/gallery/ staan; het thema leest ze
 *     rechtstreeks uit de NextGEN-tabellen. Ook als de NextGEN-plugin later
 *     wordt uitgeschakeld blijven de foto's dus zichtbaar.
 *  2. Nieuwe foto's die via de mediabibliotheek aan een album worden toegevoegd.
 *
 * Omdat oude originelen soms 6000 pixels breed zijn (8 MB+), maakt het thema
 * automatisch lichte webversies (WebP, max. 480/960/1600 px) en bewaart die in
 * /wp-content/uploads/dw-fotos/. De originelen blijven bewaard.
 */

defined( 'ABSPATH' ) || exit;

const DW_FOTO_BREEDTES = array( 480, 960, 1600 );

/** Bestaan de NextGEN-tabellen? */
function dw_ngg_beschikbaar() {
	static $ok = null;
	if ( null === $ok ) {
		global $wpdb;
		$t  = $wpdb->prefix . 'ngg_pictures';
		$ok = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t ) ) === $t );
	}
	return $ok;
}

/** NextGEN-galerij (rij uit wp_ngg_gallery). */
function dw_ngg_galerij( $gid ) {
	global $wpdb;
	if ( ! dw_ngg_beschikbaar() ) {
		return null;
	}
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ngg_gallery WHERE gid = %d", $gid ) );
}

/** Pad relatief aan de WordPress-map, bv. "wp-content/gallery/gala-2011/". */
function dw_ngg_pad( $galerij ) {
	return trailingslashit( ltrim( str_replace( '\\', '/', $galerij->path ), '/' ) );
}

/** Absoluut pad op de server van een relatief pad, of false als het buiten de toegestane mappen valt. */
function dw_veilig_pad( $rel ) {
	$rel = ltrim( str_replace( array( '\\', "\0" ), array( '/', '' ), (string) $rel ), '/' );
	if ( ! preg_match( '#\.(jpe?g|png|webp|gif)$#i', $rel ) || false !== strpos( $rel, '..' ) ) {
		return false;
	}
	$abs   = wp_normalize_path( ABSPATH . $rel );
	$echt  = realpath( $abs );
	$basis = array_filter( array( realpath( ABSPATH . 'wp-content/gallery' ), realpath( wp_upload_dir()['basedir'] ) ) );
	if ( ! $echt ) {
		return false;
	}
	foreach ( $basis as $b ) {
		if ( 0 === strpos( wp_normalize_path( $echt ), trailingslashit( wp_normalize_path( $b ) ) ) ) {
			return $echt;
		}
	}
	return false;
}

/** Map en URL van de webversies. */
function dw_cache_locatie( $rel, $w ) {
	$up   = wp_upload_dir();
	$naam = preg_replace( '#^wp-content/(gallery|uploads)/#', '', ltrim( $rel, '/' ) );
	$naam = preg_replace( '#\.(jpe?g|png|gif|webp)$#i', '', $naam ) . '.webp';
	return array(
		'pad' => trailingslashit( $up['basedir'] ) . 'dw-fotos/' . $w . '/' . $naam,
		'url' => trailingslashit( $up['baseurl'] ) . 'dw-fotos/' . $w . '/' . $naam,
	);
}

/** URL van een lichte webversie. Bestaat die nog niet, dan maakt het thema hem bij het eerste bezoek. */
function dw_foto_url( $rel, $w ) {
	$w   = in_array( (int) $w, DW_FOTO_BREEDTES, true ) ? (int) $w : 960;
	$loc = dw_cache_locatie( $rel, $w );
	if ( file_exists( $loc['pad'] ) ) {
		return $loc['url'];
	}
	return add_query_arg( array( 'dw_foto' => rawurlencode( ltrim( $rel, '/' ) ), 'w' => $w ), home_url( '/' ) );
}

/** Maak een webversie. Geeft het pad terug of false. */
function dw_maak_webversie( $rel, $w ) {
	$bron = dw_veilig_pad( $rel );
	if ( ! $bron ) {
		return false;
	}
	$loc = dw_cache_locatie( $rel, $w );
	if ( file_exists( $loc['pad'] ) ) {
		return $loc['pad'];
	}
	wp_raise_memory_limit( 'image' );
	$ed = wp_get_image_editor( $bron );
	if ( is_wp_error( $ed ) ) {
		return false;
	}
	$size = $ed->get_size();
	if ( $size['width'] > $w ) {
		$ed->resize( $w, null, false );
	}
	$ed->set_quality( 78 );
	wp_mkdir_p( dirname( $loc['pad'] ) );
	$mime = wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ? 'image/webp' : 'image/jpeg';
	$res  = $ed->save( $loc['pad'], $mime );
	if ( is_wp_error( $res ) ) {
		return false;
	}
	if ( $res['path'] !== $loc['pad'] && file_exists( $res['path'] ) ) {
		rename( $res['path'], $loc['pad'] );
	}
	return $loc['pad'];
}

/** Afhandeling van /?dw_foto=...&w=... */
add_action( 'init', function () {
	if ( empty( $_GET['dw_foto'] ) ) { // phpcs:ignore
		return;
	}
	$rel = rawurldecode( sanitize_text_field( wp_unslash( $_GET['dw_foto'] ) ) ); // phpcs:ignore
	$w   = isset( $_GET['w'] ) ? (int) $_GET['w'] : 960; // phpcs:ignore
	$w   = in_array( $w, DW_FOTO_BREEDTES, true ) ? $w : 960;
	$pad = dw_maak_webversie( $rel, $w );
	if ( ! $pad ) {
		status_header( 404 );
		exit;
	}
	$loc = dw_cache_locatie( $rel, $w );
	nocache_headers();
	wp_safe_redirect( $loc['url'], 302 );
	exit;
}, 1 );

/**
 * Alle foto's van een album, in volgorde.
 * Elke foto: src (origineel), klein (480), middel (960), groot (1600), w, h, alt, mist (bool).
 */
function dw_album_fotos( $album_id ) {
	$cache = get_transient( 'dw_album_fotos_' . $album_id );
	if ( is_array( $cache ) ) {
		return $cache;
	}
	$fotos = array();
	$titel = get_the_title( $album_id );

	$gid = (int) get_post_meta( $album_id, 'dw_ngg_gid', true );
	if ( $gid && dw_ngg_beschikbaar() ) {
		global $wpdb;
		$gal = dw_ngg_galerij( $gid );
		if ( $gal ) {
			$pad  = dw_ngg_pad( $gal );
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT pid, filename, alttext, description, meta_data FROM {$wpdb->prefix}ngg_pictures WHERE galleryid = %d AND exclude = 0 ORDER BY sortorder ASC, pid ASC", $gid ) );
			foreach ( $rows as $r ) {
				$rel   = $pad . $r->filename;
				$thumb = $pad . 'thumbs/thumbs_' . $r->filename;
				$meta  = maybe_unserialize( $r->meta_data );
				$w     = is_array( $meta ) && ! empty( $meta['width'] ) ? (int) $meta['width'] : 0;
				$h     = is_array( $meta ) && ! empty( $meta['height'] ) ? (int) $meta['height'] : 0;
				$heeft = file_exists( ABSPATH . $rel );
				if ( $heeft && ( ! $w || ! $h ) ) {
					$is = @getimagesize( ABSPATH . $rel ); // phpcs:ignore
					if ( $is ) {
						list( $w, $h ) = $is;
					}
				}
				$alt = trim( $r->alttext );
				if ( ! $alt || preg_match( '/^(img|dsc|z63|thumbs|wiebenieuwenhuis|dwarsliggers|qlick)/i', $alt ) ) {
					$alt = $titel;
				}
				$fotos[] = array(
					'id'     => 'n' . $r->pid,
					'src'    => home_url( '/' . $rel ),
					'klein'  => $heeft ? dw_foto_url( $rel, 480 ) : ( file_exists( ABSPATH . $thumb ) ? home_url( '/' . $thumb ) : '' ),
					'middel' => $heeft ? dw_foto_url( $rel, 960 ) : '',
					'groot'  => $heeft ? dw_foto_url( $rel, 1600 ) : '',
					'w'      => $w ? $w : 3,
					'h'      => $h ? $h : 2,
					'alt'    => $alt,
					'mist'   => ! $heeft,
				);
			}
		}
	}

	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $album_id, 'dw_fotos', true ) ) ) );
	foreach ( $ids as $id ) {
		$meta = wp_get_attachment_metadata( $id );
		if ( ! $meta ) {
			continue;
		}
		$alt     = get_post_meta( $id, '_wp_attachment_image_alt', true );
		$fotos[] = array(
			'id'     => 'a' . $id,
			'src'    => wp_get_attachment_url( $id ),
			'klein'  => wp_get_attachment_image_url( $id, 'medium' ),
			'middel' => wp_get_attachment_image_url( $id, 'medium_large' ),
			'groot'  => wp_get_attachment_image_url( $id, 'large' ),
			'w'      => (int) $meta['width'],
			'h'      => (int) $meta['height'],
			'alt'    => $alt ? $alt : $titel,
			'mist'   => false,
		);
	}

	// Zijn nog niet alle webversies gemaakt, dan kort bewaren: zodra ze bestaan, verwijzen we er rechtstreeks naar.
	$voorlopig = false;
	foreach ( $fotos as $f ) {
		if ( false !== strpos( (string) $f['klein'], 'dw_foto=' ) ) {
			$voorlopig = true;
			break;
		}
	}
	set_transient( 'dw_album_fotos_' . $album_id, $fotos, $voorlopig ? 5 * MINUTE_IN_SECONDS : 12 * HOUR_IN_SECONDS );
	return $fotos;
}

/** Aantal foto's in een album (snelle telling). */
function dw_album_aantal( $album_id ) {
	$n   = 0;
	$gid = (int) get_post_meta( $album_id, 'dw_ngg_gid', true );
	if ( $gid && dw_ngg_beschikbaar() ) {
		global $wpdb;
		$n += (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->prefix}ngg_pictures WHERE galleryid = %d AND exclude = 0", $gid ) );
	}
	$ids = array_filter( explode( ',', (string) get_post_meta( $album_id, 'dw_fotos', true ) ) );
	return $n + count( $ids );
}

/** Totaal aantal foto's in alle gepubliceerde albums. */
function dw_totaal_fotos() {
	$t = get_transient( 'dw_totaal_fotos' );
	if ( false !== $t ) {
		return (int) $t;
	}
	$t = 0;
	foreach ( get_posts( array( 'post_type' => 'album', 'posts_per_page' => -1, 'fields' => 'ids' ) ) as $id ) {
		$t += dw_album_aantal( $id );
	}
	set_transient( 'dw_totaal_fotos', $t, 6 * HOUR_IN_SECONDS );
	return $t;
}
add_action( 'save_post_album', function () { delete_transient( 'dw_totaal_fotos' ); } );

/**
 * Cover van een album: uitgelichte afbeelding > NextGEN-cover > eerste foto.
 * Geeft array( url, alt ) of null.
 */
function dw_album_cover( $album_id, $w = 960 ) {
	if ( has_post_thumbnail( $album_id ) ) {
		$size = $w > 960 ? 'dw-breed' : 'dw-kaart';
		return array( 'url' => get_the_post_thumbnail_url( $album_id, $size ), 'alt' => get_the_title( $album_id ) );
	}
	$gid = (int) get_post_meta( $album_id, 'dw_ngg_gid', true );
	if ( $gid && dw_ngg_beschikbaar() ) {
		global $wpdb;
		$gal = dw_ngg_galerij( $gid );
		if ( $gal && $gal->previewpic ) {
			$fn = $wpdb->get_var( $wpdb->prepare( "SELECT filename FROM {$wpdb->prefix}ngg_pictures WHERE pid = %d", $gal->previewpic ) );
			if ( $fn ) {
				$rel = dw_ngg_pad( $gal ) . $fn;
				if ( file_exists( ABSPATH . $rel ) ) {
					return array( 'url' => dw_foto_url( $rel, $w ), 'alt' => get_the_title( $album_id ) );
				}
			}
		}
	}
	foreach ( dw_album_fotos( $album_id ) as $f ) {
		if ( ! $f['mist'] ) {
			return array( 'url' => $w > 960 ? $f['groot'] : ( $w > 480 ? $f['middel'] : $f['klein'] ), 'alt' => $f['alt'] );
		}
	}
	return null;
}

/** Jaar van een album. */
function dw_album_jaar( $album_id ) {
	$d = get_post_meta( $album_id, 'dw_datum', true );
	return $d ? substr( $d, 0, 4 ) : get_the_date( 'Y', $album_id );
}

/** Fallbacktegel als er (nog) geen foto beschikbaar is: geen nepfoto, wel netjes. */
function dw_foto_fallback( $titel, $jaar = '' ) {
	return '<div class="foto-fallback" role="img" aria-label="' . esc_attr( $titel . ': albumcover volgt' ) . '"><span class="foto-fallback__jaar">' . esc_html( $jaar ) . '</span><span class="foto-fallback__tekst">' . esc_html( $titel ) . '</span><span class="foto-fallback__status">Albumcover volgt</span></div>';
}

/**
 * "Weet je nog?": willekeurige liggende foto's uit oudere albums. Wisselt per dag, niet per bezoek,
 * zodat de pagina goed te cachen is. Sla de nieuwste $sla_over albums over (die staan al bij "Laatste albums").
 */
function dw_archief_fotos( $aantal = 2, $sla_over = 7 ) {
	$albums = get_posts( array( 'post_type' => 'album', 'posts_per_page' => 60, 'fields' => 'ids' ) );
	$albums = array_slice( $albums, $sla_over );
	if ( ! $albums ) {
		return array();
	}
	mt_srand( crc32( wp_date( 'Y-m-d' ) ) );
	shuffle( $albums );
	$uit = array();
	foreach ( $albums as $aid ) {
		$kandidaten = array();
		foreach ( dw_album_fotos( $aid ) as $f ) {
			if ( empty( $f['mist'] ) && ! empty( $f['w'] ) && $f['w'] > $f['h'] ) {
				$kandidaten[] = $f;
			}
		}
		if ( ! $kandidaten ) {
			continue;
		}
		$f     = $kandidaten[ mt_rand( 0, count( $kandidaten ) - 1 ) ];
		$uit[] = array( 'url' => $f['middel'], 'alt' => $f['alt'], 'link' => get_permalink( $aid ), 'titel' => get_the_title( $aid ), 'jaar' => dw_album_jaar( $aid ) );
		if ( count( $uit ) >= $aantal ) {
			break;
		}
	}
	mt_srand();
	return $uit;
}

/** Recente foto's voor de mozaïek op de homepage (covers van de nieuwste albums). */
function dw_mozaiek_fotos( $aantal = 7 ) {
	$uit = array();
	foreach ( get_posts( array( 'post_type' => 'album', 'posts_per_page' => 40 ) ) as $album ) {
		$c = dw_album_cover( $album->ID, 960 );
		if ( $c ) {
			$uit[] = array( 'url' => $c['url'], 'alt' => $c['alt'], 'link' => get_permalink( $album ), 'titel' => get_the_title( $album ), 'jaar' => dw_album_jaar( $album->ID ) );
		}
		if ( count( $uit ) >= $aantal ) {
			break;
		}
	}
	return $uit;
}

/**
 * Foto's voor het algemene openingsbeeld bovenaan de homepage (v2.6): een vaste selectie uit
 * verschillende jaren van het eigen fotoarchief in NextGEN (galerij-ID en bestandsnaam).
 * Titel, jaar en link komen uit het album zelf. Alleen foto's die op de server staan tellen mee.
 * De volgorde wisselt per dag. Zijn het er te weinig, dan vult het thema aan met liggende foto's
 * uit andere albums.
 * Geeft array( url, srcset, alt, label, link ).
 */
function dw_opening_fotos( $aantal = 6 ) {
	$selectie = array(
		array( 29, 'dwarsliggers_170219_001.jpg' ),        // Optocht Albergen 2017
		array( 8, 'img_9834.jpg' ),                        // Receptie/Albergen 2013
		array( 19, 'Qlickfotografie_150208_059.jpg' ),     // Albergen 2015
		array( 31, 'dwarsliggersdoek-1.jpg' ),             // Gala achterwand 2022
		array( 23, 'wiebenieuwenhuis_160109_001.jpg' ),    // Gevelversiering 2016
		array( 33, 'dsc_0063.jpg' ),                       // Optocht Langeveen 2024
		array( 21, 'Qlickfotografie_150214_013.jpg' ),     // Deurningen 2015
		array( 30, 'wiebenieuwenhuis_171229_009.jpg' ),    // Gala 2017
		array( 24, 'wiebenieuwenhuis_160131_025.jpg' ),    // Receptie & Albergen 2016
		array( 22, 'wiebenieuwenhuis_160108_027.jpg' ),    // Opkomst 2016
	);
	$selectie = apply_filters( 'dw_opening_selectie', $selectie );

	$uit = array();
	if ( dw_ngg_beschikbaar() ) {
		foreach ( $selectie as $s ) {
			$gal = dw_ngg_galerij( $s[0] );
			if ( ! $gal ) {
				continue;
			}
			$rel = dw_ngg_pad( $gal ) . $s[1];
			if ( ! file_exists( ABSPATH . $rel ) ) {
				continue;
			}
			$album = get_posts( array( 'post_type' => 'album', 'posts_per_page' => 1, 'meta_key' => 'dw_ngg_gid', 'meta_value' => (string) $s[0], 'fields' => 'ids' ) );
			if ( ! $album ) {
				continue;
			}
			$titel = get_the_title( $album[0] );
			$jaar  = dw_album_jaar( $album[0] );
			$label = preg_match( '/(19|20)\d{2}/', $titel ) ? $titel : trim( $titel . ' ' . $jaar );
			$uit[] = array(
				'url'    => dw_foto_url( $rel, 960 ),
				'srcset' => dw_foto_url( $rel, 960 ) . ' 960w, ' . dw_foto_url( $rel, 1600 ) . ' 1600w',
				'alt'    => 'De Dwarsliggers, ' . $label,
				'label'  => $label,
				'link'   => get_permalink( $album[0] ),
			);
		}
	}
	mt_srand( crc32( 'opening' . wp_date( 'Y-m-d' ) ) );
	shuffle( $uit );
	mt_srand();
	$uit = array_slice( $uit, 0, $aantal );

	// Aanvullen met liggende foto's uit het archief (zelfde keuze als "Weet je nog?", zonder dubbele).
	if ( count( $uit ) < $aantal ) {
		$al = wp_list_pluck( $uit, 'url' );
		foreach ( dw_archief_fotos( $aantal * 2, 0 ) as $f ) {
			if ( count( $uit ) >= $aantal || in_array( $f['url'], $al, true ) ) {
				continue;
			}
			$label = preg_match( '/(19|20)\d{2}/', $f['titel'] ) ? $f['titel'] : trim( $f['titel'] . ' ' . $f['jaar'] );
			$uit[] = array( 'url' => $f['url'], 'srcset' => '', 'alt' => $f['alt'], 'label' => $label, 'link' => $f['link'] );
		}
	}
	return $uit;
}
