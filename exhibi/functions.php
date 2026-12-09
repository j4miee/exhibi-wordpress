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
	wp_localize_script( 'exhibi-main', 'exhibiSceneImages', exhibi_get_scene_image_urls() );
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


/**
 * Local scene library. Images are imported into the WordPress Media Library.
 */
function exhibi_scene_image_ids() {
	$stored = get_option( 'exhibi_scene_image_ids', array() );
	return is_array( $stored ) ? $stored : array();
}

function exhibi_scene_image_url( $filename ) {
	$ids = exhibi_scene_image_ids();
	$id = isset( $ids[ $filename ] ) ? absint( $ids[ $filename ] ) : 0;
	$url = $id ? wp_get_attachment_image_url( $id, 'full' ) : false;
	return $url ? $url : '';
}

function exhibi_get_scene_image_urls() {
	$files = array( 'can.jpg', 'cards.jpg', 'tote.jpg', 'tee.jpg', 'poster.jpg', 'cup.jpg', 'boxes-1-upscaled.png', 'coffee-1.png', 'menu-upscale.png', 'wine-1-upscaled.png' );
	$urls = array();
	foreach ( $files as $file ) {
		$urls[ pathinfo( $file, PATHINFO_FILENAME ) ] = exhibi_scene_image_url( $file );
	}
	return $urls;
}

function exhibi_import_scene_images() {
	if ( ! current_user_can( 'upload_files' ) ) {
		wp_die( esc_html__( 'You do not have permission to import media.', 'exhibi' ) );
	}
	check_admin_referer( 'exhibi_import_scene_images' );
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$files = array( 'can.jpg', 'cards.jpg', 'tote.jpg', 'tee.jpg', 'poster.jpg', 'cup.jpg', 'boxes-1-upscaled.png', 'coffee-1.png', 'menu-upscale.png', 'wine-1-upscaled.png' );
	$ids = exhibi_scene_image_ids();
	$imported = 0;
	$errors = array();
	foreach ( $files as $file ) {
		if ( ! empty( $ids[ $file ] ) && get_post( absint( $ids[ $file ] ) ) ) {
			continue;
		}
		$url = 'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/' . rawurlencode( $file );
		$tmp = download_url( $url, 30 );
		if ( is_wp_error( $tmp ) ) {
			$errors[] = $file . ': ' . $tmp->get_error_message();
			continue;
		}
		$attachment = array(
			'name'     => $file,
			'tmp_name' => $tmp,
		);
		$id = media_handle_sideload( $attachment, 0, pathinfo( $file, PATHINFO_FILENAME ) );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp );
			$errors[] = $file . ': ' . $id->get_error_message();
			continue;
		}
		$ids[ $file ] = (int) $id;
		update_post_meta( $id, '_exhibi_scene_source', $file );
		$imported++;
	}
	update_option( 'exhibi_scene_image_ids', $ids );
	$redirect = add_query_arg(
		array(
			'page' => 'exhibi-image-library',
			'imported' => $imported,
			'errors' => count( $errors ),
		),
		admin_url( 'tools.php' )
	);
	if ( $errors ) {
		set_transient( 'exhibi_scene_import_errors_' . get_current_user_id(), $errors, 5 * MINUTE_IN_SECONDS );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_exhibi_import_scene_images', 'exhibi_import_scene_images' );

function exhibi_add_image_library_page() {
	add_management_page( __( 'Exhibi Image Library', 'exhibi' ), __( 'Exhibi Image Library', 'exhibi' ), 'upload_files', 'exhibi-image-library', 'exhibi_render_image_library_page' );
}
add_action( 'admin_menu', 'exhibi_add_image_library_page' );

function exhibi_render_image_library_page() {
	if ( ! current_user_can( 'upload_files' ) ) {
		return;
	}
	$ids = exhibi_scene_image_ids();
	$errors = get_transient( 'exhibi_scene_import_errors_' . get_current_user_id() );
	delete_transient( 'exhibi_scene_import_errors_' . get_current_user_id() );
	?>
	<div class="wrap">
		<h1>Exhibi Image Library</h1>
		<p>Import the theme's supplied scene images into your WordPress Media Library. Once imported, the homepage and preview studio use your WordPress-hosted copies, not the external image repository.</p>
		<p><strong><?php echo esc_html( count( $ids ) ); ?> of 10 scene images registered.</strong></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="exhibi_import_scene_images">
			<?php wp_nonce_field( 'exhibi_import_scene_images' ); ?>
			<?php submit_button( 'Import / repair scene images', 'primary', 'submit', false ); ?>
		</form>
		<?php if ( isset( $_GET['imported'] ) ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( absint( $_GET['imported'] ) ); ?> images imported. Visit Media → Library to manage them.</p></div>
		<?php endif; ?>
		<?php if ( $errors ) : ?><div class="notice notice-error"><p>Some images could not be imported:</p><ul><?php foreach ( $errors as $error ) : ?><li><?php echo esc_html( $error ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
		<div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:20px">
			<?php foreach ( $ids as $file => $id ) : ?>
				<div style="width:150px"><?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'width:150px;height:110px;object-fit:cover' ) ); ?><p><?php echo esc_html( $file ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
