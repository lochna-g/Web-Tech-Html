<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/dark.css">
  <script src="js/theme.js"></script>
  <title>About us - HypeStep</title>
</head>
<body class="hs">
  <?php
    $announcement = "Sign up and get 20% off your first order.";

    $aboutTitle = "About the seller";

    $aboutDescription = "HypeStep is a small online shop for sneaker fans, founded in 2026 as a student project.";

    $contactTitle = "Contact";

    $shopName = "HypeStep";
    $street = "Ludwigstraße 1";
    $city = "85049 Ingolstadt, Germany";
    $phone = "+49 841 123456";
    $email = "info@hypestep.com";

    $openingTitle = "Opening hours (phone support)";
    $weekdayHours = "Monday - Saturday: 09:00 - 20:00";
    $sundayHours = "Sunday: closed";

    $newsletterTitle = "Stay up to date about our latest offers";

    $footerDescription = "Sneakers that fit your style and make every step count.";
    $copyright = "© 2026 HypeStep";
  ?>
  <div class="announcement">
    <p>
        <?php echo $announcement; ?>
        <a href="registration.php">Sign Up Now</a>
    </p>
  </div>
  <header class="site-header">
    <nav class="site-nav" aria-label="Main navigation">
      <a href="index.php" class="logo"><img src="./Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep" width="200" height="100"></a>
      <ul class="nav-links">
        <li><a href="customer.php">Profile</a></li>
        <li><a href="category/women.php">Women</a></li>
        <li><a href="category/men.php">Men</a></li>
        <li><a href="registration.php">Registration</a></li>
        <li><a href="login.php" id="cartLink">Login</a></li>
        <li><a href="logout.php">Logout</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="shoppingcart.php">Cart</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2><?php echo $aboutTitle; ?></h2>
    <p><?php echo $aboutDescription; ?></p>

    <div class="card-grid">
      <section class="card">
        <h3><?php echo $contactTitle; ?></h3>
        <address>
          <h4><?php echo $shopName; ?></h4>
          <?php echo $street; ?><br>
          <?php echo $city; ?><br>
          Phone: <?php echo $phone; ?><br>
          E-mail: <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
        </address>
      </section>

      <section class="card">
        <h3><?php echo $openingTitle; ?></h3>
        <ul>
          <li><?php echo $weekdayHours; ?></li>
          <li><?php echo $sundayHours; ?></li>
        </ul>
      </section>
    </div>
  </main>

  <footer class="site-footer">
    <div class="newsletter">
      <h3><?php echo $newsletterTitle; ?></h3>
      <form action="" method="post">
        <label for="newsletter-email" class="visually-hidden">E-mail address</label>
        <input type="email" id="newsletter-email" name="newsletter-email" placeholder="Enter your email address" autocomplete="email" required>
        <button type="submit">Subscribe to Newsletter</button>
      </form>
    </div>

    <div class="footer-inner">
      <div>
        <p class="footer-brand">HypeStep</p>
        <p><?php echo $footerDescription; ?></p>
      </div>
      <div>
        <h4>Shop</h4>
        <ul>
          <li><a href="category/women.html">Women</a></li>
          <li><a href="category/men.html">Men</a></li>
        </ul>
      </div>
      <div>
        <h4>Account</h4>
        <ul>
          <li><a href="customer.html">Profile</a></li>
          <li><a href="login.html">Login</a></li>
          <li><a href="registration.html">Registration</a></li>
          <li><a href="logout.html">Logout</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about.html">About</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p><?php echo $copyright; ?></p>
    </div>
  </footer>
</body>
</html>