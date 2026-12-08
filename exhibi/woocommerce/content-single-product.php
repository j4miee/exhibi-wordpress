<?php
/**
 * Exhibi product detail page, inspired by editorial digital-mockup storefronts.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product ) { return; }

$product_id = $product->get_id();
$gallery_ids = $product->get_gallery_image_ids();
$featured_id = $product->get_image_id();
$images = array();
if ( $featured_id ) { $images[] = $featured_id; }
foreach ( $gallery_ids as $gallery_id ) {
	if ( $gallery_id !== $featured_id ) { $images[] = $gallery_id; }
}
$subtitle = get_post_meta( $product_id, 'exhibi_product_subtitle', true );
$dimensions = get_post_meta( $product_id, 'exhibi_dimensions', true );
$file_format = get_post_meta( $product_id, 'exhibi_file_format', true );
$software = get_post_meta( $product_id, 'exhibi_software', true );
$contents = get_post_meta( $product_id, 'exhibi_contents', true );
$license_note = get_post_meta( $product_id, 'exhibi_license_note', true );
$visual_campaign = get_post_meta( $product_id, 'exhibi_visual_campaign', true );
$files_included = get_post_meta( $product_id, 'exhibi_files_included', true );
$file_size = get_post_meta( $product_id, 'exhibi_file_size', true );
$image_size = get_post_meta( $product_id, 'exhibi_image_size', true );
$included_ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $product_id, 'exhibi_included_products', true ) ) ) );
$categories = get_the_terms( $product_id, 'product_cat' );
$category = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0] : null;
$category_name = $category ? $category->name : 'Mockup';
$category_url = $category ? get_term_link( $category ) : '';
$included_products = $included_ids ? wc_get_products( array( 'include' => $included_ids, 'limit' => count( $included_ids ), 'status' => 'publish' ) ) : array();
?>
<article class="exhibi-product-page">
	<div class="product-breadcrumb"><?php woocommerce_breadcrumb(); ?></div>
	<div class="exhibi-product-layout">
		<div class="exhibi-product-gallery">
			<?php if ( $images ) : ?>
				<?php foreach ( $images as $index => $image_id ) :
					$image_full = wp_get_attachment_image_url( $image_id, 'full' );
					?>
					<figure class="exhibi-gallery-frame <?php echo 0 === $index ? 'is-primary' : ''; ?>">
						<a href="<?php echo esc_url( $image_full ); ?>" class="exhibi-gallery-image" data-fancybox="exhibi-product-gallery">
							<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'alt' => esc_attr( $product->get_name() . ' mockup preview' ), 'loading' => 0 === $index ? 'eager' : 'lazy' ) ); ?>
						</a>
						<?php if ( 0 === $index ) : ?><span class="gallery-index"><?php echo esc_html( sprintf( '%02d', 1 ) . ' / ' . sprintf( '%02d', count( $images ) ) ); ?></span><?php endif; ?>
					</figure>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="exhibi-gallery-empty"><span>PREVIEW IMAGES</span><p>Add product photography to build the gallery.</p></div>
			<?php endif; ?>
		</div>

		<aside class="exhibi-product-purchase">
			<p class="product-overline"><?php if ( $category_url && ! is_wp_error( $category_url ) ) : ?><a href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $category_name ); ?></a><?php else : echo esc_html( $category_name ); endif; ?> <span>·</span> EXHIBI MOCKUP</p>
			<h1 class="product-title"><?php the_title(); ?></h1>
			<?php if ( $subtitle ) : ?><p class="product-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php endif; ?>
			<div class="product-price-large"><?php woocommerce_template_single_price(); ?></div>
			<div class="product-intro-copy"><?php woocommerce_template_single_excerpt(); ?></div>
			<div class="product-cart-form">
				<?php woocommerce_template_single_add_to_cart(); ?>
			</div>
			<div class="product-assurances">
				<span><i>01</i> Instant digital delivery after payment</span>
				<span><i>02</i> Layered Photoshop files, as specified</span>
				<span><i>03</i> Licence details shown before checkout</span>
			</div>
			<?php if ( $license_note ) : ?><div class="product-license-note"><strong>Licence information</strong><p><?php echo esc_html( $license_note ); ?></p></div><?php endif; ?>
			<a class="product-license-link" href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Read the licence guide ↗</a>
			<?php if ( $visual_campaign ) : ?><p class="product-credit">VISUAL CAMPAIGN <strong><?php echo esc_html( $visual_campaign ); ?></strong></p><?php endif; ?>
		</aside>
	</div>

	<section class="product-detail-band">
		<div class="product-detail-heading"><p class="section-kicker">Product information / 01</p><h2>Everything<br><em>in its place.</em></h2></div>
		<div class="product-spec-grid product-spec-grid-six">
			<?php if ( $files_included ) : ?><div><span>FILES INCLUDED</span><strong><?php echo esc_html( $files_included ); ?></strong></div><?php endif; ?>
			<?php if ( $file_size ) : ?><div><span>FILE SIZE</span><strong><?php echo esc_html( $file_size ); ?></strong></div><?php endif; ?>
			<?php if ( $file_format ) : ?><div><span>FILE FORMAT</span><strong><?php echo esc_html( $file_format ); ?></strong></div><?php endif; ?>
			<?php if ( $image_size || $dimensions ) : ?><div><span>IMAGE SIZE</span><strong><?php echo esc_html( $image_size ? $image_size : $dimensions ); ?></strong></div><?php endif; ?>
			<?php if ( $software ) : ?><div><span>SOFTWARE</span><strong><?php echo esc_html( $software ); ?></strong></div><?php endif; ?>
			<div><span>DELIVERY</span><strong><?php echo $product->is_downloadable() ? 'Instant digital download' : 'Digital product'; ?></strong></div>
		</div>
		<div class="product-detail-columns">
			<div><p class="section-kicker">The collection</p><h3>Made for the bigger picture.</h3><div class="product-long-description"><?php the_content(); ?></div></div>
			<div class="product-included"><p class="section-kicker">Inside the download</p><h3>Files included</h3>
				<?php if ( $contents ) : ?>
					<ul><?php foreach ( preg_split( '/\r\n|\r|\n/', $contents ) as $item ) : if ( trim( $item ) ) : ?><li><?php echo esc_html( trim( $item ) ); ?></li><?php endif; endforeach; ?></ul>
				<?php elseif ( $product->is_downloadable() ) : ?>
					<ul><li>Layered mockup source file</li><li>Product-specific file information</li><li>Usage and licence information</li></ul>
				<?php else : ?>
					<p>File contents will be confirmed before this product is published.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="product-licence-panel">
		<div><p class="section-kicker">Usage / 02</p><h2>Choose the right<br><em>permission.</em></h2><p>Choose a licence that reflects how and where your finished artwork will be used. The original mockup source file remains protected and may not be redistributed.</p><a href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Compare licence options ↗</a></div>
		<div class="licence-mini-grid">
			<div><span>01</span><h3>Portfolio</h3><p>For personal projects, portfolios and creative presentations.</p></div>
			<div><span>02</span><h3>Commercial</h3><p>For approved client-facing and brand applications.</p></div>
			<div><span>03</span><h3>Extended</h3><p>For broader usage beyond the standard commercial scope.</p></div>
		</div>
	</section>

	<?php if ( $included_products ) : ?>
	<section class="included-products-section">
		<div class="section-intro"><div><p class="section-kicker">Included in this collection / 03</p><h2>The full set<span class="serif-dot">.</span></h2></div><p><?php echo esc_html( count( $included_products ) ); ?> individual mockups included with this collection.</p></div>
		<div class="included-products-grid">
			<?php foreach ( $included_products as $included ) : ?>
				<a class="included-product-card" href="<?php echo esc_url( get_permalink( $included->get_id() ) ); ?>">
					<div><?php echo $included->get_image( 'large' ); ?></div><span><?php echo esc_html( $included->get_name() ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>
</article>
<?php
$related_ids = wc_get_related_products( $product_id, 3 );
if ( $related_ids ) :
	$related_products = wc_get_products( array( 'include' => $related_ids, 'limit' => 3, 'status' => 'publish' ) );
	?>
	<section class="related-work-section">
		<div class="section-intro"><div><p class="section-kicker">Continue exploring / 04</p><h2>More from the studio<span class="serif-dot">.</span></h2></div><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">View all mockups ↗</a></div>
		<div class="related-work-grid">
			<?php foreach ( $related_products as $related ) : ?>
				<a class="related-work-card" href="<?php echo esc_url( get_permalink( $related->get_id() ) ); ?>">
					<div><?php echo $related->get_image( 'large' ); ?></div>
					<span><?php echo esc_html( $related->get_name() ); ?></span>
					<strong><?php echo wp_kses_post( $related->get_price_html() ); ?></strong>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
