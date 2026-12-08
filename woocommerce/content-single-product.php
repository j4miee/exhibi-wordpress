<?php
/**
 * Editorial single-product layout for Exhibi.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	$product = wc_get_product( get_the_ID() );
}
if ( ! $product ) {
	return;
}
$product_id = $product->get_id();
$gallery_ids = $product->get_gallery_image_ids();
$featured_id = $product->get_image_id();
$images = array();
if ( $featured_id ) {
	$images[] = $featured_id;
}
foreach ( $gallery_ids as $gallery_id ) {
	if ( $gallery_id !== $featured_id ) {
		$images[] = $gallery_id;
	}
}
$fallback_scenes = array(
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/cup.jpg',
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/cards.jpg',
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/poster.jpg',
);
$subtitle = get_post_meta( $product_id, 'exhibi_product_subtitle', true );
$dimensions = get_post_meta( $product_id, 'exhibi_dimensions', true );
$file_format = get_post_meta( $product_id, 'exhibi_file_format', true );
$software = get_post_meta( $product_id, 'exhibi_software', true );
$contents = get_post_meta( $product_id, 'exhibi_contents', true );
$license_note = get_post_meta( $product_id, 'exhibi_license_note', true );
$categories = get_the_terms( $product_id, 'product_cat' );
$category_name = ( $categories && ! is_wp_error( $categories ) ) ? $categories[0]->name : 'Mockup';
?>
<article class="exhibi-product-page">
	<div class="product-breadcrumb"><?php woocommerce_breadcrumb(); ?></div>
	<div class="exhibi-product-layout">
		<div class="exhibi-product-gallery">
			<?php if ( $images ) : ?>
				<?php foreach ( $images as $index => $image_id ) : ?>
					<figure class="exhibi-gallery-frame <?php echo 0 === $index ? 'is-primary' : ''; ?>">
						<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'alt' => esc_attr( $product->get_name() . ' mockup preview' ), 'loading' => 0 === $index ? 'eager' : 'lazy' ) ); ?>
						<?php if ( 0 === $index ) : ?><span class="gallery-index">01 / <?php echo esc_html( sprintf( '%02d', count( $images ) ) ); ?></span><?php endif; ?>
					</figure>
				<?php endforeach; ?>
			<?php else : ?>
				<?php foreach ( $fallback_scenes as $index => $scene ) : ?>
					<figure class="exhibi-gallery-frame <?php echo 0 === $index ? 'is-primary' : ''; ?>">
						<img src="<?php echo esc_url( $scene ); ?>" alt="<?php echo esc_attr( $product->get_name() . ' placeholder scene' ); ?>" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>">
						<?php if ( 0 === $index ) : ?><span class="gallery-index">PREVIEW / PLACEHOLDER IMAGE</span><?php endif; ?>
					</figure>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<aside class="exhibi-product-purchase">
			<p class="product-overline"><?php echo esc_html( strtoupper( $category_name ) ); ?> <span>·</span> DIGITAL MOCKUP</p>
			<h1 class="product-title"><?php the_title(); ?></h1>
			<?php if ( $subtitle ) : ?><p class="product-subtitle"><?php echo esc_html( $subtitle ); ?></p><?php else : ?><p class="product-subtitle">A considered scene for bringing your next identity into context.</p><?php endif; ?>
			<div class="product-rating"><?php woocommerce_template_single_rating(); ?></div>
			<div class="product-price-large"><?php woocommerce_template_single_price(); ?></div>
			<div class="product-intro-copy"><?php woocommerce_template_single_excerpt(); ?></div>
			<div class="product-cart-form"><?php woocommerce_template_single_add_to_cart(); ?></div>
			<div class="product-assurances">
				<span>↳ Instant digital delivery after payment</span>
				<span>↳ Layered source files, where specified</span>
				<span>↳ Clear usage terms before checkout</span>
			</div>
			<?php if ( $license_note ) : ?><div class="product-license-note"><strong>Licence note</strong><p><?php echo esc_html( $license_note ); ?></p></div><?php endif; ?>
			<a class="product-license-link" href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Understand which licence you need ↗</a>
		</aside>
	</div>

	<section class="product-detail-band">
		<div class="product-detail-heading"><p class="section-kicker">Inside the file / 01</p><h2>Made to work<br><em>beautifully.</em></h2></div>
		<div class="product-spec-grid">
			<div><span>FORMAT</span><strong><?php echo esc_html( $file_format ? $file_format : ( $product->is_downloadable() ? 'Digital download' : 'Product details' ) ); ?></strong></div>
			<div><span>DIMENSIONS</span><strong><?php echo esc_html( $dimensions ? $dimensions : 'See product preview' ); ?></strong></div>
			<div><span>COMPATIBILITY</span><strong><?php echo esc_html( $software ? $software : 'Details supplied with the download' ); ?></strong></div>
			<div><span>DELIVERY</span><strong><?php echo $product->is_downloadable() ? 'Instant digital download' : 'Digital product'; ?></strong></div>
		</div>
		<div class="product-detail-columns">
			<div><p class="section-kicker">The details</p><h3>Designed for the final 10%.</h3><div class="product-long-description"><?php the_content(); ?></div></div>
			<div class="product-included"><p class="section-kicker">What you receive</p><h3>In the download</h3>
				<?php if ( $contents ) : ?>
					<ul><?php foreach ( preg_split( '/\r\n|\r|\n/', $contents ) as $item ) : if ( trim( $item ) ) : ?><li><?php echo esc_html( trim( $item ) ); ?></li><?php endif; endforeach; ?></ul>
				<?php elseif ( $product->is_downloadable() ) : ?>
					<ul><li>Downloadable product file</li><li>Product-specific file information</li><li>Usage guide and licence details</li></ul>
				<?php else : ?>
					<p>Product contents will be confirmed in the product description.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="product-licence-panel">
		<div><p class="section-kicker">Use it with confidence / 02</p><h2>Good work deserves<br><em>clear permissions.</em></h2><p>Choose the licence that reflects where your finished design will appear. The mockup source file itself always remains protected.</p><a href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Read the full licence guide ↗</a></div>
		<div class="licence-mini-grid">
			<div><span>01</span><h3>Portfolio</h3><p>Present work, pitch ideas and show your own creative practice.</p></div>
			<div><span>02</span><h3>Commercial</h3><p>Use approved flattened outputs for a client or brand project.</p></div>
			<div><span>03</span><h3>Extended</h3><p>For broader campaigns or usage beyond the standard commercial scope, get in touch.</p></div>
		</div>
	</section>
</article>
<?php
// Related work keeps visitors moving through the catalogue.
$related_ids = wc_get_related_products( $product_id, 3 );
if ( $related_ids ) :
	$related_products = wc_get_products( array( 'include' => $related_ids, 'limit' => 3, 'status' => 'publish' ) );
	?>
	<section class="related-work-section">
		<div class="section-intro"><div><p class="section-kicker">Continue exploring / 03</p><h2>More from the studio<span class="serif-dot">.</span></h2></div><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">View all mockups ↗</a></div>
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
