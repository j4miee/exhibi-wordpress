<?php
/**
 * Exhibi storefront, faithfully adapted from the original React storefront.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
get_header();

$scene_base = 'https://raw.githubusercontent.com/j4miee/watermark-mockup-studio/main/public/scenes/';
$scenes = array(
  array( 'id' => 'can', 'title' => 'Aluminium Can', 'tag' => 'Packaging', 'src' => $scene_base . 'can.jpg', 'x' => 41, 'y' => 57, 'w' => 14 ),
  array( 'id' => 'cards', 'title' => 'Business Cards', 'tag' => 'Stationery', 'src' => $scene_base . 'cards.jpg', 'x' => 50, 'y' => 50, 'w' => 22 ),
  array( 'id' => 'tote', 'title' => 'Canvas Tote', 'tag' => 'Apparel', 'src' => $scene_base . 'tote.jpg', 'x' => 50, 'y' => 55, 'w' => 22 ),
  array( 'id' => 'tee', 'title' => 'Folded Tee', 'tag' => 'Apparel', 'src' => $scene_base . 'tee.jpg', 'x' => 50, 'y' => 45, 'w' => 20 ),
  array( 'id' => 'poster', 'title' => 'Taped Poster', 'tag' => 'Print', 'src' => $scene_base . 'poster.jpg', 'x' => 50, 'y' => 48, 'w' => 30 ),
  array( 'id' => 'cup', 'title' => 'Coffee Cup', 'tag' => 'Packaging', 'src' => $scene_base . 'cup.jpg', 'x' => 50, 'y' => 55, 'w' => 16 ),
);
$collections = array(
  array( 'id' => 'restaurant-hospitality', 'number' => '01', 'title' => 'Restaurant & Hospitality', 'subtitle' => 'Spaces, menus & service rituals', 'description' => 'A visual toolkit for the independent cafés, bars and restaurants shaping their own identity.', 'image' => $scene_base . 'cup.jpg', 'slug' => 'restaurant-hospitality' ),
  array( 'id' => 'coffee-packaging', 'number' => '02', 'title' => 'Coffee & Packaging', 'subtitle' => 'The everyday objects of a brand', 'description' => 'Cups, labels and packaging scenes made for the daily rituals around good food and drink.', 'image' => $scene_base . 'can.jpg', 'slug' => 'coffee-packaging' ),
  array( 'id' => 'print-paper', 'number' => '03', 'title' => 'Print & Paper', 'subtitle' => 'A study in printed matter', 'description' => 'Tactile compositions for identities that live on paper, from menus to posters and stationery.', 'image' => $scene_base . 'poster.jpg', 'slug' => 'print-paper' ),
  array( 'id' => 'retail-lifestyle', 'number' => '04', 'title' => 'Retail & Lifestyle', 'subtitle' => 'Objects, apparel & independent labels', 'description' => 'Relaxed, considered scenes for products and brands with a distinct point of view.', 'image' => $scene_base . 'tote.jpg', 'slug' => 'retail-lifestyle' ),
);
$products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) : array();
$categories = array( 'All', 'Packaging', 'Stationery', 'Apparel', 'Print' );
?>
<section id="top" class="hero-section">
  <div class="hero-image-grid" aria-hidden="true">
    <img src="<?php echo esc_url( $scene_base . 'cup.jpg' ); ?>" alt="" fetchpriority="high">
    <img src="<?php echo esc_url( $scene_base . 'cards.jpg' ); ?>" alt="">
    <img src="<?php echo esc_url( $scene_base . 'poster.jpg' ); ?>" alt="" loading="lazy">
  </div>
  <div class="hero-shade" aria-hidden="true"></div><div class="hero-orbit" aria-hidden="true"></div>
  <p class="hero-eyebrow fade-up">Art-directed PSD mockups · Free and premium</p>
  <h1 class="hero-title"><?php
    $words = explode( ' ', 'Mockups with a point of view.' );
    foreach ( $words as $index => $word ) {
      echo '<span class="word-reveal" style="animation-delay:' . esc_attr( 0.15 + ( $index * 0.09 ) ) . 's">';
      if ( 'point' === $word ) {
        echo '<span class="hero-inline-image"><img src="' . esc_url( $scene_base . 'can.jpg' ) . '" alt=""></span> <em>point</em>';
      } else {
        echo esc_html( $word );
      }
      echo '</span> ';
    }
  ?></h1>
  <div class="hero-bottom fade-up"><p>Distinctive scenes. Considered light. Layered PSDs made for designers and creative studios.</p><a class="hero-cta" href="#collections">Explore the catalogue <span>↗</span></a></div>
  <span class="hero-footer-note">Independent mockup studio · Est. 2026</span>
  <a href="#collections" class="hero-scroll">Scroll to explore ↓</a>
</section>

<section class="intro-section"><p class="scroll-intro"><em>Exhibi</em> <?php
  $intro = explode( ' ', 'is a mockup studio for designers who care how their work is seen. Every scene is built around considered composition, tactile surfaces and deliberate light — giving your identity room to do the talking. Layered PSDs are made to fit into a real creative workflow.' );
  foreach ( $intro as $word ) echo '<span class="scroll-word">' . esc_html( $word ) . ' </span>';
?></p></section>

<section id="collections" class="collections-section">
  <div class="section-intro reveal"><div><p class="section-kicker">Curated worlds / 01</p><h2>Explore the collections<span class="serif-dot">.</span></h2></div><p>A considered edit of scenes, grouped by mood, material and the worlds they belong to.</p></div>
  <div class="collection-grid">
    <?php foreach ( $collections as $index => $collection ) :
      $collection_term = get_term_by( 'slug', $collection['slug'], 'product_cat' );
      $collection_url = $collection_term && ! is_wp_error( $collection_term ) ? get_term_link( $collection_term ) : ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) );
      $collection_count = $collection_term && ! is_wp_error( $collection_term ) ? (int) $collection_term->count : 0;
      $collection_description = $collection_term && ! is_wp_error( $collection_term ) && $collection_term->description ? $collection_term->description : $collection['description'];
      ?>
      <a class="collection-card reveal" href="<?php echo esc_url( $collection_url ); ?>">
        <div class="collection-image"><img src="<?php echo esc_url( $collection['image'] ); ?>" alt="<?php echo esc_attr( $collection['title'] ); ?>" loading="lazy"><span class="collection-number"><?php echo esc_html( $collection['number'] ); ?> / COLLECTION</span><span class="collection-arrow">↗</span></div>
        <div class="collection-meta"><div><h3><?php echo esc_html( $collection['title'] ); ?></h3><p><?php echo esc_html( $collection['subtitle'] ); ?></p></div><span class="scene-count"><?php echo esc_html( $collection_count ); ?> scenes</span></div>
        <p class="collection-description"><?php echo esc_html( $collection_description ); ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section id="themes" class="themes-section">
  <div class="section-intro reveal"><div><p class="section-kicker">Browse by feeling / 02</p><h2>Find your direction<span class="serif-dot">.</span></h2></div><p>Start with a category, or follow a visual thread through the collection.</p></div>
  <div class="theme-grid">
    <button class="theme-tile" data-theme-filter="hospitality"><span class="theme-index">01 / THEME</span><strong>Hospitality</strong><small>Cafés, bars & restaurants</small><span class="theme-arrow">↗</span></button>
    <button class="theme-tile" data-theme-filter="print"><span class="theme-index">02 / THEME</span><strong>Print culture</strong><small>Posters, menus & paper</small><span class="theme-arrow">↗</span></button>
    <button class="theme-tile" data-theme-filter="apparel"><span class="theme-index">03 / THEME</span><strong>Lifestyle</strong><small>Objects, apparel & retail</small><span class="theme-arrow">↗</span></button>
    <button class="theme-tile" data-theme-filter="free"><span class="theme-index">04 / THEME</span><strong>Free resources</strong><small>A starting point, on us</small><span class="theme-arrow">↗</span></button>
  </div>
</section>

<section id="catalogue" class="catalogue-section">
  <div class="catalogue-heading reveal"><div><p class="section-kicker">The full edit / 03</p><h2>The mockup library<span class="serif-dot">.</span></h2></div><p>6000 × 6000 px · PSD format</p></div>
  <div class="catalogue-controls"><div class="filter-list" role="group" aria-label="Filter mockups"><?php foreach ( $categories as $category ) : ?><button class="filter-pill <?php echo 'All' === $category ? 'is-active' : ''; ?>" data-category-filter="<?php echo esc_attr( strtolower( $category ) ); ?>"><?php echo esc_html( $category ); ?></button><?php endforeach; ?></div><button class="clear-filters" type="button" hidden>Clear filters ×</button></div>
  <div class="theme-chips"><?php foreach ( array( 'Hospitality', 'Print culture', 'Lifestyle', 'Free resources' ) as $theme ) : ?><button class="theme-chip" data-theme-chip="<?php echo esc_attr( strtolower( $theme ) ); ?>"><?php echo esc_html( $theme ); ?></button><?php endforeach; ?></div>
  <?php if ( $products ) : ?>
    <div class="product-grid" id="exhibi-product-grid">
      <?php foreach ( $products as $index => $product ) :
        $product_id = $product->get_id();
        $terms = get_the_terms( $product_id, 'product_cat' );
        $tags = get_the_terms( $product_id, 'product_tag' );
        $labels = array();
        if ( $terms && ! is_wp_error( $terms ) ) foreach ( $terms as $term ) $labels[] = strtolower( $term->name );
        if ( $tags && ! is_wp_error( $tags ) ) foreach ( $tags as $tag ) $labels[] = strtolower( $tag->name );
        $fallback = $scenes[ $index % count( $scenes ) ]['src'];
        $image = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'large' ) : $fallback;
        $is_free = (float) $product->get_price() <= 0;
        ?>
        <article class="product-card" data-product-tags="<?php echo esc_attr( implode( '|', $labels ) ); ?>" data-product-free="<?php echo $is_free ? '1' : '0'; ?>">
          <a class="product-image-link" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><div class="product-image"><img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?> art-directed PSD mockup" loading="lazy"><span class="product-tag"><?php echo esc_html( $labels ? ucwords( $labels[0] ) : 'Mockup' ); ?></span><span class="catalogue-view">View mockup ↗</span></div></a>
          <div class="product-meta"><h3><?php echo esc_html( sprintf( '%02d', $index + 1 ) . ' / ' . $product->get_name() ); ?></h3><span class="product-price"><?php echo $is_free ? '<em>Free</em>' : wp_kses_post( $product->get_price_html() ); ?></span></div>
          <p class="product-description"><?php echo esc_html( wp_trim_words( $product->get_short_description() ? $product->get_short_description() : $product->get_description(), 22 ) ); ?></p>
          <p class="product-spec">6000 × 6000 px <span>·</span> Layered PSD</p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="catalogue-count">Showing <span id="visible-count"><?php echo esc_html( count( $products ) ); ?></span> of <?php echo esc_html( count( $products ) ); ?> scenes. New scenes will be added to the collection.</p>
  <?php else : ?>
    <div class="catalogue-empty"><p>Your mockup library will appear here once products are added in WooCommerce.</p></div>
  <?php endif; ?>
</section>

<section id="studio" class="studio-section">
  <div class="studio-heading reveal"><div><p class="section-kicker">Browser tool · Preview only</p><h2>Put your identity in the scene.</h2></div><p>Upload a logo, choose a scene and test the scale. The preview is a quick visual guide; the downloadable product is intended to provide the layered Photoshop workflow.</p></div>
  <div class="studio-grid">
    <div class="studio-canvas" id="studio-canvas" oncontextmenu="return false;">
      <img class="studio-background" id="studio-background" src="<?php echo esc_url( $scene_base . 'can.jpg' ); ?>" alt="Mockup preview">
      <img class="studio-logo" id="studio-logo" alt="Uploaded logo preview" hidden>
      <div class="studio-watermark" aria-hidden="true"><?php for ( $i = 0; $i < 14; $i++ ) : ?><span>EXHIBI · PREVIEW　 EXHIBI · PREVIEW　 EXHIBI · PREVIEW</span><?php endfor; ?></div>
      <button type="button" class="studio-add-logo" id="studio-add-logo">Add your logo ↗</button>
      <span class="studio-watermark-label">Watermarked preview</span>
    </div>
    <div class="studio-controls">
      <div><p class="control-kicker">01 — Your artwork</p><input id="studio-file" type="file" accept="image/png,image/svg+xml,image/jpeg" hidden><button type="button" class="upload-control" id="studio-upload">Choose a logo file <small>PNG, SVG or JPEG · transparent PNG recommended</small></button><button type="button" class="remove-logo" id="studio-remove" hidden>Remove artwork</button></div>
      <div><p class="control-kicker">02 — Choose a scene</p><div class="scene-picker"><?php foreach ( $scenes as $index => $scene ) : ?><button type="button" class="scene-option <?php echo 0 === $index ? 'is-selected' : ''; ?>" data-scene="<?php echo esc_attr( wp_json_encode( $scene ) ); ?>" aria-label="<?php echo esc_attr( $scene['title'] ); ?>"><img src="<?php echo esc_url( $scene['src'] ); ?>" alt="" loading="lazy"></button><?php endforeach; ?></div><p class="selected-scene" id="selected-scene">Selected: Aluminium Can</p></div>
      <div><div class="range-label"><label for="logo-scale">03 — Logo size</label><span id="scale-value">100%</span></div><input id="logo-scale" type="range" min="0.5" max="1.8" step="0.05" value="1"></div>
      <div><div class="range-label"><label for="logo-opacity">04 — Artwork opacity</label><span id="opacity-value">82%</span></div><input id="logo-opacity" type="range" min="25" max="100" step="1" value="82"></div>
      <div class="studio-export"><button type="button" id="studio-export" disabled>Export watermarked JPG preview</button><p>This browser tool exports a flattened, watermarked JPG for concept review. It is not the layered PSD download.</p></div>
    </div>
  </div>
</section>

<section id="licence" class="licence-section">
  <div class="licence-heading"><p class="section-kicker">Simple usage terms</p><h2>Made to be used<span class="serif-dot">.</span></h2></div>
  <div class="licence-grid">
    <div><h3>Free</h3><p>Personal and commercial use. Credit appreciated, never required.</p></div>
    <div><h3>Premium</h3><p>Unlimited client projects. One seat per licence.</p></div>
    <div><h3>Studio</h3><p>Up to 10 seats and every future scene. £240 / year.</p></div>
  </div>
  <p class="licence-disclaimer">Licence terms shown here are a summary. Make sure the full terms are available alongside each product before taking payment.</p>
</section>
<?php get_footer(); ?>
