<?php
/**
 * Eén fotoalbum met galerij en lightbox.
 * De eerste 40 foto's staan direct in de pagina; de rest laadt het script in porties
 * (zo wordt een album met honderden foto's nooit in één keer geladen).
 */
get_header();
the_post();
$id     = get_the_ID();
$fotos  = dw_album_fotos( $id );
$zicht  = array_values( array_filter( $fotos, function ( $f ) { return ! $f['mist']; } ) );
$mist   = count( $fotos ) - count( $zicht );
$datum  = get_post_meta( $id, 'dw_datum', true );
$cats   = get_the_terms( $id, 'album_categorie' );
$fotog  = get_post_meta( $id, 'dw_fotograaf', true );
$eerst  = 40;

// Vorig en volgend album (chronologisch).
$vorige  = get_adjacent_post( false, '', true );
$volgend = get_adjacent_post( false, '', false );
?>
<header class="paginakop paginakop--rood albumkop" data-woord="<?php echo esc_attr( dw_album_jaar( $id ) ); ?>">
	<div class="wrap">
		<a class="terug" href="<?php echo esc_url( get_post_type_archive_link( 'album' ) ); ?>"><?php echo dw_icon( 'pijl-l' ); // phpcs:ignore ?> Alle albums</a>
		<p class="kicker">
			<?php echo $cats && ! is_wp_error( $cats ) ? esc_html( $cats[0]->name ) . ' · ' : ''; ?>
			<?php echo esc_html( $datum ? dw_datum( strtotime( $datum ), 'j F Y' ) : dw_album_jaar( $id ) ); ?>
		</p>
		<h1 class="paginakop__titel"><?php the_title(); ?></h1>
		<?php $oud_k = (int) get_post_meta( $id, 'dw_oud_aantal', true ); ?>
		<p class="albumkop__meta"><?php echo esc_html( dw_getal( count( $zicht ) ) . ( 1 === count( $zicht ) ? ' foto' : ' foto\'s' ) . ( $oud_k > count( $zicht ) ? ' van de ' . dw_getal( $oud_k ) : '' ) ); ?><?php echo $fotog ? ' · Fotografie: ' . esc_html( $fotog ) : ''; ?></p>
		<?php if ( has_excerpt() ) : ?><div class="paginakop__intro"><p><?php echo esc_html( get_the_excerpt() ); ?></p></div><?php endif; ?>
	</div>
</header>

<section class="band band--wit galerij-band">
	<div class="wrap wrap--breed">
		<?php if ( $zicht ) : ?>
			<div class="galerij" data-galerij>
				<?php foreach ( array_slice( $zicht, 0, $eerst ) as $i => $f ) : ?>
					<a class="galerij__item" href="<?php echo esc_url( $f['groot'] ? $f['groot'] : $f['src'] ); ?>" data-index="<?php echo (int) $i; ?>" style="--r:<?php echo esc_attr( round( $f['w'] / max( 1, $f['h'] ), 4 ) ); ?>">
						<img src="<?php echo esc_url( $f['klein'] ); ?>" srcset="<?php echo esc_attr( $f['klein'] . ' 480w' . ( $f['middel'] ? ', ' . $f['middel'] . ' 960w' : '' ) ); ?>" sizes="(max-width: 600px) 50vw, 25vw" alt="<?php echo esc_attr( $f['alt'] . ' – foto ' . ( $i + 1 ) ); ?>" loading="<?php echo $i < 8 ? 'eager' : 'lazy'; ?>" decoding="async" width="<?php echo (int) $f['w']; ?>" height="<?php echo (int) $f['h']; ?>">
					</a>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $zicht ) > $eerst ) : ?>
				<p class="midden"><button type="button" class="knop knop--rood" data-meer><span>Meer foto's laden</span><?php echo dw_icon( 'foto' ); // phpcs:ignore ?></button></p>
			<?php endif; ?>
			<script type="application/json" id="galerij-data"><?php echo wp_json_encode( array_map( function ( $f ) { return array( 'k' => $f['klein'], 'm' => $f['middel'], 'g' => $f['groot'] ? $f['groot'] : $f['src'], 'o' => $f['src'], 'w' => $f['w'], 'h' => $f['h'], 'a' => $f['alt'] ); }, $zicht ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?></script>
		<?php endif; ?>

		<?php
		$oud = (int) get_post_meta( $id, 'dw_oud_aantal', true );
		$ontbreekt = max( $mist, $oud - count( $zicht ) );
		if ( $ontbreekt > 0 ) :
			?>
			<div class="galerij-leeg"<?php echo $zicht ? ' style="margin-top:40px"' : ''; ?>>
				<img class="galerij-leeg__boom" src="<?php echo esc_url( DW_URI . '/assets/img/boom-dwars.png' ); ?>" alt="" width="242" height="308" loading="lazy">
				<div>
					<p class="kicker kicker--licht"><?php echo $zicht ? 'Album nog niet compleet' : 'Foto\'s volgen'; ?></p>
					<h2><?php echo $zicht ? 'De rest volgt nog' : 'Deze foto\'s volgen nog'; ?></h2>
					<?php if ( $oud ) : ?>
						<p><?php echo esc_html( sprintf( 'Op de oude website stonden %s foto\'s in dit album. Hier zijn er nu %s te zien; de overige %s worden nog overgezet.', dw_getal( $oud ), dw_getal( count( $zicht ) ), dw_getal( $ontbreekt ) ) ); ?></p>
					<?php else : ?>
						<p><?php echo esc_html( sprintf( '%s foto\'s van dit album staan (nog) niet op deze server en worden nog overgezet.', dw_getal( $ontbreekt ) ) ); ?></p>
					<?php endif; ?>
					<?php if ( current_user_can( 'manage_options' ) ) : ?><p><small>Beheerder: zie Gereedschap &gt; Dwarsliggers-overname.</small></p><?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<nav class="albumnav" aria-label="Andere albums">
			<?php if ( $volgend ) : ?><a class="albumnav__link" href="<?php echo esc_url( get_permalink( $volgend ) ); ?>"><?php echo dw_icon( 'pijl-l' ); // phpcs:ignore ?><span><small>Nieuwer album</small><?php echo esc_html( get_the_title( $volgend ) ); ?></span></a><?php else : ?><span></span><?php endif; ?>
			<?php if ( $vorige ) : ?><a class="albumnav__link albumnav__link--rechts" href="<?php echo esc_url( get_permalink( $vorige ) ); ?>"><span><small>Ouder album</small><?php echo esc_html( get_the_title( $vorige ) ); ?></span><?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></a><?php endif; ?>
		</nav>

		<aside class="privacyregel privacyregel--donker">
			<?php echo dw_icon( 'foto' ); // phpcs:ignore ?>
			<p>Sta je op een foto die je liever niet online ziet? <a href="<?php echo esc_url( dw_url( '/contact/' ) ); ?>">Laat het ons weten</a>, dan halen we hem weg.</p>
		</aside>
	</div>
</section>

<div class="lightbox" hidden data-lightbox role="dialog" aria-modal="true" aria-label="Foto bekijken">
	<div class="lightbox__balk">
		<p class="lightbox__teller" data-lb-teller aria-live="polite"></p>
		<div class="lightbox__acties">
			<button type="button" class="lightbox__knop" data-lb-volledig aria-label="Volledig scherm"><?php echo dw_icon( 'volledig' ); // phpcs:ignore ?></button>
			<button type="button" class="lightbox__knop" data-lb-sluit aria-label="Sluiten (Esc)"><?php echo dw_icon( 'sluit' ); // phpcs:ignore ?></button>
		</div>
	</div>
	<div class="lightbox__podium" data-lb-podium>
		<img alt="" data-lb-img>
		<div class="lightbox__laden" data-lb-laden aria-hidden="true"></div>
	</div>
	<button type="button" class="lightbox__pijl lightbox__pijl--links" data-lb-vorige aria-label="Vorige foto"><?php echo dw_icon( 'links' ); // phpcs:ignore ?></button>
	<button type="button" class="lightbox__pijl lightbox__pijl--rechts" data-lb-volgende aria-label="Volgende foto"><?php echo dw_icon( 'rechts' ); // phpcs:ignore ?></button>
</div>
<?php
get_footer();
