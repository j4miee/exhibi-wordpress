<?php
/**
 * Exhibi editorial footer with editable WordPress navigation and widget area.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="site-footer">
  <div class="footer-top">
    <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Exhibi Studio</span>
    <span><?php echo esc_html( get_theme_mod( 'exhibi_footer_tagline', 'Art-directed mockups for independent creatives.' ) ); ?></span>
  </div>

  <?php if ( is_active_sidebar( 'footer-content' ) ) : ?>
    <div class="footer-widgets"><?php dynamic_sidebar( 'footer-content' ); ?></div>
  <?php endif; ?>

  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-wordmark" aria-label="<?php esc_attr_e( 'Exhibi home', 'exhibi' ); ?>">Exhibi<span>.</span></a>

  <div class="footer-bottom">
    <a href="#top">Back to top ↑</a>
    <nav class="footer-links" aria-label="<?php esc_attr_e( 'Footer navigation', 'exhibi' ); ?>">
      <?php
      if ( has_nav_menu( 'footer' ) ) {
        wp_nav_menu( array(
          'theme_location' => 'footer',
          'container'      => false,
          'menu_class'     => 'exhibi-footer-menu',
          'fallback_cb'    => false,
          'depth'          => 1,
        ) );
      } else {
        $fallback_pages = array(
          'terms-and-conditions' => 'Terms & Conditions',
          'privacy-policy'       => 'Privacy Policy',
          'cookie-policy'        => 'Cookie Policy',
          'licensing'            => 'Usage & licence',
          'contact'              => 'Contact',
        );
        foreach ( $fallback_pages as $slug => $label ) {
          $page = get_page_by_path( $slug );
          if ( $page && 'publish' === $page->post_status ) {
            echo '<a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $label ) . '</a>';
          }
        }
      }
      ?>
      <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Shopping bag</a><?php endif; ?>
    </nav>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
