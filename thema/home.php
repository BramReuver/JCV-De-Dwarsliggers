<?php
/**
 * Nieuwsoverzicht (/nieuws/).
 */
get_header();
dw_paginakop( 'Nieuws', 'Aankondigingen en updates van JCV De Dwarsliggers.', 'Van de vereniging', 'rood', 'Nieuws' );
?>
<section class="band band--licht">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="nieuwsraster">
				<?php while ( have_posts() ) { the_post(); get_template_part( 'template-parts/nieuws-kaart', null, array( 'post' => get_post() ) ); } ?>
			</div>
			<div class="paginering"><?php the_posts_pagination( array( 'prev_text' => 'Nieuwer', 'next_text' => 'Ouder' ) ); ?></div>
		<?php else : ?>
			<div class="leeg"><div class="leeg__tekst"><h2>Nog geen nieuws</h2><p>Het laatste nieuws vind je ook op <a href="<?php echo esc_url( dw_opt( 'instagram_url' ) ); ?>">Instagram</a>.</p></div></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
