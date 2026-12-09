<?php
/**
 * Terugvaloptie voor alles waar geen eigen sjabloon voor is.
 */
get_header();
dw_paginakop( is_search() ? 'Zoekresultaten' : wp_strip_all_tags( get_the_archive_title() ), '', '', 'rood' );
?>
<section class="band band--licht">
	<div class="wrap wrap--smal tekst">
		<?php if ( have_posts() ) : ?>
			<ul class="lijst">
			<?php while ( have_posts() ) : the_post(); ?>
				<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<p>Niets gevonden.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
