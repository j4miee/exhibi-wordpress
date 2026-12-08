<?php
/**
 * Plugin Name: Exhibi Content Installer
 * Description: Populates the Exhibi WordPress theme with editorial pages, collection imagery and prepared mockup product listings.
 * Version: 2.0.2
 * Author: Exhibi
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: exhibi-content-installer
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'EXHIBI_CI_VERSION', '2.0.2' );

add_action( 'admin_menu', function () {
	add_management_page( 'Exhibi Content Installer', 'Exhibi Content Installer', 'manage_options', 'exhibi-content-installer', 'exhibi_ci_screen' );
} );

function exhibi_ci_scenes() {
	return array(
		'cafe' => array( 'url' => 'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Independent cafe interior' ),
		'coffee' => array( 'url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Coffee and cafe still life' ),
		'packaging' => array( 'url' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Bottle and packaging still life' ),
		'print' => array( 'url' => 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Paper and stationery still life' ),
		'poster' => array( 'url' => 'https://images.unsplash.com/photo-1503694978374-8a2fa686963a?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Printed poster and editorial scene' ),
		'retail' => array( 'url' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Independent retail interior' ),
		'food' => array( 'url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Restaurant interior' ),
		'objects' => array( 'url' => 'https://images.unsplash.com/photo-1490312278390-ab64016e0aa9?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Lifestyle product still life' ),
		'linen' => array( 'url' => 'https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?auto=format&fit=crop&w=1800&q=84&sat=-10', 'alt' => 'Minimal paper and linen still life' ),
		'cup' => array( 'url' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1800&q=84', 'alt' => 'Coffee shop counter' ),
	);
}

function exhibi_ci_collections() {
	return array(
		array( 'name' => 'Restaurant & Hospitality', 'slug' => 'restaurant-hospitality', 'description' => 'A visual toolkit for independent cafés, restaurants, bars and neighbourhood spaces. Explore menus, table settings, signage and the everyday details that make a hospitality identity feel tangible.', 'scene' => 'food' ),
		array( 'name' => 'Coffee & Packaging', 'slug' => 'coffee-packaging', 'description' => 'Packaging and presentation scenes for independent coffee shops, roasters and food brands. From cups and labels to bags, bottles and the small rituals around a good product.', 'scene' => 'coffee' ),
		array( 'name' => 'Print & Paper', 'slug' => 'print-paper', 'description' => 'A tactile collection for identities that live in print. Present menus, stationery, business cards, posters and editorial pieces with considered light, texture and composition.', 'scene' => 'print' ),
		array( 'name' => 'Retail & Lifestyle', 'slug' => 'retail-lifestyle', 'description' => 'Art-directed scenes for independent shops, lifestyle labels and thoughtfully made objects. A flexible setting for product stories, packaging and brand applications.', 'scene' => 'retail' ),
	);
}

function exhibi_ci_products() {
	return array(
		array( 'name' => 'Sunday Table Menu Scene', 'slug' => 'sunday-table-menu-scene', 'category' => 'restaurant-hospitality', 'scene' => 'food', 'subtitle' => 'A relaxed setting for menus, wine lists and the details of dining.', 'short' => 'An editorial restaurant scene for presenting menus and hospitality identities with warmth and restraint.', 'description' => 'A warm, understated scene for independent restaurants, neighbourhood bistros and wine bars. Use it to present menu design, typography, seasonal inserts and the small printed details that shape a guest experience.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Neighbourhood Bistro Identity Set', 'slug' => 'neighbourhood-bistro-identity-set', 'category' => 'restaurant-hospitality', 'scene' => 'cafe', 'subtitle' => 'A cohesive set of touchpoints for independent hospitality brands.', 'short' => 'Bring menus, takeaway details and brand applications together in one considered presentation.', 'description' => 'A coordinated presentation concept for the visual language of a neighbourhood bistro. Ideal for showing how a considered identity moves between printed matter, takeaway details and the wider hospitality environment.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Daily Ritual Coffee Cup Scene', 'slug' => 'daily-ritual-coffee-cup-scene', 'category' => 'coffee-packaging', 'scene' => 'cup', 'subtitle' => 'A familiar daily ritual, framed for independent coffee brands.', 'short' => 'A contemporary coffee setting for cup graphics, café identities and roastery branding.', 'description' => 'A familiar coffee moment for presenting a visual identity in context. Designed as a catalogue example for independent cafés, specialist roasters and small hospitality brands, with a focus on natural light and everyday atmosphere.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Roastery Packaging Still Life', 'slug' => 'roastery-packaging-still-life', 'category' => 'coffee-packaging', 'scene' => 'packaging', 'subtitle' => 'A quiet product study for coffee, pantry and speciality goods.', 'short' => 'Present labels and packaging in a natural product-led setting.', 'description' => 'A restrained packaging presentation for coffee roasters, pantry brands and independent makers. Use the scene to show label systems, packaging hierarchy and the character of a product range.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Studio Print & Paper Composition', 'slug' => 'studio-print-paper-composition', 'category' => 'print-paper', 'scene' => 'print', 'subtitle' => 'A tactile backdrop for the printed parts of an identity.', 'short' => 'A paper-led composition for stationery, menus and editorial design.', 'description' => 'A tactile, editorial setting for printed identity systems. Present business cards, stationery, inserts and small-format print with an emphasis on paper, typography and considered composition.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Independent Magazine & Poster Scene', 'slug' => 'independent-magazine-poster-scene', 'category' => 'print-paper', 'scene' => 'poster', 'subtitle' => 'A simple editorial frame for posters and printed campaigns.', 'short' => 'Showcase a campaign, poster or publication in a clean, considered setting.', 'description' => 'A graphic presentation concept for posters, small publications and campaign artwork. The scene is intended for studios and independent brands that want their print work to feel tangible without distracting from the design itself.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Independent Storefront Identity', 'slug' => 'independent-storefront-identity', 'category' => 'retail-lifestyle', 'scene' => 'retail', 'subtitle' => 'Give a retail identity a place in the real world.', 'short' => 'A storefront-led presentation for independent shops and lifestyle brands.', 'description' => 'A retail-facing scene for presenting signage, identity applications and the character of an independent shop. A useful setting for showing how a brand meets the street and becomes part of a physical place.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
		array( 'name' => 'Everyday Objects Product Study', 'slug' => 'everyday-objects-product-study', 'category' => 'retail-lifestyle', 'scene' => 'objects', 'subtitle' => 'An understated product setting for thoughtful independent labels.', 'short' => 'A versatile product-led scene for packaging, objects and lifestyle identities.', 'description' => 'A flexible product presentation concept for independent labels and thoughtfully made objects. Use it to bring packaging, product graphics and a visual identity into a natural setting.\n\nThis is a prepared Exhibi catalogue example. Replace the preview photography with the matching mockup artwork and attach the final PSD before publishing.', 'dimensions' => 'Add confirmed pixel dimensions', 'format' => 'Layered PSD (confirm before publishing)', 'software' => 'Add tested Photoshop version', 'contents' => 'Add the exact PSD file\nAdd any included alternate angles\nAdd a short usage guide', 'license' => 'Portfolio use is suitable for personal presentation. Select Commercial for client-facing publication.' ),
	);
}

function exhibi_ci_image( $key, $scene, &$errors ) {
	$scenes = exhibi_ci_scenes();
	if ( empty( $scenes[ $scene ]['url'] ) ) { return 0; }
	$option_key = 'exhibi_ci_image_' . sanitize_key( $key );
	$existing = absint( get_option( $option_key ) );
	if ( $existing && get_post( $existing ) ) { return $existing; }

	if ( ! function_exists( 'media_handle_sideload' ) ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	// WordPress's media_sideload_image() rejects some valid image URLs when
	// the URL contains query parameters after the image identifier. Download
	// the file first, then let WordPress inspect and register the local file.
	$image_url = esc_url_raw( $scenes[ $scene ]['url'] );
	$host = wp_parse_url( $image_url, PHP_URL_HOST );
	if ( 'images.unsplash.com' !== $host ) {
		$errors[] = 'Image download failed for ' . $scene . ': image host is not permitted.';
		return 0;
	}

	$tmp = download_url( $image_url, 30 );
	if ( is_wp_error( $tmp ) ) {
		$errors[] = 'Image download failed for ' . $scene . ': ' . $tmp->get_error_message();
		return 0;
	}

	$file_array = array(
		'name'     => sanitize_file_name( 'exhibi-' . sanitize_key( $scene ) . '.jpg' ),
		'tmp_name' => $tmp,
	);
	$attachment_id = media_handle_sideload( $file_array, 0, 'Exhibi placeholder: ' . $scenes[ $scene ]['alt'] );
	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $tmp );
		$errors[] = 'Image download failed for ' . $scene . ': ' . $attachment_id->get_error_message();
		return 0;
	}

	update_option( $option_key, (int) $attachment_id, false );
	update_post_meta( $attachment_id, '_exhibi_placeholder_image', '1' );
	update_post_meta( $attachment_id, '_exhibi_image_source', $image_url );
	wp_update_post( array( 'ID' => $attachment_id, 'post_excerpt' => 'Temporary editorial placeholder image. Replace with Exhibi-owned mockup photography before launch.' ) );
	return (int) $attachment_id;
}

function exhibi_ci_page( $slug, $title, $content, &$created ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		if ( 'licensing' === $slug && empty( trim( (string) $page->post_content ) ) ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => $content ) );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ), true );
	if ( ! is_wp_error( $id ) && $id ) { $created[] = $id; }
	return $id;
}

function exhibi_ci_screen() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$result = null;
	if ( isset( $_POST['exhibi_ci_import'] ) ) {
		check_admin_referer( 'exhibi_ci_import_action', 'exhibi_ci_nonce' );
		$result = empty( $_POST['exhibi_ci_confirm'] )
			? array( 'message' => 'Please confirm that you understand the placeholder content requirements.', 'errors' => array(), 'created_products' => array() )
			: exhibi_ci_run();
	}
	?>
	<div class="wrap" style="max-width:900px">
		<h1>Exhibi Content Installer</h1>
		<p>Build out your Exhibi storefront with collection photography, editorial copy, product-page details and supporting pages.</p>
		<div class="notice notice-warning inline"><p><strong>Important:</strong> The imagery is temporary editorial photography, not the actual PSD mockups. New example products are saved as drafts with no price or downloadable file so customers cannot accidentally buy unfinished listings. Replace images, verify specifications, attach your real files and set prices before publishing.</p></div>
		<?php if ( $result ) : ?>
			<div class="notice <?php echo empty( $result['errors'] ) ? 'notice-success' : 'notice-warning'; ?> inline"><p><?php echo esc_html( $result['message'] ); ?></p></div>
			<?php if ( $result['errors'] ) : ?><div class="notice notice-error inline"><p><?php echo esc_html( implode( ' ', $result['errors'] ) ); ?></p></div><?php endif; ?>
			<?php if ( $result['created_products'] ) : ?><p><strong>New product drafts:</strong> <?php echo esc_html( implode( ', ', $result['created_products'] ) ); ?></p><?php endif; ?>
		<?php endif; ?>
		<h2>What this installs</h2>
		<ul style="list-style:disc;padding-left:22px;line-height:1.9">
			<li>Four collection categories with downloaded thumbnail photography and full descriptions.</li>
			<li>Eight prepared product listings with editorial descriptions, placeholder gallery images and Exhibi specification fields.</li>
			<li>A Licensing page, plus About, Contact and FAQs pages.</li>
			<li>Primary and footer navigation links, including the Licensing guide.</li>
			<li>Placeholder imagery downloaded into your own WordPress Media Library, not hotlinked from another site.</li>
		</ul>
		<h2>Safe to run again</h2>
		<p>The installer matches pages, categories and products by their slugs. It will not duplicate them or replace images you've already added. It fills missing Exhibi details and assigns placeholder images only where an image is missing.</p>
		<form method="post">
			<?php wp_nonce_field( 'exhibi_ci_import_action', 'exhibi_ci_nonce' ); ?>
			<p><label><input type="checkbox" name="exhibi_ci_confirm" value="1" required> I understand the images are placeholders and product drafts need real files, verified specifications and prices before publishing.</label></p>
			<p><button class="button button-primary button-hero" type="submit" name="exhibi_ci_import" value="1">Install Exhibi content</button></p>
		</form>
		<hr><p><small>Exhibi Content Installer <?php echo esc_html( EXHIBI_CI_VERSION ); ?> · Images are downloaded to your Media Library and can be replaced normally from WordPress.</small></p>
	</div>
	<?php
}

function exhibi_ci_run() {
	$errors = array();
	$created_pages = array();
	$created_products = array();
	$images = array();

	// Retire unfinished demo listings created by the earlier 1.0 importer.
	$legacy_demo_ids = get_posts( array( 'post_type' => 'product', 'post_status' => array( 'publish', 'private' ), 'posts_per_page' => -1, 'fields' => 'ids' ) );
	foreach ( $legacy_demo_ids as $legacy_id ) {
		$legacy_content = get_post_field( 'post_content', $legacy_id );
		if ( false !== strpos( $legacy_content, 'DEMO LISTING' ) || false !== strpos( $legacy_content, 'Demonstration product only' ) ) {
			wp_update_post( array( 'ID' => $legacy_id, 'post_status' => 'draft' ) );
			$legacy_product = wc_get_product( $legacy_id );
			if ( $legacy_product ) {
				$legacy_product->set_regular_price( '' );
				$legacy_product->set_sale_price( '' );
				$legacy_product->set_downloadable( false );
				$legacy_product->save();
			}
		}
	}

	// Collection categories and their own Media Library thumbnails.
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array( 'message' => 'WooCommerce must be active before collections and products can be imported.', 'errors' => array( 'Activate WooCommerce, then run the installer again.' ), 'created_products' => array() );
	}
	foreach ( exhibi_ci_collections() as $collection ) {
		$term = get_term_by( 'slug', $collection['slug'], 'product_cat' );
		if ( ! $term ) {
			$inserted = wp_insert_term( $collection['name'], 'product_cat', array( 'slug' => $collection['slug'], 'description' => $collection['description'] ) );
			if ( is_wp_error( $inserted ) ) { $errors[] = 'Could not create collection ' . $collection['name'] . ': ' . $inserted->get_error_message(); continue; }
			$term_id = (int) $inserted['term_id'];
		} else {
			$term_id = (int) $term->term_id;
			if ( empty( $term->description ) ) { wp_update_term( $term_id, 'product_cat', array( 'description' => $collection['description'] ) ); }
		}
		$image_id = exhibi_ci_image( 'collection_' . $collection['slug'], $collection['scene'], $errors );
		if ( $image_id && ! get_term_meta( $term_id, 'thumbnail_id', true ) ) {
			update_term_meta( $term_id, 'thumbnail_id', $image_id );
		}
		$images[ $collection['slug'] ] = $image_id;
	}

	// Supporting pages. The theme supplies the designed Licensing template by slug.
	exhibi_ci_page( 'licensing', 'Licensing', '<p>Understand the permissions that apply to your Exhibi mockup purchase. The full guide appears in the Exhibi theme licensing layout.</p>', $created_pages );
	exhibi_ci_page( 'about', 'About Exhibi', '<h2>A better backdrop for good ideas.</h2><p>Exhibi is a considered library of art-directed mockups for independent brands, creative studios and the people behind them.</p><p>From coffee packaging and menus to retail objects and printed matter, each scene is designed to give your ideas a convincing place to live.</p><p>We believe a mockup should do more than hold a logo. It should help tell the story of a brand, its materials, its setting and the details that make it distinct.</p><p><em>Replace or personalise this introduction with your own studio story.</em></p>', $created_pages );
	exhibi_ci_page( 'contact', 'Contact', '<h2>Let’s talk.</h2><p>For product questions, licensing enquiries, collaborations or a general hello, get in touch using the contact details below.</p><p><strong>Add your business email address and preferred contact method before launch.</strong></p>', $created_pages );
	exhibi_ci_page( 'faqs', 'FAQs', '<h2>How do downloads work?</h2><p>Digital files should be made available through the customer account and order confirmation after payment. Check your WooCommerce download settings before launch.</p><h2>Can I use a mockup for client work?</h2><p>Yes, with the appropriate Commercial permission. The editable source file remains protected and must not be passed to a client or redistributed.</p><h2>Can I share the PSD?</h2><p>No. You may provide flattened final images within the scope of your licence, but not the original source file or its layers.</p><h2>What if I need broader usage?</h2><p>Contact Exhibi before publishing and agree any extended permissions in writing.</p><p><em>Review these answers against your final terms and digital-download policy.</em></p>', $created_pages );

	// Eight prepared catalogue entries. These remain drafts until real PSDs and final commercial details are supplied.
	if ( class_exists( 'WC_Product_Simple' ) ) {
		foreach ( exhibi_ci_products() as $data ) {
			$product_id = 0;
			$existing = get_page_by_path( $data['slug'], OBJECT, 'product' );
			if ( $existing ) {
				$product_id = (int) $existing->ID;
			} else {
				$product = new WC_Product_Simple();
				$product->set_name( $data['name'] );
				$product->set_slug( $data['slug'] );
				$product->set_status( 'draft' );
				$product->set_catalog_visibility( 'visible' );
				$product->set_virtual( true );
				$product->set_downloadable( false );
				$product->set_sold_individually( true );
				$product->set_description( wpautop( $data['description'] ) );
				$product->set_short_description( $data['short'] );
				$product->set_category_ids( isset( $images[ $data['category'] ] ) ? array( (int) get_term_by( 'slug', $data['category'], 'product_cat' )->term_id ) : array() );
				$product_id = $product->save();
				if ( $product_id ) { $created_products[] = $data['name']; }
			}
			if ( ! $product_id ) { $errors[] = 'Could not create or locate product ' . $data['name']; continue; }
			$description = get_post_field( 'post_content', $product_id );
			if ( false !== strpos( $description, 'DEMO LISTING' ) ) {
				wp_update_post( array( 'ID' => $product_id, 'post_status' => 'draft', 'post_content' => wpautop( $data['description'] ), 'post_excerpt' => $data['short'] ) );
				if ( function_exists( 'wc_get_product' ) ) {
					$legacy_product = wc_get_product( $product_id );
					if ( $legacy_product ) { $legacy_product->set_regular_price( '' ); $legacy_product->set_sale_price( '' ); $legacy_product->set_downloadable( false ); $legacy_product->save(); }
				}
			}
			$meta = array(
				'exhibi_product_subtitle' => $data['subtitle'],
				'exhibi_dimensions' => $data['dimensions'],
				'exhibi_file_format' => $data['format'],
				'exhibi_software' => $data['software'],
				'exhibi_contents' => $data['contents'],
				'exhibi_license_note' => $data['license'],
				'_exhibi_demo_seeded' => '1',
			);
			foreach ( $meta as $key => $value ) {
				if ( '_exhibi_demo_seeded' === $key || '' === (string) get_post_meta( $product_id, $key, true ) ) { update_post_meta( $product_id, $key, $value ); }
			}
			$scene_id = exhibi_ci_image( 'product_' . $data['slug'], $data['scene'], $errors );
			if ( $scene_id && ! has_post_thumbnail( $product_id ) ) { set_post_thumbnail( $product_id, $scene_id ); }
			$gallery = get_post_meta( $product_id, '_product_image_gallery', true );
			if ( $scene_id && ! $gallery ) { update_post_meta( $product_id, '_product_image_gallery', (string) $scene_id ); }
			$term = get_term_by( 'slug', $data['category'], 'product_cat' );
			if ( $term ) { wp_set_object_terms( $product_id, array( (int) $term->term_id ), 'product_cat', false ); }
		}
	} else {
		$errors[] = 'WooCommerce product classes are unavailable. Activate WooCommerce and rerun the installer.';
	}

	// Set the static front page only when no front page is already configured.
	$home = get_page_by_path( 'home', OBJECT, 'page' );
	if ( ! $home ) {
		$home_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'home', 'post_title' => 'Home', 'post_content' => '<p>Art-directed mockups for independent brands, studios and the people behind them.</p>' ), true );
		if ( ! is_wp_error( $home_id ) ) { $home = get_post( $home_id ); $created_pages[] = (int) $home_id; }
	}
	if ( $home && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $home->ID );
	}

	// Create menus without replacing existing user-created menu items.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$primary = wp_get_nav_menu_object( 'Exhibi Main Menu' );
	if ( ! $primary ) { $primary_id = wp_create_nav_menu( 'Exhibi Main Menu' ); } else { $primary_id = (int) $primary->term_id; }
	if ( ! is_wp_error( $primary_id ) ) {
		$items = array(
			array( 'Shop all', home_url( '/shop/' ) ),
			array( 'Restaurant & Hospitality', home_url( '/product-category/restaurant-hospitality/' ) ),
			array( 'Coffee & Packaging', home_url( '/product-category/coffee-packaging/' ) ),
			array( 'Print & Paper', home_url( '/product-category/print-paper/' ) ),
			array( 'Retail & Lifestyle', home_url( '/product-category/retail-lifestyle/' ) ),
			array( 'Licensing', home_url( '/licensing/' ) ),
			array( 'About', home_url( '/about/' ) ),
		);
		$existing_items = wp_get_nav_menu_items( $primary_id );
		$existing_urls = array();
		foreach ( (array) $existing_items as $item ) { $existing_urls[] = untrailingslashit( $item->url ); }
		foreach ( $items as $item ) {
			if ( in_array( untrailingslashit( $item[1] ), $existing_urls, true ) ) { continue; }
			wp_update_nav_menu_item( $primary_id, 0, array( 'menu-item-title' => $item[0], 'menu-item-url' => $item[1], 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
		}
		$locations['primary'] = $primary_id;
	}
	$footer = wp_get_nav_menu_object( 'Exhibi Footer Menu' );
	if ( ! $footer ) { $footer_id = wp_create_nav_menu( 'Exhibi Footer Menu' ); } else { $footer_id = (int) $footer->term_id; }
	if ( ! is_wp_error( $footer_id ) ) {
		$items = array( 'About' => 'about', 'Contact' => 'contact', 'FAQs' => 'faqs', 'Licensing' => 'licensing' );
		$existing_items = wp_get_nav_menu_items( $footer_id );
		$existing_titles = array();
		foreach ( (array) $existing_items as $item ) { $existing_titles[] = strtolower( $item->title ); }
		foreach ( $items as $label => $slug ) {
			if ( in_array( strtolower( $label ), $existing_titles, true ) ) { continue; }
			$page = get_page_by_path( $slug, OBJECT, 'page' );
			if ( $page ) { wp_update_nav_menu_item( $footer_id, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ); }
		}
		$locations['footer'] = $footer_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );

	flush_rewrite_rules( false );
	return array(
		'message' => sprintf( 'Installation complete. Added %1$d pages and %2$d new product drafts. Collections and missing imagery have been populated. Review each draft before publishing.', count( $created_pages ), count( $created_products ) ),
		'errors' => $errors,
		'created_products' => $created_products,
	);
}
