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


/**
 * Hero banner settings: managed from Appearance > Hero Banner.
 */
function exhibi_register_hero_settings() {
	register_setting( 'exhibi_hero_group', 'exhibi_hero_settings', 'exhibi_sanitize_hero_settings' );
}
add_action( 'admin_init', 'exhibi_register_hero_settings' );

function exhibi_sanitize_hero_settings( $input ) {
	$clean = array();
	$clean['mode'] = isset( $input['mode'] ) && in_array( $input['mode'], array( 'grid', 'single', 'carousel' ), true ) ? $input['mode'] : 'grid';
	$clean['images'] = array();
	$submitted_images = isset( $input['images'] ) ? $input['images'] : array();
	if ( is_string( $submitted_images ) ) {
		$submitted_images = array_filter( array_map( 'absint', explode( ',', $submitted_images ) ) );
	}
	if ( ! empty( $submitted_images ) && is_array( $submitted_images ) ) {
		foreach ( $submitted_images as $image_id ) {
			$image_id = absint( $image_id );
			if ( $image_id && wp_attachment_is_image( $image_id ) ) {
				$clean['images'][] = $image_id;
			}
		}
	}
	$clean['interval'] = isset( $input['interval'] ) ? min( 12000, max( 2000, absint( $input['interval'] ) ) ) : 5000;
	return $clean;
}

function exhibi_add_hero_settings_page() {
	add_theme_page( __( 'Hero Banner', 'exhibi' ), __( 'Hero Banner', 'exhibi' ), 'edit_theme_options', 'exhibi-hero-banner', 'exhibi_render_hero_settings_page' );
}
add_action( 'admin_menu', 'exhibi_add_hero_settings_page' );

function exhibi_hero_admin_assets( $hook ) {
	if ( 'appearance_page_exhibi-hero-banner' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_add_inline_script( 'jquery', "
	jQuery(function($){
		var frame;
		$('#exhibi-hero-select').on('click', function(e){
			e.preventDefault();
			if(frame){frame.open();return;}
			frame = wp.media({title:'Choose hero images',button:{text:'Use selected images'},multiple:true,library:{type:'image'}});
			frame.on('select',function(){
				var ids=[], preview=[];
				frame.state().get('selection').each(function(att){
					var a=att.toJSON(); ids.push(a.id);
					var src=(a.sizes&&a.sizes.thumbnail)?a.sizes.thumbnail.url:a.url;
					preview.push('<img src=\\''+src+'\\' alt=\\'\\' style=\\'width:90px;height:70px;object-fit:cover;margin:0 8px 8px 0\\'>');
				});
				$('#exhibi-hero-images').val(ids.join(','));
				$('#exhibi-hero-preview').html(preview.join(''));
			});
			frame.open();
		});
		$('#exhibi-hero-clear').on('click',function(e){e.preventDefault();$('#exhibi-hero-images').val('');$('#exhibi-hero-preview').empty();});
	});
	" );
}
add_action( 'admin_enqueue_scripts', 'exhibi_hero_admin_assets' );

function exhibi_render_hero_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$settings = get_option( 'exhibi_hero_settings', array() );
	$mode = isset( $settings['mode'] ) ? $settings['mode'] : 'grid';
	$images = isset( $settings['images'] ) && is_array( $settings['images'] ) ? $settings['images'] : array();
	$interval = isset( $settings['interval'] ) ? absint( $settings['interval'] ) : 5000;
	?>
	<div class="wrap">
		<h1>Hero Banner</h1>
		<p>Manage the images displayed behind the homepage introduction. Changes appear on the front page after saving.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'exhibi_hero_group' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="exhibi-hero-mode">Display layout</label></th><td>
					<select id="exhibi-hero-mode" name="exhibi_hero_settings[mode]">
						<option value="grid" <?php selected( $mode, 'grid' ); ?>>Original three-image grid</option>
						<option value="single" <?php selected( $mode, 'single' ); ?>>Single full-width image</option>
						<option value="carousel" <?php selected( $mode, 'carousel' ); ?>>Sliding full-width carousel</option>
					</select>
					<p class="description">The original grid remains the default if no images are selected.</p>
				</td></tr>
				<tr><th scope="row">Hero images</th><td>
					<input type="hidden" id="exhibi-hero-images" name="exhibi_hero_settings[images]" value="<?php echo esc_attr( implode( ',', $images ) ); ?>">
					<button type="button" class="button button-secondary" id="exhibi-hero-select">Choose images</button>
					<button type="button" class="button" id="exhibi-hero-clear">Clear selection</button>
					<p class="description">Select multiple images for the carousel. Their order follows the selection order. For a single image layout, select one.</p>
					<div id="exhibi-hero-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px">
						<?php foreach ( $images as $image_id ) : $thumb = wp_get_attachment_image_url( $image_id, 'thumbnail' ); if ( $thumb ) : ?><img src="<?php echo esc_url( $thumb ); ?>" alt="" style="width:90px;height:70px;object-fit:cover"><?php endif; endforeach; ?>
					</div>
				</td></tr>
				<tr><th scope="row"><label for="exhibi-hero-interval">Slide duration</label></th><td>
					<input type="number" id="exhibi-hero-interval" name="exhibi_hero_settings[interval]" min="2000" max="12000" step="500" value="<?php echo esc_attr( $interval ); ?>"> milliseconds
					<p class="description">How long each carousel image stays visible before changing (2–12 seconds).</p>
				</td></tr>
			</table>
			<?php submit_button( 'Save Hero Banner' ); ?>
		</form>
	</div>
	<?php
}
