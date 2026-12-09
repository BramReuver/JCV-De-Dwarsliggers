<?php
/**
 * Fotoarchief (/fotoalbum/), ook gebruikt voor /fotoalbum/categorie/...
 */
get_header();

$albums = array();
while ( have_posts() ) {
	the_post();
	$albums[] = get_post();
}
$jaren = array();
foreach ( $albums as $a ) {
	$jaren[ dw_album_jaar( $a->ID ) ] = true;
}
krsort( $jaren );
$cats   = get_terms( array( 'taxonomy' => 'album_categorie', 'hide_empty' => true ) );
$totaal = dw_totaal_fotos();
$huidig = is_tax( 'album_categorie' ) ? get_queried_object() : null;
$oudste = $jaren ? min( array_keys( $jaren ) ) : '';

dw_paginakop(
	$huidig ? 'Foto\'s: ' . $huidig->name : 'Foto\'s',
	sprintf( '%s albums%s, van %s tot nu. Klik op een album en blader door alle foto\'s.', dw_getal( count( $albums ) ), $totaal ? ' met ' . dw_getal( $totaal ) . ' foto\'s' : '', $oudste ),
	'Fotoarchief',
	'rood',
	'Foto\'s'
);
?>
<section class="band band--wit archief" data-archief>
	<div class="wrap">
		<div class="archief__balk">
			<label class="zoekveld">
				<span class="sr">Zoek een album</span>
				<?php echo dw_icon( 'zoek' ); // phpcs:ignore ?>
				<input type="search" placeholder="Zoek een album, bv. gala of 2016" data-archief-zoek>
			</label>
			<div class="archief__filters">
				<label class="keuze">
					<span class="sr">Jaar</span>
					<select data-archief-jaar>
						<option value="">Alle jaren</option>
						<?php foreach ( array_keys( $jaren ) as $j ) : ?><option value="<?php echo esc_attr( $j ); ?>"><?php echo esc_html( $j ); ?></option><?php endforeach; ?>
					</select>
				</label>
				<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
				<div class="chips" role="group" aria-label="Filter op activiteit" data-archief-cat>
					<button type="button" class="chip<?php echo $huidig ? '' : ' is-actief'; ?>" data-waarde="">Alles</button>
					<?php foreach ( $cats as $c ) : ?>
						<button type="button" class="chip<?php echo $huidig && $huidig->term_id === $c->term_id ? ' is-actief' : ''; ?>" data-waarde="<?php echo esc_attr( $c->slug ); ?>"><?php echo esc_html( $c->name ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<p class="archief__status" aria-live="polite" data-archief-status></p>

		<?php if ( $albums ) : ?>
			<div class="albumraster" data-archief-raster>
				<?php foreach ( $albums as $a ) { get_template_part( 'template-parts/album-kaart', null, array( 'post' => $a ) ); } ?>
			</div>
			<div class="leeg leeg--klein" hidden data-archief-leeg><div class="leeg__tekst"><h2>Geen albums gevonden</h2><p>Probeer een andere zoekterm of kies "Alle jaren".</p></div></div>
		<?php else : ?>
			<div class="leeg"><div class="leeg__tekst"><h2>Nog geen albums</h2><p>De fotoalbums worden binnenkort toegevoegd.</p></div></div>
		<?php endif; ?>

		<aside class="privacyregel">
			<?php echo dw_icon( 'foto' ); // phpcs:ignore ?>
			<p>Sta je op een foto die je liever niet online ziet? <a href="<?php echo esc_url( dw_url( '/contact/' ) ); ?>">Laat het ons weten</a>, dan halen we hem weg.</p>
		</aside>
	</div>
</section>
<?php
get_footer();
