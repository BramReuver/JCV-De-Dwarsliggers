<?php
/**
 * Evenementkaart. Verwacht $args['post'] en optioneel $args['variant'] (groot|normaal|afgelopen).
 */
$p       = $args['post'];
$variant = isset( $args['variant'] ) ? $args['variant'] : 'normaal';
$ts      = dw_evenement_ts( $p->ID );
$tijd    = get_post_meta( $p->ID, 'dw_tijd', true );
$tijd_e  = get_post_meta( $p->ID, 'dw_tijd_eind', true );
$eind    = get_post_meta( $p->ID, 'dw_datum_eind', true );
$loc     = get_post_meta( $p->ID, 'dw_locatie', true );
$link    = get_post_meta( $p->ID, 'dw_aanmeld_url', true );
$soorten = get_the_terms( $p->ID, 'evenement_type' );
?>
<article class="ev ev--<?php echo esc_attr( $variant ); ?>" data-reveal>
	<a class="ev__link" href="<?php echo esc_url( get_permalink( $p ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $p ) . ', ' . ( $ts ? dw_datum( $ts ) : '' ) ); ?>"></a>
	<div class="ev__datum" aria-hidden="true">
		<span class="ev__dag"><?php echo esc_html( $ts ? wp_date( 'j', $ts ) : '?' ); ?></span>
		<span class="ev__maand"><?php echo esc_html( $ts ? dw_maand_kort( $ts ) : '' ); ?></span>
		<span class="ev__weekdag"><?php echo esc_html( $ts ? dw_datum( $ts, 'D' ) : '' ); ?></span>
	</div>
	<?php if ( 'afgelopen' !== $variant ) : ?>
	<div class="ev__beeld">
		<?php
		if ( has_post_thumbnail( $p ) ) {
			echo get_the_post_thumbnail( $p, 'groot' === $variant ? 'dw-breed' : 'dw-kaart', array( 'loading' => 'lazy', 'sizes' => '(max-width: 700px) 100vw, 50vw' ) );
		} else {
			echo '<div class="ev__beeld-leeg" aria-hidden="true"><span>' . esc_html( $ts ? wp_date( 'Y', $ts ) : '' ) . '</span></div>';
		}
		?>
	</div>
	<?php endif; ?>
	<div class="ev__tekst">
		<?php if ( $soorten && ! is_wp_error( $soorten ) ) : ?>
			<p class="ev__soort"><?php echo esc_html( $soorten[0]->name ); ?></p>
		<?php endif; ?>
		<h3 class="ev__titel"><?php echo esc_html( get_the_title( $p ) ); ?></h3>
		<ul class="ev__info">
			<?php if ( $ts ) : ?><li><?php echo dw_icon( 'kalender' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( wp_date( 'c', $ts ) ); ?>"><?php echo esc_html( dw_datum( $ts ) ); ?><?php echo $eind ? ' t/m ' . esc_html( dw_datum( strtotime( $eind ), 'j F' ) ) : ''; ?></time></li><?php endif; ?>
			<?php if ( $tijd ) : ?><li><?php echo dw_icon( 'klok' ); // phpcs:ignore ?><?php echo esc_html( $tijd . ( $tijd_e ? ' – ' . $tijd_e : '' ) ); ?> uur</li><?php endif; ?>
			<?php if ( $loc ) : ?><li><?php echo dw_icon( 'locatie' ); // phpcs:ignore ?><?php echo esc_html( $loc ); ?></li><?php endif; ?>
		</ul>
		<?php if ( 'afgelopen' !== $variant && has_excerpt( $p ) ) : ?>
			<p class="ev__intro"><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
		<?php endif; ?>
		<?php if ( 'afgelopen' !== $variant && $link ) : ?>
			<p class="ev__actie"><?php echo dw_knop( get_post_meta( $p->ID, 'dw_aanmeld_tekst', true ) ?: 'Meer informatie', $link, 'licht', 'pijl', 0 !== strpos( $link, home_url() ) ); // phpcs:ignore ?></p>
		<?php endif; ?>
	</div>
</article>
