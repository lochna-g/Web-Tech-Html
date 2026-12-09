<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
 <link rel="stylesheet" href="../style.css">
    <title>Women's Casual Sneakers - HypeStep</title>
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
              <li><a href="../shoppingcart.php">Cart</a></li>
            </ul>
        </nav>
    </header>
    <main class="product-list-page">
    <h1>Women's Casual Sneakers</h1>

    <ul class="sneaker-grid">
        <li>
            <a class="product-image-link"
            href="../Details/WomenCasualDetails/CW1D.html">
               <img src="../Images/CW1.png"
                 alt=" casual sneakers"
                 width="250">
            </a>
            <h3>RetroPulse Women</h3>
            <p>Price: €79.99</p>

            <label for="CW1-quantity"> Quantity: </label>

            <input type="number" id="CW1-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('RetroPulse Women', 'CW1-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
             href="../Details/WomenCasualDetails/CW2D.html">
                <img src="../Images/CW2.png"
                     alt=" casual sneakers"
                     width="250">
            </a>
            <h3>UrbanSwift Women</h3>
            <p>Price: €89.99</p>

            <label for="CW2-quantity"> Quantity: </label>

            <input type="number" id="CW2-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('UrbanSwift Women', 'CW2-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
             href="../Details/WomenCasualDetails/CW3D.html">
                <img src="../Images/CW3.png"
                     alt=" casual sneakers"
                     width="250">
            </a>
            <h3>CityBreeze Women</h3>
            <p>Price: €74.99</p>

            <label for="CW3-quantity"> Quantity: </label>

            <input type="number" id="CW3-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('CityBreeze Women', 'CW3-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
             href="../Details/WomenCasualDetails/CW4D.html">
                <img src="../Images/CW4.png"
                     alt=" casual sneakers"
                     width="250">
            </a>

            <h3>StreetVibe Women</h3>
            <p>Price: €84.99</p>

            <label for="CW4-quantity"> Quantity: </label>

            <input type="number" id="CW4-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('StreetVibe Women', 'CW4-quantity')">
              Add to collection list
            </button>
        </li>

        <li>
            <a class="product-image-link"
             href="../Details/WomenCasualDetails/CW5D.html">
                <img src="../Images/CW5.png"
                     alt=" casual sneakers"
                     width="250">
            </a>

            <h3>RetroWave Women</h3>
            <p>Price: €79.99</p>

            <label for="CW5-quantity"> Quantity: </label>

            <input type="number" id="CW5-quantity" min="1" value="1">
            <button type = "button" onclick="addToCollection('RetroWave Women', 'CW5-quantity')">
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
</body>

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
          <li><a href="../about.php">About</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 HypeStep</p>
    </div>
  </footer>

  <script src="../js/collection.js"></script>

</html>