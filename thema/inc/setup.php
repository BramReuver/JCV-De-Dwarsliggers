<?php
/**
 * Thema-instellingen, menu's, stijlen en scripts.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'dwarsliggers', DW_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 476, 'width' => 634, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'hoofdmenu'   => 'Hoofdmenu',
		'footermenu'  => 'Footermenu',
	) );

	add_image_size( 'dw-kaart', 800, 600, true );
	add_image_size( 'dw-breed', 1920, 1080, false );
	add_image_size( 'dw-portret', 600, 750, true );
	add_image_size( 'dw-logo', 400, 220, false );
} );

/** Stijlen en scripts. Bewust zonder externe bibliotheken of trackers. */
add_action( 'wp_enqueue_scripts', function () {
	$css = DW_DIR . '/assets/css/main.css';
	$js  = DW_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'dw-main', DW_URI . '/assets/css/main.css', array(), DW_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : 0 ) );
	wp_enqueue_script( 'dw-main', DW_URI . '/assets/js/main.js', array(), DW_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : 0 ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	// Gutenberg-blokstijlen alleen laden op pagina's met vrije inhoud.
	if ( is_front_page() || is_post_type_archive() || is_singular( array( 'album', 'evenement', 'sponsor' ) ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

/** Lettertypen staan in het thema zelf (geen Google Fonts: beter voor privacy en snelheid). */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('js')</script>\n";
	foreach ( array( 'big-shoulders-display-latin-900-normal', 'open-sans-latin-400-normal' ) as $f ) {
		echo '<link rel="preload" href="' . esc_url( DW_URI . '/assets/fonts/' . $f . '.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<meta name="theme-color" content="#0e1a14">' . "\n";
}, 1 );

/** Emoji-scripts uit: scheelt een extern verzoek. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

add_filter( 'excerpt_length', function () { return 26; } );
add_filter( 'excerpt_more', function () { return '…'; } );

/**
 * Standaardmenu zolang er nog geen menu is ingesteld onder Weergave > Menu's.
 * Zo werkt de navigatie direct na het activeren van het thema.
 */
function dw_standaard_menu() {
	return array(
		array( 'Over ons', '/over-ons/', array(
			array( 'Over de vereniging', '/over-ons/' ),
			array( 'Bestuur', '/bestuur/' ),
			array( 'Nieuws', '/nieuws/' ),
		) ),
		array( 'Feestkalender', '/agenda/' ),
		array( "Foto's", '/fotoalbum/' ),
		array( 'Boekje', '/magazine/' ), // Het carnavalsboekje (PDF's onder Magazines in het beheer).
		array( 'Gouden Dwarsbalk', '/dwarsbalk/' ),
		array( 'Sponsoren', '/sponsoren/' ),
		array( 'Vrienden', '/vrienden-van-dwarsliggers/' ),
		array( 'Contact', '/contact/' ),
	);
}

/** Is dit menupad de huidige pagina (of een onderliggende)? */
function dw_is_actief( $path ) {
	$huidig = trailingslashit( wp_parse_url( home_url( add_query_arg( array() ) ), PHP_URL_PATH ) ?: '/' );
	$req    = isset( $_SERVER['REQUEST_URI'] ) ? trailingslashit( strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) ) : $huidig; // phpcs:ignore
	$basis  = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$doel   = trailingslashit( $basis . ltrim( $path, '/' ) );
	if ( '/' === $path ) {
		return $req === $basis;
	}
	return 0 === strpos( $req, $doel );
}

/** Hoofdnavigatie: eigen menu uit het beheer of het standaardmenu. */
function dw_hoofdmenu() {
	if ( has_nav_menu( 'hoofdmenu' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'hoofdmenu',
			'container'      => false,
			'menu_class'     => 'nav__lijst',
			'depth'          => 2,
		) );
		return;
	}
	echo '<ul class="nav__lijst">';
	foreach ( dw_standaard_menu() as $item ) {
		$kinderen = isset( $item[2] ) ? $item[2] : array();
		$actief   = dw_is_actief( $item[1] );
		if ( $kinderen ) {
			foreach ( $kinderen as $k ) {
				$actief = $actief || dw_is_actief( $k[1] );
			}
		}
		$cls = 'menu-item' . ( $kinderen ? ' menu-item-has-children' : '' ) . ( $actief ? ' current-menu-item' : '' );
		echo '<li class="' . esc_attr( $cls ) . '"><a href="' . esc_url( dw_url( $item[1] ) ) . '"' . ( $actief ? ' aria-current="page"' : '' ) . '>' . esc_html( $item[0] ) . '</a>';
		if ( $kinderen ) {
			echo '<ul class="sub-menu">';
			foreach ( $kinderen as $k ) {
				$ka = dw_is_actief( $k[1] ) && ( '/over-ons/' !== $k[1] || dw_is_actief( '/over-ons/' ) );
				echo '<li class="menu-item' . ( $ka ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( dw_url( $k[1] ) ) . '">' . esc_html( $k[0] ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/** Body-class voor pagina's met een donkere kop, zodat de navigatie goed afsteekt. */
add_filter( 'body_class', function ( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'heeft-hero';
	}
	return $classes;
} );

/** Favicon met het boompje uit het logo, zolang het bestuur geen eigen Site-pictogram heeft gekozen. */
add_action( 'wp_head', function () {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" type="image/png" href="' . esc_url( DW_URI . '/assets/img/favicon.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( DW_URI . '/assets/img/apple-touch-icon.png' ) . '">' . "\n";
}, 5 );
