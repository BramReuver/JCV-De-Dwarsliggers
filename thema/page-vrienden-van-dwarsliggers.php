<?php
/**
 * Vrienden van Dwarsliggers (/vrienden-van-dwarsliggers/).
 */
get_header();
the_post();
$vrienden = dw_lijst( 'vriend' );
$cf7      = trim( (string) dw_opt( 'vrienden_cf7' ) );
dw_paginakop( 'Vrienden van Dwarsliggers', dw_page_intro( 'Wil jij JCV De Dwarsliggers een warm hart toedragen? Word dan Vriend van de Dwarsliggers! Als Steunend Lid steun je de vereniging met een jaarlijks bedrag dat je zelf kiest.' ), 'Steun de vereniging', 'rood' );
?>
<section class="band band--wit">
	<div class="wrap tweekolom tweekolom--vrienden">
		<div>
			<h2 class="sectiekop__titel">Kies je bedrag</h2>
			<p>Er zijn negen abonnementen als Steunend Lid, van € 5 tot € 45 per jaar. Ieder bedrag is welkom.</p>
			<ol class="treden" aria-label="Abonnementen Steunend Lid, jaarlijkse kosten">
				<?php for ( $b = 5; $b <= 45; $b += 5 ) : ?>
					<li class="trede" style="--n:<?php echo (int) ( $b / 5 ); ?>" data-bedrag="<?php echo esc_attr( 'Steunend Lid - €' . $b . ',-' ); ?>">
						<button type="button" class="trede__knop" data-kies-bedrag aria-label="Kies Steunend Lid € <?php echo (int) $b; ?> per jaar"><span>€<?php echo (int) $b; ?></span></button>
					</li>
				<?php endfor; ?>
			</ol>
			<p class="klein">Klik op een bedrag om het in het formulier te zetten.</p>
		</div>
		<div class="formkaart" id="aanmelden">
			<h2 class="formkaart__titel">Aanmelden als vriend</h2>
			<?php
			if ( $cf7 ) {
				echo do_shortcode( $cf7 ); // phpcs:ignore
			} else {
				dw_formulier( 'vrienden' );
			}
			?>
		</div>
	</div>
</section>

<?php if ( $vrienden && dw_opt( 'toon_vriendenlijst' ) ) : ?>
<section class="band band--bordeaux">
	<div class="wrap">
		<div class="sectiekop"><div><p class="kicker kicker--licht">Bedankt!</p><h2 class="sectiekop__titel">Onze <?php echo count( $vrienden ); ?> vrienden</h2></div></div>
		<ol class="vriendenmuur">
			<?php foreach ( $vrienden as $i => $v ) : ?>
				<li data-reveal><span class="vriendenmuur__nr"><?php echo (int) $i + 1; ?></span><?php echo esc_html( get_the_title( $v ) ); ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<?php endif; ?>
<?php
get_footer();
