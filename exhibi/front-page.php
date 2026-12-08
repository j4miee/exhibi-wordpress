<?php
/**
 * Homepage template.
 *
 * @package Exhibi
 */
get_header();
$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$hero_image = get_theme_mod( 'exhibi_hero_image', '' );
$hero_title = get_theme_mod( 'exhibi_hero_title', 'Make room for good design.' );
$hero_text  = get_theme_mod( 'exhibi_hero_text', 'Art-directed mockups for brands with a point of view.' );
?>
<section class="hero-section">
	<div class="hero-copy">
		<p class="eyebrow">The independent mockup library</p>
		<h1><?php echo esc_html( $hero_title ); ?></h1>
		<p class="hero-intro"><?php echo esc_html( $hero_text ); ?></p>
		<a class="button button-dark" href="<?php echo esc_url( $shop_url ); ?>">Explore the collection <span aria-hidden="true">↗</span></a>
		<div class="hero-note"><span class="note-line"></span><span>Made for brands, studios<br>and the people behind them.</span></div>
	</div>
	<div class="hero-visual <?php echo $hero_image ? 'has-hero-image' : ''; ?>">
		<?php if ( $hero_image ) : ?>
			<img src="<?php echo esc_url( $hero_image ); ?>" alt="Exhibi mockup collection" fetchpriority="high">
		<?php else : ?>
			<div class="hero-art hero-art-one"><span>GOOD<br>THINGS<br>TAKE SHAPE.</span><small>EXHIBI / 001</small></div>
			<div class="hero-art hero-art-two"><span class="hero-art-label">A considered collection<br>of everyday objects</span><span class="hero-art-stamp">e.</span></div>
		<?php endif; ?>
		<span class="visual-caption">A little more character. A lot more possibility.</span>
	</div>
</section>

<section class="ticker" aria-label="Exhibi values"><div class="ticker-track"><span>Considered details</span><i>✳</i><span>Independent creativity</span><i>✳</i><span>Made to be customised</span><i>✳</i><span>Considered details</span><i>✳</i><span>Independent creativity</span><i>✳</i></div></section>

<section class="section-block collection-section">
	<div class="section-heading"><div><p class="eyebrow">Find your starting point</p><h2>Made for the way<br>you make things.</h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">View all mockups <span>↗</span></a></div>
	<div class="category-grid">
		<?php
		$categories = array(
			array( 'title' => 'Restaurant & hospitality', 'slug' => 'restaurant-hospitality', 'number' => '01', 'class' => 'category-warm', 'desc' => 'Spaces, menus and moments' ),
			array( 'title' => 'Coffee & packaging', 'slug' => 'coffee-packaging', 'number' => '02', 'class' => 'category-coffee', 'desc' => 'For the daily ritual' ),
			array( 'title' => 'Print & paper', 'slug' => 'print-paper', 'number' => '03', 'class' => 'category-paper', 'desc' => 'Something worth holding' ),
			array( 'title' => 'Retail & lifestyle', 'slug' => 'retail-lifestyle', 'number' => '04', 'class' => 'category-retail', 'desc' => 'Objects with a point of view' ),
		);
		foreach ( $categories as $category ) :
			$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $category['slug'], 'product_cat' ) : false;
			$url = $term && ! is_wp_error( $term ) ? get_term_link( $term ) : $shop_url;
			?>
			<a class="category-card <?php echo esc_attr( $category['class'] ); ?>" href="<?php echo esc_url( $url ); ?>">
				<span class="category-number"><?php echo esc_html( $category['number'] ); ?></span>
				<span class="category-graphic" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="category-card-bottom"><span><strong><?php echo esc_html( $category['title'] ); ?></strong><small><?php echo esc_html( $category['desc'] ); ?></small></span><span class="category-arrow">↗</span></span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="section-block featured-section">
	<div class="section-heading"><div><p class="eyebrow">A few good places to start</p><h2>Fresh from the studio.</h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">Shop all <span>↗</span></a></div>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<?php
		echo do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC" visibility="visible"]' );
		?>
	<?php else : ?>
		<div class="product-empty-state"><p>Products will appear here once WooCommerce is connected.</p><span>THE EXHIBI COLLECTION</span></div>
	<?php endif; ?>
</section>

<section class="statement-section">
	<div class="statement-mark">e.</div><p class="eyebrow">A better backdrop for good ideas</p><h2>Not just a mockup.<br><em>A starting point.</em></h2><a class="button button-light" href="<?php echo esc_url( $shop_url ); ?>">Find your next idea <span>↗</span></a>
</section>

<section class="section-block newsletter-section">
	<div><p class="eyebrow">A note from the studio</p><h2>Good things,<br>occasionally.</h2></div>
	<div><p>New mockups, fresh inspiration and the odd studio update. No noise.</p>
		<?php if ( shortcode_exists( 'newsletter_form' ) ) : echo do_shortcode( '[newsletter_form]' ); else : ?>
		<form class="newsletter-placeholder" action="#" method="get"><label class="screen-reader-text" for="newsletter-email">Email address</label><input id="newsletter-email" type="email" placeholder="Your email address" disabled><button type="button" disabled>Coming soon ↗</button></form>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
