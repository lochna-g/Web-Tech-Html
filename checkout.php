<?php
/* Checkout: only for logged-in, not blocked customers. POST places the order and saves it in data/orders.json. */
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/place_order.php';

$user = currentUser();
if ($user === null) {
    flash('Please log in (or register) to place your order. Your cart is kept.', 'info');
    redirect('login.php?next=' . urlencode('shoppingcart.php'));   // after login the customer is logged in on the cart page
}

/* ---- confirmation page after a successful order ---- */
if (isset($_GET['done'])) {
    $id = filter_var($_GET['done'], FILTER_VALIDATE_INT);
    $order = null;
    foreach (loadOrders() as $o) {
        if ($id !== false && (int)$o['id'] === $id && $o['user'] === $user['username']) {   // only your own orders
            $order = $o;
        }
    }
    if ($order === null) {
        http_response_code(404);
    }
    pageHead('Order confirmation');
    siteHeader();
    echo '<main class="cart-page">' . renderFlashes();
    if ($order === null) {
        echo '<section class="error-box" role="alert"><h1>Order not found</h1><p><a href="customer.php">Go to your profile</a></p></section></main>';
        siteFooter();
        exit;
    }
    ?>
    <h1>Thank you for your order!</h1>
    <p>Your order <strong>#<?= (int)$order['id'] ?></strong> was received and has the status <strong><?= e($order['status']) ?></strong>.</p>
    <div class="table-wrap"><table>
        <thead><tr><th>Product</th><th>Size</th><th>Qty</th><th>Total</th></tr></thead><tbody>
        <?php foreach ($order['items'] as $it): ?>
            <tr><td><?= e($it['name']) ?></td><td>EU <?= (int)$it['size'] ?></td><td><?= (int)$it['qty'] ?></td>
                <td><?= e(formatMoney(toCents((float)$it['line_total']))) ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <section class="cart-totals"><dl>
        <?php if ($order['discount_percent'] > 0): ?>
            <dt>Discount (<?= (int)$order['discount_percent'] ?> %)</dt><dd class="minus">- <?= e(formatMoney(toCents((float)$order['discount_amount']))) ?></dd>
        <?php endif; ?>
        <dt>Net amount</dt><dd><?= e(formatMoney(toCents((float)$order['net']))) ?></dd>
        <dt>VAT (<?= (int)round($order['vat_rate'] * 100) ?> %)</dt><dd><?= e(formatMoney(toCents((float)$order['tax']))) ?></dd>
        <dt class="grand">Total paid</dt><dd class="grand"><?= e(formatMoney(toCents((float)$order['total']))) ?></dd>
    </dl></section>
    <p><a class="button" href="customer.php">My profile and orders</a> <a class="button button-outline" href="category.php?category=men">Continue shopping</a></p>
    </main>
    <?php
    siteFooter();
    exit;
}

/* ---- placing the order ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        http_response_code(400);
        flash('Your session expired. Please try again.', 'error');
        redirect('checkout.php');
    }
    [$ok, $result] = placeOrder($user, cartLines());
    if (!$ok) {
        flash((string)$result, 'error');
        redirect(isBlocked(currentUser()) ? 'shoppingcart.php' : 'checkout.php');
    }
    cartClear();
    redirect('checkout.php?done=' . (int)$result);
}

/* ---- summary page before ordering ---- */
$lines = cartLines();
if (!$lines) {
    flash('Your cart is empty.', 'info');
    redirect('shoppingcart.php');
}
$blocked = isBlocked($user);
$discount = customerDiscount($user);
$totals = calculateTotals($lines, $discount['percent']);
if ($blocked) {
    http_response_code(403);
}
pageHead('Checkout');
siteHeader();
?>
<main class="cart-page">
    <h1>Checkout</h1>
    <?= renderFlashes() ?>
<?php if ($blocked): ?>
    <p class="notice notice-error" role="alert">Your account is blocked, so you cannot place orders. Please contact support.</p>
<?php endif; ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Product</th><th>Size</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead><tbody>
<?php foreach ($lines as $l): ?>
        <tr><td><?= e($l['name']) ?></td><td>EU <?= $l['size'] ?></td><td><?= e(formatMoney($l['unit_cents'])) ?></td>
            <td><?= $l['qty'] ?></td><td><?= e(formatMoney($l['line_cents'])) ?></td></tr>
<?php endforeach; ?>
        </tbody></table></div>
    <section class="cart-totals">
        <p class="discount-info<?= $discount['percent'] > 0 ? ' discount-active' : '' ?>"><?= e(discountMessage($user, $discount)) ?></p>
        <dl>
            <dt>Items (incl. VAT)</dt><dd><?= e(formatMoney($totals['items_gross'])) ?></dd>
<?php if ($totals['discount_percent'] > 0): ?>
            <dt>Discount (<?= $totals['discount_percent'] ?> %)</dt><dd class="minus">- <?= e(formatMoney($totals['discount'])) ?></dd>
<?php endif; ?>
            <dt>Net amount</dt><dd><?= e(formatMoney($totals['net'])) ?></dd>
            <dt>VAT (<?= (int)round(VAT_RATE * 100) ?> %)</dt><dd><?= e(formatMoney($totals['tax'])) ?></dd>
            <dt class="grand">Total to pay</dt><dd class="grand"><?= e(formatMoney($totals['total'])) ?></dd>
        </dl>
        <p>Customer: <strong><?= e($user['username']) ?></strong></p>
        <div class="cart-actions">
            <a class="button button-outline" href="shoppingcart.php">Back to cart</a>
<?php if (!$blocked): ?>
            <form method="post" action="checkout.php"><?= csrfField() ?><button type="submit">Place order</button></form>
<?php endif; ?>
        </div>
    </section>
</main>
<?php siteFooter();
