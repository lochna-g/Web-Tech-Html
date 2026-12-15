<?php
    require_once __DIR__ . '/includes/layout.php';
    $currentUser = currentUser();

    $products = loadProducts();

    $category = $_GET['category'] ?? '';
    $subcategory = $_GET['subcategory'] ?? '';

    $validCategories = ['men', 'women'];
    $validSubcategories = ['running', 'casual'];

    // Error cases: send a proper status code and a readable message
    function showCategoryError(string $message): void
    {
        http_response_code(400);
        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
           . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
           . '<link rel="stylesheet" href="style.css"><title>Category not found - HypeStep</title></head>'
           . '<body class="hs"><main><h1>Oops!</h1><p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
           . '<p><a href="category.php?category=men">Men</a> | <a href="category.php?category=women">Women</a> | '
           . '<a href="index.php">Home</a></p></main></body></html>';
        exit;
    }

    if (!is_string($category) || !in_array($category, $validCategories, true)) {
        showCategoryError("Invalid or missing category!");
    }

    if (!is_string($subcategory) || ($subcategory !== '' && !in_array($subcategory, $validSubcategories, true))) {
        showCategoryError("Invalid subcategory!");
    }

    $filteredProducts = [];

    foreach ($products as $product) {
        if ($product['category'] === $category) {
            if ($subcategory === '' || $product['subcategory'] === $subcategory) {
                $filteredProducts[] = $product;
            }
        }
    }

    $pageTitle = ucfirst($category) . "'s";

    if ($subcategory !== '') {
        $pageTitle .= " " . ucfirst($subcategory);
    }

    $pageTitle .= " Sneakers";
?>

<?php pageHead($pageTitle, [], ['js/collection.js']); siteHeader(); ?>

    <main class="product-list-page">
        <?= renderFlashes() ?>

        <h1><?= e($pageTitle) ?></h1>

        <nav class="subcategory-nav">
            <a href="category.php?category=<?= e($category) ?>">
                All Sneakers
            </a>

            <a href="category.php?category=<?= e($category) ?>&amp;subcategory=running">
                Running
            </a>

            <a href="category.php?category=<?= e($category) ?>&amp;subcategory=casual">
                Casual
            </a>
        </nav>

        <?php if (empty($filteredProducts)): ?>
            <p>No sneakers found in this category.</p>
        <?php endif; ?>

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

                    <label for="<?= e($quantityId) ?>">
                        Quantity:
                    </label>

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

                    <?= wishlistButton((int)$product['pid'], $currentUser, 'category.php?' . http_build_query(array_filter(['category' => $category, 'subcategory' => $subcategory]))) ?>

                </li>

            <?php endforeach; ?>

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

<?php siteFooter();