<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="style.css">
 <link rel="stylesheet" href="css/dark.css">
  <script src="js/theme.js"></script>
  <title><?= e($pageTitle) ?> - HypeStep</title>
</head>
<body class="hs">
    <header class="site-header">
        <nav class="site-nav">
            <a href="index.php" class="logo">
                <img src="Images/HypeStep sneaker logo with motion emblem.png" alt="" width="200" height="100">
              </a>

            <ul class="nav-links">
              <li><a href="customer.php">Profile</a></li>
              <li><a href="category.php?category=women">Women</a></li>
              <li><a href="category.php?category=men">Men</a></li>
              <li><a href="logout.php">Logout</a></li>
              <li><a href="about.php">About</a></li>
              <li><a href="shoppingcart.php">Cart</a></li>
            </ul>
        </nav>
    </header>
    <main class="product-list-page">
    <h1><?= e($pageTitle) ?></h1>

    <ul class="sneaker-grid">

    <?php foreach ($filteredProducts as $product): ?>

        <?php $quantityId = 'quantity-' . $product['pid']; ?>

        <li>
            <a class="product-image-link"
               href="product.php?pid=<?= (int)$product['pid'] ?>">

                <img src="<?= e($product['imagepath']) ?>"
                     alt="<?= e($product['name']) ?>"
                     width="250">
            </a>

            <h3><?= e($product['name']) ?></h3>

            <p>Price: €<?= formatPrice($product['price']) ?></p>

            <label for="<?= e($quantityId) ?>">Quantity:</label>

            <input type="number"
                   id="<?= e($quantityId) ?>"
                   min="1"
                   value="1">

            <button type="button"
                    data-product-name="<?= e($product['name']) ?>"
                    data-quantity-id="<?= e($quantityId) ?>"
                    onclick="addToCollection(this.dataset.productName, this.dataset.quantityId)">
                Add to collection list
            </button>
        </li>

    <?php endforeach; ?>

  </ul>
    </section>

    <section class="price-calculator">

    <h2>Price Calculator</h2>

    <label for="price">Price without tax (€):</label>

    <input type="number" id="price" min="0" step="0.01">

    <button type="button" onclick="displayPrice()">
        Calculate Price
    </button>

    <p>Price without tax:
        <span id="price-without-tax"></span>
    </p>

    <p>Price with tax (19%):
        <span id="price-with-tax"></span>
    </p>

    </section>
</main>

<footer class="site-footer">
  
  <div class="footer-inner">
    <div>
      <p class="footer-brand">HypeStep</p>
      <p>Sneakers that fit your style and make every step count.</p>
    </div>
    <div>
      <h4>Shop</h4>
      <ul>
        <li><a href="category.php?category=women">Women</a></li>
        <li><a href="category.php?category=men">Men</a></li>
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

<script src="js/collection.js"></script>

</body>
</html>