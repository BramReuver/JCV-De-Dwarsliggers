<?php
/**
 * Gouden Dwarsbalk (/dwarsbalk/). Winnaars beheer je onder "Gouden Dwarsbalk".
 */
get_header();
the_post();
$winnaars = dw_lijst( 'dwarsbalk' );
$seed     = include DW_DIR . '/inc/seed-data.php';
$intro    = dw_page_intro( $seed['dwarsbalk_intro'] );
$laatste  = $winnaars ? $winnaars[0] : null;
?>
<header class="paginakop paginakop--goud balkkop" data-woord="Goud">
	<div class="wrap balkkop__raster">
		<div>
			<p class="kicker kicker--goud">Sinds 1998 · met een knipoog</p>
			<h1 class="paginakop__titel">Gouden Dwarsbalk</h1>
			<div class="paginakop__intro"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
			<p class="knoprij"><?php echo dw_knop( 'Iemand aangeven', '#voordragen', 'goud' ); // phpcs:ignore ?></p>
		</div>
		<?php if ( $laatste ) : $jaar = get_post_meta( $laatste->ID, 'dw_jaar', true ); $reden = get_post_meta( $laatste->ID, 'dw_reden', true ); ?>
			<div class="balkkop__winnaar">
				<?php if ( has_post_thumbnail( $laatste ) ) : ?><?php echo get_the_post_thumbnail( $laatste, 'dw-portret', array( 'class' => 'balkkop__foto' ) ); ?><?php endif; ?>
				<p class="stempel" aria-hidden="true">Officieel dwars</p>
				<p class="balkkop__jaar"><?php echo esc_html( $jaar ); ?></p>
				<p class="balkkop__naam"><span class="goudbalk" aria-hidden="true"><span></span></span><span class="balkkop__label">Lag in <?php echo esc_html( $jaar ); ?> het meest dwars</span><span class="balkkop__naamtekst"><?php echo esc_html( get_the_title( $laatste ) ); ?></span></p>
				<?php if ( $reden ) : ?><p class="balkkop__reden"><?php echo esc_html( $reden ); ?></p><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</header>

<section class="band band--bordeaux">
	<div class="wrap wrap--smal">
		<h2 class="sectiekop__titel sectiekop__titel--midden">Alle winnaars <span style="color:var(--goud)">sinds 1998</span></h2>
		<ol class="tijdlijn" reversed>
			<?php foreach ( $winnaars as $w ) : $jaar = get_post_meta( $w->ID, 'dw_jaar', true ); $reden = get_post_meta( $w->ID, 'dw_reden', true ); ?>
				<li class="tijdlijn__item" data-reveal>
					<span class="tijdlijn__jaar"><?php echo esc_html( $jaar ); ?></span>
					<div class="tijdlijn__kaart">
						<?php if ( has_post_thumbnail( $w ) ) : ?><?php echo get_the_post_thumbnail( $w, 'dw-kaart', array( 'class' => 'tijdlijn__foto', 'loading' => 'lazy' ) ); ?><?php endif; ?>
						<h3 class="tijdlijn__naam"><?php echo esc_html( get_the_title( $w ) ); ?></h3>
						<?php if ( $reden ) : ?><p><?php echo esc_html( $reden ); ?></p><?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="band band--wit" id="voordragen">
	<div class="wrap tweekolom">
		<div>
			<p class="kicker">Wie lag er dit jaar dwars?</p>
			<h2 class="sectiekop__titel">Iemand aangeven</h2>
			<p class="groot">Heeft iemand het de Dwarsliggers dit jaar extra lastig gemaakt? Was iemand irritant, onhandig of bijzonder eigenwijs? Geef hem of haar hier aan, het liefst met het hele verhaal erbij.</p>
			<p>Liever mailen? Dat kan via <?php echo dw_mail_link( dw_opt( 'email_info' ) ); // phpcs:ignore ?>.</p>
		</div>
		<?php dw_formulier( 'voordracht' ); ?>
	</div>
</section>
<?php
get_footer();
