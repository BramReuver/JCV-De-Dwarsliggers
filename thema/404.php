<?php
/**
 * Pagina niet gevonden.
 */
get_header();
?>
<section class="nietgevonden">
	<div class="wrap">
		<p class="nietgevonden__code" aria-hidden="true"><span>4</span><img src="<?php echo esc_url( DW_URI . '/assets/img/boom-dwars.png' ); ?>" alt="" width="242" height="308"><span>4</span></p>
		<h1 class="sectiekop__titel">Deze pagina ligt dwars.</h1>
		<p class="groot">Ons boompje ligt hier languit, maar de pagina die je zocht bestaat niet (meer). Misschien verhuisd met de nieuwe website. Even terug naar het rechte pad:</p>
		<p class="knoprij">
			<?php echo dw_knop( 'Naar de homepage', home_url( '/' ), 'wit' ); // phpcs:ignore ?>
			<?php echo dw_knop( "Foto's", dw_url( '/fotoalbum/' ), 'glas' ); // phpcs:ignore ?>
			<?php echo dw_knop( 'Feestkalender', dw_url( '/agenda/' ), 'glas' ); // phpcs:ignore ?>
		</p>
	</div>
</section>
<?php
get_footer();
