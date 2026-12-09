<?php
/**
 * Standaardpagina (bv. privacyverklaring).
 */
get_header();
the_post();
dw_paginakop( get_the_title(), dw_page_intro(), '', 'rood' );
?>
<section class="band band--licht">
	<div class="wrap wrap--smal tekst"><?php the_content(); ?></div>
</section>
<?php
get_footer();
