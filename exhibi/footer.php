<?php
/**
 * Exhibi editorial footer.
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="site-footer">
  <div class="footer-top"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Exhibi Studio</span><span>Art-directed mockups for independent creatives.</span></div>
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-wordmark" aria-label="Exhibi home">Exhibi<span>.</span></a>
  <div class="footer-bottom"><a href="#top">Back to top ↑</a><div><a href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Usage & licence</a><?php if ( function_exists( 'wc_get_cart_url' ) ) : ?><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Shopping bag</a><?php endif; ?></div></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
