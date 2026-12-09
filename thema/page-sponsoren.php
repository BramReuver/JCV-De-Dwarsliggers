<?php
/**
 * Sponsoren (/sponsoren/). Sponsoren beheer je onder "Sponsoren" in het beheer.
 */
get_header();
the_post();
$alle  = dw_lijst( 'sponsor' );
$hoofd = array_values( array_filter( $alle, function ( $s ) { return get_post_meta( $s->ID, 'dw_hoofdsponsor', true ); } ) );
$rest  = array_values( array_filter( $alle, function ( $s ) { return ! get_post_meta( $s->ID, 'dw_hoofdsponsor', true ); } ) );
dw_paginakop( 'Sponsoren', dw_page_intro( 'Zonder sponsoren geen wagen, geen gala en geen carnaval zoals wij dat vieren. Deze ' . count( $alle ) . ' bedrijven en organisaties steunen JCV De Dwarsliggers. Bedankt!' ), 'Onze sponsoren', 'rood', 'Bedankt' );
?>
<section class="band band--wit">
	<div class="wrap">
		<?php if ( $hoofd ) : ?>
			<h2 class="sectiekop__titel">Hoofdsponsoren</h2>
			<ul class="sponsorraster sponsorraster--hoofd">
				<?php foreach ( $hoofd as $s ) { echo '<li data-reveal>' . dw_sponsor_tegel( $s ) . '</li>'; } // phpcs:ignore ?>
			</ul>
			<h2 class="sectiekop__titel">Sponsoren</h2>
		<?php endif; ?>
		<ul class="sponsorraster">
			<?php foreach ( $rest as $s ) { echo '<li>' . dw_sponsor_tegel( $s ) . '</li>'; } // phpcs:ignore ?>
		</ul>
	</div>
</section>

<section class="band band--rood band--schuin" id="sponsor-worden">
	<div class="wrap tweekolom">
		<div>
			<p class="kicker kicker--licht">Voor bedrijven</p>
			<h2 class="sectiekop__titel">Sponsor worden?</h2>
			<p class="groot">Wil je met je bedrijf de Dwarsliggers steunen? Laat hieronder je gegevens achter, dan neemt iemand van het bestuur contact met je op.</p>
			<p>Of mail direct naar <?php echo dw_mail_link( dw_opt( 'email_algemeen' ) ); // phpcs:ignore ?>.</p>
		</div>
		<div class="formkaart"><?php dw_formulier( 'sponsor' ); ?></div>
	</div>
</section>
<?php
get_footer();
