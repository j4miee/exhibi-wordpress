<?php
/**
 * Exhibi theme setup and assets.
 *
 * @package Exhibi
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EXHIBI_VERSION', '2.0.0' );

function exhibi_setup() {
	load_theme_textdomain( 'exhibi', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'exhibi' ),
		'footer'  => __( 'Footer navigation', 'exhibi' ),
	) );
}
add_action( 'after_setup_theme', 'exhibi_setup' );

function exhibi_assets() {
	$css_file = get_template_directory() . '/assets/css/main.css';
	$js_file  = get_template_directory() . '/assets/js/main.js';
	wp_enqueue_style(
		'exhibi-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		file_exists( $css_file ) ? (string) filemtime( $css_file ) : EXHIBI_VERSION
	);
	wp_enqueue_script(
		'exhibi-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		file_exists( $js_file ) ? (string) filemtime( $js_file ) : EXHIBI_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'exhibi_assets' );

function exhibi_body_classes( $classes ) {
	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'has-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'exhibi_body_classes' );
