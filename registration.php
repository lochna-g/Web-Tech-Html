<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration – HypeStep</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="css/dark.css">
  <script src="js/theme.js"></script>
</head>

<!-- "hs" = your main style, "auth" = the extra styles for login/registration -->
<body class="hs auth">

  <!-- ===== Simple header ===== -->
  <header class="site-header">
    <nav class="site-nav" aria-label="Main navigation">
      <a href="/index.php" class="logo">
        <img src="./Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home">
      </a>

      <ul class="nav-links">
        <li><a href="/index.php">Home</a></li>
        <li><a href="/category/women.php">Women</a></li>
        <li><a href="/category/men.php">Men</a></li>
        <li><a href="/about.php">About</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== The form in the middle ===== -->
  <main>
    <form class="form" action="" method="post" onsubmit="return validateForm()">
      <h1>Create account</h1>
      <p class="form-intro">Enter your details to register.</p>

      <div class="form-row">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="htmldeveloper" oninput="validateForm()" required>

        <small id="username-error" class="error-message"></small>
        <small class="form-hint">At least 5 characters, including uppercase and lowercase letters</small>
      </div>

      <div class="form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Choose a password" minlength="10" oninput="validatePassword()" required>
        <small id="password-error" class="error-message"></small>
        <small class="form-hint">At least 10 characters.</small>
      </div>

      <div class="form-row">
        <label for="confirmpass">Confirm password</label>
        <input type="password" id="confirmpass" name="confirmpass" placeholder="Enter the password again" oninput="validatePassword()" required>
        <small id="confirm-error" class="error-message"></small>
      </div>

      <div class="form-actions">
        <button type="submit" class="button-full">Register</button>
      </div>

      <!-- a normal link instead of a button with onclick (that would be JavaScript) -->
      <p class="form-switch">Already have an account? <a href="/login.php">Log in</a></p>
    </form>
  </main>

  <!-- ===== Simple footer ===== -->
  <footer class="site-footer footer-simple">
    <p>HypeStep © 2026. All rights reserved.</p>
  </footer>

  <script src="js/validation.js"></script>

</body>
</html>