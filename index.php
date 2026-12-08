<?php
/**
 * Fallback template.
 *
 * @package Exhibi
 */
get_header();
if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'content-entry section-block' ); ?>>
			<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
			<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
			<div class="entry-content"><?php the_excerpt(); ?></div>
		</article>
		<?php
	endwhile;
	the_posts_pagination();
else :
	?><section class="section-block"><h1>Nothing here just yet.</h1></section><?php
endif;
get_footer();
