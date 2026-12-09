<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skiplink" href="#inhoud">Direct naar de inhoud</a>

<header class="kop" data-kop>
	<div class="kop__balk">
		<a class="kop__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="JCV De Dwarsliggers, naar de homepage">
			<img src="<?php echo esc_url( dw_logo_url() ); ?>" alt="Logo JCV De Dwarsliggers" width="634" height="476">
		</a>

		<nav class="nav" id="hoofdnav" aria-label="Hoofdmenu" data-nav>
			<?php dw_hoofdmenu(); ?>
			<div class="nav__mobielvoet">
				<?php echo dw_knop( 'Naar het ledenportaal', dw_portal_url(), 'wit', 'slot', true ); // phpcs:ignore ?>
				<a class="nav__insta" href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>" target="_blank" rel="noopener"><?php echo dw_icon( 'instagram' ); // phpcs:ignore ?> @<?php echo esc_html( dw_opt( 'instagram_naam' ) ); ?></a>
			</div>
		</nav>

		<a class="kop__portaal" href="<?php echo esc_url( dw_portal_url() ); ?>" target="_blank" rel="noopener">
			<?php echo dw_icon( 'slot' ); // phpcs:ignore ?><span>Ledenportaal</span>
		</a>

		<button class="kop__menuknop" type="button" aria-controls="hoofdnav" aria-expanded="false" data-menuknop>
			<span class="kop__menuknop-open"><?php echo dw_icon( 'menu' ); // phpcs:ignore ?></span>
			<span class="kop__menuknop-dicht"><?php echo dw_icon( 'sluit' ); // phpcs:ignore ?></span>
			<span class="sr">Menu</span>
		</button>
	</div>
</header>

<main id="inhoud" tabindex="-1">
