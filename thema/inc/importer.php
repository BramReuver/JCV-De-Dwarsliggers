<?php
/**
 * Eenmalige overname van de bestaande inhoud.
 * Gereedschap > Dwarsliggers-overname. Alle stappen kunnen veilig vaker worden
 * uitgevoerd: wat al bestaat wordt overgeslagen, er wordt niets verwijderd.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_management_page( 'Dwarsliggers-overname', 'Dwarsliggers-overname', 'manage_options', 'dw-overname', 'dw_overname_pagina' );
} );

function dw_seed() {
	return include DW_DIR . '/inc/seed-data.php';
}

/** Zoek een bericht op titel binnen een type (ook concepten). Vergelijkt zonder HTML-codes (& vs &amp;). */
function dw_vind( $type, $titel, $meta = array() ) {
	$norm = function ( $t ) { return trim( wp_specialchars_decode( html_entity_decode( (string) $t, ENT_QUOTES, 'UTF-8' ), ENT_QUOTES ) ); };
	$args = array(
		'post_type'      => $type,
		'post_status'    => 'any',
		'posts_per_page' => -1,
	);
	if ( $meta ) {
		$args['meta_query'] = array();
		foreach ( $meta as $k => $v ) {
			$args['meta_query'][] = array( 'key' => $k, 'value' => $v );
		}
	}
	foreach ( get_posts( $args ) as $p ) {
		if ( $norm( $p->post_title ) === $norm( $titel ) ) {
			return (int) $p->ID;
		}
	}
	return 0;
}

/** Pagina aanmaken als hij niet bestaat (op slug). */
function dw_zorg_voor_pagina( $slug, $titel, $inhoud = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p ) {
		return array( $p->ID, false );
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $titel, 'post_content' => $inhoud ) );
	return array( $id, true );
}

/** Stap 1: teksten, bestuur, Dwarsbalk, sponsoren, vrienden, magazine, jaarplanning en pagina's. */
function dw_import_inhoud() {
	$s   = dw_seed();
	$log = array();
	$n   = array( 'bestuur' => 0, 'dwarsbalk' => 0, 'sponsor' => 0, 'vriend' => 0, 'magazine' => 0, 'evenement' => 0 );

	foreach ( $s['bestuur'] as $i => $b ) {
		if ( dw_vind( 'bestuurslid', $b[0], array( 'dw_functie' => $b[1] ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'bestuurslid', 'post_status' => 'publish', 'post_title' => $b[0], 'menu_order' => $i + 1 ) );
		update_post_meta( $id, 'dw_functie', $b[1] );
		if ( ! empty( $b[2] ) ) {
			update_post_meta( $id, 'dw_vacature', '1' );
		}
		$n['bestuur']++;
	}
	foreach ( $s['dwarsbalk'] as $d ) {
		if ( dw_vind( 'dwarsbalk', $d[1], array( 'dw_jaar' => $d[0] ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'dwarsbalk', 'post_status' => 'publish', 'post_title' => $d[1] ) );
		update_post_meta( $id, 'dw_jaar', (string) $d[0] );
		if ( $d[2] ) {
			update_post_meta( $id, 'dw_reden', $d[2] );
		}
		$n['dwarsbalk']++;
	}
	foreach ( $s['sponsoren'] as $i => $naam ) {
		if ( dw_vind( 'sponsor', $naam ) ) {
			continue;
		}
		wp_insert_post( array( 'post_type' => 'sponsor', 'post_status' => 'publish', 'post_title' => $naam, 'menu_order' => $i + 1 ) );
		$n['sponsor']++;
	}
	// Logo's en websites van sponsoren (alleen als er nog geen logo of website is ingevuld).
	require_once ABSPATH . 'wp-admin/includes/image.php';
	foreach ( $s['sponsor_logos'] as $naam => $l ) {
		$sp = dw_vind( 'sponsor', $naam );
		if ( ! $sp ) {
			continue;
		}
		if ( ! get_post_meta( $sp, 'dw_website', true ) ) {
			update_post_meta( $sp, 'dw_website', $l[1] );
		}
		if ( $l[2] ) {
			update_post_meta( $sp, 'dw_logo_donker', '1' );
		}
		$bron = DW_DIR . '/assets/img/sponsoren/' . $l[0];
		if ( ! has_post_thumbnail( $sp ) && file_exists( $bron ) ) {
			$up = wp_upload_bits( $l[0], null, file_get_contents( $bron ) ); // phpcs:ignore
			if ( empty( $up['error'] ) ) {
				$att = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'Logo ' . $naam, 'post_status' => 'inherit' ), $up['file'], $sp );
				if ( $att && ! is_wp_error( $att ) ) {
					wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
					update_post_meta( $att, '_wp_attachment_image_alt', $naam );
					set_post_thumbnail( $sp, $att );
					$n['logo'] = isset( $n['logo'] ) ? $n['logo'] + 1 : 1;
				}
			}
		}
	}
	foreach ( $s['vrienden'] as $i => $naam ) {
		if ( dw_vind( 'vriend', $naam ) ) {
			continue;
		}
		wp_insert_post( array( 'post_type' => 'vriend', 'post_status' => 'publish', 'post_title' => $naam, 'menu_order' => $i + 1 ) );
		$n['vriend']++;
	}
	// Huidige hoogheden klaarzetten, alleen als er nog niets is ingevuld.
	if ( ! empty( $s['hoogheden'] ) && '' === (string) get_theme_mod( 'dw_hoogheden_namen', '' ) ) {
		$h = $s['hoogheden'];
		set_theme_mod( 'dw_hoogheden_kop', $h['kop'] );
		set_theme_mod( 'dw_hoogheden_namen', implode( "\n", $h['namen'] ) );
		$bron = DW_DIR . '/assets/img/' . $h['foto'];
		if ( ! empty( $h['foto'] ) && file_exists( $bron ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$up = wp_upload_bits( $h['foto'], null, file_get_contents( $bron ) ); // phpcs:ignore
			if ( empty( $up['error'] ) ) {
				$att = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $h['kop'], 'post_status' => 'inherit' ), $up['file'] );
				if ( $att && ! is_wp_error( $att ) ) {
					wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $up['file'] ) );
					update_post_meta( $att, '_wp_attachment_image_alt', $h['kop'] . ': ' . implode( ' en ', $h['namen'] ) );
					set_theme_mod( 'dw_hoogheden_foto', $att );
				}
			}
		}
		set_theme_mod( 'dw_hoogheden_aan', true );
		$log[] = 'Hoogheden klaargezet op de homepage: ' . implode( ' en ', $h['namen'] ) . '.';
	}

	dw_standaard_termen();
	foreach ( (array) ( $s['evenementen'] ?? array() ) as $e ) {
		if ( dw_vind( 'evenement', $e[1], array( 'dw_datum' => $e[0] ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'evenement', 'post_status' => 'publish', 'post_title' => $e[1] ) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, 'dw_datum', $e[0] );
		update_post_meta( $id, 'dw_datum_eind_sort', $e[0] );
		if ( ! empty( $e[2] ) ) {
			wp_set_object_terms( $id, $e[2], 'evenement_type' );
		}
		$n['evenement']++;
	}
	foreach ( $s['magazines'] as $m ) {
		if ( dw_vind( 'magazine', $m[0] ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'magazine', 'post_status' => 'publish', 'post_title' => $m[0], 'post_excerpt' => $m[2] ) );
		update_post_meta( $id, 'dw_pdf_url', 0 === strpos( $m[1], 'http' ) ? $m[1] : home_url( $m[1] ) );
		if ( ! empty( $m[3] ) ) {
			update_post_meta( $id, 'dw_jaar', $m[3] );
		}
		$n['magazine']++;
	}

	// Pagina's: bestaande adressen blijven, nieuwe worden aangemaakt.
	foreach ( array(
		array( 'home', 'Home' ),
		array( 'over-ons', 'Over ons' ),
		array( 'bestuur', 'Bestuur' ),
		array( 'dwarsbalk', 'Gouden Dwarsbalk' ),
		array( 'sponsoren', 'Sponsoren' ),
		array( 'vrienden-van-dwarsliggers', 'Vrienden van Dwarsliggers' ),
		array( 'contact', 'Contact' ),
		array( 'nieuws', 'Nieuws' ),
		array( 'privacyverklaring', 'Privacyverklaring', dw_privacy_tekst() ),
	) as $p ) {
		list( $id, $nieuw ) = dw_zorg_voor_pagina( $p[0], $p[1], isset( $p[2] ) ? $p[2] : '' );
		$log[] = ( $nieuw ? 'Pagina aangemaakt: ' : 'Pagina bestond al: ' ) . '/' . $p[0] . '/';
	}
	// Dwarsbalk-introtekst bewaren in het introveld (de oude tekst in de pagina blijft ook bewaard).
	$db = get_page_by_path( 'dwarsbalk' );
	$db_intro = $db ? get_post_meta( $db->ID, 'dw_intro', true ) : '';
	// Ook vervangen als er nog de oude tekst (de "Oscar"-versie) in staat.
	if ( $db && ( ! $db_intro || $db_intro === $s['dwarsbalk_intro_oud'] ) ) {
		update_post_meta( $db->ID, 'dw_intro', $s['dwarsbalk_intro'] );
	}

	// Huidige instellingen eerst bewaren, zodat terugzetten naar het oude thema altijd kan.
	if ( ! get_option( 'dw_oude_instellingen' ) ) {
		update_option( 'dw_oude_instellingen', array(
			'show_on_front'  => get_option( 'show_on_front' ),
			'page_on_front'  => get_option( 'page_on_front' ),
			'page_for_posts' => get_option( 'page_for_posts' ),
			'datum'          => current_time( 'mysql' ),
		), false );
	}

	// Homepage en nieuwspagina instellen.
	$home   = get_page_by_path( 'home' );
	$nieuws = get_page_by_path( 'nieuws' );
	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
	if ( $nieuws ) {
		update_option( 'page_for_posts', $nieuws->ID );
	}
	update_option( 'wp_page_for_privacy_policy', (int) get_page_by_path( 'privacyverklaring' )->ID );

	dw_standaard_termen();
	flush_rewrite_rules();

	array_unshift( $log, sprintf( 'Toegevoegd: %d bestuursfuncties, %d Dwarsbalk-winnaars, %d sponsoren, %d vrienden, %d magazine(s), %d activiteiten uit de jaarplanning.', $n['bestuur'], $n['dwarsbalk'], $n['sponsor'], $n['vriend'], $n['magazine'], $n['evenement'] ) );
	if ( ! empty( $n['logo'] ) ) {
		$log[] = sprintf( '%d sponsorlogo\'s toegevoegd.', $n['logo'] );
	}
	return $log;
}

/** Categorie raden op basis van de albumtitel (alleen bij duidelijke woorden; anders "Overig"). */
function dw_raad_categorie( $titel ) {
	$t = strtolower( $titel );
	if ( false !== strpos( $t, 'gala' ) ) { return 'Gala'; }
	if ( false !== strpos( $t, 'optocht' ) ) { return 'Optocht'; }
	if ( false !== strpos( $t, 'opkomst' ) ) { return 'Opkomst'; }
	if ( false !== strpos( $t, 'night before' ) ) { return 'Night Before'; }
	if ( false !== strpos( $t, 'receptie' ) ) { return 'Receptie'; }
	return 'Overig';
}

/** Stap 2: fotoalbums overnemen uit NextGEN (bestanden blijven waar ze zijn). */
function dw_import_albums() {
	global $wpdb;
	if ( ! dw_ngg_beschikbaar() ) {
		return array( 'De NextGEN-tabellen zijn niet gevonden in deze database. Op de live-site staan ze wel; voer deze stap daar uit.' );
	}
	$controle = array();
	foreach ( dw_seed()['albums_controle'] as $a ) {
		$controle[ $a[0] ] = $a;
	}
	$log = array();
	$gal = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ngg_gallery ORDER BY gid ASC" );
	$nieuw = 0;
	foreach ( $gal as $g ) {
		$bestaand = get_posts( array( 'post_type' => 'album', 'post_status' => 'any', 'posts_per_page' => 1, 'meta_key' => 'dw_ngg_gid', 'meta_value' => $g->gid, 'fields' => 'ids' ) );
		if ( $bestaand ) {
			// Aantal op de oude site alsnog vastleggen (voor de controletabel).
			if ( isset( $controle[ $g->gid ][3] ) && ! get_post_meta( $bestaand[0], 'dw_oud_aantal', true ) ) {
				update_post_meta( $bestaand[0], 'dw_oud_aantal', (string) (int) $controle[ $g->gid ][3] );
			}
			continue;
		}
		$titel = $g->title ? $g->title : $g->name;
		if ( isset( $controle[ $g->gid ] ) ) {
			$titel = $controle[ $g->gid ][1];
		}
		// Alleen de datum die op de oude site bij het album stond. Staat er geen datum, dan tonen we
		// alleen het jaartal uit de titel; we verzinnen geen dag (de opnamedatum in de foto's is
		// niet betrouwbaar: bij sommige albums is dat de dag waarop de foto's zijn bewerkt).
		$datum = isset( $controle[ $g->gid ] ) ? $controle[ $g->gid ][2] : '';
		$tjaar = preg_match( '/(19|20)\d{2}/', $titel, $m ) ? $m[0] : '';
		$id = wp_insert_post( array(
			'post_type'    => 'album',
			'post_status'  => 'publish',
			'post_title'   => wp_strip_all_tags( $titel ),
			'post_name'    => sanitize_title( ! empty( $g->slug ) ? $g->slug : ( ! empty( $g->name ) ? $g->name : $titel ) ),
			'post_excerpt' => wp_strip_all_tags( (string) $g->galdesc ),
			'post_date'    => $datum ? $datum . ' 12:00:00' : ( $tjaar ? $tjaar . '-01-01 12:00:00' : current_time( 'mysql' ) ),
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, 'dw_ngg_gid', (string) $g->gid );
		if ( isset( $controle[ $g->gid ][3] ) ) {
			update_post_meta( $id, 'dw_oud_aantal', (string) (int) $controle[ $g->gid ][3] );
		}
		if ( $datum ) {
			update_post_meta( $id, 'dw_datum', $datum );
		}
		wp_set_object_terms( $id, dw_raad_categorie( $titel ), 'album_categorie' );
		$nieuw++;
	}
	delete_transient( 'dw_totaal_fotos' );
	$log[] = sprintf( '%d albums overgenomen uit NextGEN (bestaande albums overgeslagen).', $nieuw );
	return $log;
}

/** Controletabel: aantallen in database vs. bestanden op schijf. */
function dw_album_rapport() {
	global $wpdb;
	$rijen = array();
	foreach ( get_posts( array( 'post_type' => 'album', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $a ) {
		$gid  = (int) get_post_meta( $a->ID, 'dw_ngg_gid', true );
		$db   = 0;
		$disk = 0;
		if ( $gid && dw_ngg_beschikbaar() ) {
			$g = dw_ngg_galerij( $gid );
			if ( $g ) {
				$pad = dw_ngg_pad( $g );
				$fns = $wpdb->get_col( $wpdb->prepare( "SELECT filename FROM {$wpdb->prefix}ngg_pictures WHERE galleryid = %d AND exclude = 0", $gid ) );
				$db  = count( $fns );
				foreach ( $fns as $fn ) {
					if ( file_exists( ABSPATH . $pad . $fn ) ) {
						$disk++;
					}
				}
			}
		}
		$eigen   = count( array_filter( explode( ',', (string) get_post_meta( $a->ID, 'dw_fotos', true ) ) ) );
		$rijen[] = array( $a, $gid, $db, $disk, $eigen );
	}
	return $rijen;
}

/** Stap 3 (optioneel, AJAX): webversies vooraf aanmaken, zodat bezoekers nooit hoeven te wachten. */
add_action( 'wp_ajax_dw_webversies', function () {
	check_ajax_referer( 'dw_webversies' );
	if ( ! current_user_can( 'manage_options' ) || ! dw_ngg_beschikbaar() ) {
		wp_send_json_error();
	}
	global $wpdb;
	// Sommige originelen zijn 6000 px en ruim 10 MB: per verzoek maar twee foto's, met wat extra tijd.
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore
	}
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
	$totaal = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ngg_pictures WHERE exclude = 0" );
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT p.filename, g.path FROM {$wpdb->prefix}ngg_pictures p JOIN {$wpdb->prefix}ngg_gallery g ON g.gid = p.galleryid WHERE p.exclude = 0 ORDER BY p.pid ASC LIMIT %d, 2", $offset ) );
	$fout   = 0;
	foreach ( $rows as $r ) {
		$rel = dw_ngg_pad( $r ) . $r->filename;
		foreach ( array( 480, 960, 1600 ) as $w ) {
			if ( ! dw_maak_webversie( $rel, $w ) ) {
				$fout++;
				break;
			}
		}
	}
	if ( $offset + count( $rows ) >= $totaal ) {
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_dw\_album\_fotos\_%' OR option_name LIKE '\_transient\_timeout\_dw\_album\_fotos\_%'" );
	}
	wp_send_json_success( array( 'klaar' => $offset + count( $rows ), 'totaal' => $totaal, 'fout' => $fout ) );
} );

function dw_overname_pagina() {
	$log = array();
	if ( isset( $_POST['dw_stap'] ) && check_admin_referer( 'dw_overname' ) ) {
		$stap = sanitize_key( $_POST['dw_stap'] );
		if ( 'inhoud' === $stap ) {
			$log = dw_import_inhoud();
		} elseif ( 'albums' === $stap ) {
			$log = dw_import_albums();
		}
	}
	?>
	<div class="wrap dw-overname">
		<h1>Dwarsliggers-overname</h1>
		<p>Hiermee neem je de inhoud van de oude website over in het nieuwe thema. Er wordt <strong>niets verwijderd</strong> en elke stap kan veilig opnieuw worden uitgevoerd. Maak vooraf altijd een back-up.</p>
		<?php if ( $log ) : ?>
			<div class="notice notice-success"><ul><?php foreach ( $log as $l ) { echo '<li>' . esc_html( $l ) . '</li>'; } ?></ul></div>
		<?php endif; ?>

		<h2>Stap 1 – Teksten, bestuur, Gouden Dwarsbalk, sponsoren, vrienden, magazine en jaarplanning 2026–2027</h2>
		<form method="post"><?php wp_nonce_field( 'dw_overname' ); ?><input type="hidden" name="dw_stap" value="inhoud"><?php submit_button( 'Bestaande inhoud overnemen', 'primary', 'submit', false ); ?></form>

		<h2>Stap 2 – Fotoalbums overnemen uit NextGEN Gallery</h2>
		<p>Maakt voor elk bestaand NextGEN-album een album in het nieuwe fotoarchief. De foto's zelf blijven staan waar ze staan (<code>/wp-content/gallery/</code>), er wordt niets gekopieerd of verplaatst.</p>
		<form method="post"><?php wp_nonce_field( 'dw_overname' ); ?><input type="hidden" name="dw_stap" value="albums"><?php submit_button( 'Fotoalbums overnemen', 'primary', 'submit', false ); ?></form>

		<h2>Stap 3 – Webversies van de foto's vooraf aanmaken (aanbevolen)</h2>
		<p>Maakt van elke foto een lichte versie voor snelle weergave. Kan even duren; laat dit venster open.</p>
		<p><button type="button" class="button button-primary" id="dw-webversies" data-nonce="<?php echo esc_attr( wp_create_nonce( 'dw_webversies' ) ); ?>">Start</button> <span id="dw-webversies-status"></span></p>

		<h2>Controle: foto's per album</h2>
		<p>Vergelijk het aantal foto's in de database met het aantal bestanden op de server. Bij een verschil ontbreken er bestanden in <code>/wp-content/gallery/</code>.</p>
		<table class="widefat striped"><thead><tr><th>Album</th><th>NextGEN-nr.</th><th>Op oude site (telling dec. 2026)</th><th>Foto's in database</th><th>Bestanden aanwezig</th><th>Nieuwe foto's</th><th>Status</th></tr></thead><tbody>
		<?php
		$tot = array( 0, 0, 0 );
		foreach ( dw_album_rapport() as $r ) {
			list( $a, $gid, $db, $disk, $eigen ) = $r;
			$tot[0] += $db; $tot[1] += $disk; $tot[2] += $eigen;
			$ok = $db === $disk;
			$oud = get_post_meta( $a->ID, 'dw_oud_aantal', true );
			echo '<tr><td><a href="' . esc_url( get_edit_post_link( $a ) ) . '">' . esc_html( $a->post_title ) . '</a></td><td>' . ( $gid ? (int) $gid : '—' ) . '</td><td>' . ( '' !== $oud ? (int) $oud : '?' ) . '</td><td>' . (int) $db . '</td><td>' . (int) $disk . '</td><td>' . (int) $eigen . '</td><td>' . ( $ok ? '<span style="color:#008a20">✔ compleet</span>' : '<strong style="color:#b32d2e">' . (int) ( $db - $disk ) . ' bestand(en) ontbreken</strong>' ) . '</td></tr>';
		}
		echo '<tr><th>Totaal</th><th></th><th></th><th>' . (int) $tot[0] . '</th><th>' . (int) $tot[1] . '</th><th>' . (int) $tot[2] . '</th><th></th></tr>';
		?>
		</tbody></table>

		<h2>Oude en nieuwe adressen</h2>
		<table class="widefat striped"><thead><tr><th>Oud</th><th>Nieuw</th><th>Toelichting</th></tr></thead><tbody>
		<?php foreach ( dw_url_overzicht() as $r ) { echo '<tr><td><code>' . esc_html( $r[0] ) . '</code></td><td><code>' . esc_html( $r[1] ) . '</code></td><td>' . esc_html( $r[2] ) . '</td></tr>'; } ?>
		</tbody></table>
	</div>
	<?php
}

/** Concept-privacyverklaring. Laat het bestuur deze controleren en aanvullen. */
function dw_privacy_tekst() {
	return <<<'HTML'
<!-- wp:paragraph --><p><em>Concept – door het bestuur te controleren en aan te vullen vóór publicatie.</em></p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Wie zijn wij?</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>JCV De Dwarsliggers is een carnavalsvereniging uit Deurningen. In deze verklaring lees je welke persoonsgegevens we via deze website verwerken en waarom.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Welke gegevens verwerken we?</h2><!-- /wp:heading -->
<!-- wp:list --><ul><li><strong>Contactformulier:</strong> je naam, e-mailadres en bericht, om je vraag te beantwoorden.</li><li><strong>Vrienden van Dwarsliggers:</strong> je naam, e-mailadres, mobiele nummer (optioneel) en gekozen abonnement, voor de Vrienden-administratie. Je naam komt alleen op de vriendenlijst op de website als je daar toestemming voor geeft.</li><li><strong>Sponsoring en iemand aangeven voor de Gouden Dwarsbalk:</strong> de gegevens die je invult, om contact met je op te nemen.</li></ul><!-- /wp:list -->
<!-- wp:paragraph --><p>Formulierinzendingen worden per e-mail naar het bestuur gestuurd en in het beheer van de website bewaard. Ze worden automatisch verwijderd na de ingestelde bewaartermijn.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Ledenportaal</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Het ledenportaal en de ledenadministratie worden beheerd via ClubCollect. Deze website slaat geen inloggegevens of ledengegevens op. Voor de verwerking in het ledenportaal geldt de privacyverklaring van ClubCollect.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Foto's</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Op onze activiteiten worden foto's gemaakt die we op deze website en op Instagram publiceren. Sta je op een foto en wil je die liever niet online zien? Stuur ons een bericht via de contactpagina; we verwijderen de foto dan zo snel mogelijk.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Cookies en externe diensten</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Deze website gebruikt geen tracking- of advertentiecookies en laadt geen lettertypen of scripts van externe partijen. Alleen als je bent ingelogd in het beheer plaatst WordPress functionele cookies.</p><!-- /wp:paragraph -->
<!-- wp:heading --><h2>Jouw rechten</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Je kunt ons altijd vragen welke gegevens we van je hebben, en vragen om die te corrigeren of te verwijderen. Neem daarvoor contact op via de contactpagina. Ben je het niet eens met hoe wij met je gegevens omgaan, dan kun je een klacht indienen bij de Autoriteit Persoonsgegevens.</p><!-- /wp:paragraph -->
HTML;
}
