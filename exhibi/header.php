<?php
/**
 * Exhibi header, adapted from the original floating glass navigation.
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-nav">
  <a class="nav-shop" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Explore mockups <span>↗</span></a>
  <nav class="nav-glass desktop-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'exhibi' ); ?>">
    <a class="nav-link" href="<?php echo esc_url( home_url( '/#collections' ) ); ?>">Collections</a>
    <a class="nav-link" href="<?php echo esc_url( home_url( '/#themes' ) ); ?>">Themes</a>
    <a class="nav-link" href="<?php echo esc_url( home_url( '/#catalogue' ) ); ?>">All mockups</a>
    <a class="nav-link" href="<?php echo esc_url( home_url( '/#approach' ) ); ?>">The Exhibi approach</a>
  </nav>
  <button type="button" class="mobile-menu-toggle nav-glass" aria-expanded="false" aria-controls="mobile-nav">Menu +</button>
  <nav class="mobile-nav nav-glass" id="mobile-nav" hidden>
    <a href="<?php echo esc_url( home_url( '/#collections' ) ); ?>">Collections ↗</a>
    <a href="<?php echo esc_url( home_url( '/#themes' ) ); ?>">Themes ↗</a>
    <a href="<?php echo esc_url( home_url( '/#catalogue' ) ); ?>">All mockups ↗</a>
    <a href="<?php echo esc_url( home_url( '/#approach' ) ); ?>">The Exhibi approach ↗</a>
    <a href="<?php echo esc_url( home_url( '/#licence' ) ); ?>">Licensing ↗</a>
    <?php if ( function_exists( 'wc_get_cart_url' ) ) : ?><a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Shopping bag ↗</a><?php endif; ?>
  </nav>
</header>
<main id="main-content">
