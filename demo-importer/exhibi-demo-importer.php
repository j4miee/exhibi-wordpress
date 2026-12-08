<?php
/**
 * Plugin Name: Exhibi Demo Content Importer
 * Description: Adds sample pages, collections, navigation and WooCommerce products for the Exhibi theme.
 * Version: 1.0.0
 * Author: Exhibi
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: exhibi-demo-importer
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_management_page( 'Exhibi Demo Importer', 'Exhibi Demo Importer', 'manage_options', 'exhibi-demo-importer', 'exhibi_demo_importer_screen' );
} );

function exhibi_demo_importer_screen() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$notice = '';
	$errors = array();
	if ( isset( $_POST['exhibi_import_demo'] ) ) {
		check_admin_referer( 'exhibi_import_demo_action', 'exhibi_import_demo_nonce' );
		$result = exhibi_run_demo_import();
		$notice = $result['message'];
		$errors = $result['errors'];
	}
	?>
	<div class="wrap">
		<h1>Exhibi Demo Content Importer</h1>
		<p>Adds sample Exhibi content. Existing pages and products with matching slugs are skipped.</p>
		<div class="notice notice-warning inline"><p><strong>Before importing:</strong> Activate WooCommerce first. Sample products use example prices and must be replaced before launch.</p></div>
		<?php if ( $notice ) : ?><div class="notice notice-success inline"><p><?php echo esc_html( $notice ); ?></p></div><?php endif; ?>
		<?php if ( $errors ) : ?><div class="notice notice-error inline"><p><?php echo esc_html( implode( ' ', $errors ) ); ?></p></div><?php endif; ?>
		<h2>Included</h2>
		<ul style="list-style:disc;padding-left:22px"><li>Home, About, Contact and FAQ pages</li><li>Four Exhibi collections</li><li>Eight sample WooCommerce products</li><li>Primary and footer menus</li><li>Homepage settings and static homepage assignment</li></ul>
		<form method="post">
			<?php wp_nonce_field( 'exhibi_import_demo_action', 'exhibi_import_demo_nonce' ); ?>
			<p><label><input type="checkbox" name="exhibi_confirm_demo" value="1" required> I understand this is demonstration content and I must replace sample copy, prices and product files before launch.</label></p>
			<p><button type="submit" name="exhibi_import_demo" value="1" class="button button-primary button-large">Import Exhibi demo content</button></p>
		</form>
		<p><em>Safe to run again: matching content is skipped.</em></p>
	</div>
	<?php
}

function exhibi_demo_importer_page( $slug, $title, $content ) {
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $existing ) { return (int) $existing->ID; }
	return wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => $content ), true );
}

function exhibi_run_demo_import() {
	$errors = array(); $created = array();
	$pages = array(
		'home' => array( 'Home', '<p>Welcome to Exhibi. Art-directed mockups for independent brands, studios and the people behind them.</p><p>Use this page as your storefront homepage. The Exhibi theme supplies the designed homepage layout.</p>' ),
		'about' => array( 'About Exhibi', '<h2>A better backdrop for good ideas.</h2><p>Exhibi is a considered library of art-directed mockups, created to help independent brands and creative studios present their work with clarity and character.</p><p>From coffee packaging and menus to retail objects and printed matter, each scene is designed to give your ideas a convincing place to live.</p><p><strong>Replace this demonstration copy with your own studio story before launch.</strong></p>' ),
		'contact' => array( 'Contact', '<h2>Get in touch</h2><p>For product questions, licensing enquiries or a general hello, add your preferred contact email and response times here.</p><p><strong>Demo content:</strong> Replace this text with your real contact details. Do not publish placeholder contact information.</p>' ),
		'faqs' => array( 'FAQs', '<h2>How do downloads work?</h2><p>After purchasing a digital product, customers should be able to access the files from their account or order confirmation, depending on your WooCommerce settings.</p><h2>Can I use mockups for client work?</h2><p>Add your final licence terms here, including permitted commercial use, restrictions and redistribution rules.</p><h2>Are purchases refundable?</h2><p>Set out your digital-download refund policy here and ensure it is consistent with applicable consumer law.</p><p><strong>Replace these sample answers with your actual policies before launch.</strong></p>' )
	);
	foreach ( $pages as $slug => $data ) {
		$id = exhibi_demo_importer_page( $slug, $data[0], $data[1] );
		if ( is_wp_error( $id ) ) { $errors[] = 'Could not create page ' . $data[0] . ': ' . $id->get_error_message(); }
		elseif ( $id ) { $created['pages'][] = $id; }
	}
	$categories = array(
		array( 'Restaurant & Hospitality', 'restaurant-hospitality', 'Menus, signage and considered scenes for independent places to eat and drink.' ),
		array( 'Coffee & Packaging', 'coffee-packaging', 'Packaging, cups and everyday rituals for coffee brands.' ),
		array( 'Print & Paper', 'print-paper', 'Printed matter, stationery and tactile brand applications.' ),
		array( 'Retail & Lifestyle', 'retail-lifestyle', 'Objects, products and retail scenes with a point of view.' )
	);
	$category_ids = array();
	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( $categories as $category ) {
			$term = get_term_by( 'slug', $category[1], 'product_cat' );
			if ( ! $term ) { $term = wp_insert_term( $category[0], 'product_cat', array( 'slug' => $category[1], 'description' => $category[2] ) ); }
			if ( is_wp_error( $term ) ) { $errors[] = 'Could not create collection ' . $category[0] . ': ' . $term->get_error_message(); }
			else { $category_ids[ $category[1] ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term->term_id; }
		}
	} else { $errors[] = 'WooCommerce is not active. Pages were imported, but collections and products were not. Activate WooCommerce and run the importer again.'; }

	$products = array(
		array( 'Sunday Table Menu Mockup', 'restaurant-hospitality', 'A warm, editorial menu presentation for independent restaurants, wine bars and neighbourhood bistros. This is a demo listing; replace with your own PSD preview and file.', '12.00' ),
		array( 'Neighbourhood Bistro Identity Set', 'restaurant-hospitality', 'A coordinated presentation scene for menus, takeaway pieces and small hospitality touchpoints. Demonstration product only.', '16.00' ),
		array( 'Daily Ritual Coffee Cup Mockup', 'coffee-packaging', 'A clean coffee cup presentation designed for independent coffee shops and contemporary roasters. Demonstration product only.', '10.00' ),
		array( 'Roastery Packaging Collection', 'coffee-packaging', 'A packaging presentation set for coffee bags, labels and supporting brand collateral. Demonstration product only.', '18.00' ),
		array( 'Studio Print & Paper Set', 'print-paper', 'A tactile stationery and printed matter scene for identity systems, editorial work and small studios. Demonstration product only.', '14.00' ),
		array( 'Minimal Business Card Mockup', 'print-paper', 'An understated business card scene for showcasing typography, paper stock and identity details. Demonstration product only.', '8.00' ),
		array( 'Independent Storefront Signage', 'retail-lifestyle', 'A retail-facing signage scene for independent shops and lifestyle brands. Demonstration product only.', '15.00' ),
		array( 'Everyday Objects Collection', 'retail-lifestyle', 'A flexible product presentation scene for small objects, packaging and lifestyle identities. Demonstration product only.', '20.00' )
	);
	if ( class_exists( 'WooCommerce' ) && class_exists( 'WC_Product_Simple' ) ) {
		foreach ( $products as $data ) {
			if ( get_page_by_path( sanitize_title( $data[0] ), OBJECT, 'product' ) ) { continue; }
			$product = new WC_Product_Simple();
			$product->set_name( $data[0] ); $product->set_slug( sanitize_title( $data[0] ) );
			$product->set_status( 'publish' ); $product->set_catalog_visibility( 'visible' );
			$product->set_description( '<p>' . esc_html( $data[2] ) . '</p><p><strong>DEMO LISTING:</strong> Replace this description, add your preview images and attach your actual downloadable files before launch.</p>' );
			$product->set_short_description( 'Demo listing. Replace imagery, files, licence and copy before launch.' );
			$product->set_regular_price( $data[3] ); $product->set_virtual( true ); $product->set_downloadable( false ); $product->set_sold_individually( true );
			if ( isset( $category_ids[ $data[1] ] ) ) { $product->set_category_ids( array( $category_ids[ $data[1] ] ) ); }
			$id = $product->save();
			if ( $id ) { $created['products'][] = $id; } else { $errors[] = 'Could not create product ' . $data[0]; }
		}
	}

	$home = get_page_by_path( 'home', OBJECT, 'page' );
	if ( $home ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', (int) $home->ID ); }
	set_theme_mod( 'exhibi_hero_title', 'Make room for good design.' );
	set_theme_mod( 'exhibi_hero_text', 'Art-directed mockups for brands with a point of view.' );

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menu = wp_get_nav_menu_object( 'Exhibi Main Menu' );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( 'Exhibi Main Menu' );
		if ( ! is_wp_error( $menu_id ) ) {
			$items = array( array( 'Shop all', home_url( '/shop/' ) ), array( 'Restaurant & Hospitality', home_url( '/product-category/restaurant-hospitality/' ) ), array( 'Coffee & Packaging', home_url( '/product-category/coffee-packaging/' ) ), array( 'Print & Paper', home_url( '/product-category/print-paper/' ) ), array( 'Retail & Lifestyle', home_url( '/product-category/retail-lifestyle/' ) ), array( 'About', home_url( '/about/' ) ) );
			foreach ( $items as $item ) { wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $item[0], 'menu-item-url' => $item[1], 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) ); }
			$locations['primary'] = $menu_id;
		}
	} else { $locations['primary'] = (int) $menu->term_id; }
	$footer = wp_get_nav_menu_object( 'Exhibi Footer Menu' );
	if ( ! $footer ) {
		$footer_id = wp_create_nav_menu( 'Exhibi Footer Menu' );
		if ( ! is_wp_error( $footer_id ) ) {
			foreach ( array( 'About' => 'about', 'Contact' => 'contact', 'FAQs' => 'faqs' ) as $label => $slug ) {
				$page = get_page_by_path( $slug, OBJECT, 'page' );
				if ( $page ) { wp_update_nav_menu_item( $footer_id, 0, array( 'menu-item-title' => $label, 'menu-item-object' => 'page', 'menu-item-object-id' => $page->ID, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ); }
			}
			$locations['footer'] = $footer_id;
		}
	} else { $locations['footer'] = (int) $footer->term_id; }
	set_theme_mod( 'nav_menu_locations', $locations );

	return array(
		'message' => sprintf( 'Import complete. Added %1$d pages and %2$d sample products. Existing matching content was skipped.', isset( $created['pages'] ) ? count( $created['pages'] ) : 0, isset( $created['products'] ) ? count( $created['products'] ) : 0 ),
		'errors' => $errors
	);
}
