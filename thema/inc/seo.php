<?php
/**
 * Vindbaarheid en mooie link-previews (WhatsApp, Instagram, Facebook).
 * Is er een SEO-plugin actief (Yoast, Rank Math, SEOPress), dan doet die plugin dit
 * en houdt het thema zich stil. De XML-sitemap komt van WordPress zelf (/wp-sitemap.xml)
 * of van de SEO-plugin.
 */

defined( 'ABSPATH' ) || exit;

function dw_seo_plugin_actief() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/** Mooie titels in het browsertabblad. */
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts['title']   = 'JCV De Dwarsliggers';
		$parts['tagline'] = 'Carnavalsvereniging uit Deurningen, sinds 1998';
		unset( $parts['site'] );
	} elseif ( is_post_type_archive( 'evenement' ) ) {
		$parts['title'] = 'Feestkalender';
	} elseif ( is_post_type_archive( 'album' ) ) {
		$parts['title'] = 'Foto\'s';
	} elseif ( is_post_type_archive( 'magazine' ) ) {
		$parts['title'] = 'Dwarsliggers-magazine';
	}
	return $parts;
} );
add_filter( 'document_title_separator', function () { return '–'; } );

function dw_meta_omschrijving() {
	if ( is_front_page() ) {
		return 'JCV De Dwarsliggers is sinds 1998 een carnavalsvereniging uit Deurningen (Twente). Feestkalender, foto\'s, de Gouden Dwarsbalk, sponsoren en Vrienden van Dwarsliggers.';
	}
	if ( is_post_type_archive( 'evenement' ) ) {
		return 'De feestkalender van JCV De Dwarsliggers: optochten, gala, opkomst, Night Before en meer carnaval in Deurningen en omgeving.';
	}
	if ( is_post_type_archive( 'album' ) || is_tax( 'album_categorie' ) ) {
		return 'Carnavalsfoto\'s uit Deurningen: alle fotoalbums van JCV De Dwarsliggers sinds 2011. Gala, optochten, opkomst, Night Before en meer.';
	}
	if ( is_post_type_archive( 'magazine' ) ) {
		return 'Lees en download het Dwarsliggers-magazine van JCV De Dwarsliggers uit Deurningen.';
	}
	if ( is_singular() ) {
		$p = get_queried_object();
		if ( 'album' === $p->post_type ) {
			return sprintf( 'Fotoalbum "%s" van JCV De Dwarsliggers uit Deurningen, met %d foto\'s.', get_the_title( $p ), dw_album_aantal( $p->ID ) );
		}
		$intro = get_post_meta( $p->ID, 'dw_intro', true );
		$tekst = $p->post_excerpt ? $p->post_excerpt : ( $intro ? $intro : wp_strip_all_tags( strip_shortcodes( $p->post_content ) ) );
		$tekst = trim( preg_replace( '/\s+/', ' ', $tekst ) );
		if ( $tekst ) {
			return wp_trim_words( $tekst, 28, '…' );
		}
		$vast = array(
			'bestuur'                    => 'Het bestuur van JCV De Dwarsliggers, carnavalsvereniging uit Deurningen.',
			'dwarsbalk'                  => 'De Gouden Dwarsbalk: sinds 1998 voor wie de Dwarsliggers het meest dwarslag. Alle winnaars en hun verhalen, en geef zelf iemand aan.',
			'sponsoren'                  => 'Deze bedrijven steunen JCV De Dwarsliggers. Bedankt! Ook sponsor worden? Neem contact op.',
			'vrienden-van-dwarsliggers'  => 'Word Vriend van de Dwarsliggers en steun de carnavalsvereniging uit Deurningen, al vanaf € 5 per jaar.',
			'contact'                    => 'Neem contact op met JCV De Dwarsliggers uit Deurningen.',
			'over-ons'                   => 'Over JCV De Dwarsliggers: sinds 1998 een carnavalsvereniging uit Deurningen.',
		);
		if ( isset( $vast[ $p->post_name ] ) ) {
			return $vast[ $p->post_name ];
		}
	}
	return get_bloginfo( 'description' );
}

function dw_og_afbeelding() {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( has_post_thumbnail( $id ) ) {
			return get_the_post_thumbnail_url( $id, 'dw-breed' );
		}
		if ( 'album' === get_post_type( $id ) ) {
			$c = dw_album_cover( $id, 1600 );
			if ( $c ) {
				return $c['url'];
			}
		}
	}
	$h = dw_hero_afbeelding();
	return $h['src'];
}

add_action( 'wp_head', function () {
	if ( dw_seo_plugin_actief() ) {
		return;
	}
	$desc  = dw_meta_omschrijving();
	$titel = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_post_type_archive() ? get_post_type_archive_link( get_query_var( 'post_type' ) ) : home_url( add_query_arg( array() ) ) );
	$img   = dw_og_afbeelding();
	echo "\n<!-- SEO: thema JCV De Dwarsliggers -->\n";
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:locale" content="nl_NL">' . "\n";
	echo '<meta property="og:site_name" content="JCV De Dwarsliggers">' . "\n";
	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $titel ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $img ) {
		echo '<meta property="og:image" content="' . esc_url( $img ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
	if ( is_post_type_archive() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
}, 5 );

/** Structured data: de vereniging, en per evenement een Event. */
add_action( 'wp_head', function () {
	$data = array();
	if ( is_front_page() ) {
		$data[] = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'Organization',
			'name'         => 'JCV De Dwarsliggers',
			'url'          => home_url( '/' ),
			'logo'         => dw_logo_url(),
			'foundingDate' => '1998',
			'email'        => dw_opt( 'email_algemeen' ),
			'address'      => array( '@type' => 'PostalAddress', 'addressLocality' => 'Deurningen', 'addressCountry' => 'NL' ),
			'sameAs'       => array_values( array_filter( array( dw_opt( 'instagram_url' ) ) ) ),
		);
	}
	if ( is_singular( 'evenement' ) ) {
		$id  = get_queried_object_id();
		$ts  = dw_evenement_ts( $id );
		$loc = get_post_meta( $id, 'dw_locatie', true );
		if ( $ts ) {
			$ev = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Event',
				'name'        => get_the_title( $id ),
				'startDate'   => wp_date( 'c', $ts ),
				'eventStatus' => 'https://schema.org/EventScheduled',
				'organizer'   => array( '@type' => 'Organization', 'name' => 'JCV De Dwarsliggers', 'url' => home_url( '/' ) ),
				'url'         => get_permalink( $id ),
			);
			if ( $loc ) {
				$ev['location'] = array( '@type' => 'Place', 'name' => $loc, 'address' => $loc );
			}
			if ( has_post_thumbnail( $id ) ) {
				$ev['image'] = get_the_post_thumbnail_url( $id, 'dw-breed' );
			}
			if ( has_excerpt( $id ) ) {
				$ev['description'] = get_the_excerpt( $id );
			}
			$data[] = $ev;
		}
	}
	foreach ( $data as $d ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}, 6 );

/** Inzendingen nooit in de sitemap. */
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['inzending'] );
	return $types;
} );
