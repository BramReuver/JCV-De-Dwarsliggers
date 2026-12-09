<?php
/**
 * Feestkalender (/agenda/).
 */
get_header();
$aankomend = dw_evenementen( 'aankomend' );
$afgelopen = dw_evenementen( 'afgelopen', 40 );
$soorten   = get_terms( array( 'taxonomy' => 'evenement_type', 'hide_empty' => true ) );
dw_paginakop( 'Feestkalender', 'De jaarplanning van JCV De Dwarsliggers: opkomst, gala, optochten en alle andere activiteiten van het seizoen.', 'Agenda', 'rood', 'Feest' );
?>
<section class="band band--wit">
	<div class="wrap">
		<?php if ( $aankomend ) : ?>
			<?php if ( $soorten && ! is_wp_error( $soorten ) && count( $soorten ) > 1 ) : ?>
				<div class="filterbalk" role="group" aria-label="Filter op soort evenement" data-ev-filter>
					<button type="button" class="chip is-actief" data-waarde="">Alles</button>
					<?php foreach ( $soorten as $s ) : ?>
						<button type="button" class="chip" data-waarde="<?php echo esc_attr( $s->slug ); ?>"><?php echo esc_html( $s->name ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<h2 class="sr">Aankomende evenementen</h2>
			<div class="agenda">
				<?php
				foreach ( $aankomend as $i => $ev ) {
					$t = get_the_terms( $ev->ID, 'evenement_type' );
					echo '<div class="agenda__item" data-soort="' . esc_attr( $t && ! is_wp_error( $t ) ? implode( ' ', wp_list_pluck( $t, 'slug' ) ) : '' ) . '">';
					get_template_part( 'template-parts/evenement-kaart', null, array( 'post' => $ev, 'variant' => 0 === $i ? 'groot' : 'normaal' ) );
					echo '</div>';
				}
				?>
			</div>
		<?php else : ?>
			<div class="leeg">
				<div class="leeg__blad" aria-hidden="true"><span class="leeg__maand">Binnenkort</span><span class="leeg__dag">?</span></div>
				<div class="leeg__tekst">
					<h2>De kalender ligt nog even dwars</h2>
					<p>Er staan nog geen nieuwe evenementen gepland. Zodra er data bevestigd zijn, verschijnen ze hier. Het laatste nieuws zie je het eerst op Instagram.</p>
					<p><?php echo dw_knop( 'Volg @' . dw_opt( 'instagram_naam' ), dw_opt( 'instagram_url' ), 'wit', 'instagram', true ); // phpcs:ignore ?></p>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $afgelopen ) : ?>
<section class="band band--licht">
	<div class="wrap">
		<div class="sectiekop"><div><p class="kicker">Archief</p><h2 class="sectiekop__titel">Afgelopen evenementen</h2></div></div>
		<div class="agenda agenda--afgelopen">
			<?php foreach ( $afgelopen as $ev ) { get_template_part( 'template-parts/evenement-kaart', null, array( 'post' => $ev, 'variant' => 'afgelopen' ) ); } ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php
get_footer();
