<?php
require_once __DIR__ . '/includes/auth.php';

$next = safeLocalUrl($_REQUEST['next'] ?? null, 'customer.php');
$error = null;
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!verifyCsrf()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($password !== (string)($_POST['confirmpass'] ?? '')) {
        $error = 'The passwords do not match.';
    } else {
        [$ok, $error] = registerUser($username, $password);
        if ($ok) {
            loginUser($username, $password);
            flash('Welcome to HypeStep, ' . $username . '! Your account was created.', 'success');
            redirect($next);
        }
    }
}
?>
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
  <link rel="stylesheet" href="css/cart.css">
  <link rel="stylesheet" href="css/dark.css">
  <script src="js/theme.js"></script>
</head>
<body class="hs auth">
  <header class="site-header">
    <nav class="site-nav" aria-label="Main navigation">
      <a href="index.php" class="logo"><img src="./Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home"></a>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="category.php?category=women">Women</a></li>
        <li><a href="category.php?category=men">Men</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <form class="form" action="registration.php" method="post" onsubmit="return validateForm()">
      <h1>Create account</h1>
      <p class="form-intro">Enter your details to register.</p>
<?php if ($error !== null): ?>
      <p class="notice notice-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>
      <?= csrfField() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">

      <div class="form-row">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" placeholder="htmldeveloper" autocomplete="username" oninput="validateUsername()" required>
        <small id="username-error" class="error-message"></small>
        <small class="form-hint">At least 5 characters, including uppercase and lowercase letters</small>
      </div>
      <div class="form-row">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Choose a password" minlength="10" autocomplete="new-password" oninput="validatePassword()" required>
        <small id="password-error" class="error-message"></small>
        <small class="form-hint">At least 10 characters.</small>
      </div>
      <div class="form-row">
        <label for="confirmpass">Confirm password</label>
        <input type="password" id="confirmpass" name="confirmpass" placeholder="Enter the password again" autocomplete="new-password" oninput="validatePassword()" required>
        <small id="confirm-error" class="error-message"></small>
      </div>

      <div class="form-actions"><button type="submit" class="button-full">Register</button></div>
      <p class="form-switch">Already have an account? <a href="login.php?next=<?= e(urlencode($next)) ?>">Log in</a></p>
    </form>
  </main>

  <footer class="site-footer footer-simple"><p>HypeStep © 2026. All rights reserved.</p></footer>
  <script src="js/validation.js"></script>
</body>
</html>