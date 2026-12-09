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
  <script src="js/extras.js" defer></script>
  <script src="js/cart.js" defer></script>
  <title>Shopping Cart - HypeStep</title>
</head>
<body class="hs">
  <div class="announcement">
    <p>Sign up and get 20% off your first order. <a href="registration.php">Sign Up Now</a></p>
  </div>
  <header class="site-header">
    <nav class="site-nav" aria-label="Main navigation">
      <a href="index.php" class="logo"><img src="Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep" width="200" height="100"></a>
      <ul class="nav-links">
        <li><a href="customer.php">Profile</a></li>
        <li><a href="category/women.php">Women</a></li>
        <li><a href="category/men.php">Men</a></li>
        <li><a href="shopppingcart.php" aria-current="page">Cart</a></li>
        <li><a href="logout.php">Logout</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Your shopping cart</h2>

    <section class="section">
      <h3>Items</h3>
      <p id="cart-empty">Your cart is empty. Pick some sneakers from the <a href="category/men.php">men</a> or <a href="category/women.php">women</a> pages.</p>
      <div class="table-wrap">
        <table id="cart-table" hidden>
          <caption class="visually-hidden">Items in your cart</caption>
          <thead>
            <tr><th scope="col">Product</th><th scope="col">Size</th><th scope="col">Quantity</th><th scope="col">Price</th><th scope="col">Action</th></tr>
          </thead>
          <tbody id="cart-body"></tbody>
        </table>
      </div>
      <div id="cart-summary" hidden>
        <p><strong>Cart total: <span id="cart-total">&euro; 0.00</span></strong></p>
        <button type="button" id="clear-cart" class="button-outline">Empty cart</button>
      </div>
    </section>

    <!-- Task 4 (part 2): uses applyDiscountCode() and calculateShipping() from js/extras.js -->
    <section class="section" aria-labelledby="extras-title">
      <h3 id="extras-title">Discount code &amp; shipping</h3>
      <form id="extras-form" class="form">
        <div class="form-row">
          <label for="extras-price">Order total (&euro;)</label>
          <input type="number" id="extras-price" min="0" step="0.01" placeholder="e.g. 79.99" required>
        </div>
        <div class="form-row">
          <label for="extras-code">Discount code</label>
          <input type="text" id="extras-code" placeholder="e.g. WELCOME20">
          <small class="form-hint">Try WELCOME20, SNEAK10 or HYPE5.</small>
        </div>
        <div class="form-row">
          <label for="extras-region">Shipping to</label>
          <select id="extras-region">
            <option value="de">Germany</option>
            <option value="eu">Other EU country</option>
            <option value="world">Rest of the world</option>
          </select>
        </div>
        <div class="form-actions"><button type="submit" class="button-full">Calculate</button></div>
        <p id="discount-output" aria-live="polite"></p>
        <p id="shipping-output" aria-live="polite"></p>
      </form>
    </section>
  </main>

  <footer class="site-footer footer-simple">
    <p>&copy; 2026 HypeStep</p>
  </footer>
</body>
</html>