<?php

require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/products.php';

$products = loadProducts();

$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? '';

$results = [];

foreach ($products as $product) {

    if ($search !== '' &&
        stripos($product['name'], $search) === false) {
        continue;
    }

    if ($category !== '' &&
        $product['category'] !== $category) {
        continue;
    }

    if ($subcategory !== '' &&
        $product['subcategory'] !== $subcategory) {
        continue;
    }

    if ($maxPrice !== '' && is_numeric($maxPrice) &&
        $product['price'] > (float)$maxPrice) {
        continue;
    }

    $results[] = $product;
}

if ($sort === 'price_asc') {

    usort($results, function ($a, $b) {
        return $a['price'] <=> $b['price'];
    });

} elseif ($sort === 'price_desc') {

    usort($results, function ($a, $b) {
        return $b['price'] <=> $a['price'];
    });
}

pageHead('Search Sneakers');
siteHeader();
?>

<main>

    <h2>Find your sneakers</h2>

    <section class="section">

        <form method="get" action="search.php" class="form">

            <div class="form-row">
                <label for="search">Search sneakers</label>

                <input type="search"
                       id="search"
                       name="search"
                       placeholder="Search by product name"
                       value="<?= e($search) ?>">
            </div>

            <div class="form-row">
                <label for="category">Gender</label>

                <select id="category" name="category">

                    <option value="">All</option>

                    <option value="men"
                        <?= $category === 'men' ? 'selected' : '' ?>>
                        Men
                    </option>

                    <option value="women"
                        <?= $category === 'women' ? 'selected' : '' ?>>
                        Women
                    </option>

                </select>
            </div>

            <div class="form-row">
                <label for="subcategory">Category</label>

                <select id="subcategory" name="subcategory">

                    <option value="">All</option>

                    <option value="running"
                        <?= $subcategory === 'running' ? 'selected' : '' ?>>
                        Running
                    </option>

                    <option value="casual"
                        <?= $subcategory === 'casual' ? 'selected' : '' ?>>
                        Casual
                    </option>

                </select>
            </div>

            <div class="form-row">
                <label for="max-price">Maximum price (€)</label>

                <input type="number"
                       id="max-price"
                       name="max_price"
                       min="0"
                       step="0.01"
                       value="<?= e($maxPrice) ?>"
                       placeholder="Any price">
            </div>

            <div class="form-row">
                <label for="sort">Sort by</label>

                <select id="sort" name="sort">

                    <option value="">Default</option>

                    <option value="price_asc"
                        <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                        Price: Low to high
                    </option>

                    <option value="price_desc"
                        <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                        Price: High to low
                    </option>

                </select>
            </div>

            <div class="form-actions">

                <button type="submit" class="button">
                    Search
                </button>

                <a href="search.php" class="button-outline">
                    Reset filters
                </a>

            </div>

        </form>

    </section>

        <section class="section">

        <h3><?= count($results) ?> products found</h3>

        <?php if (empty($results)): ?>

            <p>No matching products found.
               Try changing your filters.</p>

        <?php else: ?>

            <div class="search-results">

                <?php foreach ($results as $product): ?>

                    <article class="card search-card">

                        <a href="product.php?pid=<?= (int)$product['pid'] ?>">

                            <img
                                src="<?= e($product['imagepath']) ?>"
                                alt="<?= e($product['name']) ?>"
                                loading="lazy">

                        </a>

                        <h3><?= e($product['name']) ?></h3>

                        <p>
                            <?= e(ucfirst($product['category'])) ?>
                            ·
                            <?= e(ucfirst($product['subcategory'])) ?>
                        </p>

                        <p>
                            <strong>
                                <?= formatPrice((float)$product['price']) ?> €
                            </strong>
                        </p>

                        <a class="button-outline"
                           href="product.php?pid=<?= (int)$product['pid'] ?>">
                            View product
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php siteFooter(); ?>