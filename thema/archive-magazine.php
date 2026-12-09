<?php
/**
 * Magazine-archief (/magazine/).
 */
get_header();
dw_paginakop( 'Dwarsliggers-magazine', 'Lees het magazine van JCV De Dwarsliggers online of download de PDF.', 'Lezen', 'bordeaux', 'Lezen' );
?>
<section class="band band--licht">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<ul class="magazines">
				<?php
				while ( have_posts() ) :
					the_post();
					$pdf = get_post_meta( get_the_ID(), 'dw_pdf', true );
					$url = $pdf ? wp_get_attachment_url( (int) $pdf ) : get_post_meta( get_the_ID(), 'dw_pdf_url', true );
					$jr  = get_post_meta( get_the_ID(), 'dw_jaar', true );
					?>
					<li class="magazine" data-reveal>
						<div class="magazine__cover">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'dw-portret', array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<div class="magazine__omslag" aria-hidden="true"><img src="<?php echo esc_url( dw_logo_url() ); ?>" alt=""><span>Dwarsliggers<br>magazine</span><?php echo $jr ? '<em>' . esc_html( $jr ) . '</em>' : ''; ?></div>
							<?php endif; ?>
						</div>
						<div class="magazine__tekst">
							<?php if ( $jr ) : ?><p class="kicker"><?php echo esc_html( $jr ); ?></p><?php endif; ?>
							<h2 class="magazine__titel"><?php the_title(); ?></h2>
							<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
							<?php if ( $url ) : ?>
								<p class="knoprij">
									<?php echo dw_knop( 'Bekijken', $url, 'rood', 'oog', true ); // phpcs:ignore ?>
									<a class="knop knop--lijn" href="<?php echo esc_url( $url ); ?>" download><span>Download PDF</span><?php echo dw_icon( 'download' ); // phpcs:ignore ?></a>
								</p>
							<?php endif; ?>
						</div>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<div class="leeg"><div class="leeg__tekst"><h2>Nog geen magazines</h2><p>Nieuwe edities verschijnen hier.</p></div></div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
