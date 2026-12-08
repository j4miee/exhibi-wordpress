<?php
/**
 * WooCommerce wrapper.
 *
 * WooCommerce loads this file before its individual product templates.
 * Route product pages through the Exhibi editorial product template while
 * retaining the standard WooCommerce output for shop and archive pages.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section-block shop-content">
	<?php if ( is_product() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			wc_get_template_part( 'content', 'single-product' );
		endwhile;
		?>
	<?php else : ?>
		<?php woocommerce_content(); ?>
	<?php endif; ?>
</section>
<?php get_footer(); ?>
