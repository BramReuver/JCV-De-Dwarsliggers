<?php
/**
 * Instellingen voor het bestuur: Weergave > Customizer > "Dwarsliggers".
 * Wijzigingen zijn eerst live te bekijken en pas zichtbaar na "Publiceren".
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $c ) {
	$d = dw_defaults();

	$c->add_panel( 'dw', array( 'title' => 'Dwarsliggers', 'priority' => 20, 'description' => 'Alle instellingen van de vereniging op één plek.' ) );

	$add = function ( $section, $key, $label, $type = 'text', $extra = array() ) use ( $c, $d ) {
		$san = array(
			'text'     => 'sanitize_text_field',
			'textarea' => 'sanitize_textarea_field',
			'url'      => 'esc_url_raw',
			'email'    => 'sanitize_email',
			'checkbox' => function ( $v ) { return (bool) $v; },
			'number'   => 'absint',
			'datetime-local' => function ( $v ) { return preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $v ) ? $v : ''; },
			'image'    => 'absint',
			'date'     => function ( $v ) { return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : ''; },
		);
		$c->add_setting( 'dw_' . $key, array(
			'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
			'sanitize_callback' => isset( $san[ $type ] ) ? $san[ $type ] : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );
		if ( 'image' === $type ) {
			$c->add_control( new WP_Customize_Media_Control( $c, 'dw_' . $key, array_merge( array( 'label' => $label, 'section' => $section, 'mime_type' => 'image' ), $extra ) ) );
		} else {
			$c->add_control( 'dw_' . $key, array_merge( array( 'label' => $label, 'section' => $section, 'type' => $type ), $extra ) );
		}
	};

	// Ledenportaal en contact.
	$c->add_section( 'dw_contact', array( 'title' => 'Ledenportaal & contact', 'panel' => 'dw' ) );
	$add( 'dw_contact', 'portal_url', 'Link naar het ledenportaal (ClubCollect)', 'url', array( 'description' => 'Het bestaande portaal blijft precies zoals het is. De website verwijst er alleen naar.' ) );
	$add( 'dw_contact', 'email_algemeen', 'Algemeen e-mailadres (contactpagina)', 'email' );
	$add( 'dw_contact', 'email_info', 'E-mailadres voor voordrachten Gouden Dwarsbalk', 'email' );
	$add( 'dw_contact', 'instagram_url', 'Instagram-profiel', 'url' );
	$add( 'dw_contact', 'instagram_naam', 'Instagram-naam (zonder @)' );

	// Hero.
	$c->add_section( 'dw_hero', array( 'title' => 'Homepage: openingsbeeld', 'panel' => 'dw', 'description' => 'Bovenaan de homepage staat standaard het algemene Dwarsliggers-beeld: het logo met zes foto\'s uit verschillende jaren van het fotoarchief, die elke dag wisselen. Wil je liever één eigen foto, kies dan "Eigen foto".' ) );
	$c->add_setting( 'dw_opening_stijl', array(
		'default'           => $d['opening_stijl'],
		'sanitize_callback' => function ( $v ) { return in_array( $v, array( 'algemeen', 'foto' ), true ) ? $v : 'algemeen'; },
		'transport'         => 'refresh',
	) );
	$c->add_control( 'dw_opening_stijl', array(
		'label'       => 'Wat staat er bovenaan de homepage?',
		'section'     => 'dw_hero',
		'type'        => 'radio',
		'choices'     => array(
			'algemeen' => 'Algemeen Dwarsliggers-beeld (standaard)',
			'foto'     => 'Eigen foto (kies hieronder een foto en een onderschrift)',
		),
		'description' => 'Na de bekendmaking van de nieuwe hoogheden staat hun foto bovenaan, wat je hier ook kiest.',
	) );
	$add( 'dw_hero', 'hero_afbeelding', 'Eigen foto (alleen bij "Eigen foto")', 'image', array( 'description' => 'Kies een liggende foto van minstens 1920 pixels breed, bij voorkeur een groepsfoto of een optochtfoto. Zonder eigen keuze staat de groepsfoto bij de wagen (Optocht Langeveen 2024).' ) );
	$add( 'dw_hero', 'hero_onderschrift', 'Klein onderschrift bij de eigen foto (bijvoorbeeld: Optocht Langeveen 2024). Leeg = geen onderschrift.' );
	$add( 'dw_hero', 'hero_knop_1_tekst', 'Knop 1: tekst' );
	$add( 'dw_hero', 'hero_knop_1_url', 'Knop 1: link' );
	$add( 'dw_hero', 'hero_knop_2_tekst', 'Knop 2: tekst' );
	$add( 'dw_hero', 'hero_knop_2_url', 'Knop 2: link' );

	// Hoogheden.
	$c->add_section( 'dw_hoogheden_hero', array( 'title' => 'Homepage: nieuwe hoogheden groot bovenaan', 'panel' => 'dw', 'description' => 'Na de bekendmaking komt hier een grote foto van de nieuwe hoogheden, in plaats van de openingsfoto. Kies de foto, vul de kop en de namen met titels in en zet de datum van de bekendmaking. Vanaf die datum verschijnt het vanzelf; je kunt het dus al de dag ervoor klaarzetten. Zonder foto blijft de gewone openingsfoto staan.' ) );
	$add( 'dw_hoogheden_hero', 'hoogheden_hero_foto', 'Grote foto van de hoogheden (liggend, minstens 1920 pixels breed)', 'image' );
	$add( 'dw_hoogheden_hero', 'hoogheden_hero_kop', 'Kop (bijvoorbeeld: Onze hoogheden 2027)' );
	$add( 'dw_hoogheden_hero', 'hoogheden_hero_namen', 'Namen met titels, één per regel (bijvoorbeeld: Prins …)', 'textarea' );
	$add( 'dw_hoogheden_hero', 'hoogheden_hero_vanaf', 'Tonen vanaf (datum van de bekendmaking, jjjj-mm-dd)', 'date' );

	$c->add_section( 'dw_hoogheden', array( 'title' => 'Homepage: blok met de hoogheden', 'panel' => 'dw', 'description' => 'Het blok onder de feestkalender met de huidige hoogheden en hun foto of affiche. Zodra de nieuwe hoogheden groot bovenaan staan, verdwijnt dit blok vanzelf. Pas het daarna aan naar de nieuwe hoogheden als je het weer wilt tonen.' ) );
	$add( 'dw_hoogheden', 'hoogheden_aan', 'Hoogheden tonen op de homepage', 'checkbox' );
	$add( 'dw_hoogheden', 'hoogheden_kop', 'Kop (bijvoorbeeld: Onze hoogheden 2027)' );
	$add( 'dw_hoogheden', 'hoogheden_namen', 'Namen (één per regel)', 'textarea' );
	$add( 'dw_hoogheden', 'hoogheden_foto', 'Foto of poster van de hoogheden (optioneel, staand formaat werkt het best)', 'image' );

	// Huisstijl-details.
	$c->add_section( 'dw_huisstijl', array( 'title' => 'Huisstijl: dwarsband en liggende boom', 'panel' => 'dw', 'description' => 'De dwarsband is de schuine balk met lopende tekst. Scheid teksten met een | (verticale streep). Laat leeg om de band te verbergen.' ) );
	$add( 'dw_huisstijl', 'dwarsband_tekst', 'Teksten op de dwarsband', 'textarea' );
	$add( 'dw_huisstijl', 'toon_ligboom', 'Liggende boom uit het logo tonen (homepage, footer, 404)', 'checkbox' );

	// Countdown.
	$c->add_section( 'dw_countdown', array( 'title' => 'Homepage: aftellen naar carnaval', 'panel' => 'dw', 'description' => 'Zet het aftellen aan in het seizoen en uit daarbuiten. Na het moment toont de site automatisch de tekst "Na afloop".' ) );
	$add( 'dw_countdown', 'countdown_aan', 'Aftellen tonen', 'checkbox' );
	$add( 'dw_countdown', 'countdown_titel', 'Titel' );
	$add( 'dw_countdown', 'countdown_datum', 'Datum en tijd', 'datetime-local' );
	$add( 'dw_countdown', 'countdown_tekst', 'Korte toelichting (optioneel)' );
	$add( 'dw_countdown', 'countdown_url', 'Link naar meer informatie (optioneel)', 'url' );
	$add( 'dw_countdown', 'countdown_na', 'Tekst na afloop' );

	// Onderdelen.
	$c->add_section( 'dw_onderdelen', array( 'title' => 'Homepage: onderdelen aan/uit', 'panel' => 'dw' ) );
	$add( 'dw_onderdelen', 'toon_nieuws', 'Laatste nieuws tonen (alleen als er nieuwsberichten zijn)', 'checkbox' );
	$add( 'dw_onderdelen', 'toon_instagram', 'Instagram-blok tonen', 'checkbox' );
	$add( 'dw_onderdelen', 'toon_vriendenlijst', 'Namen van vrienden publiceren op de Vrienden-pagina', 'checkbox', array( 'description' => 'Alleen aanzetten als de vrienden daar toestemming voor hebben gegeven.' ) );
	$add( 'dw_onderdelen', 'over_titel', 'Titel van de rode verenigingssectie' );
	$add( 'dw_onderdelen', 'over_intro', 'Tekst bij de rode sectie op de homepage', 'textarea' );

	// Instagram-foto's.
	$c->add_section( 'dw_instagram', array( 'title' => 'Homepage: Instagram-foto\'s', 'panel' => 'dw', 'description' => 'Een automatische Instagram-koppeling vereist een Meta-app en vertraagt de site. Daarom kies je hier zelf maximaal 6 foto\'s die ook op Instagram staan. Ze linken naar het profiel.' ) );
	for ( $i = 1; $i <= 6; $i++ ) {
		$add( 'dw_instagram', 'insta_' . $i, 'Foto ' . $i, 'image' );
	}

	// Formulieren.
	$c->add_section( 'dw_formulieren', array( 'title' => 'Formulieren', 'panel' => 'dw' ) );
	$add( 'dw_formulieren', 'email_formulieren', 'Inzendingen van formulieren gaan naar', 'email', array( 'description' => 'Elke inzending wordt ook bewaard onder "Inzendingen" in het beheer, zodat er niets kwijtraakt.' ) );
	$add( 'dw_formulieren', 'bewaartermijn', 'Inzendingen automatisch verwijderen na (maanden)', 'number', array( 'description' => 'AVG: bewaar persoonsgegevens niet langer dan nodig. 0 = nooit automatisch verwijderen.' ) );
	$add( 'dw_formulieren', 'vrienden_cf7', 'Optioneel: bestaand Contact Form 7-formulier voor Vrienden (shortcode)', 'text', array( 'description' => 'Laat leeg om het nieuwe formulier te gebruiken. Vul bv. [contact-form-7 id="123"] in om het oude formulier te blijven gebruiken.' ) );
	$add( 'dw_formulieren', 'contact_cf7', 'Optioneel: Contact Form 7-shortcode voor de contactpagina' );
} );

/** Hero-afbeelding: gekozen foto, anders de standaardfoto in het thema. */
function dw_hero_afbeelding() {
	$id = (int) dw_opt( 'hero_afbeelding' );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return array(
			'src'    => wp_get_attachment_image_url( $id, 'dw-breed' ),
			'srcset' => wp_get_attachment_image_srcset( $id, 'dw-breed' ),
			'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ),
		);
	}
	// Standaard: de groepsfoto bij de wagen (Optocht Langeveen 2024), als die op de server staat.
	$ngg = 'wp-content/gallery/optocht-langeveen-2024/dsc_0063.jpg';
	if ( file_exists( ABSPATH . $ngg ) ) {
		return array(
			'src'    => dw_foto_url( $ngg, 1600 ),
			'srcset' => dw_foto_url( $ngg, 960 ) . ' 960w, ' . dw_foto_url( $ngg, 1600 ) . ' 1600w',
			'alt'    => 'De Dwarsliggers met de carnavalswagen bij de optocht in Langeveen, 2024',
		);
	}
	$fallback = DW_DIR . '/assets/img/hero.jpg';
	return array(
		'src'    => DW_URI . '/assets/img/' . ( file_exists( $fallback ) ? 'hero.jpg' : 'sfeer-header.jpg' ),
		'srcset' => '',
		'alt'    => 'De Dwarsliggers met de carnavalswagen bij de optocht in Langeveen, 2024',
	);
}

/**
 * Nieuwe hoogheden groot bovenaan: alleen als er een foto is en de datum van de bekendmaking is bereikt.
 * Geeft null of array( beeld, kop, namen ).
 */
function dw_hero_hoogheden() {
	$id = (int) dw_opt( 'hoogheden_hero_foto' );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return null;
	}
	$vanaf = dw_opt( 'hoogheden_hero_vanaf' );
	if ( $vanaf && strtotime( $vanaf . ' 00:00:00' ) > current_time( 'timestamp' ) ) {
		return null;
	}
	$namen = array_values( array_filter( array_map( 'trim', explode( "\n", (string) dw_opt( 'hoogheden_hero_namen' ) ) ) ) );
	$kop   = trim( (string) dw_opt( 'hoogheden_hero_kop' ) );
	$alt   = get_post_meta( $id, '_wp_attachment_image_alt', true );
	return array(
		'beeld' => array(
			'src'    => wp_get_attachment_image_url( $id, 'dw-breed' ),
			'srcset' => wp_get_attachment_image_srcset( $id, 'dw-breed' ),
			'alt'    => $alt ? $alt : trim( $kop . ': ' . implode( ', ', $namen ) ),
		),
		'kop'   => $kop,
		'namen' => $namen,
	);
}

/** Countdown-gegevens of null als hij uit staat. */
function dw_countdown() {
	if ( ! dw_opt( 'countdown_aan' ) || ! dw_opt( 'countdown_datum' ) ) {
		return null;
	}
	$dt = date_create( str_replace( 'T', ' ', dw_opt( 'countdown_datum' ) ), wp_timezone() );
	if ( ! $dt ) {
		return null;
	}
	return array(
		'ts'    => $dt->getTimestamp(),
		'titel' => dw_opt( 'countdown_titel' ),
		'tekst' => dw_opt( 'countdown_tekst' ),
		'url'   => dw_opt( 'countdown_url' ),
		'na'    => dw_opt( 'countdown_na' ),
	);
}
