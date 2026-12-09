<?php
/**
 * Contact (/contact/).
 */
get_header();
the_post();
$cf7 = trim( (string) dw_opt( 'contact_cf7' ) );
dw_paginakop( 'Contact', dw_page_intro( 'Heb je vragen en/of opmerkingen, schroom dan niet om contact met ons op te nemen.' ), 'Laat van je horen', 'rood', 'Hoi!' );
?>
<section class="band band--wit">
	<div class="wrap tweekolom tweekolom--contact">
		<div class="contactkaarten">
			<div class="contactkaart">
				<?php echo dw_icon( 'mail' ); // phpcs:ignore ?>
				<h2>E-mail</h2>
				<p><?php echo dw_mail_link( dw_opt( 'email_algemeen' ) ); // phpcs:ignore ?></p>
			</div>
			<div class="contactkaart">
				<?php echo dw_icon( 'instagram' ); // phpcs:ignore ?>
				<h2>Instagram</h2>
				<p><a href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( dw_opt( 'instagram_naam' ) ); ?></a></p>
			</div>
			<div class="contactkaart">
				<?php echo dw_icon( 'hart' ); // phpcs:ignore ?>
				<h2>Sponsoring</h2>
				<p>Interesse om te sponsoren? <a href="<?php echo esc_url( dw_url( '/sponsoren/#sponsor-worden' ) ); ?>">Laat je gegevens achter</a>.</p>
			</div>
			<div class="contactkaart">
				<?php echo dw_icon( 'ster' ); // phpcs:ignore ?>
				<h2>Vrienden van Dwarsliggers</h2>
				<p>Word Steunend Lid vanaf € 5 per jaar. <a href="<?php echo esc_url( dw_url( '/vrienden-van-dwarsliggers/' ) ); ?>">Aanmelden</a>.</p>
			</div>
			<div class="contactkaart contactkaart--rood">
				<?php echo dw_icon( 'slot' ); // phpcs:ignore ?>
				<h2>Ledenportaal</h2>
				<p>Lid? Je gegevens en betalingen regel je in het ledenportaal.</p>
				<?php echo dw_knop( 'Naar het ledenportaal', dw_portal_url(), 'wit', 'slot', true ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="formkaart">
			<h2 class="formkaart__titel">Stuur ons een bericht</h2>
			<?php
			if ( $cf7 ) {
				echo do_shortcode( $cf7 ); // phpcs:ignore
			} else {
				dw_formulier( 'contact' );
			}
			?>
		</div>
	</div>
</section>
<?php
get_footer();
