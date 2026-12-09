<?php
/**
 * Bestuur (/bestuur/). Bestuursleden beheer je onder "Bestuur" in het beheer.
 */
get_header();
the_post();
$leden   = dw_lijst( 'bestuurslid' );
$groepen = array();
foreach ( $leden as $l ) {
	$f = get_post_meta( $l->ID, 'dw_functie', true );
	$f = $f ? $f : 'Bestuurslid';
	$groepen[ $f ][] = $l;
}
dw_paginakop( 'Bestuur', dw_page_intro( 'Deze mensen houden de Dwarsliggers op de rails. Vragen voor het bestuur? Neem gerust contact met ons op.' ), 'Over ons', 'rood', 'Bestuur' );
?>
<section class="band band--licht">
	<div class="wrap">
		<?php if ( $groepen ) : ?>
		<ul class="bestuur">
			<?php foreach ( $groepen as $functie => $mensen ) : $vacant = (bool) get_post_meta( $mensen[0]->ID, 'dw_vacature', true ); ?>
				<li class="bestuur__functie<?php echo $vacant ? ' bestuur__functie--vacant' : ''; ?>" data-reveal>
					<h2 class="bestuur__titel"><?php echo esc_html( $functie ); ?></h2>
					<ul class="bestuur__mensen">
						<?php foreach ( $mensen as $m ) : $naam = get_the_title( $m ); ?>
							<li class="persoon">
								<?php if ( has_post_thumbnail( $m ) ) : ?>
									<?php echo get_the_post_thumbnail( $m, 'dw-portret', array( 'class' => 'persoon__foto', 'loading' => 'lazy', 'alt' => $naam ) ); ?>
								<?php else : ?>
									<span class="persoon__monogram" aria-hidden="true"><?php echo esc_html( $vacant ? '?' : dw_initialen( $naam ) ); ?></span>
								<?php endif; ?>
								<span class="persoon__naam"><?php echo esc_html( $naam ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $vacant ) : ?>
						<p class="bestuur__vacant">Lijkt dit je wat? <a href="<?php echo esc_url( dw_url( '/contact/' ) ); ?>">Laat het ons weten</a>.</p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php else : ?>
			<div class="tekst"><?php the_content(); ?></div>
		<?php endif; ?>
		<p class="midden"><?php echo dw_knop( 'Neem contact op met het bestuur', dw_url( '/contact/' ), 'rood', 'mail' ); // phpcs:ignore ?></p>
	</div>
</section>
<?php
get_footer();
