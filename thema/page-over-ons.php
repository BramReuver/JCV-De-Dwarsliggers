<?php
/**
 * Over ons (/over-ons/). De tijdlijn wordt automatisch opgebouwd uit de fotoalbums
 * (met hun datum) en de Gouden Dwarsbalk-winnaars, zodat hij altijd klopt en vanzelf meegroeit.
 * De tijdlijn legt bewust geen verbanden tussen albums en winnaars: alleen wat vaststaat.
 */
get_header();
the_post();

$jaren = array();
foreach ( get_posts( array( 'post_type' => 'album', 'posts_per_page' => -1 ) ) as $a ) {
	$jaren[ (int) dw_album_jaar( $a->ID ) ]['albums'][] = $a;
}
foreach ( dw_lijst( 'dwarsbalk' ) as $w ) {
	$jaren[ (int) get_post_meta( $w->ID, 'dw_jaar', true ) ]['balk'] = $w;
}
$jaren[1998]['opgericht'] = true;
krsort( $jaren );
$leden = dw_lijst( 'bestuurslid' );

dw_paginakop( 'Over ons', dw_page_intro( dw_opt( 'overons_intro' ) ), 'JCV De Dwarsliggers', 'rood', 'Dwars' );
?>

<section class="band band--licht">
	<div class="wrap">
		<div class="sectiekop"><div><p class="kicker">Wat we doen</p><h2 class="sectiekop__titel">Ons carnavalsjaar</h2></div></div>
		<ul class="manifest">
			<li data-reveal><strong>Van november tot februari</strong><p>In november is ons gala, in januari de opkomst, en daarna doen we mee aan de optochten in de buurt. Na het dweilen sluiten we af met de afsluitingsavond en de ledenvergadering. Alle data staan in de <a href="<?php echo esc_url( dw_url( '/agenda/' ) ); ?>">feestkalender</a>.</p></li>
			<li data-reveal><strong>Ook tussendoor</strong><p>Buiten de feesten om is er ook genoeg te doen: de wildactie in december, de gevelversiering, het rondbrengen van de boekjes en de open dag waarop je de wagen kunt komen bekijken.</p></li>
			<li data-reveal><strong>De Gouden Dwarsbalk</strong><p>Sinds 1998 reiken we de Gouden Dwarsbalk uit aan degene die ons het afgelopen jaar het meest heeft dwarsgelegen. <a href="<?php echo esc_url( dw_url( '/dwarsbalk/' ) ); ?>">Alle winnaars en hun verhalen</a>.</p></li>
		</ul>
	</div>
</section>

<?php if ( trim( get_the_content() ) ) : ?>
<section class="band band--licht">
	<div class="wrap wrap--smal tekst"><?php the_content(); ?></div>
</section>
<?php endif; ?>

<section class="band band--wit">
	<div class="wrap">
		<div class="sectiekop"><div><p class="kicker">Sinds 1998</p><h2 class="sectiekop__titel">Door de jaren heen</h2><p class="sectiekop__sub">Per jaar de winnaar van de Gouden Dwarsbalk en de fotoalbums. Foto's staan er vanaf 2011.</p></div></div>
		<ol class="jaarlijn">
			<?php foreach ( $jaren as $jaar => $j ) : if ( ! $jaar ) { continue; } ?>
				<li class="jaarlijn__jaar" data-reveal>
					<span class="jaarlijn__getal"><?php echo (int) $jaar; ?></span>
					<div class="jaarlijn__inhoud">
						<?php if ( ! empty( $j['opgericht'] ) ) : ?>
							<p class="jaarlijn__mijlpaal">Oprichting van JCV De Dwarsliggers in Deurningen.</p>
						<?php endif; ?>
						<?php if ( ! empty( $j['balk'] ) ) : ?>
							<p class="jaarlijn__balk"><span class="goudlabel">Gouden Dwarsbalk</span> <?php echo esc_html( get_the_title( $j['balk'] ) ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $j['albums'] ) ) : ?>
							<ul class="jaarlijn__albums">
								<?php
								$albums = $j['albums'];
								// Op datum; albums zonder bekende datum achteraan.
								usort( $albums, function ( $x, $y ) { $a = get_post_meta( $x->ID, 'dw_datum', true ); $b = get_post_meta( $y->ID, 'dw_datum', true ); return strcmp( $a ? $a : '9999', $b ? $b : '9999' ); } );
								foreach ( $albums as $a ) :
									$d = get_post_meta( $a->ID, 'dw_datum', true );
									?>
									<li><a class="chip chip--link" href="<?php echo esc_url( get_permalink( $a ) ); ?>"><?php echo dw_icon( 'foto' ); // phpcs:ignore ?><?php echo esc_html( get_the_title( $a ) ); ?><?php if ( $d ) : ?><span class="chip__datum"><?php echo esc_html( dw_datum( strtotime( $d ), 'j M' ) ); ?></span><?php endif; ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( $leden ) : ?>
<section class="band band--rood band--schuin">
	<div class="wrap tweekolom">
		<div>
			<p class="kicker kicker--licht">Achter de schermen</p>
			<h2 class="sectiekop__titel">Het bestuur</h2>
			<p class="groot">Het bestuur regelt de zaken achter de schermen. Vragen of ideeën? Spreek ze gerust aan of stuur een berichtje.</p>
			<p><?php echo dw_knop( 'Bekijk het hele bestuur', dw_url( '/bestuur/' ), 'wit' ); // phpcs:ignore ?></p>
		</div>
		<ul class="bestuurlijst">
			<?php $gezien = array(); foreach ( $leden as $l ) : $f = get_post_meta( $l->ID, 'dw_functie', true ); if ( get_post_meta( $l->ID, 'dw_vacature', true ) ) { continue; } ?>
				<li><span><?php echo esc_html( $f ); ?></span><strong><?php echo esc_html( get_the_title( $l ) ); ?></strong></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<section class="band band--wit">
	<div class="wrap">
		<ul class="verwijzers">
			<li class="verwijzer verwijzer--goud"><a href="<?php echo esc_url( dw_url( '/dwarsbalk/' ) ); ?>"><span class="verwijzer__label">Traditie</span><strong>Gouden Dwarsbalk</strong><span>Alle winnaars sinds 1998</span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a></li>
			<li class="verwijzer verwijzer--rood"><a href="<?php echo esc_url( dw_url( '/vrienden-van-dwarsliggers/' ) ); ?>"><span class="verwijzer__label">Steun ons</span><strong>Vrienden van Dwarsliggers</strong><span>Vanaf € 5 per jaar</span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a></li>
			<li class="verwijzer verwijzer--groen"><a href="<?php echo esc_url( dw_url( '/magazine/' ) ); ?>"><span class="verwijzer__label">Lezen</span><strong>Dwarsliggers-magazine</strong><span>Bekijken en downloaden</span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a></li>
			<li class="verwijzer verwijzer--donker"><a href="<?php echo esc_url( dw_url( '/sponsoren/' ) ); ?>"><span class="verwijzer__label">Bedankt</span><strong>Onze sponsoren</strong><span>Zonder hen geen carnaval</span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a></li>
		</ul>
	</div>
</section>
<?php
get_footer();
