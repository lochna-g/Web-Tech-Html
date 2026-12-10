<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HypeStep – Find sneakers that match your style</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/dark.css">
  <script src="js/theme.js"></script>
  <link rel="stylesheet" href="homepage.css">
</head>

<body class="hs home">
  <?php
    $heroTitle = "Find sneakers that match your style";

    $heroDescription = "Browse through our diverse range of carefully selected sneakers, designed to bring out your individuality and cater to your sense of style.";

    $shopButton = "Shop Now";

    $newsletterTitle = "Stay up to date about our latest offers";

    $footerDescription = "Sneakers that match your style, from everyday classics to the latest drops.";

    $copyright = "HypeStep © 2026. All rights reserved.";
  ?>

  <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <symbol id="sparkle" viewBox="0 0 100 100">
      <path d="M50 0C50 28 72 50 100 50C72 50 50 72 50 100C50 72 28 50 0 50C28 50 50 28 50 0Z"/>
    </symbol>
  </svg>

  <header class="site-header">
    <nav class="site-nav" aria-label="Main navigation">
      <a href="index.php" class="logo">
        <img src="./Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home">
      </a>

      <ul class="nav-links">
        <li><a href="category/women.php">Women</a></li>
        <li><a href="category/men.php">Men</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="registration.php">Registration</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="logout.php">Logout</a></li>
        <li><a href="shoppingcart.php">Cart</a></li>
      </ul>

      <form class="header-search" role="search" action="#">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input type="search" name="q" placeholder="Search for sneakers..." aria-label="Search for sneakers">
      </form>

      <ul class="nav-icons">
        <li>
          <a href="shoppingcart.php" aria-label="Cart">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
          </a>
        </li>
        <li>
          <a href="customer.php" aria-label="Profile">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </a>
        </li>
      </ul>
    </nav>
  </header>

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

  <footer class="site-footer">
    <section class="newsletter" aria-labelledby="newsletter-title">
      <h3 id="newsletter-title">
        <?php echo $newsletterTitle; ?></h3>
      <form action="#" method="post">
        <label class="visually-hidden" for="newsletter-email">Email address</label>
        <input type="email" id="newsletter-email" name="email" placeholder="Enter your email address" required>
        <button type="submit">Subscribe to Newsletter</button>
      </form>
    </section>

    <div class="footer-inner">
      <div>
        <div class="footer-brand">HYPESTEP</div>
        <p><?php echo $footerDescription; ?></p>
      </div>
      <div>
        <h4>Shop</h4>
        <ul>
          <li><a href="category/women.php">Women</a></li>
          <li><a href="category/men.php">Men</a></li>
        </ul>
      </div>
      <div>
        <h4>Account</h4>
        <ul>
          <li><a href="customer.php">Profile</a></li>
          <li><a href="registration.php">Registration</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about.php">About</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p><?php echo $copyright; ?></p>
    </div>
  </footer>
<script src="js/shop.js"></script>

</body>
</html>
