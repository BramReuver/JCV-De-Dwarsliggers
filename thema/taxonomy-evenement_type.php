<?php
/** Evenementen per soort: terug naar de feestkalender (filteren kan daar). */
wp_safe_redirect( get_post_type_archive_link( 'evenement' ), 302 );
exit;
