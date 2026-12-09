<?php
/**
 * Algemeen Dwarsliggers-beeld bovenaan de homepage (v2.6): het logo met een collage van
 * foto's uit verschillende jaren van het eigen fotoarchief. Elke foto linkt naar zijn album.
 * Verwacht $args['fotos'] uit dw_opening_fotos().
 */
$fotos = isset( $args['fotos'] ) ? $args['fotos'] : array();
?>
<section class="opening" aria-labelledby="hero-titel">
	<h1 class="sr" id="hero-titel">JCV De Dwarsliggers, carnavalsvereniging uit Deurningen</h1>
	<div class="opening__collage">
		<div class="opening__tegel opening__tegel--logo">
			<img src="<?php echo esc_url( DW_URI . '/assets/img/logo.png' ); ?>" alt="" width="634" height="476">
		</div>
		<?php foreach ( $fotos as $i => $f ) : ?>
			<a class="opening__tegel opening__tegel--<?php echo (int) $i + 1; ?>" href="<?php echo esc_url( $f['link'] ); ?>">
				<img src="<?php echo esc_url( $f['url'] ); ?>"<?php echo $f['srcset'] ? ' srcset="' . esc_attr( $f['srcset'] ) . '" sizes="' . ( 0 === $i ? '(max-width: 760px) 100vw, 40vw' : '(max-width: 760px) 50vw, 20vw' ) . '"' : ''; ?> alt="<?php echo esc_attr( $f['alt'] ); ?>"<?php echo $i < 3 ? ' fetchpriority="high"' : ' loading="lazy"'; ?> decoding="async">
				<span class="opening__label"><?php echo esc_html( $f['label'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
