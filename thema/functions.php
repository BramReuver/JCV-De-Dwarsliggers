<?php
/**
 * JCV De Dwarsliggers – thema-functies.
 *
 * Alles is opgesplitst in kleine bestanden in /inc, zodat een toekomstige
 * websitebeheerder snel kan vinden waar iets geregeld wordt.
 */

defined( 'ABSPATH' ) || exit;

define( 'DW_VERSION', '2.6.0' );
define( 'DW_DIR', get_template_directory() );
define( 'DW_URI', get_template_directory_uri() );

require DW_DIR . '/inc/helpers.php';     // Hulpfuncties, iconen, standaardwaarden
require DW_DIR . '/inc/setup.php';       // Thema-ondersteuning, menu's, scripts en stijlen
require DW_DIR . '/inc/content-types.php'; // Evenementen, albums, bestuur, sponsoren, enz.
require DW_DIR . '/inc/meta-fields.php'; // Invoervelden in het beheer
require DW_DIR . '/inc/customizer.php';  // Instellingen onder Weergave > Customizer
require DW_DIR . '/inc/photos.php';      // Fotoalbums + koppeling met NextGEN Gallery
require DW_DIR . '/inc/forms.php';       // Contact, vrienden, sponsoring, voordracht
require DW_DIR . '/inc/seo.php';         // Metadata, Open Graph, structured data
require DW_DIR . '/inc/redirects.php';   // Oude URL's blijven werken
require DW_DIR . '/inc/admin.php';       // Dashboard, beheerkolommen, hulp
require DW_DIR . '/inc/importer.php';    // Eenmalige overname van bestaande inhoud
