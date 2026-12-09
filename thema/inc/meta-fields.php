<?php
/**
 * Eenvoudige invoervelden in het beheer, zonder extra (betaalde) plugins.
 * Velden per inhoudstype staan in dw_velden(); de rest gaat automatisch.
 */

defined( 'ABSPATH' ) || exit;

function dw_velden() {
	return array(
		'evenement'   => array(
			'titel'  => 'Gegevens van het evenement',
			'velden' => array(
				'dw_datum'         => array( 'label' => 'Datum', 'type' => 'date', 'verplicht' => true ),
				'dw_tijd'          => array( 'label' => 'Begintijd', 'type' => 'time' ),
				'dw_datum_eind'    => array( 'label' => 'Einddatum (alleen bij meerdaagse evenementen)', 'type' => 'date' ),
				'dw_tijd_eind'     => array( 'label' => 'Eindtijd', 'type' => 'time' ),
				'dw_locatie'       => array( 'label' => 'Locatie', 'type' => 'text', 'hint' => 'Bijvoorbeeld: Deurningen, centrum' ),
				'dw_aanmeld_url'   => array( 'label' => 'Aanmeldlink of meer informatie (optioneel)', 'type' => 'url' ),
				'dw_aanmeld_tekst' => array( 'label' => 'Tekst op de knop', 'type' => 'text', 'hint' => 'Bijvoorbeeld: Aanmelden' ),
				'dw_uitgelicht'    => array( 'label' => 'Extra groot tonen op de homepage', 'type' => 'checkbox' ),
			),
			'uitleg' => 'Vul de datum in; na afloop verhuist het evenement vanzelf naar "Afgelopen". De korte omschrijving vul je in bij "Samenvatting", de foto bij "Uitgelichte afbeelding".',
		),
		'album'       => array(
			'titel'  => 'Foto\'s in dit album',
			'velden' => array(
				'dw_datum'     => array( 'label' => 'Datum van de activiteit', 'type' => 'date', 'hint' => 'Wordt gebruikt voor de sortering (nieuw naar oud) en het jaarfilter.' ),
				'dw_fotos'     => array( 'label' => 'Foto\'s', 'type' => 'gallery', 'hint' => 'Klik op "Foto\'s toevoegen" en sleep meerdere foto\'s tegelijk in het venster.' ),
				'dw_fotograaf' => array( 'label' => 'Fotograaf (optioneel)', 'type' => 'text' ),
				'dw_ngg_gid'   => array( 'label' => 'Gekoppeld oud album (NextGEN-nummer)', 'type' => 'number', 'hint' => 'Automatisch ingevuld bij de overname. Niet aanpassen.' ),
			),
			'uitleg' => 'De albumcover kies je bij "Uitgelichte afbeelding". Zonder cover wordt de eerste foto gebruikt.',
		),
		'bestuurslid' => array(
			'titel'  => 'Bestuursfunctie',
			'velden' => array(
				'dw_functie'     => array( 'label' => 'Functie', 'type' => 'text', 'verplicht' => true, 'hint' => 'Bijvoorbeeld: Voorzitter. Meerdere personen met dezelfde functie worden samen getoond.' ),
				'dw_vacature'    => array( 'label' => 'Deze functie is vacant', 'type' => 'checkbox', 'hint' => 'Vul dan als naam "Vacant" in.' ),
			),
			'uitleg' => 'De naam is de titel. Een portretfoto is optioneel (Uitgelichte afbeelding). De volgorde bepaal je met "Volgorde" bij Pagina-attributen.',
		),
		'dwarsbalk'   => array(
			'titel'  => 'Gouden Dwarsbalk',
			'velden' => array(
				'dw_jaar'  => array( 'label' => 'Jaar', 'type' => 'number', 'verplicht' => true ),
				'dw_reden' => array( 'label' => 'Waarmee lag hij of zij dwars?', 'type' => 'textarea' ),
			),
			'uitleg' => 'De naam (of namen) van de winnaar is de titel.',
		),
		'sponsor'     => array(
			'titel'  => 'Sponsorgegevens',
			'velden' => array(
				'dw_website'     => array( 'label' => 'Website', 'type' => 'url' ),
				'dw_omschrijving'=> array( 'label' => 'Korte omschrijving (optioneel)', 'type' => 'textarea' ),
				'dw_hoofdsponsor'=> array( 'label' => 'Hoofdsponsor (groter tonen)', 'type' => 'checkbox', 'hint' => 'Alleen gebruiken als de vereniging met hoofdsponsoren werkt.' ),
				'dw_logo_donker' => array( 'label' => 'Logo op een zwarte tegel tonen', 'type' => 'checkbox', 'hint' => 'Voor logo\'s met witte letters, die alleen op een donkere achtergrond leesbaar zijn.' ),
			),
			'uitleg' => 'Upload het officiële logo bij "Uitgelichte afbeelding" (PNG of SVG, het liefst aangeleverd door de sponsor zelf). Zonder logo tonen we de bedrijfsnaam netjes als tekst.',
		),
		'magazine'    => array(
			'titel'  => 'Magazine',
			'velden' => array(
				'dw_pdf'     => array( 'label' => 'PDF-bestand', 'type' => 'file' ),
				'dw_pdf_url' => array( 'label' => 'Of: link naar het magazine', 'type' => 'url', 'hint' => 'Alleen invullen als het bestand ergens anders staat.' ),
				'dw_jaar'    => array( 'label' => 'Jaar / seizoen', 'type' => 'text' ),
			),
			'uitleg' => 'De cover is de "Uitgelichte afbeelding". Een korte omschrijving kan bij "Samenvatting".',
		),
		'page'        => array(
			'titel'  => 'Introtekst van deze pagina',
			'velden' => array(
				'dw_intro' => array( 'label' => 'Introtekst bovenaan (laat leeg voor de standaardtekst)', 'type' => 'textarea' ),
			),
		),
	);
}

add_action( 'add_meta_boxes', function () {
	foreach ( dw_velden() as $type => $box ) {
		add_meta_box( 'dw_velden_' . $type, $box['titel'], 'dw_render_velden', $type, 'page' === $type ? 'side' : 'normal', 'high', array( 'type' => $type ) );
	}
	add_meta_box( 'dw_inzending', 'Ingezonden gegevens', 'dw_render_inzending', 'inzending', 'normal', 'high' );
} );

function dw_render_velden( $post, $box ) {
	$def = dw_velden()[ $box['args']['type'] ];
	wp_nonce_field( 'dw_velden', 'dw_velden_nonce' );
	echo '<div class="dw-velden">';
	if ( ! empty( $def['uitleg'] ) ) {
		echo '<p class="dw-uitleg">' . esc_html( $def['uitleg'] ) . '</p>';
	}
	foreach ( $def['velden'] as $key => $v ) {
		$val = get_post_meta( $post->ID, $key, true );
		$req = ! empty( $v['verplicht'] ) ? ' required' : '';
		echo '<p class="dw-veld dw-veld--' . esc_attr( $v['type'] ) . '"><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $v['label'] ) . ( $req ? ' *' : '' ) . '</strong></label><br>';
		switch ( $v['type'] ) {
			case 'textarea':
				echo '<textarea class="widefat" rows="4" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $val ) . '</textarea>';
				break;
			case 'checkbox':
				echo '<label><input type="checkbox" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="1"' . checked( $val, '1', false ) . '> Ja</label>';
				break;
			case 'gallery':
				$ids = array_filter( array_map( 'absint', explode( ',', (string) $val ) ) );
				echo '<input type="hidden" class="dw-gallery-input" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '">';
				echo '<span class="dw-gallery-preview">';
				foreach ( $ids as $id ) {
					echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'data-id' => $id ) );
				}
				echo '</span><br><button type="button" class="button button-primary dw-gallery-knop">Foto\'s toevoegen of wijzigen</button> <button type="button" class="button dw-gallery-leeg">Alles verwijderen</button> <span class="dw-gallery-aantal">' . count( $ids ) . ' foto\'s</span>';
				break;
			case 'file':
				$url = $val ? wp_get_attachment_url( (int) $val ) : '';
				echo '<input type="hidden" class="dw-file-input" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
				echo '<span class="dw-file-naam">' . ( $url ? esc_html( wp_basename( $url ) ) : 'Nog geen bestand gekozen' ) . '</span> <button type="button" class="button dw-file-knop">Bestand kiezen</button>';
				break;
			default:
				$type = in_array( $v['type'], array( 'date', 'time', 'url', 'number', 'email' ), true ) ? $v['type'] : 'text';
				echo '<input class="' . ( 'text' === $type || 'url' === $type ? 'widefat' : '' ) . '" type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '"' . $req . '>'; // phpcs:ignore
		}
		if ( ! empty( $v['hint'] ) ) {
			echo '<br><span class="description">' . esc_html( $v['hint'] ) . '</span>';
		}
		echo '</p>';
	}
	echo '</div>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['dw_velden_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dw_velden_nonce'] ) ), 'dw_velden' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$alle = dw_velden();
	if ( empty( $alle[ $post->post_type ] ) ) {
		return;
	}
	foreach ( $alle[ $post->post_type ]['velden'] as $key => $v ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore
		switch ( $v['type'] ) {
			case 'url':      $val = esc_url_raw( trim( $raw ) ); break;
			case 'textarea': $val = sanitize_textarea_field( $raw ); break;
			case 'checkbox': $val = $raw ? '1' : ''; break;
			case 'number':   $val = '' === trim( $raw ) ? '' : (string) intval( $raw ); break;
			case 'gallery':  $val = implode( ',', array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ); break;
			case 'file':     $val = $raw ? (string) absint( $raw ) : ''; break;
			case 'date':     $val = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : ''; break;
			case 'time':     $val = preg_match( '/^\d{2}:\d{2}$/', $raw ) ? $raw : ''; break;
			default:         $val = sanitize_text_field( $raw );
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $val );
		}
	}

	// Albumdatum = publicatiedatum, zodat de sortering nieuw > oud klopt.
	if ( 'album' === $post->post_type ) {
		$d = get_post_meta( $post_id, 'dw_datum', true );
		static $bezig = false;
		if ( $d && ! $bezig && substr( $post->post_date, 0, 10 ) !== $d ) {
			$bezig = true;
			wp_update_post( array( 'ID' => $post_id, 'post_date' => $d . ' 12:00:00', 'post_date_gmt' => get_gmt_from_date( $d . ' 12:00:00' ) ) );
			$bezig = false;
		}
		delete_transient( 'dw_album_fotos_' . $post_id );
	}
}, 10, 2 );

function dw_render_inzending( $post ) {
	$data = get_post_meta( $post->ID, 'dw_data', true );
	if ( ! is_array( $data ) ) {
		echo '<p>Geen gegevens.</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $data as $k => $v ) {
		echo '<tr><th style="width:30%">' . esc_html( $k ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="description">Deze inzending is ook per e-mail verstuurd naar ' . esc_html( (string) get_post_meta( $post->ID, 'dw_ontvanger', true ) ) . '. Persoonsgegevens worden automatisch verwijderd na de bewaartermijn (Customizer > Dwarsliggers > Formulieren).</p>';
}

/** Beheerscripts voor de foto- en bestandskiezers. */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php', 'index.php', 'tools_page_dw-overname' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'dw-admin', DW_URI . '/assets/js/admin.js', array( 'jquery' ), DW_VERSION, true );
	wp_enqueue_style( 'dw-admin', DW_URI . '/assets/css/admin.css', array(), DW_VERSION );
} );
