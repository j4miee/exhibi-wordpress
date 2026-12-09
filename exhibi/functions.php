<?php
/**
 * Exhibi theme setup and assets.
 *
 * @package Exhibi
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EXHIBI_VERSION', '2.1.0' );

function exhibi_setup() {
	load_theme_textdomain( 'exhibi', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'widgets' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array(
		'primary' => __( 'Primary navigation', 'exhibi' ),
		'footer'  => __( 'Footer navigation', 'exhibi' ),
	) );
}
add_action( 'after_setup_theme', 'exhibi_setup' );

/**
 * Footer widget area for editable content blocks.
 */
function exhibi_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer content', 'exhibi' ),
		'id'            => 'footer-content',
		'description'   => __( 'Optional blocks displayed above the footer navigation.', 'exhibi' ),
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="footer-widget-title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'exhibi_widgets_init' );

/**
 * Small footer details editable from Appearance → Customize → Footer settings.
 */
function exhibi_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'exhibi_footer_settings', array(
		'title'       => __( 'Exhibi footer', 'exhibi' ),
		'priority'    => 160,
		'description' => __( 'Edit the small supporting line shown in the site footer.', 'exhibi' ),
	) );
	$wp_customize->add_setting( 'exhibi_footer_tagline', array(
		'default'           => 'Art-directed mockups for independent creatives.',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'exhibi_footer_tagline', array(
		'label'   => __( 'Footer tagline', 'exhibi' ),
		'section' => 'exhibi_footer_settings',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'exhibi_customize_register' );

function exhibi_assets() {
	$css_file = get_template_directory() . '/assets/css/main.css';
	$details_file = get_template_directory() . '/assets/css/storefront-details.css';
	$js_file  = get_template_directory() . '/assets/js/main.js';
	wp_enqueue_style(
		'exhibi-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		file_exists( $css_file ) ? (string) filemtime( $css_file ) : EXHIBI_VERSION
	);
	wp_enqueue_style(
		'exhibi-storefront-details',
		get_template_directory_uri() . '/assets/css/storefront-details.css',
		array( 'exhibi-main' ),
		file_exists( $details_file ) ? (string) filemtime( $details_file ) : EXHIBI_VERSION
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

/**
 * Product editorial fields, maintained alongside WooCommerce product data.
 */
function exhibi_add_product_details_box() {
	add_meta_box(
		'exhibi-product-details',
		__( 'Exhibi product details', 'exhibi' ),
		'exhibi_render_product_details_box',
		'product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_product', 'exhibi_add_product_details_box' );

function exhibi_render_product_details_box( $post ) {
	wp_nonce_field( 'exhibi_save_product_details', 'exhibi_product_details_nonce' );
	$fields = array(
		'exhibi_product_subtitle' => array( 'Product subtitle', 'A short editorial line shown beneath the product title.' ),
		'exhibi_dimensions' => array( 'Artwork dimensions', 'For example: 6000 × 6000 px. Leave blank if not confirmed.' ),
		'exhibi_file_format' => array( 'File format', 'For example: Layered PSD, RGB, 300 dpi.' ),
		'exhibi_software' => array( 'Software / compatibility', 'For example: Adobe Photoshop CC 2020+.' ),
		'exhibi_contents' => array( 'What is included', 'Separate items with line breaks. Only list files actually included.' ),
		'exhibi_license_note' => array( 'Product-specific licence note', 'Optional clarification for this product. General licence terms still apply.' ),
		'exhibi_visual_campaign' => array( 'Visual campaign / credited studio', 'Optional campaign or creator credit shown in the product information.' ),
		'exhibi_files_included' => array( 'Number of files / mockups', 'For example: 12 mockups or 39 files.' ),
		'exhibi_file_size' => array( 'Download size', 'For example: 1.2 GB or several folders.' ),
		'exhibi_image_size' => array( 'Image dimensions / resolution', 'For example: 6000 × 6000 px / 300 dpi.' ),
		'exhibi_included_products' => array( 'Included product IDs', 'Optional comma-separated WooCommerce product IDs included in this collection.' ),
	);
	echo '<style>.exhibi-meta-field{margin:0 0 16px}.exhibi-meta-field label{display:block;font-weight:600;margin-bottom:5px}.exhibi-meta-field input,.exhibi-meta-field textarea{width:100%;max-width:760px}.exhibi-meta-field p{margin:4px 0;color:#646970}</style>';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$is_textarea = in_array( $key, array( 'exhibi_contents', 'exhibi_license_note' ), true );
		echo '<div class="exhibi-meta-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $field[0] ) . '</label>';
		if ( $is_textarea ) {
			echo '<textarea rows="3" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '<p>' . esc_html( $field[1] ) . '</p></div>';
	}
}

function exhibi_save_product_details( $post_id ) {
	if ( ! isset( $_POST['exhibi_product_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['exhibi_product_details_nonce'] ) ), 'exhibi_save_product_details' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$keys = array( 'exhibi_product_subtitle', 'exhibi_dimensions', 'exhibi_file_format', 'exhibi_software', 'exhibi_contents', 'exhibi_license_note', 'exhibi_visual_campaign', 'exhibi_files_included', 'exhibi_file_size', 'exhibi_image_size', 'exhibi_included_products' );
	foreach ( $keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$value = 'exhibi_contents' === $key || 'exhibi_license_note' === $key
				? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) )
				: sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			update_post_meta( $post_id, $key, $value );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}
}
add_action( 'save_post_product', 'exhibi_save_product_details' );
