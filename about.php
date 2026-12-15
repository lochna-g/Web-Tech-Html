<?php
require_once __DIR__ . '/includes/layout.php';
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
<?php pageHead('About us'); ?>
  <div class="announcement">
    <p>
        <?php echo $announcement; ?>
        <a href="registration.php">Sign Up Now</a>
    </p>
  </div>
  <?php siteHeader(); ?>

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

  <?php siteFooter(true, $footerDescription); ?>