<?php
/**
 * Nieuwsbericht.
 */
get_header();
the_post();
?>
<article>
	<header class="paginakop paginakop--donker">
		<div class="wrap wrap--smal">
			<a class="terug" href="<?php echo esc_url( dw_url( '/nieuws/' ) ); ?>"><?php echo dw_icon( 'pijl-l' ); // phpcs:ignore ?> Nieuws</a>
			<p class="kicker kicker--groen"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( dw_post_datum() ); ?></time></p>
			<h1 class="paginakop__titel"><?php the_title(); ?></h1>
		</div>
	</header>
	<div class="band band--licht">
		<div class="wrap wrap--smal tekst">
			<?php if ( has_post_thumbnail() ) : ?><figure class="tekst__beeld"><?php the_post_thumbnail( 'dw-breed' ); ?></figure><?php endif; ?>
			<?php the_content(); ?>
		</div>
	</div>
</article>
<?php
get_footer();
