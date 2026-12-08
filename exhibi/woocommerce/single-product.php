<?php
/**
 * Custom single product layout wrapper.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="section-block product-single-wrap">
	<?php
	while ( have_posts() ) :
		the_post();
		wc_get_template_part( 'content', 'single-product' );
	endwhile;
	?>
</section>
<?php get_footer(); ?>
