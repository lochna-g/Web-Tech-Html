<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="../style.css">
 <link rel="stylesheet" href="../css/dark.css">
  <script src="../js/theme.js"></script>
  <title>Men's Running Sneakers - HypeStep</title>
</head>
<body class="hs">
    <header class="site-header">
        <nav class="site-nav">
            <a href="../index.php" class="logo">
                <img src="../Images/HypeStep sneaker logo with motion emblem.png" alt="" width="200" height="100">
              </a>

            <ul class="nav-links">
              <li><a href="../customer.php">Profile</a></li>
              <li><a href="../category/women.php">Women</a></li>
              <li><a href="../category/men.php">Men</a></li>
              <li><a href="../logout.php">Logout</a></li>
              <li><a href="../about.php">About</a></li>
              <li><a href="../shopppingcart.php">Cart</a></li>
            </ul>
        </nav>
    </header>
    <main class="product-list-page">
    <h2>Men's Running Sneakers</h2>

    <ul class="sneaker-grid">
        <li>
            <a class="product-image-link"
              href="../Details/MenRunningDetails/RM1D.html">
              <img src="../Images/RM1.png"
                  alt="White and cobalt blue HypeStep CloudRush sneakers"
                  width="250">
            </a>
            <h3>CloudRush Men</h3>
            <p>Price: €79.99</p>

            <label for="RM1-quantity"> Quantity: </label>

            <input type="number" id="RM1-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('CloudRush Men', 'RM1-quantity')">
              Add to collection list
            </button>

        </li>

        <li>
            <a class="product-image-link"
              href="../Details/MenRunningDetails/RM2D.html">
              <img src="../Images/RM2.png"
                   alt="SpeedFlex Men running sneakers"
                   width="250">
            </a>
            <h3>SpeedFlex Men</h3>
            <p>Price: €89.99</p>

            <label for="RM2-quantity"> Quantity: </label>

            <input type="number" id="RM2-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('SpeedFlex Men', 'RM2-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
              href="../Details/MenRunningDetails/RM3D.html">
              <img src="../Images/RM3.png"
                   alt="AirStride Men running sneakers"
                   width="250">
            </a>
            <h3>AirStride Men</h3>
            <p>Price: €99.99</p>

            <label for="RM3-quantity"> Quantity: </label>

            <input type="number" id="RM3-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('AirStride Men', 'RM3-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
              href="../Details/MenRunningDetails/RM4D.html">
              <img src="../Images/RM4.png"
                   alt="ForestGlide Men running sneakers"
                   width="250">
            </a>
            
            <h3>ForestGlide Men</h3>
            <p>Price: €119.99</p>

            <label for="RM4-quantity"> Quantity: </label>

            <input type="number" id="RM4-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('ForestGlide Men', 'RM4-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
              href="../Details/MenRunningDetails/RM5D.html">
              <img src="../Images/RM5.png"
                   alt="UrbanSprint Men running sneakers"
                   width="250">
            </a>

            <h3>UrbanSprint Men</h3>
            <p>Price: €109.99</p>

            <label for="RM5-quantity"> Quantity: </label>

            <input type="number" id="RM5-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('UrbanSprint Men', 'RM5-quantity')">
              Add to collection list
            </button>
        </li>
    </ul>
    <section class="collection-container">
    <h2>Collection List</h2>
    <ul id="collection-list"></ul>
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
          <li><a href="../category/women.php">Women</a></li>
          <li><a href="../category/men.php">Men</a></li>
        </ul>
      </div>
      <div>
        <h4>Account</h4>
        <ul>
          <li><a href="../customer.php">Profile</a></li>
          <li><a href="../login.php">Login</a></li>
          <li><a href="../registration.php">Registration</a></li>
          <li><a href="../logout.php">Logout</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="/about.php">About</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 HypeStep</p>
    </div>
  </footer>

  <script src="../js/collection.js"></script>

</body>
</html>