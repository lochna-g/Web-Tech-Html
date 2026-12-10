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
    <title>WOMEN</title>
</head>
<body class="hs">
    <header class="site-header">
        <nav class="site-nav">
            <a href="../index.php" class="logo">
                <img src="../Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home" width="200" height="100">
              </a>

            <ul class="nav-links">
              <li><a href="../customer.php">Profile</a></li>
              <li><a href="../category/women.php" aria-current="page">Women</a></li>
              <li><a href="../category/men.php">Men</a></li>
              <li><a href="../logout.php">Logout</a></li>
              <li><a href="../about.php">About</a></li>
              <li><a href="../shoppingcart.php">Cart</a></li>
            </ul>
        </nav>
    </header>
    <main class="category-page">
    <h1>Women's Sneakers</h1>
    <p class="category-intro">Find your next pair. Choose your style.</p>

    <div class="subcategory-grid">
        <a class="subcategory-card" href ="../category.php?category=women&amp;subcategory=running">
            <img src="../Images/RunningWomen.jpg" alt="Running Sneakers Women" width="250">
            <h2>Running</h2>
            <p>Comfort for every kilometre.</p>
            <span class="subcategory-action">View Sneakers</span>
        </a>

        <a class="subcategory-card" href="../category.php?category=women&amp;subcategory=casual">
                <img src="../Images/CasualWomen.jpg" alt="Casual Sneakers Women" width="250">
                <h2>Casual</h2>
                <p>Everyday style for every occasion.</p>
                <span class="subcategory-action">View Sneakers</span>
        </a>

    </div>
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
            <li><a href="../category.php?category=women">Women</a></li>
            <li><a href="../category.php?category=men">Men</a></li>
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
  
  </body>
  </html>