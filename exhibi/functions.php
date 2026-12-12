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
	$inline_image = isset( $input['inline_image'] ) ? absint( $input['inline_image'] ) : 0;
	$clean['inline_image'] = $inline_image && wp_attachment_is_image( $inline_image ) ? $inline_image : 0;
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
		var frame, inlineFrame;
		$('#exhibi-inline-image-select').on('click', function(e){e.preventDefault();if(inlineFrame){inlineFrame.open();return;}inlineFrame=wp.media({title:'Choose inline hero mockup',button:{text:'Use this mockup'},multiple:false,library:{type:'image'}});inlineFrame.on('select',function(){var a=inlineFrame.state().get('selection').first().toJSON();$('#exhibi-inline-image').val(a.id);$('#exhibi-inline-image-preview').html('<img src=\''+((a.sizes&&a.sizes.thumbnail)?a.sizes.thumbnail.url:a.url)+'\' style=\'width:120px;height:90px;object-fit:cover\'>');});inlineFrame.open();});
		$('#exhibi-inline-image-clear').on('click',function(e){e.preventDefault();$('#exhibi-inline-image').val('0');$('#exhibi-inline-image-preview').empty();});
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
	$inline_image = isset( $settings['inline_image'] ) ? absint( $settings['inline_image'] ) : 0;
	$inline_thumb = $inline_image ? wp_get_attachment_image_url( $inline_image, 'thumbnail' ) : '';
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
				<tr><th scope="row">Inline title mockup</th><td><input type="hidden" id="exhibi-inline-image" name="exhibi_hero_settings[inline_image]" value="<?php echo esc_attr( $inline_image ); ?>"><button type="button" class="button button-secondary" id="exhibi-inline-image-select">Choose mockup</button> <button type="button" class="button" id="exhibi-inline-image-clear">Use default</button><p class="description">The cut-out mockup displayed inside the headline after “Mockups with a”.</p><div id="exhibi-inline-image-preview" style="margin-top:10px"><?php if ( $inline_thumb ) : ?><img src="<?php echo esc_url( $inline_thumb ); ?>" alt="" style="width:120px;height:90px;object-fit:cover"><?php endif; ?></div></td></tr>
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
		admin_url( 'upload.php' )
	);
	if ( $errors ) {
		set_transient( 'exhibi_scene_import_errors_' . get_current_user_id(), $errors, 5 * MINUTE_IN_SECONDS );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_exhibi_import_scene_images', 'exhibi_import_scene_images' );

function exhibi_add_image_library_page() {
	add_media_page( __( 'Exhibi Scene Images', 'exhibi' ), __( 'Exhibi Scene Images', 'exhibi' ), 'upload_files', 'exhibi-image-library', 'exhibi_render_image_library_page' );
}
add_action( 'admin_menu', 'exhibi_add_image_library_page' );

function exhibi_save_scene_image() {
	if ( ! current_user_can( 'upload_files' ) ) { wp_die( esc_html__( 'You do not have permission to manage scene images.', 'exhibi' ) ); }
	check_admin_referer( 'exhibi_save_scene_image' );
	$file = isset( $_POST['scene_file'] ) ? sanitize_file_name( wp_unslash( $_POST['scene_file'] ) ) : '';
	$image_id = isset( $_POST['image_id'] ) ? absint( $_POST['image_id'] ) : 0;
	$allowed = array( 'can.jpg', 'cards.jpg', 'tote.jpg', 'tee.jpg', 'poster.jpg', 'cup.jpg', 'boxes-1-upscaled.png', 'coffee-1.png', 'menu-upscale.png', 'wine-1-upscaled.png' );
	if ( in_array( $file, $allowed, true ) && $image_id && wp_attachment_is_image( $image_id ) ) {
		$ids = exhibi_scene_image_ids(); $ids[ $file ] = $image_id; update_option( 'exhibi_scene_image_ids', $ids ); update_post_meta( $image_id, '_exhibi_scene_source', $file );
	}
	wp_safe_redirect( add_query_arg( 'scene_updated', '1', admin_url( 'upload.php?page=exhibi-image-library' ) ) ); exit;
}
add_action( 'admin_post_exhibi_save_scene_image', 'exhibi_save_scene_image' );

function exhibi_scene_library_admin_assets( $hook ) {
	if ( 'media_page_exhibi-image-library' !== $hook ) { return; }
	wp_enqueue_media();
	wp_add_inline_script( 'jquery', "jQuery(function(\$){\$('.exhibi-scene-choose').on('click',function(e){e.preventDefault();var form=$(this).closest('form'),frame=wp.media({title:'Choose replacement scene image',button:{text:'Use this image'},multiple:false,library:{type:'image'}});frame.on('select',function(){var a=frame.state().get('selection').first().toJSON();form.find('.exhibi-scene-image-id').val(a.id);form.find('.exhibi-scene-preview').attr('src',(a.sizes&&a.sizes.medium)?a.sizes.medium.url:a.url).show();form.find('.exhibi-scene-filename').text(a.filename||a.title||'Selected image');form.find('.exhibi-scene-save').prop('disabled',false);});frame.open();});});" );
}
add_action( 'admin_enqueue_scripts', 'exhibi_scene_library_admin_assets' );

function exhibi_render_image_library_page() {
	if ( ! current_user_can( 'upload_files' ) ) { return; }
	$ids = exhibi_scene_image_ids(); $errors = get_transient( 'exhibi_scene_import_errors_' . get_current_user_id() ); delete_transient( 'exhibi_scene_import_errors_' . get_current_user_id() );
	$files = array( 'can.jpg', 'cards.jpg', 'tote.jpg', 'tee.jpg', 'poster.jpg', 'cup.jpg', 'boxes-1-upscaled.png', 'coffee-1.png', 'menu-upscale.png', 'wine-1-upscaled.png' );
	?>
	<div class="wrap"><h1>Exhibi Image Library</h1>
	<p>Replace any scene with an image from your WordPress Media Library. Changes apply wherever that scene is used across the site.</p>
	<?php if ( isset( $_GET['scene_updated'] ) ) : ?><div class="notice notice-success is-dismissible"><p>Scene image updated.</p></div><?php endif; ?>
	<p><strong><?php echo esc_html( count( $ids ) ); ?> of 10 scene images registered.</strong></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="exhibi_import_scene_images"><?php wp_nonce_field( 'exhibi_import_scene_images' ); ?><?php submit_button( 'Import / repair missing scene images', 'secondary', 'submit', false ); ?></form>
	<?php if ( isset( $_GET['imported'] ) ) : ?><div class="notice notice-success"><p><?php echo esc_html( absint( $_GET['imported'] ) ); ?> images imported.</p></div><?php endif; ?>
	<?php if ( $errors ) : ?><div class="notice notice-error"><p>Some images could not be imported:</p><ul><?php foreach ( $errors as $error ) : ?><li><?php echo esc_html( $error ); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
	<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px;margin-top:22px">
	<?php foreach ( $files as $file ) : $id = isset( $ids[ $file ] ) ? absint( $ids[ $file ] ) : 0; $thumb = $id ? wp_get_attachment_image_url( $id, 'medium' ) : ''; $current_filename = $id ? wp_basename( get_attached_file( $id ) ) : 'No image selected'; ?>
	<div style="background:#fff;border:1px solid #dcdcde;padding:14px"><strong><?php echo esc_html( $file ); ?></strong>
	<img class="exhibi-scene-preview" src="<?php echo esc_url( $thumb ); ?>" alt="" style="display:<?php echo $thumb ? 'block' : 'none'; ?>;width:100%;height:150px;object-fit:contain;margin:10px 0;background:#f6f6f6">
	<?php if ( ! $thumb ) : ?><p>No image assigned yet.</p><?php endif; ?><p style="margin:8px 0;color:#646970">Selected file: <code class="exhibi-scene-filename"><?php echo esc_html( $current_filename ); ?></code></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="exhibi_save_scene_image"><input type="hidden" name="scene_file" value="<?php echo esc_attr( $file ); ?>"><input class="exhibi-scene-image-id" type="hidden" name="image_id" value="<?php echo esc_attr( $id ); ?>"><?php wp_nonce_field( 'exhibi_save_scene_image' ); ?><button type="button" class="button exhibi-scene-choose">Choose replacement</button> <button type="submit" class="button button-primary exhibi-scene-save" <?php disabled( ! $id ); ?>>Save image</button></form>
	</div><?php endforeach; ?></div></div><?php
}


/**
 * Shared product licence terms and file specifications.
 * Terms are configured once per product and apply to every price/variation.
 */
function exhibi_license_field_labels() {
	return array(
		'company_size'       => __( 'Company size', 'exhibi' ),
		'time_period'        => __( 'Time period', 'exhibi' ),
		'number_of_projects' => __( 'Number of projects', 'exhibi' ),
		'client_usage'       => __( 'Client usage', 'exhibi' ),
		'commercial_use'     => __( 'Commercial use', 'exhibi' ),
		'distribution_limit' => __( 'Distribution limit', 'exhibi' ),
		'paid_promotion'     => __( 'Paid promotion', 'exhibi' ),
	);
}

function exhibi_default_license_terms() {
	return array(
		'company_size'       => __( 'Unlimited', 'exhibi' ),
		'time_period'        => __( 'Perpetual', 'exhibi' ),
		'number_of_projects' => __( 'Unlimited personal projects', 'exhibi' ),
		'client_usage'       => __( 'Not allowed', 'exhibi' ),
		'commercial_use'     => __( 'Not allowed', 'exhibi' ),
		'distribution_limit' => __( 'Not applicable', 'exhibi' ),
		'paid_promotion'     => __( 'Not allowed', 'exhibi' ),
	);
}

function exhibi_product_file_fields() {
	global $post;
	$defaults = exhibi_default_license_terms();
	echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Exhibi licence terms', 'exhibi' ) . '</strong><br><span class="description">' . esc_html__( 'These terms are shared by every price and licence option for this product. Change them here only if this product needs different terms.', 'exhibi' ) . '</span></p>';
	foreach ( exhibi_license_field_labels() as $key => $label ) {
		$value = get_post_meta( $post->ID, '_exhibi_license_' . $key, true );
		if ( '' === $value ) { $value = $defaults[ $key ]; }
		woocommerce_wp_text_input( array(
			'id'          => '_exhibi_license_' . $key,
			'label'       => $label,
			'value'       => $value,
			'desc_tip'    => true,
			'description' => __( 'Shown for every licence/price option on this product.', 'exhibi' ),
		) );
	}
	echo '</div>';
	echo '<div class="options_group">';
	woocommerce_wp_text_input( array( 'id' => '_exhibi_files_included', 'label' => __( 'Files included', 'exhibi' ), 'value' => get_post_meta( $post->ID, '_exhibi_files_included', true ), 'desc_tip' => true, 'description' => __( 'For example: 1 PSD file.', 'exhibi' ) ) );
	woocommerce_wp_text_input( array( 'id' => '_exhibi_file_format', 'label' => __( 'Files format', 'exhibi' ), 'value' => get_post_meta( $post->ID, '_exhibi_file_format', true ), 'desc_tip' => true, 'description' => __( 'For example: Adobe Photoshop 2026.', 'exhibi' ) ) );
	woocommerce_wp_text_input( array( 'id' => '_exhibi_image_size', 'label' => __( 'Image size', 'exhibi' ), 'value' => get_post_meta( $post->ID, '_exhibi_image_size', true ), 'desc_tip' => true, 'description' => __( 'For example: File #01: 4000px x 6000px / 300 dpi.', 'exhibi' ) ) );
	woocommerce_wp_text_input( array( 'id' => '_exhibi_licence_url', 'label' => __( 'Know more URL', 'exhibi' ), 'value' => get_post_meta( $post->ID, '_exhibi_licence_url', true ), 'desc_tip' => true, 'description' => __( 'Optional link to your full licence terms. Defaults to the Licences page.', 'exhibi' ) ) );
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'exhibi_product_file_fields' );

function exhibi_save_product_file_fields( $product_id ) {
	foreach ( array_keys( exhibi_license_field_labels() ) as $key ) {
		$field = '_exhibi_license_' . $key;
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $product_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
	foreach ( array( '_exhibi_files_included', '_exhibi_file_format', '_exhibi_image_size' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $product_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_exhibi_licence_url'] ) ) {
		update_post_meta( $product_id, '_exhibi_licence_url', esc_url_raw( wp_unslash( $_POST['_exhibi_licence_url'] ) ) );
	}
}
add_action( 'woocommerce_process_product_meta', 'exhibi_save_product_file_fields' );

function exhibi_render_product_licence_and_specs() {
	global $product;
	if ( ! $product instanceof WC_Product ) { return; }
	$defaults = exhibi_default_license_terms();
	$licence_url = get_post_meta( $product->get_id(), '_exhibi_licence_url', true );
	if ( ! $licence_url ) {
		$licence_page = get_page_by_path( 'licences' );
		$licence_url = $licence_page ? get_permalink( $licence_page ) : '';
	}
	$terms = array();
	foreach ( exhibi_license_field_labels() as $key => $label ) {
		$value = get_post_meta( $product->get_id(), '_exhibi_license_' . $key, true );
		$terms[] = array( $label, '' !== $value ? $value : $defaults[ $key ] );
	}
	$specs = array(
		array( __( 'Files included', 'exhibi' ), get_post_meta( $product->get_id(), '_exhibi_files_included', true ) ),
		array( __( 'Files format', 'exhibi' ), get_post_meta( $product->get_id(), '_exhibi_file_format', true ) ),
		array( __( 'Image size', 'exhibi' ), get_post_meta( $product->get_id(), '_exhibi_image_size', true ) ),
	);
	$has_specs = (bool) array_filter( wp_list_pluck( $specs, 1 ) );
	?>
	<section class="exhibi-product-information" aria-label="<?php esc_attr_e( 'Licence and file information', 'exhibi' ); ?>">
		<div class="exhibi-licence-panel">
			<div class="exhibi-product-info-heading"><span><?php esc_html_e( 'Licence details', 'exhibi' ); ?></span><span class="exhibi-live-licence"><?php esc_html_e( 'Standard licence', 'exhibi' ); ?></span></div>
			<div class="exhibi-variation-licence-copy" hidden aria-live="polite"></div>
			<dl class="exhibi-licence-list">
			<?php foreach ( $terms as $term ) : ?><div class="exhibi-licence-row"><dt><?php echo esc_html( $term[0] ); ?></dt><dd><?php echo esc_html( $term[1] ); ?></dd></div><?php endforeach; ?>
			</dl>
			<?php if ( $licence_url ) : ?><a class="exhibi-know-more" href="<?php echo esc_url( $licence_url ); ?>"><?php esc_html_e( 'Know more', 'exhibi' ); ?><span><?php esc_html_e( 'Read more about our licences', 'exhibi' ); ?></span><b aria-hidden="true">↗</b></a><?php endif; ?>
		</div>
		<?php if ( $has_specs ) : ?><div class="exhibi-file-specs"><div class="exhibi-product-info-heading"><span><?php esc_html_e( 'Files & specifications', 'exhibi' ); ?></span><span>EXHIBI / FILE INFO</span></div><dl class="exhibi-spec-list"><?php foreach ( $specs as $spec ) : if ( '' === trim( (string) $spec[1] ) ) { continue; } ?><div class="exhibi-spec-row"><dt><?php echo esc_html( $spec[0] ); ?></dt><dd><?php echo esc_html( $spec[1] ); ?></dd></div><?php endforeach; ?></dl></div><?php endif; ?>
	</section>
	<?php
}
add_action( 'woocommerce_after_add_to_cart_form', 'exhibi_render_product_licence_and_specs', 15 );
