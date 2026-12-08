<?php
/**
 * Footer template.
 *
 * @package Exhibi
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>
<footer class="site-footer">
	<div class="footer-main">
		<div class="footer-brand">
			<a class="site-logo footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">exhibi<span class="logo-period">.</span></a>
			<p>Good design deserves a good setting.</p>
		</div>
		<div class="footer-links">
			<div><span class="footer-heading">Explore</span><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false ) ); ?></div>
			<div><span class="footer-heading">Help</span><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a><a href="<?php echo esc_url( home_url( '/shipping-returns/' ) ); ?>">FAQs</a></div>
		</div>
	</div>
	<div class="footer-bottom"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Exhibi Studio</span><span>Made for the details.</span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
