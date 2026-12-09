<?php
/** Een losse magazinepagina is niet nodig: door naar het overzicht. */
wp_safe_redirect( get_post_type_archive_link( 'magazine' ), 302 );
exit;
