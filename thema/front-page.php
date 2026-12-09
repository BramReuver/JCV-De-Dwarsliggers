<?php
/**
 * Homepage – versie 2.6, gericht op leden en oud-leden.
 * Ritme: algemeen Dwarsliggers-beeld of eigen foto (of de hoogheden) > balk met eerstvolgende activiteit > feestkalender >
 * hoogheden > "Weet je nog?" uit het archief > aftellen > laatste albums > nieuws >
 * Gouden Dwarsbalk > Instagram > sponsoren > Vrienden.
 */
get_header();

$hero      = dw_hero_afbeelding();
$aankomend = dw_evenementen( 'aankomend', 4 );
$cd        = dw_countdown();
$tel       = dw_tellingen();
$mozaiek   = dw_mozaiek_fotos( 7 );
$balken    = dw_lijst( 'dwarsbalk', array( 'posts_per_page' => 3 ) );
$seizoen_j = (int) wp_date( 'n' ) >= 7 ? (int) wp_date( 'Y' ) : (int) wp_date( 'Y' ) - 1;
$seizoen   = $seizoen_j . '–' . ( $seizoen_j + 1 );


// "Weet je nog?": twee foto's uit oudere albums (niet de albums die al bij "Laatste albums" staan). Wisselt per dag.
$verenigingsfotos = dw_archief_fotos( 2, 7 );
?>

<?php
// Hoogheden: het blok op de homepage (huidige hoogheden) en, vanaf de bekendmaking, groot in de openingsfoto.
$hoog_namen = array_filter( array_map( 'trim', explode( "\n", (string) dw_opt( 'hoogheden_namen' ) ) ) );
$hoog_foto  = (int) dw_opt( 'hoogheden_foto' );
$hh         = dw_hero_hoogheden();
$hoog_blok  = dw_opt( 'hoogheden_aan' ) && $hoog_namen && ! $hh;
$beeld      = $hh ? $hh['beeld'] : $hero;
$onderschrift = $hh ? '' : trim( (string) dw_opt( 'hero_onderschrift' ) );
?>
<?php
// v2.6: standaard een algemeen Dwarsliggers-beeld (logo met een collage uit het fotoarchief).
// Bij "Eigen foto" in de Customizer, of als er te weinig archieffoto's zijn, staat de openingsfoto
// zoals in v2.5. Vanaf de bekendmaking nemen de nieuwe hoogheden de plek altijd over.
$opening_fotos = ( ! $hh && 'foto' !== dw_opt( 'opening_stijl' ) ) ? dw_opening_fotos( 6 ) : array();
if ( count( $opening_fotos ) >= 3 ) :
	get_template_part( 'template-parts/opening-algemeen', null, array( 'fotos' => $opening_fotos ) );
else :
?>
<section class="hero hero--foto<?php echo $hh ? ' hero--hoogheden' : ''; ?>" aria-labelledby="hero-titel">
	<div class="hero__beeld">
		<img src="<?php echo esc_url( $beeld['src'] ); ?>"<?php echo $beeld['srcset'] ? ' srcset="' . esc_attr( $beeld['srcset'] ) . '" sizes="100vw"' : ''; ?> alt="<?php echo esc_attr( $beeld['alt'] ); ?>" fetchpriority="high" decoding="async">
	</div>
	<div class="hero__inhoud wrap">
		<h1 class="sr" id="hero-titel">JCV De Dwarsliggers, carnavalsvereniging uit Deurningen</h1>
		<?php if ( $hh ) : ?>
			<div class="hero__hh">
				<?php if ( $hh['kop'] ) : ?><p class="hero__hh-kop"><?php echo esc_html( $hh['kop'] ); ?></p><?php endif; ?>
				<?php if ( $hh['namen'] ) : ?><p class="hero__hh-namen"><?php foreach ( $hh['namen'] as $n ) { echo '<span>' . esc_html( $n ) . '</span>'; } ?></p><?php endif; ?>
			</div>
		<?php elseif ( $onderschrift ) : ?>
			<p class="hero__onderschrift"><?php echo dw_icon( 'foto' ); // phpcs:ignore ?><?php echo esc_html( $onderschrift ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="startbalk" aria-label="Eerstvolgende activiteit en snel naar">
	<div class="wrap startbalk__raster">
		<?php if ( $aankomend ) : $eerst = $aankomend[0]; $ts = dw_evenement_ts( $eerst->ID ); ?>
			<a class="startbalk__ev" href="<?php echo esc_url( get_permalink( $eerst ) ); ?>">
				<span class="startbalk__label">Eerstvolgende activiteit</span>
				<span class="startbalk__datum"><?php echo esc_html( wp_date( 'j', $ts ) . ' ' . dw_maand_kort( $ts ) ); ?></span>
				<span class="startbalk__titel"><?php echo esc_html( get_the_title( $eerst ) ); ?><small><?php echo esc_html( dw_datum( $ts, 'l j F' ) ); ?><?php $tijd = get_post_meta( $eerst->ID, 'dw_tijd', true ); echo $tijd ? ' · ' . esc_html( $tijd ) : ''; ?></small></span>
			</a>
		<?php endif; ?>
		<nav class="startbalk__knoppen" aria-label="Snel naar">
			<?php echo dw_knop( dw_opt( 'hero_knop_1_tekst' ), dw_url( dw_opt( 'hero_knop_1_url' ) ), 'wit', 'kalender' ); // phpcs:ignore ?>
			<?php echo dw_knop( dw_opt( 'hero_knop_2_tekst' ), dw_url( dw_opt( 'hero_knop_2_url' ) ), 'lijn-licht', 'foto' ); // phpcs:ignore ?>
			<?php echo dw_knop( 'Ledenportaal', dw_portal_url(), 'lijn-licht', 'slot', true ); // phpcs:ignore ?>
		</nav>
	</div>
</section>

<section class="band band--wit kalender-home" id="feestkalender" aria-labelledby="kal-titel">
	<div class="wrap">
		<div class="sectiekop">
			<div>
				<p class="kicker">Feestkalender</p>
				<h2 class="sectiekop__titel" id="kal-titel">Jaarplanning <?php echo esc_html( $seizoen ); ?></h2>
			</div>
			<a class="pijllink" href="<?php echo esc_url( dw_url( '/agenda/' ) ); ?>">De hele jaarplanning <?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a>
		</div>

		<?php if ( $aankomend ) : ?>
			<div class="kalender-home__raster">
				<?php
				$uitgelicht = 0;
				foreach ( $aankomend as $ev ) {
					if ( get_post_meta( $ev->ID, 'dw_uitgelicht', true ) ) {
						$uitgelicht = $ev->ID;
						break;
					}
				}
				foreach ( $aankomend as $i => $ev ) {
					$groot = $uitgelicht ? $ev->ID === $uitgelicht : 0 === $i;
					get_template_part( 'template-parts/evenement-kaart', null, array( 'post' => $ev, 'variant' => $groot ? 'groot' : 'normaal' ) );
				}
				?>
			</div>
		<?php else : ?>
			<div class="leeg" data-reveal>
				<div class="leeg__blad" aria-hidden="true"><span class="leeg__maand">Binnenkort</span><span class="leeg__dag">?</span></div>
				<div class="leeg__tekst">
					<span class="leeg__kicker">Zelfs dwarsliggers plannen vooruit.</span>
					<h3>De feestkalender voor <?php echo esc_html( $seizoen ); ?> wordt gevuld</h3>
					<p>Zodra de data van de optochten, het gala en onze andere activiteiten bevestigd zijn, zie je ze hier. Wil je niets missen? Volg ons op Instagram.</p>
					<p><?php echo dw_knop( 'Volg @' . dw_opt( 'instagram_naam' ), dw_opt( 'instagram_url' ), 'wit', 'instagram', true ); // phpcs:ignore ?></p>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $hoog_blok ) : ?>
<section class="band band--licht hoogheden-home" aria-labelledby="hoog-titel">
	<div class="wrap hoogheden-home__raster<?php echo $hoog_foto ? '' : ' hoogheden-home__raster--zonder'; ?>">
		<?php if ( $hoog_foto && wp_attachment_is_image( $hoog_foto ) ) : ?>
			<figure class="hoogheden-home__foto" data-reveal="dwars"><?php echo wp_get_attachment_image( $hoog_foto, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(max-width: 860px) 80vw, 420px', 'alt' => trim( dw_opt( 'hoogheden_kop' ) . ': ' . implode( ' en ', $hoog_namen ) ) ) ); ?></figure>
		<?php endif; ?>
		<div data-reveal>
			<p class="kicker"><?php echo esc_html( dw_opt( 'hoogheden_kop' ) ); ?></p>
			<h2 class="hoogheden-home__namen" id="hoog-titel"><?php foreach ( $hoog_namen as $n ) { echo '<span>' . esc_html( $n ) . '</span>'; } ?></h2>
			<?php $hh_vanaf = dw_opt( 'hoogheden_hero_vanaf' ); if ( $hh_vanaf && strtotime( $hh_vanaf ) > current_time( 'timestamp' ) ) : ?>
				<p class="hoogheden-home__noot">De nieuwe hoogheden worden bekendgemaakt op <?php echo esc_html( dw_datum( strtotime( $hh_vanaf ), 'l j F Y' ) ); ?>.</p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="band band--rood band--schuin vereniging" aria-labelledby="club-titel">
	<div class="wrap">
		<div class="vereniging__raster">
			<div data-reveal>
				<p class="kicker kicker--licht">Uit het fotoarchief</p>
				<h2 class="sectiekop__titel" id="club-titel"><?php echo esc_html( dw_opt( 'over_titel' ) ); ?></h2>
				<p class="groot"><?php echo esc_html( dw_opt( 'over_intro' ) ); ?></p>
				<p class="knoprij"><?php echo dw_knop( 'Naar het fotoarchief', get_post_type_archive_link( 'album' ), 'wit', 'foto' ); // phpcs:ignore ?></p>
			</div>
			<?php if ( $verenigingsfotos ) : ?>
				<div class="fotostapel" data-reveal="dwars">
					<?php foreach ( $verenigingsfotos as $i => $f ) : ?>
						<figure class="fotostapel__<?php echo 0 === $i ? 'a' : 'b'; ?>">
							<img src="<?php echo esc_url( $f['url'] ); ?>" alt="<?php echo esc_attr( $f['alt'] ); ?>" loading="lazy" decoding="async">
							<figcaption><a href="<?php echo esc_url( $f['link'] ); ?>"><?php echo esc_html( $f['titel'] ); ?></a></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<ul class="anders anders--links">
			<li data-reveal><a href="<?php echo esc_url( dw_url( '/agenda/' ) ); ?>"><span class="anders__nr"><?php echo dw_icon( 'kalender' ); // phpcs:ignore ?></span><h3>Feestkalender</h3><p>Alle data van dit seizoen, van gala tot dweilen.</p></a></li>
			<li data-reveal><a href="<?php echo esc_url( get_post_type_archive_link( 'album' ) ); ?>"><span class="anders__nr"><?php echo dw_icon( 'foto' ); // phpcs:ignore ?></span><h3>Foto's</h3><p>Alle <?php echo (int) $tel['albums']; ?> albums sinds 2011, van gala tot optocht.</p></a></li>
			<li data-reveal><a href="<?php echo esc_url( dw_url( '/dwarsbalk/' ) ); ?>"><span class="anders__nr"><?php echo dw_icon( 'ster' ); // phpcs:ignore ?></span><h3>Gouden Dwarsbalk</h3><p>Alle winnaars sinds 1998 en hun verhalen.</p></a></li>
			<li data-reveal><a href="<?php echo esc_url( dw_portal_url() ); ?>" target="_blank" rel="noopener"><span class="anders__nr"><?php echo dw_icon( 'slot' ); // phpcs:ignore ?></span><h3>Ledenportaal</h3><p>Inloggen voor leden.</p></a></li>
		</ul>
	</div>

	<div class="spoorbaan" aria-label="De Dwarsliggers in cijfers">
		<ul class="spoorbaan__lijst">
			<li class="spoorbaan__balk"><strong data-tel="1998">1998</strong><span>opgericht in Deurningen</span></li>
			<?php if ( $tel['albums'] ) : ?><li class="spoorbaan__balk"><strong data-tel="<?php echo (int) $tel['albums']; ?>"><?php echo (int) $tel['albums']; ?></strong><span>fotoalbums sinds 2011</span></li><?php endif; ?>
			<?php if ( $tel['fotos'] > 500 ) : ?><li class="spoorbaan__balk"><strong data-tel="<?php echo (int) $tel['fotos']; ?>"><?php echo esc_html( dw_getal( $tel['fotos'] ) ); ?></strong><span>foto's in het archief</span></li><?php endif; ?>
			<?php if ( $tel['balken'] ) : ?><li class="spoorbaan__balk spoorbaan__balk--goud"><strong data-tel="<?php echo (int) $tel['balken']; ?>"><?php echo (int) $tel['balken']; ?></strong><span>Gouden Dwarsbalken uitgereikt</span></li><?php endif; ?>
			<?php if ( $tel['sponsoren'] ) : ?><li class="spoorbaan__balk"><strong data-tel="<?php echo (int) $tel['sponsoren']; ?>"><?php echo (int) $tel['sponsoren']; ?></strong><span>sponsoren die ons steunen</span></li><?php endif; ?>
		</ul>
	</div>
</section>

<?php if ( $cd ) : ?>
<section class="band band--donkerrood aftellen" aria-labelledby="cd-titel" data-countdown="<?php echo esc_attr( $cd['ts'] ); ?>" data-na="<?php echo esc_attr( $cd['na'] ); ?>" style="padding-top: calc(clamp(64px, 9vw, 120px) + var(--schuin));">
	<div class="wrap aftellen__raster">
		<div>
			<p class="kicker kicker--licht"><?php echo esc_html( dw_datum( $cd['ts'], 'l j F Y' ) ); ?></p>
			<h2 class="sectiekop__titel" id="cd-titel"><?php echo esc_html( $cd['titel'] ); ?></h2>
			<?php if ( $cd['tekst'] ) : ?><p><?php echo esc_html( $cd['tekst'] ); ?></p><?php endif; ?>
			<?php if ( $cd['url'] ) : ?><p><?php echo dw_knop( 'Meer informatie', $cd['url'], 'wit' ); // phpcs:ignore ?></p><?php endif; ?>
		</div>
		<div class="aftellen__klok" role="timer" aria-live="off">
			<?php
			$rest = max( 0, $cd['ts'] - time() );
			$vals = array( 'dagen' => floor( $rest / 86400 ), 'uren' => floor( $rest % 86400 / 3600 ), 'minuten' => floor( $rest % 3600 / 60 ), 'seconden' => $rest % 60 );
			foreach ( $vals as $k => $v ) {
				echo '<div class="aftellen__vak"><span class="aftellen__getal" data-cd="' . esc_attr( $k ) . '">' . esc_html( str_pad( (string) $v, 2, '0', STR_PAD_LEFT ) ) . '</span><span class="aftellen__label">' . esc_html( $k ) . '</span></div>';
			}
			?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $mozaiek ) : ?>
<section class="band band--licht inbeeld" aria-labelledby="beeld-titel"<?php echo $cd ? '' : ' style="padding-top: calc(clamp(64px, 9vw, 120px) + var(--schuin));"'; ?>>
	<div class="wrap">
		<div class="sectiekop">
			<div>
				<p class="kicker">Fotoarchief</p>
				<h2 class="sectiekop__titel" id="beeld-titel">Laatste albums</h2>
			</div>
			<a class="pijllink" href="<?php echo esc_url( get_post_type_archive_link( 'album' ) ); ?>">Alle <?php echo (int) $tel['albums']; ?> albums <?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a>
		</div>
		<div class="mozaiek mozaiek--<?php echo count( $mozaiek ); ?>">
			<?php foreach ( $mozaiek as $m ) : ?>
				<a class="mozaiek__item" href="<?php echo esc_url( $m['link'] ); ?>" data-reveal>
					<img src="<?php echo esc_url( $m['url'] ); ?>" alt="<?php echo esc_attr( $m['alt'] ); ?>" loading="lazy" decoding="async">
					<span class="mozaiek__label"><span><?php echo esc_html( $m['titel'] ); ?></span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$nieuws = dw_opt( 'toon_nieuws' ) ? get_posts( array( 'post_type' => 'post', 'posts_per_page' => 3 ) ) : array();
if ( $nieuws ) :
	?>
<section class="band band--wit nieuws-home" aria-labelledby="nieuws-titel">
	<div class="wrap">
		<div class="sectiekop">
			<div><p class="kicker">Van de vereniging</p><h2 class="sectiekop__titel" id="nieuws-titel">Laatste nieuws</h2></div>
			<a class="pijllink" href="<?php echo esc_url( dw_url( '/nieuws/' ) ); ?>">Al het nieuws <?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a>
		</div>
		<div class="nieuwsraster">
			<?php foreach ( $nieuws as $n ) { get_template_part( 'template-parts/nieuws-kaart', null, array( 'post' => $n ) ); } ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $balken ) : $win = $balken[0]; ?>
<section class="band band--goud dwarsbalk-home" aria-labelledby="balk-titel">
	<div class="wrap dwarsbalk-home__raster">
		<div data-reveal>
			<p class="kicker kicker--goud">Sinds 1998, met een knipoog</p>
			<h2 class="sectiekop__titel" id="balk-titel">Gouden Dwarsbalk</h2>
			<p>Geen eerbetoon, wel een balk. De Gouden Dwarsbalk gaat naar degene die de Dwarsliggers het afgelopen jaar het meest heeft dwarsgelegen: lastig, irritant of gewoon heel erg eigenwijs. Een parkeerincident of de verkeerde foto in de krant kan al genoeg zijn.</p>
			<p class="knoprij">
				<?php echo dw_knop( 'Alle winnaars en hun verhalen', dw_url( '/dwarsbalk/' ), 'goud' ); // phpcs:ignore ?>
				<?php echo dw_knop( 'Iemand aangeven', dw_url( '/dwarsbalk/#voordragen' ), 'lijn-licht' ); // phpcs:ignore ?>
			</p>
		</div>
		<div class="dwarsbalk-home__winnaar" data-reveal="dwars">
			<p class="stempel" aria-hidden="true">Officieel dwars</p>
			<p class="dwarsbalk-home__jaar"><?php echo esc_html( get_post_meta( $win->ID, 'dw_jaar', true ) ); ?></p>
			<p class="dwarsbalk-home__naam"><span class="goudbalk" aria-hidden="true"><span></span></span><span class="dwarsbalk-home__naamtekst"><?php echo esc_html( get_the_title( $win ) ); ?></span></p>
			<?php if ( count( $balken ) > 1 ) : ?>
				<ul class="dwarsbalk-home__vorige">
					<?php foreach ( array_slice( $balken, 1 ) as $b ) : ?>
						<li><span><?php echo esc_html( get_post_meta( $b->ID, 'dw_jaar', true ) ); ?></span> <?php echo esc_html( get_the_title( $b ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( dw_opt( 'toon_instagram' ) ) : ?>
<?php
$insta = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$id = (int) get_theme_mod( 'dw_insta_' . $i );
	if ( $id ) {
		$insta[] = $id;
	}
}
?>
<section class="band band--wit insta<?php echo $insta ? '' : ' insta--compact'; ?>" aria-labelledby="insta-titel">
	<div class="wrap">
		<div class="insta__kop">
			<div>
				<p class="kicker">Volg ons op Instagram</p>
				<h2 class="sectiekop__titel" id="insta-titel"><a href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( dw_opt( 'instagram_naam' ) ); ?></a></h2>
			</div>
			<p class="insta__tekst">De laatste foto's, filmpjes en aankondigingen zie je het eerst op Instagram.</p>
			<?php echo dw_knop( 'Volg ons op Instagram', dw_opt( 'instagram_url' ), 'rood', 'instagram', true ); // phpcs:ignore ?>
		</div>
		<?php if ( $insta ) : ?>
			<ul class="insta__raster">
				<?php foreach ( $insta as $id ) : ?>
					<li><a href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>" target="_blank" rel="noopener"><?php echo wp_get_attachment_image( $id, 'dw-portret', false, array( 'loading' => 'lazy' ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php $sponsoren = dw_lijst( 'sponsor' ); if ( $sponsoren ) : ?>
<section class="band sponsors-home" aria-labelledby="sponsor-titel">
	<div class="wrap">
		<div class="sectiekop">
			<div><p class="kicker">Onze sponsoren</p><h2 class="sectiekop__titel" id="sponsor-titel">Onze sponsoren</h2><p class="sectiekop__sub">Bedankt aan alle <?php echo count( $sponsoren ); ?> sponsoren voor jullie steun.</p></div>
			<a class="pijllink" href="<?php echo esc_url( dw_url( '/sponsoren/' ) ); ?>">Alle sponsoren <?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a>
		</div>
	</div>
	<?php
	$helft = (int) ceil( count( $sponsoren ) / 2 );
	foreach ( array( array_slice( $sponsoren, 0, $helft ), array_slice( $sponsoren, $helft ) ) as $r => $rij ) :
		?>
		<div class="loopband<?php echo $r ? ' loopband--terug' : ''; ?>" data-loopband>
			<ul class="loopband__spoor">
				<?php
				foreach ( array( 0, 1 ) as $kopie ) {
					foreach ( $rij as $s ) {
						echo '<li' . ( $kopie ? ' aria-hidden="true"' : '' ) . '>' . dw_sponsor_tegel( $s, $kopie ) . '</li>'; // phpcs:ignore
					}
				}
				?>
			</ul>
		</div>
	<?php endforeach; ?>
</section>
<?php endif; ?>

<section class="band band--rood band--schuin-boven vrienden-cta vrienden-cta--kort" aria-labelledby="vriend-titel">
	<div class="wrap vrienden-cta__raster">
		<div>
			<p class="kicker kicker--licht">Steun de club</p>
			<h2 class="sectiekop__titel" id="vriend-titel">Vrienden van de Dwarsliggers</h2>
			<p class="groot"><?php echo $tel['vrienden'] ? (int) $tel['vrienden'] . ' Vrienden steunen de club, al vanaf € 5 per jaar.' : 'Steun de club als Vriend, al vanaf € 5 per jaar.'; ?></p>
		</div>
		<div class="vrienden-cta__actie">
			<?php echo dw_knop( 'Meer over Vrienden', dw_url( '/vrienden-van-dwarsliggers/' ), 'wit', 'hart' ); // phpcs:ignore ?>
		</div>
	</div>
</section>

<?php
get_footer();
