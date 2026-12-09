<?php
/**
 * Nieuwskaart. Verwacht $args['post'].
 */
$n = $args['post'];
?>
<article class="nieuwskaart" data-reveal>
	<a class="nieuwskaart__link" href="<?php echo esc_url( get_permalink( $n ) ); ?>">
		<div class="nieuwskaart__beeld">
			<?php
			if ( has_post_thumbnail( $n ) ) {
				echo get_the_post_thumbnail( $n, 'dw-kaart', array( 'loading' => 'lazy' ) );
			} else {
				echo dw_foto_fallback( get_the_title( $n ), get_the_date( 'Y', $n ) ); // phpcs:ignore
			}
			?>
		</div>
		<time class="nieuwskaart__datum" datetime="<?php echo esc_attr( get_the_date( 'c', $n ) ); ?>"><?php echo esc_html( dw_post_datum( $n ) ); ?></time>
		<h3 class="nieuwskaart__titel"><?php echo esc_html( get_the_title( $n ) ); ?></h3>
		<p><?php echo esc_html( get_the_excerpt( $n ) ); ?></p>
		<span class="pijllink">Lees verder <?php echo dw_icon( 'pijl' ); // phpcs:ignore ?></span>
	</a>
</article>
