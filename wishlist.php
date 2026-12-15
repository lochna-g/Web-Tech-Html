<?php
/* Customer wishlist (Task 4 freestyle). Logged-in customers can save products and move them to the cart.
   POST here toggles / adds / removes a product (CSRF protected, JSON answer for js/wishlist.js). */
require_once __DIR__ . '/includes/layout.php';

$user = currentUser();
$wantsJson = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $return = safeLocalUrl($_POST['return'] ?? null, 'wishlist.php');
    $reply = function (array $payload, int $status = 200) use ($wantsJson, $return) {
        if ($wantsJson) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($payload);
            exit;
        }
        if (!empty($payload['message'])) {
            flash($payload['message'], !empty($payload['ok']) ? 'success' : 'error');
        }
        redirect(!empty($payload['login']) ? $payload['login'] : $return);
    };
    if (!verifyCsrf()) {
        $reply(['ok' => false, 'message' => 'Your session expired. Please try again.'], 400);
    }
    if ($user === null) {
        $loginUrl = 'login.php?next=' . urlencode($return);
        flash('Please log in to use your wishlist.', 'info');
        $reply(['ok' => false, 'login' => $loginUrl], 401);
    }
    $pid = filter_var($_POST['pid'] ?? '', FILTER_VALIDATE_INT);
    $mode = in_array($_POST['action'] ?? '', ['add', 'remove', 'toggle'], true) ? $_POST['action'] : 'toggle';
    if ($pid === false) {
        $reply(['ok' => false, 'message' => 'Invalid product.'], 400);
    }
    [$ok, $on, $msg] = wishlistChange($user, $pid, $mode);
    $reply(['ok' => $ok, 'on' => $on, 'message' => $msg, 'count' => wishlistCount($user)], $ok ? 200 : 404);
}

/* ---- page ---- */
if ($user === null) {
    flash('Please log in to see your wishlist.', 'info');
    redirect('login.php?next=' . urlencode('wishlist.php'));
}
$products = loadProducts();
$items = [];
foreach (wishlistFor($user['username']) as $pid) {
    $p = findProduct($products, $pid);
    if ($p !== null) {
        $items[] = $p;
    }
}
pageHead('Wishlist');
siteHeader();
?>
<main class="cart-page">
    <h1>Your wishlist</h1>
    <?= renderFlashes() ?>
<?php if (!$items): ?>
    <section class="cart-empty">
        <div class="cart-big-icon"><span class="heart-big" aria-hidden="true">&#9825;</span></div>
        <h2>Your wishlist is empty</h2>
        <p>Tap the heart on a sneaker to save it here.</p>
        <p><a class="button" href="category.php?category=men">Men</a> <a class="button button-outline" href="category.php?category=women">Women</a></p>
    </section>
<?php else: ?>
    <ul class="sneaker-grid wishlist-grid">
<?php foreach ($items as $p): ?>
        <li>
            <a class="product-image-link" href="product.php?pid=<?= (int)$p['pid'] ?>"><img src="<?= e($p['imagepath']) ?>" alt="<?= e($p['name']) ?>" width="220"></a>
            <h3><?= e($p['name']) ?></h3>
            <p>Price: &euro;<?= formatPrice((float)$p['price']) ?></p>
            <form method="post" action="cart_action.php" class="js-cart-form">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="add"><input type="hidden" name="pid" value="<?= (int)$p['pid'] ?>">
                <input type="hidden" name="quantity" value="1"><input type="hidden" name="return" value="wishlist.php">
                <label for="wl-size-<?= (int)$p['pid'] ?>">Size</label>
                <select id="wl-size-<?= (int)$p['pid'] ?>" name="size" required>
                    <option value="" disabled selected>Select a size</option>
<?php foreach ($p['sizes'] as $s): ?>
                    <option value="<?= (int)$s ?>">EU <?= (int)$s ?></option>
<?php endforeach; ?>
                </select>
                <button type="submit">Move to cart</button>
            </form>
            <form method="post" action="wishlist.php">
                <?= csrfField() ?>
                <input type="hidden" name="action" value="remove"><input type="hidden" name="pid" value="<?= (int)$p['pid'] ?>">
                <input type="hidden" name="return" value="wishlist.php">
                <button type="submit" class="button-outline">Remove from wishlist</button>
            </form>
        </li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
</main>
<?php siteFooter();
