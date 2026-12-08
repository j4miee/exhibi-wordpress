<?php
/**
 * Standard page template.
 *
 * @package Exhibi
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'page-content section-block' ); ?>>
		<p class="eyebrow">Exhibi Studio</p>
		<h1><?php the_title(); ?></h1>
		<div class="entry-content"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_footer();
