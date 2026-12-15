<?php
require_once __DIR__ . '/includes/layout.php';   // starts the session, shared menu
    $heroTitle = "Find sneakers that match your style";

    $heroDescription = "Browse through our diverse range of carefully selected sneakers, designed to bring out your individuality and cater to your sense of style.";

    $shopButton = "Shop Now";

    $newsletterTitle = "Stay up to date about our latest offers";

    $footerDescription = "Sneakers that match your style, from everyday classics to the latest drops.";

    $copyright = "HypeStep © 2026. All rights reserved.";

?>
<?php pageHead('Find sneakers that match your style', ['homepage.css'], [], 'hs home'); ?>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="sparkle" viewBox="0 0 100 100">
      <path d="M50 0C50 28 72 50 100 50C72 50 50 72 50 100C50 72 28 50 0 50C28 50 50 28 50 0Z"/>
    </symbol>
  </svg>

  <?php siteHeader(true); ?>

  <main class="home-main">

    <!-- ===== Hero ===== -->
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-inner">

        <div class="hero-copy">
          <h1 id="hero-title"><?php echo $heroTitle; ?></h1>

          <p><?php echo $heroDescription; ?></p>

          <button type="button" class="button" onclick="toggleShopOptions()" aria-expanded="false" aria-controls="shop-options" id="shop-button">
          <?php echo $shopButton; ?>
          </button>

          <div id="shop-options" hidden>
              <a href="category/men.php" class="button">Men</a>
              <a href="category/women.php" class="button">Women</a>
          </div>

          <ul class="hero-stats">
            <li><strong>200+</strong><span>International Brands</span></li>
            <li><strong>2,000+</strong><span>High-Quality Products</span></li>
            <li><strong>30,000+</strong><span>Happy Customers</span></li>
          </ul>
        </div>

        <div class="hero-visual">
          <svg class="sparkle sparkle-lg" aria-hidden="true"><use href="#sparkle"/></svg>
          <svg class="sparkle sparkle-sm" aria-hidden="true"><use href="#sparkle"/></svg>
          <img src="./Images/main-shoe.jpg" alt="HypeStep featured sneaker">
        </div>

      </div>
    </section>

    <!-- ===== Brands strip ===== -->
    <section class="brands" aria-label="Brands we carry">
      <ul class="brands-list">
        <li class="brand-a">NIKE</li>
        <li class="brand-b">adidas</li>
        <li class="brand-c">PUMA</li>
        <li class="brand-a">JORDAN</li>
        <li class="brand-d">New Balance</li>
      </ul>
    </section>

  </main>

  <?php siteFooter(true, $footerDescription, ['js/shop.js']); ?>