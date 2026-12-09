<?php
/**
 * Exhibi storefront, faithfully adapted from the original React storefront.
 *
 * @package Exhibi
 */
defined( 'ABSPATH' ) || exit;
get_header();

$scene_base = '';
$scenes = array(
  array( 'id' => 'can', 'title' => 'Aluminium Can', 'tag' => 'Packaging', 'src' => exhibi_scene_image_url( 'can.jpg' ), 'x' => 41, 'y' => 57, 'w' => 14 ),
  array( 'id' => 'cards', 'title' => 'Business Cards', 'tag' => 'Stationery', 'src' => exhibi_scene_image_url( 'cards.jpg' ), 'x' => 50, 'y' => 50, 'w' => 22 ),
  array( 'id' => 'tote', 'title' => 'Canvas Tote', 'tag' => 'Apparel', 'src' => exhibi_scene_image_url( 'tote.jpg' ), 'x' => 50, 'y' => 55, 'w' => 22 ),
  array( 'id' => 'tee', 'title' => 'Folded Tee', 'tag' => 'Apparel', 'src' => exhibi_scene_image_url( 'tee.jpg' ), 'x' => 50, 'y' => 45, 'w' => 20 ),
  array( 'id' => 'poster', 'title' => 'Taped Poster', 'tag' => 'Print', 'src' => exhibi_scene_image_url( 'poster.jpg' ), 'x' => 50, 'y' => 48, 'w' => 30 ),
  array( 'id' => 'cup', 'title' => 'Coffee Cup', 'tag' => 'Packaging', 'src' => exhibi_scene_image_url( 'cup.jpg' ), 'x' => 50, 'y' => 55, 'w' => 16 ),
);
$collections = array(
  array( 'id' => 'daily-ritual', 'number' => '01', 'title' => 'The Daily Ritual', 'subtitle' => 'Coffee, packaging & everyday objects', 'description' => 'Scenes for the rituals, counters and objects that bring hospitality brands to life.', 'image' => exhibi_scene_image_url( 'cup.jpg' ), 'filter' => 'packaging' ),
  array( 'id' => 'print-paper', 'number' => '02', 'title' => 'Print & Paper', 'subtitle' => 'A study in printed matter', 'description' => 'Tactile compositions for identities that live on paper.', 'image' => exhibi_scene_image_url( 'poster.jpg' ), 'filter' => 'print' ),
  array( 'id' => 'off-duty', 'number' => '03', 'title' => 'Off Duty', 'subtitle' => 'Apparel & carry goods', 'description' => 'Relaxed, considered scenes for independent labels and merchandise.', 'image' => exhibi_scene_image_url( 'tote.jpg' ), 'filter' => 'apparel' ),
);
$products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) : array();
$categories = array( 'All', 'Packaging', 'Stationery', 'Apparel', 'Print' );
?>
<?php
$hero_settings = get_option( 'exhibi_hero_settings', array() );
$hero_mode = isset( $hero_settings['mode'] ) ? $hero_settings['mode'] : 'grid';
$hero_ids = isset( $hero_settings['images'] ) && is_array( $hero_settings['images'] ) ? $hero_settings['images'] : array();
$hero_images = array();
foreach ( $hero_ids as $hero_id ) {
  $hero_url = wp_get_attachment_image_url( absint( $hero_id ), 'full' );
  if ( $hero_url ) $hero_images[] = $hero_url;
}
$hero_interval = isset( $hero_settings['interval'] ) ? min( 12000, max( 2000, absint( $hero_settings['interval'] ) ) ) : 5000;
$hero_inline_id = isset( $hero_settings['inline_image'] ) ? absint( $hero_settings['inline_image'] ) : 0;
$hero_inline_url = $hero_inline_id ? wp_get_attachment_image_url( $hero_inline_id, 'full' ) : '';
if ( ! $hero_inline_url ) { $hero_inline_url = exhibi_scene_image_url( 'can.jpg' ); }
if ( 'single' === $hero_mode && ! empty( $hero_images ) ) $hero_images = array_slice( $hero_images, 0, 1 );
if ( 'carousel' === $hero_mode && count( $hero_images ) > 1 ) :
?>
<section id="top" class="hero-section hero-carousel" data-hero-carousel data-interval="<?php echo esc_attr( $hero_interval ); ?>">
  <div class="hero-carousel-track" aria-label="Featured banner images">
    <?php foreach ( $hero_images as $hero_index => $hero_image ) : ?>
      <div class="hero-carousel-slide <?php echo 0 === $hero_index ? 'is-active' : ''; ?>" style="background-image:url('<?php echo esc_url( $hero_image ); ?>')" aria-hidden="<?php echo 0 === $hero_index ? 'false' : 'true'; ?>"></div>
    <?php endforeach; ?>
  </div>
<?php else : ?>
<section id="top" class="hero-section <?php echo 'single' === $hero_mode && ! empty( $hero_images ) ? 'hero-single' : ''; ?>">
  <?php if ( 'single' === $hero_mode && ! empty( $hero_images ) ) : ?>
    <div class="hero-single-image" style="background-image:url('<?php echo esc_url( $hero_images[0] ); ?>')" aria-hidden="true"></div>
  <?php else : ?>
  <div class="hero-image-grid" aria-hidden="true">
    <img src="<?php echo esc_url( exhibi_scene_image_url( 'cup.jpg' ) ); ?>" alt="" fetchpriority="high">
    <img src="<?php echo esc_url( exhibi_scene_image_url( 'cards.jpg' ) ); ?>" alt="">
    <img src="<?php echo esc_url( exhibi_scene_image_url( 'poster.jpg' ) ); ?>" alt="" loading="lazy">
  </div>
<?php endif; ?>
<?php endif; ?>
  <div class="hero-shade" aria-hidden="true"></div><div class="hero-orbit" aria-hidden="true"></div>
  <p class="hero-eyebrow fade-up">Art-directed PSD mockups · Free and premium</p>
  <h1 class="hero-title"><?php
    $words = explode( ' ', 'Mockups with a point of view.' );
    foreach ( $words as $index => $word ) {
      echo '<span class="word-reveal" style="animation-delay:' . esc_attr( 0.15 + ( $index * 0.09 ) ) . 's">';
      if ( 'point' === $word ) {
        echo '<span class="hero-inline-image"><img src="' . esc_url( $hero_inline_url ) . '" alt=""></span> <em>point</em>';
      } else {
        echo esc_html( $word );
      }
      echo '</span> ';
    }
  ?></h1>
  <div class="hero-bottom fade-up"><p>Distinctive scenes. Considered light. Layered PSDs made for designers and creative studios.</p><a class="hero-cta" href="#collections">Explore the catalogue <span>↗</span></a></div>
  <span class="hero-footer-note">Independent mockup studio · Est. 2026</span>
  <?php if ( isset( $hero_mode ) && 'carousel' === $hero_mode && count( $hero_images ) > 1 ) : ?><div class="hero-carousel-controls" aria-label="Carousel controls"><button type="button" data-hero-prev aria-label="Previous slide">←</button><span data-hero-status>01 / <?php echo esc_html( sprintf( '%02d', count( $hero_images ) ) ); ?></span><button type="button" data-hero-next aria-label="Next slide">→</button></div><?php endif; ?>
  <a href="#collections" class="hero-scroll">Scroll to explore ↓</a>
</section>

<section class="intro-section"><p class="scroll-intro"><em>Exhibi</em> <?php
  $intro = explode( ' ', 'is a mockup studio for designers who care how their work is seen. Every scene is built around considered composition, tactile surfaces and deliberate light — giving your identity room to do the talking. Layered PSDs are made to fit into a real creative workflow.' );
  foreach ( $intro as $word ) echo '<span class="scroll-word">' . esc_html( $word ) . ' </span>';
?></p></section>

<section id="collections" class="collections-section">
  <div class="section-intro reveal"><div><p class="section-kicker">Curated worlds / 01</p><h2>Explore the collections<span class="serif-dot">.</span></h2></div><p>A considered edit of scenes, grouped by mood, material and the worlds they belong to.</p></div>
  <div class="collection-grid">
    <?php foreach ( $collections as $index => $collection ) : ?>
      <a class="collection-card reveal <?php echo 1 === $index ? 'collection-card-offset' : ''; ?>" href="#catalogue" data-collection-filter="<?php echo esc_attr( $collection['filter'] ); ?>">
        <div class="collection-image"><img src="<?php echo esc_url( $collection['image'] ); ?>" alt="<?php echo esc_attr( $collection['title'] ); ?>" loading="lazy"><span class="collection-number"><?php echo esc_html( $collection['number'] ); ?> / COLLECTION</span><span class="collection-arrow">↗</span></div>
        <div class="collection-meta"><div><h3><?php echo esc_html( $collection['title'] ); ?></h3><p><?php echo esc_html( $collection['subtitle'] ); ?></p></div><span class="scene-count">02 scenes</span></div>
        <p class="collection-description"><?php echo esc_html( $collection['description'] ); ?></p>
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
      <img class="studio-background" id="studio-background" src="<?php echo esc_url( exhibi_scene_image_url( 'can.jpg' ) ); ?>" alt="Mockup preview">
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
