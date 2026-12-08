<?php
/**
 * Editorial collection archive for WooCommerce product categories. WordPress resolves this template at the theme root.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
get_header();
$term = get_queried_object();
$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
$description = term_description( $term->term_id, 'product_cat' );
$scene_fallbacks = array(
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/cup.jpg',
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/poster.jpg',
	'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/cards.jpg',
);
$collection_image = $thumbnail_id ? wp_get_attachment_image_url( $thumbnail_id, 'full' ) : $scene_fallbacks[ absint( $term->term_id ) % count( $scene_fallbacks ) ];
$ordering_args = function_exists( 'WC' ) && WC()->query ? WC()->query->get_catalog_ordering_args() : array();
$product_query = new WP_Query( array_merge( array(
	'post_type' => 'product',
	'post_status' => 'publish',
	'posts_per_page' => 24,
	'paged' => max( 1, get_query_var( 'paged' ) ),
	'tax_query' => array( array(
		'taxonomy' => 'product_cat',
		'field' => 'term_id',
		'terms' => $term->term_id,
	) ), $ordering_args ) );
?>
<section class="collection-archive">
	<div class="collection-archive-hero">
		<div class="collection-archive-copy">
			<p class="section-kicker">The Exhibi edit / Collection</p>
			<h1><?php echo esc_html( $term->name ); ?><span class="serif-dot">.</span></h1>
			<?php if ( $description ) : ?><div class="collection-archive-description"><?php echo wp_kses_post( $description ); ?></div><?php else : ?><p class="collection-archive-description">A considered selection of mockups, gathered around a shared material, mood and way of seeing.</p><?php endif; ?>
			<p class="collection-archive-count"><?php echo esc_html( $product_query->found_posts ); ?> <?php echo 1 === $product_query->found_posts ? 'scene' : 'scenes'; ?> in this collection</p>
		</div>
		<div class="collection-archive-image"><img src="<?php echo esc_url( $collection_image ); ?>" alt="<?php echo esc_attr( $term->name ); ?> collection" fetchpriority="high"></div>
	</div>
	<div class="collection-archive-intro"><p>01 / THE COLLECTION</p><div><h2>One visual language.<br><em>Many ways to use it.</em></h2><p>Explore the scenes individually, or build a cohesive visual world by bringing several pieces from this edit together. Each product page outlines its format, contents and usage permissions before you buy.</p></div></div>
	<div class="collection-archive-products">
		<div class="collection-archive-toolbar"><div><p class="section-kicker">Browse the edit / 02</p><h2>Available scenes<span class="serif-dot">.</span></h2></div><?php woocommerce_catalog_ordering(); ?></div>
		<?php if ( $product_query->have_posts() ) : ?>
			<div class="product-grid collection-product-grid">
				<?php while ( $product_query->have_posts() ) : $product_query->the_post(); global $product; ?>
					<article class="product-card">
						<a class="product-image-link" href="<?php the_permalink(); ?>">
							<div class="product-image">
								<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); else : ?><img src="<?php echo esc_url( $scene_fallbacks[ absint( get_the_ID() ) % count( $scene_fallbacks ) ] ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy"><?php endif; ?>
								<span class="catalogue-view">View mockup ↗</span>
							</div>
						</a>
						<div class="product-meta"><h3><?php the_title(); ?></h3><span class="product-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
						<p class="product-description"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						<p class="product-spec">Layered source files <span>·</span> Digital download</p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			$big = 999999999;
			echo '<nav class="collection-pagination" aria-label="Collection pages">' . wp_kses_post( paginate_links( array(
				'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
				'format' => '?paged=%#%',
				'current' => max( 1, get_query_var( 'paged' ) ),
				'total' => $product_query->max_num_pages,
			) ) ) . '</nav>';
			?>
		<?php else : ?>
			<div class="catalogue-empty"><p>This collection is being prepared. Check back soon for the first scenes.</p></div>
		<?php endif; wp_reset_postdata(); ?>
	</div>
	<section class="collection-licence-strip"><p class="section-kicker">A note on usage / 03</p><div><h2>Choose your licence<br><em>before you publish.</em></h2><p>Portfolio use and commercial use are different. Every mockup has a clear usage guide so you can select the right permission for the project, client and campaign.</p><a href="<?php echo esc_url( home_url( '/licensing/' ) ); ?>">Explore Exhibi licensing ↗</a></div></section>
</section>
<?php get_footer(); ?>
