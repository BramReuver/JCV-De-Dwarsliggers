<?php
/**
 * Detailpagina van een evenement.
 */
get_header();
the_post();
$id     = get_the_ID();
$ts     = dw_evenement_ts( $id );
$tijd   = get_post_meta( $id, 'dw_tijd', true );
$tijd_e = get_post_meta( $id, 'dw_tijd_eind', true );
$eind   = get_post_meta( $id, 'dw_datum_eind', true );
$loc    = get_post_meta( $id, 'dw_locatie', true );
$link   = get_post_meta( $id, 'dw_aanmeld_url', true );
$voorbij = $ts && strtotime( ( $eind ? $eind : wp_date( 'Y-m-d', $ts ) ) . ' 23:59' ) < time();
?>
<article>
	<header class="evkop<?php echo has_post_thumbnail() ? ' evkop--foto' : ''; ?>">
		<?php if ( has_post_thumbnail() ) : ?><div class="evkop__beeld"><?php the_post_thumbnail( 'dw-breed', array( 'fetchpriority' => 'high' ) ); ?></div><?php endif; ?>
		<div class="wrap evkop__inhoud">
			<a class="terug" href="<?php echo esc_url( get_post_type_archive_link( 'evenement' ) ); ?>"><?php echo dw_icon( 'pijl-l' ); // phpcs:ignore ?> Feestkalender</a>
			<div class="evkop__raster">
				<?php if ( $ts ) : ?>
				<div class="ev__datum ev__datum--groot" aria-hidden="true">
					<span class="ev__dag"><?php echo esc_html( wp_date( 'j', $ts ) ); ?></span>
					<span class="ev__maand"><?php echo esc_html( dw_maand_kort( $ts ) ); ?></span>
					<span class="ev__weekdag"><?php echo esc_html( wp_date( 'Y', $ts ) ); ?></span>
				</div>
				<?php endif; ?>
				<div>
					<?php if ( $voorbij ) : ?><p class="kicker kicker--licht">Dit evenement is voorbij</p><?php endif; ?>
					<h1 class="paginakop__titel"><?php the_title(); ?></h1>
					<ul class="ev__info ev__info--licht">
						<?php if ( $ts ) : ?><li><?php echo dw_icon( 'kalender' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( wp_date( 'c', $ts ) ); ?>"><?php echo esc_html( dw_datum( $ts ) ); ?><?php echo $eind ? ' t/m ' . esc_html( dw_datum( strtotime( $eind ) ) ) : ''; ?></time></li><?php endif; ?>
						<?php if ( $tijd ) : ?><li><?php echo dw_icon( 'klok' ); // phpcs:ignore ?><?php echo esc_html( $tijd . ( $tijd_e ? ' – ' . $tijd_e : '' ) ); ?> uur</li><?php endif; ?>
						<?php if ( $loc ) : ?><li><?php echo dw_icon( 'locatie' ); // phpcs:ignore ?><?php echo esc_html( $loc ); ?></li><?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</header>
	<div class="band band--licht">
		<div class="wrap wrap--smal tekst">
			<?php if ( has_excerpt() ) : ?><p class="groot"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			<?php the_content(); ?>
			<?php if ( $link && ! $voorbij ) : ?>
				<p><?php echo dw_knop( get_post_meta( $id, 'dw_aanmeld_tekst', true ) ?: 'Meer informatie', $link, 'rood', 'pijl', 0 !== strpos( $link, home_url() ) ); // phpcs:ignore ?></p>
			<?php endif; ?>
		</div>
	</div>
</article>
<?php
$meer = dw_evenementen( 'aankomend', 4 );
$meer = array_values( array_filter( $meer, function ( $p ) use ( $id ) { return $p->ID !== $id; } ) );
if ( $meer ) :
	?>
	<section class="band band--wit">
		<div class="wrap">
			<div class="sectiekop"><div><p class="kicker">Ook op de kalender</p><h2 class="sectiekop__titel">Meer evenementen</h2></div></div>
			<div class="agenda agenda--rij">
				<?php foreach ( array_slice( $meer, 0, 3 ) as $ev ) { get_template_part( 'template-parts/evenement-kaart', null, array( 'post' => $ev ) ); } ?>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
