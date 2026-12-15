<?php
require_once __DIR__ . '/includes/auth.php';
logoutUser();      // ends the session; the cart lives in the session, so it is cleared too
?>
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
  <title>Logout - HypeStep</title>
</head>
<body class="hs">
  <div class="announcement">
    <p>Sign up and get 20% off your first order. <a href="registration.php">Sign Up Now</a></p>
  </div>
  <header class="site-header">
    <nav class="site-nav centered" aria-label="Main navigation">
      <a href="index.php" class="logo"><img src="./Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep" width="200" height="100"></a>
    </nav>
  </header>

  <main>
    <h2>You have been logged out</h2>
    <div class="gif-box">
      <div class="tenor-gif-embed" data-postid="5769161" data-share-method="host" data-aspect-ratio="1.265" data-width="100%"><a href="https://tenor.com/view/im-done-no-thanks-nope-laptop-throw-gif-5769161">Im Done No Thanks GIF</a>from <a href="https://tenor.com/search/im+done-gifs">Im Done GIFs</a></div>
      <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
    </div>
    <p>Thank you for visiting HypeStep. You were logged out successfully.</p>
    <ul class="link-list">
      <li><a href="login.php" class="button">Log in again</a></li>
      <li><a href="index.php" class="button button-outline">Go to the main page</a></li>
    </ul>
  </main>

  <footer class="site-footer">
    <div class="newsletter">
      <h3>Stay up to date about our latest offers</h3>
      <form action="" method="post">
        <label for="newsletter-email" class="visually-hidden">E-mail address</label>
        <input type="email" id="newsletter-email" name="newsletter-email" placeholder="Enter your email address" autocomplete="email" required>
        <button type="submit">Subscribe to Newsletter</button>
      </form>
    </div>

    <div class="footer-inner">
      <div>
        <p class="footer-brand">HypeStep</p>
        <p>Sneakers that fit your style and make every step count.</p>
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
          <li><a href="login.php">Login</a></li>
          <li><a href="registration.php">Registration</a></li>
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
      <p>&copy; 2026 HypeStep</p>
    </div>
  </footer>
</body>
</html>