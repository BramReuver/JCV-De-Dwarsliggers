<?php
/**
 * Albumkaart in het fotoarchief. Verwacht $args['post'].
 */
$a      = $args['post'];
$jaar   = dw_album_jaar( $a->ID );
$aantal = dw_album_aantal( $a->ID );
$cover  = dw_album_cover( $a->ID, 960 );
$cats   = get_the_terms( $a->ID, 'album_categorie' );
$cat    = $cats && ! is_wp_error( $cats ) ? $cats[0] : null;
$datum  = get_post_meta( $a->ID, 'dw_datum', true );
?>
<article class="albumkaart" data-album data-jaar="<?php echo esc_attr( $jaar ); ?>" data-cat="<?php echo esc_attr( $cat ? $cat->slug : '' ); ?>" data-zoek="<?php echo esc_attr( strtolower( get_the_title( $a ) . ' ' . $jaar . ' ' . ( $cat ? $cat->name : '' ) ) ); ?>">
	<a href="<?php echo esc_url( get_permalink( $a ) ); ?>" class="albumkaart__link">
		<div class="albumkaart__beeld">
			<span class="albumkaart__jaar"><?php echo esc_html( $jaar ); ?></span>
			<?php if ( $cover ) : ?>
				<img src="<?php echo esc_url( $cover['url'] ); ?>" alt="" loading="lazy" decoding="async" width="960" height="640">
			<?php else : ?>
				<?php echo dw_foto_fallback( get_the_title( $a ), $jaar ); // phpcs:ignore ?>
			<?php endif; ?>
			<span class="albumkaart__aantal"><?php echo dw_icon( 'foto' ); // phpcs:ignore ?><?php echo esc_html( dw_getal( $aantal ) ); ?></span>
		</div>
		<div class="albumkaart__tekst">
			<p class="albumkaart__meta">
				<?php if ( $cat ) : ?><span><?php echo esc_html( $cat->name ); ?></span><?php endif; ?>
				<time datetime="<?php echo esc_attr( $datum ? $datum : $jaar ); ?>"><?php echo esc_html( $datum ? dw_datum( strtotime( $datum ), 'j M Y' ) : $jaar ); ?></time>
			</p>
			<h3 class="albumkaart__titel"><?php echo esc_html( get_the_title( $a ) ); ?></h3>
		</div>
	</a>
</article>
