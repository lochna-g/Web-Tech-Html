<?php
/* product.php - one template page for all products (Sheet 4, Task 4).
   product.php?pid=6                 -> one product with the purchase form
   product.php?pid1=6&pid2=10        -> two products side by side
   Missing / empty / invalid parameters are handled below. */
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/review_store.php';

$currentUser = currentUser();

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

/* Product ratings and reviews */

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'review') {

    verifyCsrf();

    if ($mode !== 'single') {
        http_response_code(400);
        exit('Invalid product.');
    }

    $reviewUrl = 'product.php?pid=' . (int)$product['pid'];

    if ($currentUser === null) {
        redirect('login.php');
        exit;
    }

    if (($currentUser['role'] ?? '') !== 'customer'
        || isBlocked($currentUser)) {

        flash('You cannot submit a review.', 'error');
        redirect($reviewUrl);
        exit;
    }

    $rating = filter_var(
        $_POST['rating'] ?? '',
        FILTER_VALIDATE_INT
    );

    $comment = $_POST['comment'] ?? '';

    if ($rating === false || $rating < 1 || $rating > 5
        || !is_string($comment)) {

        flash('Please enter a valid review.', 'error');

    } elseif (saveReview(
        (int)$product['pid'],
        $currentUser['username'],
        $rating,
        $comment
    )) {

        flash('Your review has been saved.', 'success');

    } else {

        flash('Could not save your review.', 'error');
    }

    redirect($reviewUrl);
    exit;
}

$reviews = [];
$average = 0.0;
$myReview = null;

if ($mode === 'single') {

    $reviews = reviewsOfProduct((int)$product['pid']);
    $average = averageRating((int)$product['pid']);

    if ($currentUser !== null) {

        foreach ($reviews as $review) {

            if ($review['user'] === $currentUser['username']) {
                $myReview = $review;
                break;
            }
        }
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
<?php pageHead($title . ' ', ['css/product.css']); siteHeader(); ?>
    <main class="product-detail-page">
<?php if ($mode === 'single'): ?>
        <div class="product-layout">
            <div class="product-photo">
                <img src="<?= e($product['imagepath']) ?>" alt="<?= e($product['name']) ?>" width="350">
            </div>

            <section class="product-info">
                <h1><?= e($product['name']) ?></h1>
                <div class="product-rating">

                <?php if (empty($reviews)): ?>

                    <span class="rating-stars">☆☆☆☆☆</span>
                    <span>No reviews yet</span>

                <?php else: ?>

                    <span class="rating-stars">
                        <?= str_repeat('★', (int)round($average)) ?>
                        <?= str_repeat('☆', 5 - (int)round($average)) ?>
                    </span>

                    <strong><?= number_format($average, 1) ?>/5</strong>

                    <a href="#reviews">
                        (<?= count($reviews) ?> reviews)
                    </a>

                <?php endif; ?>

                </div>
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

                <?= renderFlashes() ?>
                <form class="purchase-form js-cart-form" method="post" action="cart_action.php">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="pid" value="<?= (int)$product['pid'] ?>">
                    <input type="hidden" name="return" value="product.php?pid=<?= (int)$product['pid'] ?>">
                    <label for="shoe-size">Choose your size</label>
                    <select id="shoe-size" name="size" required>
                        <option value="" disabled selected>Select a size</option>
<?php foreach ($product['sizes'] as $size): ?>
                        <option value="<?= (int)$size ?>">EU <?= (int)$size ?></option>
<?php endforeach; ?>
                    </select>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="<?= MAX_QTY_PER_LINE ?>" value="1" required>

                    <button type="submit" class="add-to-cart">Add to shopping cart</button>
                </form>
                <?= wishlistButton((int)$product['pid'], $currentUser, 'product.php?pid=' . (int)$product['pid']) ?>
                <hr>
                <p><a href="<?= e(listingLink($product)) ?>">Back to <?= e($product['subcategory']) ?> sneakers</a></p>
            </section>
        </div>

        <section id="reviews" class="reviews-section">

    <h2>Customer reviews</h2>

    <?php if ($currentUser !== null
        && ($currentUser['role'] ?? '') === 'customer'
        && !isBlocked($currentUser)): ?>

        <form class="review-form" method="post"
              action="product.php?pid=<?= (int)$product['pid'] ?>">

            <?= csrfField() ?>

            <input type="hidden" name="action" value="review">

            <h3>
                <?= $myReview === null
                    ? 'Write a review'
                    : 'Edit your review' ?>
            </h3>

            <fieldset class="rating-fieldset">

                <legend>Your rating</legend>

                <div class="star-rating">

                    <?php for ($i = 5; $i >= 1; $i--): ?>

                        <input type="radio"
                               id="star<?= $i ?>"
                               name="rating"
                               value="<?= $i ?>"
                               <?= (int)($myReview['rating'] ?? 0)
                                   === $i ? 'checked' : '' ?>
                               required>

                        <label for="star<?= $i ?>"
                               aria-label="<?= $i ?> stars">
                            ★
                        </label>

                    <?php endfor; ?>

                </div>

            </fieldset>

            <label for="review-comment">Your review</label>

            <textarea id="review-comment"
                      name="comment"
                      rows="4"
                      maxlength="1000"
                      placeholder="Tell us about your experience..."
                      required><?= e($myReview['comment'] ?? '') ?></textarea>

            <button type="submit" class="add-to-cart">
                <?= $myReview === null
                    ? 'Submit review'
                    : 'Update review' ?>
            </button>

        </form>

    <?php elseif ($currentUser === null): ?>

        <p>
            <a href="login.php">Log in</a>
            to write a review.
        </p>

    <?php else: ?>

        <p>Your account cannot submit reviews.</p>

    <?php endif; ?>

    <div class="review-list">

        <?php if (empty($reviews)): ?>

        <?php if ($currentUser !== null && ($currentUser['role'] ?? '') === 'customer' && !isBlocked($currentUser)): ?>

            <p>No reviews yet. Be the first to review this product!</p>

        <?php else: ?>

            <p>No reviews yet.</p>

        <?php endif; ?>

        <?php else: ?>

            <?php foreach (array_reverse($reviews) as $review): ?>

                <article class="review-card">

                    <h3><?= e($review['user']) ?></h3>

                    <div class="rating-stars">
                        <?= str_repeat('★', (int)$review['rating']) ?>
                        <?= str_repeat('☆', 5 - (int)$review['rating']) ?>
                    </div>

                    <p class="review-date">
                        <?= e(date('d.m.Y', strtotime(
                            $review['updated'] ?? $review['created']
                        ))) ?>
                    </p>

                    <p><?= nl2br(e($review['comment'])) ?></p>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</section>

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

<?php siteFooter();