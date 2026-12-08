<?php
/**
 * WooCommerce fallback wrapper.
 *
 * @package Exhibi
 */
get_header();
?>
<section class="section-block shop-content">
	<?php woocommerce_content(); ?>
</section>
<?php get_footer(); ?>
