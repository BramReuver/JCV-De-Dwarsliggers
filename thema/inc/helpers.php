<?php
/**
 * Hulpfuncties die overal in het thema gebruikt worden.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Standaardwaarden voor alle instellingen. Het bestuur kan ze aanpassen
 * via Weergave > Customizer > "Dwarsliggers".
 */
function dw_defaults() {
	return array(
		'portal_url'        => 'https://app.clubcollect.com/ma/3323395c6ce02f599a446838afb64a98369390a2',
		'email_algemeen'    => 'jcvdedwarsliggers@gmail.com',
		'email_info'        => 'info@jcvdedwarsliggers.nl',
		'email_formulieren' => 'jcvdedwarsliggers@gmail.com',
		'instagram_url'     => 'https://www.instagram.com/jcvdedwarsliggers/',
		'instagram_naam'    => 'jcvdedwarsliggers',
		'opening_stijl'     => 'algemeen',
		'hero_afbeelding'   => 0,
		'hero_onderschrift' => 'Optocht Langeveen 2024',
		'hoogheden_hero_foto'  => 0,
		'hoogheden_hero_kop'   => 'Onze hoogheden 2027',
		'hoogheden_hero_namen' => '',
		'hoogheden_hero_vanaf' => '2027-01-09',
		'hoogheden_aan'     => false,
		'hoogheden_kop'     => 'Onze hoogheden',
		'hoogheden_namen'   => '',
		'hoogheden_foto'    => 0,
		'dwarsband_tekst'   => '',
		'toon_ligboom'      => true,
		'hero_knop_1_tekst' => 'Feestkalender',
		'hero_knop_1_url'   => '/agenda/',
		'hero_knop_2_tekst' => "Foto's",
		'hero_knop_2_url'   => '/fotoalbum/',
		'countdown_aan'     => false,
		'countdown_titel'   => 'Nog even en dan is het carnaval',
		'countdown_datum'   => '',
		'countdown_tekst'   => '',
		'countdown_url'     => '',
		'countdown_na'      => 'Het is carnaval! Alaaf!',
		'toon_nieuws'       => true,
		'toon_instagram'    => true,
		'toon_vriendenlijst'=> true,
		'over_intro'        => 'Elke dag twee andere foto\'s uit de carnavalsjaren sinds 2011.',
		'overons_intro'     => 'JCV De Dwarsliggers is een carnavalsvereniging uit Deurningen. We bestaan sinds 1998 en vieren elk jaar samen carnaval, in ons eigen dorp en in de dorpen in de buurt.',
		'over_titel'        => 'Weet je nog?',
		'vrienden_cf7'      => '',
		'contact_cf7'       => '',
		'bewaartermijn'     => 24,
	);
}

/** Lees een thema-instelling met standaardwaarde. */
function dw_opt( $key ) {
	$defaults = dw_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'dw_' . $key, $default );
}

/** URL van het externe ledenportaal (ClubCollect). */
function dw_portal_url() {
	$url = trim( (string) dw_opt( 'portal_url' ) );
	return $url ? $url : dw_defaults()['portal_url'];
}

/** Link naar een interne pagina op basis van een pad, werkt ook in een submap. */
function dw_url( $path ) {
	if ( preg_match( '#^(https?:|mailto:|tel:|\#)#', $path ) ) {
		return $path;
	}
	return home_url( '/' . ltrim( $path, '/' ) );
}

/**
 * Nederlandse datumweergave, bv. "zaterdag 6 februari 2027".
 * Werkt onafhankelijk van de taalinstelling van WordPress.
 * Ondersteunt: l (zaterdag), D (za), j, d, F (februari), M (feb), n, m, Y, G, H, i.
 */
function dw_datum( $timestamp, $format = 'l j F Y' ) {
	$dagen    = array( 'zondag', 'maandag', 'dinsdag', 'woensdag', 'donderdag', 'vrijdag', 'zaterdag' );
	$maanden  = array( '', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' );
	$d        = ( new DateTimeImmutable( '@' . (int) $timestamp ) )->setTimezone( wp_timezone() );
	$uit      = '';
	$len      = strlen( $format );
	for ( $i = 0; $i < $len; $i++ ) {
		$c = $format[ $i ];
		if ( '\\' === $c && $i + 1 < $len ) {
			$uit .= $format[ ++$i ];
			continue;
		}
		switch ( $c ) {
			case 'l': $uit .= $dagen[ (int) $d->format( 'w' ) ]; break;
			case 'D': $uit .= substr( $dagen[ (int) $d->format( 'w' ) ], 0, 2 ); break;
			case 'F': $uit .= $maanden[ (int) $d->format( 'n' ) ]; break;
			case 'M': $uit .= dw_maand_kort( $timestamp ); break;
			case 'j': case 'd': case 'n': case 'm': case 'Y': case 'G': case 'H': case 'i':
				$uit .= $d->format( $c );
				break;
			default:
				$uit .= $c;
		}
	}
	return $uit;
}

/** Kort maandlabel, bv. "feb". */
function dw_maand_kort( $timestamp ) {
	$m = array( '', 'jan', 'feb', 'mrt', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'dec' );
	$d = ( new DateTimeImmutable( '@' . (int) $timestamp ) )->setTimezone( wp_timezone() );
	return $m[ (int) $d->format( 'n' ) ];
}

/** Datum van een bericht in het Nederlands. */
function dw_post_datum( $post = null, $format = 'j F Y' ) {
	$ts = get_post_timestamp( $post );
	return $ts ? dw_datum( $ts, $format ) : '';
}

/** Logo: eigen logo uit de Customizer, anders het officiële logo in het thema. */
function dw_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'medium_large' );
		if ( $src ) {
			return $src;
		}
	}
	return DW_URI . '/assets/img/logo.png';
}

/** Inline SVG-iconen (geen externe iconenbibliotheek nodig). */
function dw_icon( $name, $class = '' ) {
	$paths = array(
		'pijl'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'pijl-l'    => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'extern'    => '<path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'kalender'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'klok'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'locatie'   => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'sluit'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'links'     => '<path d="m15 5-7 7 7 7"/>',
		'rechts'    => '<path d="m9 5 7 7-7 7"/>',
		'download'  => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
		'oog'       => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'zoek'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'volledig'  => '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
		'foto'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-8 8"/>',
		'slot'      => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'hart'      => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
		'ster'      => '<path d="m12 3 2.7 5.6 6.1.8-4.4 4.3 1 6.1L12 17l-5.4 2.8 1-6.1-4.4-4.3 6.1-.8z"/>',
		'check'     => '<path d="m5 12 5 5 9-10"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon ' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/** Oud: het spoor-element uit versie 1. Bestaat nog zodat oude sjablonen niet breken, maar toont niets meer. */
function dw_spoor( $class = '' ) {
	return '';
}

/** Kop van een binnenpagina. $woord verschijnt groot en transparant op de achtergrond. */
function dw_paginakop( $titel, $intro = '', $label = '', $variant = 'rood', $woord = '' ) {
	$woord = $woord ? $woord : $titel;
	?>
	<header class="paginakop paginakop--<?php echo esc_attr( $variant ); ?>" data-woord="<?php echo esc_attr( $woord ); ?>">
		<div class="wrap">
			<?php if ( $label ) : ?><p class="kicker"><?php echo esc_html( $label ); ?></p><?php endif; ?>
			<h1 class="paginakop__titel"><?php echo esc_html( $titel ); ?></h1>
			<?php if ( $intro ) : ?><div class="paginakop__intro"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div><?php endif; ?>
		</div>
	</header>
	<?php
}

/** Paginaintro: eigen tekst uit het veld "Introtekst" van de pagina, anders de standaardtekst. */
function dw_page_intro( $fallback = '' ) {
	$id    = get_queried_object_id();
	$intro = $id ? get_post_meta( $id, 'dw_intro', true ) : '';
	return $intro ? $intro : $fallback;
}

/** Tellingen voor de cijferstrook (echte aantallen uit de database). */
function dw_tellingen() {
	$c = wp_cache_get( 'dw_tellingen', 'dw' );
	if ( false !== $c ) {
		return $c;
	}
	$c = array(
		'albums'    => (int) wp_count_posts( 'album' )->publish,
		'sponsoren' => (int) wp_count_posts( 'sponsor' )->publish,
		'vrienden'  => (int) wp_count_posts( 'vriend' )->publish,
		'balken'    => (int) wp_count_posts( 'dwarsbalk' )->publish,
		'fotos'     => function_exists( 'dw_totaal_fotos' ) ? dw_totaal_fotos() : 0,
	);
	wp_cache_set( 'dw_tellingen', $c, 'dw', 300 );
	return $c;
}

/** Leesbare knop. */
function dw_knop( $tekst, $url, $variant = 'rood', $icon = 'pijl', $extern = false ) {
	$attr = $extern ? ' target="_blank" rel="noopener"' : '';
	return '<a class="knop knop--' . esc_attr( $variant ) . '" href="' . esc_url( $url ) . '"' . $attr . '><span>' . esc_html( $tekst ) . '</span>' . dw_icon( $extern ? 'extern' : $icon ) . '</a>';
}

/** E-mailadres beschermd tegen spamrobots, maar wel klikbaar. */
function dw_mail_link( $email, $class = '' ) {
	$email = antispambot( $email );
	return '<a class="' . esc_attr( $class ) . '" href="mailto:' . $email . '">' . $email . '</a>';
}

/** Sponsortegel: logo als dat er is, anders de bedrijfsnaam als nette tekst. */
function dw_sponsor_tegel( $s, $verborgen = false ) {
	$url   = get_post_meta( $s->ID, 'dw_website', true );
	$naam  = get_the_title( $s );
	$inner = has_post_thumbnail( $s )
		? get_the_post_thumbnail( $s, 'dw-logo', array( 'alt' => $naam, 'loading' => 'lazy' ) )
		: '<span class="sponsortegel__naam">' . esc_html( $naam ) . '</span>';
	$cls   = 'sponsortegel' . ( has_post_thumbnail( $s ) ? ' sponsortegel--logo' : '' ) . ( get_post_meta( $s->ID, 'dw_hoofdsponsor', true ) ? ' sponsortegel--hoofd' : '' ) . ( has_post_thumbnail( $s ) && get_post_meta( $s->ID, 'dw_logo_donker', true ) ? ' sponsortegel--donker' : '' );
	if ( $url ) {
		return '<a class="' . $cls . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener"' . ( $verborgen ? ' tabindex="-1"' : '' ) . '>' . $inner . '</a>';
	}
	return '<span class="' . $cls . '">' . $inner . '</span>';
}

/** Initialen voor een monogram, bv. "Koen Sonder" -> "KS". Tussenvoegsels tellen niet mee. */
function dw_initialen( $naam ) {
	$delen = preg_split( '/\s+/', trim( $naam ) );
	$tv    = array( 'de', 'den', 'der', 'van', 'te', 'ten', 'ter', 'op', 'oude', 'groot', 'in', "'t", 'het' );
	$vast  = array();
	foreach ( $delen as $d ) {
		if ( '' !== $d && ! in_array( strtolower( $d ), $tv, true ) ) {
			$vast[] = $d;
		}
	}
	if ( ! $vast ) {
		return '';
	}
	$eerste = mb_substr( $vast[0], 0, 1 );
	$laatst = count( $vast ) > 1 ? mb_substr( end( $vast ), 0, 1 ) : '';
	return mb_strtoupper( $eerste . $laatst );
}

/**
 * De dwarsband: een schuine balk met lopende tekst. De teksten zijn nieuwe, voorgestelde
 * teksten (geen bestaande slogans) en aan te passen via Customizer > Dwarsliggers > Huisstijl.
 */
function dw_dwarsband( $variant = 'wit', $terug = false ) {
	$raw    = (string) dw_opt( 'dwarsband_tekst' );
	$delen  = array_filter( array_map( 'trim', explode( '|', $raw ) ) );
	if ( ! $delen ) {
		return '';
	}
	$tekst = '';
	foreach ( $delen as $d ) {
		$tekst .= '<span>' . esc_html( $d ) . '</span>';
	}
	$out  = '<div class="dwarsband dwarsband--' . esc_attr( $variant ) . ( $terug ? ' dwarsband--terug' : '' ) . '" role="presentation">';
	$out .= '<div class="dwarsband__spoor"><p class="dwarsband__tekst">' . $tekst . $tekst . '</p><p class="dwarsband__tekst" aria-hidden="true">' . $tekst . $tekst . '</p></div></div>';
	return $out;
}

/** De liggende boom uit het logo: letterlijk een dwarsligger. Uit te zetten in de Customizer. */
function dw_ligboom( $tip = '', $class = 'ligboom' ) {
	if ( ! dw_opt( 'toon_ligboom' ) ) {
		return '';
	}
	$out = '<img class="' . esc_attr( $class ) . '" src="' . esc_url( DW_URI . '/assets/img/boom-dwars.png' ) . '" alt="" width="242" height="308" loading="lazy" decoding="async">';
	if ( $tip ) {
		$out .= '<span class="ligboom-tip" aria-hidden="true">' . esc_html( $tip ) . '</span>';
	}
	return $out;
}

/** Getal in Nederlandse notatie (2.484), ook als er geen Nederlands taalpakket is. */
function dw_getal( $n ) {
	return number_format( (float) $n, 0, ',', '.' );
}
