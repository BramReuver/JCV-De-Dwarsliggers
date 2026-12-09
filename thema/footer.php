</main>

<footer class="voet">
	<?php echo dw_dwarsband( 'wit', true ); // phpcs:ignore ?>
	<div class="wrap voet__raster">
		<div class="voet__merk">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="voet__logo"><img src="<?php echo esc_url( dw_logo_url() ); ?>" alt="JCV De Dwarsliggers" width="634" height="476" loading="lazy"></a>
			<p class="voet__slogan">Carnaval<br><span>sinds 1998</span></p>
			<p class="voet__plaats">Carnavalsvereniging uit Deurningen, Twente</p>
		</div>

		<div class="voet__kolom">
			<h2 class="voet__kop">Ontdek</h2>
			<ul>
				<li><a href="<?php echo esc_url( dw_url( '/agenda/' ) ); ?>">Feestkalender</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/fotoalbum/' ) ); ?>">Foto's</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/dwarsbalk/' ) ); ?>">Gouden Dwarsbalk</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/magazine/' ) ); ?>">Magazine</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/nieuws/' ) ); ?>">Nieuws</a></li>
			</ul>
		</div>

		<div class="voet__kolom">
			<h2 class="voet__kop">Vereniging</h2>
			<ul>
				<li><a href="<?php echo esc_url( dw_url( '/over-ons/' ) ); ?>">Over ons</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/bestuur/' ) ); ?>">Bestuur</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/sponsoren/' ) ); ?>">Sponsoren</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/vrienden-van-dwarsliggers/' ) ); ?>">Vrienden van Dwarsliggers</a></li>
				<li><a href="<?php echo esc_url( dw_url( '/contact/' ) ); ?>">Contact</a></li>
			</ul>
		</div>

		<div class="voet__kolom voet__contact">
			<h2 class="voet__kop">Contact</h2>
			<p><?php echo dw_icon( 'mail' ); // phpcs:ignore ?> <?php echo dw_mail_link( dw_opt( 'email_algemeen' ) ); // phpcs:ignore ?></p>
			<p><a href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>" target="_blank" rel="noopener"><?php echo dw_icon( 'instagram' ); // phpcs:ignore ?> @<?php echo esc_html( dw_opt( 'instagram_naam' ) ); ?></a></p>
			<?php echo dw_knop( 'Ledenportaal', dw_portal_url(), 'wit', 'slot', true ); // phpcs:ignore ?>
		</div>
	</div>

	<div class="voet__onder">
		<div class="wrap voet__onderbalk">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> JCV De Dwarsliggers · Opgericht in 1998</p>
			<p><a href="<?php echo esc_url( dw_url( '/privacyverklaring/' ) ); ?>">Privacyverklaring</a></p>
		</div>
	</div>
	<div class="wrap voet__einde" data-einde>
		<?php if ( dw_opt( 'toon_ligboom' ) ) : ?><img src="<?php echo esc_url( DW_URI . '/assets/img/boom-dwars.png' ); ?>" alt="" width="242" height="308" loading="lazy"><?php endif; ?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
