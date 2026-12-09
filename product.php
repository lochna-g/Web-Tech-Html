<?php
/* product.php - one template page for all products (Sheet 4, Task 4).
   product.php?pid=6                 -> one product with the purchase form
   product.php?pid1=6&pid2=10        -> two products side by side
   Missing / empty / invalid parameters are handled below. */
require __DIR__ . '/includes/products.php';

$products = loadProducts();
$mode = 'error';          // 'single', 'compare' or 'error'
$pageError = null;        // message for the whole page
$slots = [];              // for compare mode: list of [product|null, error|null]
$product = null;

if (empty($products)) {
    http_response_code(500);
    $pageError = "The product data could not be loaded.";
} elseif (isset($_GET['pid1']) || isset($_GET['pid2'])) {
    // two products
    $mode = 'compare';
    $anyOk = false;
    foreach (['pid1', 'pid2'] as $name) {
        list($pid, $err) = checkPidParameter($name, $products);
        if ($pid !== null) {
            $slots[] = [findProduct($products, $pid), null];
            $anyOk = true;
        } else {
            $slots[] = [null, $name . ": " . $err];
        }
    }
    if (!$anyOk) {
        http_response_code(400);
    }
} else {
    // one product
    list($pid, $err) = checkPidParameter('pid', $products);
    if ($pid === null) {
        $http = ($err !== null && strpos($err, 'No product with') === 0) ? 404 : 400;
        http_response_code($http);
        $pageError = $err;
    } else {
        $mode = 'single';
        $product = findProduct($products, $pid);
    }
}

/* Title of the page */
if ($mode === 'single') {
    $title = $product['name'];
} elseif ($mode === 'compare') {
    $title = 'Compare sneakers';
} else {
    $title = 'Product not found';
}

/* Link back to the category page of the product (URL scheme agreed with Person 1):
   category.php?category=men&subcategory=running */
function listingLink(array $p): string
{
    return 'category.php?' . http_build_query([
        'category'    => $p['category'],
        'subcategory' => $p['subcategory'],
    ]);
}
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
    <link rel="stylesheet" href="css/product.css">
    <link rel="stylesheet" href="css/dark.css">
    <script src="js/theme.js"></script>
    <script src="js/cart.js" defer></script>
    <title><?= e($title) ?> - HypeStep</title>
</head>
<body class="hs">
    <header class="site-header">
        <nav class="site-nav" aria-label="Main navigation">
            <a href="index.php" class="logo">
                <img src="Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home" width="200" height="100">
            </a>
            <ul class="nav-links">
                <li><a href="customer.php">Profile</a></li>
                <li><a href="category.php?category=women">Women</a></li>
                <li><a href="category.php?category=men">Men</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="shopppingcart.php">Cart</a></li>
            </ul>
        </nav>
    </header>

    <main class="product-detail-page">
<?php if ($mode === 'single'): ?>
        <div class="product-layout">
            <div class="product-photo">
                <img src="<?= e($product['imagepath']) ?>" alt="<?= e($product['name']) ?>" width="350">
            </div>

            <section class="product-info">
                <h1><?= e($product['name']) ?></h1>
                <p class="product-description"><?= e($product['description']) ?></p>
                <p class="product-price"><strong>Price: €<?= formatPrice($product['price']) ?></strong></p>

                <h3>Product details</h3>
                <ul class="product-specifications">
                    <li>Product ID: <?= e($product['sku']) ?></li>
                    <li>Category: <?= e(ucfirst($product['category'])) ?></li>
                    <li>Subcategory: <?= e(ucfirst($product['subcategory'])) ?></li>
                    <li>Colour: <?= e($product['colour']) ?></li>
                    <li>Upper material: <?= e($product['upper_material']) ?></li>
                    <li>Outsole material: <?= e($product['outsole_material']) ?></li>
                    <li>Fastening: <?= e($product['fastening']) ?></li>
                </ul>

                <form class="purchase-form">
                    <label for="shoe-size">Choose your size</label>
                    <select id="shoe-size" name="size" required>
                        <option value="" disabled selected>Select a size</option>
<?php foreach ($product['sizes'] as $size): ?>
                        <option value="<?= (int)$size ?>">EU <?= (int)$size ?></option>
<?php endforeach; ?>
                    </select>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required>
                </form>

                <button type="button" class="add-to-cart">Add to shopping cart</button>
                <hr>
                <p><a href="<?= e(listingLink($product)) ?>">Back to <?= e($product['subcategory']) ?> sneakers</a></p>
            </section>
        </div>

<?php elseif ($mode === 'compare'): ?>
        <h1>Compare sneakers</h1>
        <div class="compare-grid">
<?php foreach ($slots as $slot): list($p, $err) = $slot; ?>
<?php   if ($p !== null): ?>
            <article class="compare-card">
                <img src="<?= e($p['imagepath']) ?>" alt="<?= e($p['name']) ?>" width="300">
                <h2><?= e($p['name']) ?></h2>
                <p class="compare-price">Price: €<?= formatPrice($p['price']) ?></p>
                <p><?= e($p['description']) ?></p>
                <ul class="product-specifications">
                    <li>Category: <?= e(ucfirst($p['category'])) ?> / <?= e(ucfirst($p['subcategory'])) ?></li>
                    <li>Colour: <?= e($p['colour']) ?></li>
                    <li>Upper material: <?= e($p['upper_material']) ?></li>
                    <li>Fastening: <?= e($p['fastening']) ?></li>
                </ul>
                <a class="button" href="product.php?pid=<?= (int)$p['pid'] ?>">View details &amp; buy</a>
            </article>
<?php   else: ?>
            <article class="compare-card error-box" role="alert">
                <h2>Product not available</h2>
                <p><?= e($err) ?></p>
            </article>
<?php   endif; ?>
<?php endforeach; ?>
        </div>

<?php else: ?>
        <section class="error-box" role="alert">
            <h1>Oops!</h1>
            <p><?= e($pageError) ?></p>
            <p>Example: <a href="product.php?pid=1">product.php?pid=1</a> or <a href="product.php?pid1=1&amp;pid2=6">product.php?pid1=1&amp;pid2=6</a></p>
            <p><a class="button" href="category.php?category=men">Browse the shop</a></p>
        </section>
<?php endif; ?>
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
</body>
</html>