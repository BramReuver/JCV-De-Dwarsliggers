<?php
/**
 * Formulieren: contact, Vrienden van Dwarsliggers, sponsoring en voordracht Gouden Dwarsbalk.
 *
 * - Werkt zonder JavaScript en met paginacaching (geen verlopen nonces).
 * - Spambeveiliging: verborgen veld, minimale invultijd, limiet per IP, linkfilter.
 * - Elke inzending gaat per e-mail naar het bestuur én wordt bewaard onder "Inzendingen".
 * - Persoonsgegevens worden automatisch verwijderd na de ingestelde bewaartermijn.
 */

defined( 'ABSPATH' ) || exit;

function dw_abonnementen() {
	$uit = array();
	for ( $b = 5; $b <= 45; $b += 5 ) {
		$uit[] = 'Steunend Lid - €' . $b . ',-';
	}
	return $uit;
}

function dw_formulieren() {
	return array(
		'contact'    => array(
			'titel'    => 'Contactformulier',
			'knop'     => 'Verstuur bericht',
			'bedankt'  => 'Bedankt voor je bericht! We nemen zo snel mogelijk contact met je op.',
			'ontvanger'=> 'email_formulieren',
			'velden'   => array(
				'naam'      => array( 'Je naam', 'text', true, 'name' ),
				'email'     => array( 'Je e-mailadres', 'email', true, 'email' ),
				'onderwerp' => array( 'Waar gaat het over?', 'select', false, '', array( 'Algemene vraag', 'Sponsoring', 'Vrienden van Dwarsliggers', 'Foto\'s of privacy', 'Anders' ) ),
				'bericht'   => array( 'Je bericht', 'textarea', true, '' ),
			),
		),
		'vrienden'   => array(
			'titel'    => 'Aanmelding Vrienden van Dwarsliggers',
			'knop'     => 'Word vriend',
			'bedankt'  => 'Top, welkom bij de Vrienden van Dwarsliggers! Je ontvangt een bevestiging per e-mail en we nemen contact met je op over de betaling.',
			'ontvanger'=> 'email_formulieren',
			'bevestig' => true,
			'velden'   => array(
				'naam'        => array( 'Je naam', 'text', true, 'name' ),
				'email'       => array( 'Je e-mailadres', 'email', true, 'email' ),
				'mobiel'      => array( 'Je mobiele nummer', 'tel', false, 'tel' ),
				'abonnement'  => array( 'Type abonnement (jaarlijkse kosten)', 'select', true, '', dw_abonnementen() ),
				'extra'       => array( 'Extra informatie', 'textarea', false, '' ),
				'op_lijst'    => array( 'Mijn naam mag op de vriendenlijst op de website', 'checkbox', false, '' ),
				'akkoord'     => array( 'Ik ga ermee akkoord dat JCV De Dwarsliggers mijn gegevens gebruikt voor de Vrienden-administratie (zie de privacyverklaring).', 'checkbox', true, '' ),
			),
		),
		'sponsor'    => array(
			'titel'    => 'Interesse in sponsoring',
			'knop'     => 'Neem contact met me op',
			'bedankt'  => 'Bedankt voor je interesse! Iemand van het bestuur neemt contact met je op.',
			'ontvanger'=> 'email_formulieren',
			'velden'   => array(
				'bedrijf'   => array( 'Bedrijfsnaam', 'text', true, 'organization' ),
				'naam'      => array( 'Contactpersoon', 'text', true, 'name' ),
				'email'     => array( 'E-mailadres', 'email', true, 'email' ),
				'telefoon'  => array( 'Telefoonnummer', 'tel', false, 'tel' ),
				'bericht'   => array( 'Toelichting', 'textarea', false, '' ),
			),
		),
		'voordracht' => array(
			'titel'    => 'Aangifte Gouden Dwarsbalk',
			'knop'     => 'Verstuur je aangifte',
			'bedankt'  => 'Je aangifte is binnen. Dank je wel! Wie de Gouden Dwarsbalk krijgt, blijft natuurlijk een verrassing tot de uitreiking.',
			'ontvanger'=> 'email_info',
			'velden'   => array(
				'kandidaat' => array( 'Wie geef je aan?', 'text', true, '' ),
				'waarom'    => array( 'Wat heeft hij of zij uitgespookt?', 'textarea', true, '' ),
				'naam'      => array( 'Je eigen naam', 'text', true, 'name' ),
				'email'     => array( 'Je e-mailadres', 'email', true, 'email' ),
			),
		),
	);
}

$GLOBALS['dw_form_status'] = array();

/** Verwerk een inzending (POST naar dezelfde pagina). */
add_action( 'template_redirect', function () {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['dw_form'] ) ) { // phpcs:ignore
		return;
	}
	$type  = sanitize_key( wp_unslash( $_POST['dw_form'] ) ); // phpcs:ignore
	$forms = dw_formulieren();
	if ( ! isset( $forms[ $type ] ) ) {
		return;
	}
	$def    = $forms[ $type ];
	$fouten = array();
	$waarde = array();

	// 1. Spamcontroles.
	$honing = isset( $_POST['dw_website_url'] ) ? trim( wp_unslash( $_POST['dw_website_url'] ) ) : ''; // phpcs:ignore
	$start  = isset( $_POST['dw_t'] ) ? (int) $_POST['dw_t'] : 0; // phpcs:ignore
	$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	$sleut  = 'dw_rl_' . md5( $ip );
	$teller = (int) get_transient( $sleut );
	$spam   = '' !== $honing || ( $start && ( time() - $start ) < 3 );
	if ( $teller >= 6 ) {
		$fouten['_'] = 'Je hebt de afgelopen minuten al een aantal berichten verstuurd. Probeer het later nog eens.';
	}

	// 2. Velden controleren.
	foreach ( $def['velden'] as $key => $v ) {
		list( $label, $soort, $verplicht ) = $v;
		$raw = isset( $_POST[ 'dw_' . $key ] ) ? wp_unslash( $_POST[ 'dw_' . $key ] ) : ''; // phpcs:ignore
		if ( 'textarea' === $soort ) {
			$val = sanitize_textarea_field( $raw );
		} elseif ( 'email' === $soort ) {
			$val = is_email( trim( $raw ) ) ? sanitize_email( $raw ) : sanitize_text_field( $raw );
		} elseif ( 'checkbox' === $soort ) {
			$val = $raw ? 'Ja' : 'Nee';
		} else {
			$val = sanitize_text_field( $raw );
		}
		if ( 'select' === $soort && '' !== $val && ! in_array( $val, $v[4], true ) ) {
			$val = '';
		}
		$waarde[ $key ] = $val;
		if ( $verplicht && ( '' === $val || ( 'checkbox' === $soort && 'Ja' !== $val ) ) ) {
			$fouten[ $key ] = 'checkbox' === $soort ? 'Vink dit aan om verder te gaan.' : 'Vul dit veld in.';
		} elseif ( 'email' === $soort && '' !== $val && ! is_email( $val ) ) {
			$fouten[ $key ] = 'Dit lijkt geen geldig e-mailadres.';
		} elseif ( 'tel' === $soort && '' !== $val && ! preg_match( '/^[0-9 +()\-]{8,20}$/', $val ) ) {
			$fouten[ $key ] = 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12345678.';
		} elseif ( 'textarea' === $soort && substr_count( strtolower( $val ), 'http' ) > 3 ) {
			$spam = true;
		}
	}

	if ( $fouten ) {
		$GLOBALS['dw_form_status'][ $type ] = array( 'fouten' => $fouten, 'waarde' => $waarde );
		return; // Pagina opnieuw tonen met foutmeldingen en ingevulde waarden.
	}

	set_transient( $sleut, $teller + 1, 10 * MINUTE_IN_SECONDS );

	if ( ! $spam ) {
		$labels = array();
		foreach ( $def['velden'] as $key => $v ) {
			$labels[ $v[0] ] = $waarde[ $key ];
		}
		$ontvanger = sanitize_email( dw_opt( $def['ontvanger'] ) );
		if ( ! $ontvanger ) {
			$ontvanger = get_option( 'admin_email' );
		}

		// Bewaren in het beheer.
		$naam = isset( $waarde['naam'] ) ? $waarde['naam'] : ( isset( $waarde['bedrijf'] ) ? $waarde['bedrijf'] : '' );
		$pid  = wp_insert_post( array(
			'post_type'   => 'inzending',
			'post_status' => 'private',
			'post_title'  => $def['titel'] . ' – ' . $naam,
		) );
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'dw_data', $labels );
			update_post_meta( $pid, 'dw_type', $type );
			update_post_meta( $pid, 'dw_ontvanger', $ontvanger );
		}

		// E-mail naar het bestuur.
		$tekst = $def['titel'] . " via " . home_url( '/' ) . "\n\n";
		foreach ( $labels as $l => $w ) {
			$tekst .= $l . ":\n" . $w . "\n\n";
		}
		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		if ( ! empty( $waarde['email'] ) ) {
			$headers[] = 'Reply-To: ' . $naam . ' <' . $waarde['email'] . '>';
		}
		$ok = wp_mail( $ontvanger, '[Website] ' . $def['titel'] . ( $naam ? ' – ' . $naam : '' ), $tekst, $headers );
		if ( $pid ) {
			update_post_meta( $pid, 'dw_mail_verstuurd', $ok ? 'ja' : 'nee' );
		}

		// Bevestiging naar de inzender.
		if ( ! empty( $def['bevestig'] ) && ! empty( $waarde['email'] ) ) {
			$bev  = 'Hoi ' . $naam . ",\n\nBedankt voor je aanmelding als Vriend van de Dwarsliggers! We hebben het volgende ontvangen:\n\n";
			foreach ( $labels as $l => $w ) {
				$bev .= '- ' . $l . ': ' . $w . "\n";
			}
			$bev .= "\nWe nemen contact met je op over de verdere afhandeling.\n\nGroeten,\nJCV De Dwarsliggers\n" . home_url( '/' );
			wp_mail( $waarde['email'], 'Je aanmelding bij de Vrienden van Dwarsliggers', $bev, array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $ontvanger ) );
		}
	}

	$terug = wp_get_referer();
	if ( ! $terug ) {
		$terug = get_queried_object_id() ? get_permalink( get_queried_object_id() ) : home_url( '/' );
	}
	$terug = remove_query_arg( 'verzonden', strtok( $terug, '#' ) );
	wp_safe_redirect( add_query_arg( 'verzonden', $type, $terug ) . '#formulier-' . $type, 303 );
	exit;
} );

/** Toon een formulier. */
function dw_formulier( $type ) {
	$forms = dw_formulieren();
	if ( ! isset( $forms[ $type ] ) ) {
		return;
	}
	$def    = $forms[ $type ];
	$status = isset( $GLOBALS['dw_form_status'][ $type ] ) ? $GLOBALS['dw_form_status'][ $type ] : array( 'fouten' => array(), 'waarde' => array() );
	$klaar  = isset( $_GET['verzonden'] ) && $type === $_GET['verzonden']; // phpcs:ignore

	echo '<div class="formulier" id="formulier-' . esc_attr( $type ) . '">';
	if ( $klaar ) {
		echo '<div class="melding melding--ok" role="status" tabindex="-1">' . dw_icon( 'check' ) . '<p>' . esc_html( $def['bedankt'] ) . '</p></div></div>'; // phpcs:ignore
		return;
	}
	if ( ! empty( $status['fouten'] ) ) {
		echo '<div class="melding melding--fout" role="alert"><p>' . esc_html( isset( $status['fouten']['_'] ) ? $status['fouten']['_'] : 'Niet alles is goed ingevuld. Controleer de gemarkeerde velden.' ) . '</p></div>';
	}
	echo '<form method="post" action="' . esc_url( remove_query_arg( 'verzonden' ) ) . '#formulier-' . esc_attr( $type ) . '" novalidate data-dw-form>';
	echo '<input type="hidden" name="dw_form" value="' . esc_attr( $type ) . '">';
	echo '<input type="hidden" name="dw_t" value="" data-dw-tijd>';
	echo '<div class="hp" aria-hidden="true"><label>Laat dit veld leeg <input type="text" name="dw_website_url" tabindex="-1" autocomplete="off"></label></div>';
	foreach ( $def['velden'] as $key => $v ) {
		list( $label, $soort, $verplicht, $auto ) = $v;
		$id   = 'dw-' . $type . '-' . $key;
		$val  = isset( $status['waarde'][ $key ] ) ? $status['waarde'][ $key ] : '';
		$fout = isset( $status['fouten'][ $key ] ) ? $status['fouten'][ $key ] : '';
		$req  = $verplicht ? ' required aria-required="true"' : '';
		$inv  = $fout ? ' aria-invalid="true" aria-describedby="' . esc_attr( $id ) . '-fout"' : '';
		$ster = $verplicht ? ' <span class="verplicht" aria-hidden="true">*</span>' : ' <span class="optioneel">(optioneel)</span>';

		if ( 'checkbox' === $soort ) {
			echo '<div class="veld veld--check' . ( $fout ? ' veld--fout' : '' ) . '"><label for="' . esc_attr( $id ) . '"><input type="checkbox" id="' . esc_attr( $id ) . '" name="dw_' . esc_attr( $key ) . '" value="1"' . checked( 'Ja', $val, false ) . $req . $inv . '><span>' . esc_html( $label ) . ( $verplicht ? ' <span class="verplicht" aria-hidden="true">*</span>' : '' ) . '</span></label>'; // phpcs:ignore
		} else {
			echo '<div class="veld' . ( $fout ? ' veld--fout' : '' ) . ( 'textarea' === $soort ? ' veld--breed' : '' ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $ster . '</label>'; // phpcs:ignore
			if ( 'textarea' === $soort ) {
				echo '<textarea id="' . esc_attr( $id ) . '" name="dw_' . esc_attr( $key ) . '" rows="5"' . $req . $inv . '>' . esc_textarea( $val ) . '</textarea>'; // phpcs:ignore
			} elseif ( 'select' === $soort ) {
				echo '<select id="' . esc_attr( $id ) . '" name="dw_' . esc_attr( $key ) . '"' . $req . $inv . '><option value="">Maak een keuze</option>'; // phpcs:ignore
				foreach ( $v[4] as $o ) {
					echo '<option value="' . esc_attr( $o ) . '"' . selected( $val, $o, false ) . '>' . esc_html( $o ) . '</option>';
				}
				echo '</select>';
			} else {
				echo '<input type="' . esc_attr( $soort ) . '" id="' . esc_attr( $id ) . '" name="dw_' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '"' . ( $auto ? ' autocomplete="' . esc_attr( $auto ) . '"' : '' ) . ( 'tel' === $soort ? ' inputmode="tel"' : '' ) . $req . $inv . '>'; // phpcs:ignore
			}
		}
		if ( $fout ) {
			echo '<p class="veld__fout" id="' . esc_attr( $id ) . '-fout">' . esc_html( $fout ) . '</p>';
		}
		echo '</div>';
	}
	echo '<div class="formulier__voet"><button type="submit" class="knop knop--rood"><span>' . esc_html( $def['knop'] ) . '</span>' . dw_icon( 'pijl' ) . '</button><p class="klein">Velden met * zijn verplicht. We gebruiken je gegevens alleen om je bericht af te handelen. <a href="' . esc_url( dw_url( '/privacyverklaring/' ) ) . '">Privacyverklaring</a></p></div>'; // phpcs:ignore
	echo '</form></div>';
}

/** Dagelijks oude inzendingen opruimen (AVG). */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'dw_opruimen' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'dw_opruimen' );
	}
} );
add_action( 'dw_opruimen', function () {
	$maanden = (int) dw_opt( 'bewaartermijn' );
	if ( $maanden < 1 ) {
		return;
	}
	$oud = get_posts( array(
		'post_type'      => 'inzending',
		'post_status'    => 'any',
		'posts_per_page' => 100,
		'fields'         => 'ids',
		'date_query'     => array( array( 'before' => $maanden . ' months ago' ) ),
	) );
	foreach ( $oud as $id ) {
		wp_delete_post( $id, true );
	}
} );

/** Kolommen in de lijst met inzendingen. */
add_filter( 'manage_inzending_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Inzending', 'dw_type' => 'Formulier', 'dw_mail' => 'E-mail verstuurd', 'date' => 'Datum' );
} );
add_action( 'manage_inzending_posts_custom_column', function ( $col, $id ) {
	if ( 'dw_type' === $col ) {
		$t = get_post_meta( $id, 'dw_type', true );
		$f = dw_formulieren();
		echo esc_html( isset( $f[ $t ] ) ? $f[ $t ]['titel'] : $t );
	}
	if ( 'dw_mail' === $col ) {
		echo 'ja' === get_post_meta( $id, 'dw_mail_verstuurd', true ) ? '✔' : '<span style="color:#b32d2e">Nee – controleer de e-mailinstellingen</span>';
	}
}, 10, 2 );
