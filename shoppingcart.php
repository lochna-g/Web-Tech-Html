<?php
/* Shopping cart page: shows the cart from the session, lets the customer change quantities / remove items,
   shows VAT and the automatic loyalty discount, and leads to checkout. */
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/discounts.php';

$user = currentUser();
$lines = cartLines();
$discount = customerDiscount($user);
$totals = calculateTotals($lines, $discount['percent']);
$empty = !$lines;

pageHead('Shopping cart', [], []);
siteHeader();
?>
<main class="cart-page">
    <h1>Your shopping cart</h1>
    <?= renderFlashes() ?>

<?php if ($empty): ?>
    <section class="cart-empty">
        <div class="cart-big-icon"><?= cartIcon(false) ?></div>
        <h2>Your cart is empty</h2>
        <p>Find your next pair and add it to the cart.</p>
        <p><a class="button" href="category.php?category=men">Men</a> <a class="button button-outline" href="category.php?category=women">Women</a></p>
    </section>
<?php else: ?>
    <p class="cart-summary-line"><span class="cart-big-icon small"><?= cartIcon(true) ?></span>
       <?= cartCount() ?> item<?= cartCount() === 1 ? '' : 's' ?> in your cart</p>

    <div class="table-wrap">
        <table class="cart-table">
            <caption class="visually-hidden">Items in your cart</caption>
            <thead><tr><th scope="col">Product</th><th scope="col">Size</th><th scope="col">Price</th>
                <th scope="col">Quantity</th><th scope="col">Total</th><th scope="col">Remove</th></tr></thead>
            <tbody>
<?php foreach ($lines as $l): ?>
                <tr>
                    <td><a class="cart-product" href="product.php?pid=<?= $l['pid'] ?>">
                        <img src="<?= e($l['image']) ?>" alt="" width="64"> <?= e($l['name']) ?></a></td>
                    <td>EU <?= $l['size'] ?></td>
                    <td><?= e(formatMoney($l['unit_cents'])) ?></td>
                    <td>
                        <form method="post" action="cart_action.php" class="qty-form">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="key" value="<?= e($l['key']) ?>">
                            <input type="hidden" name="return" value="shoppingcart.php">
                            <label class="visually-hidden" for="q-<?= e($l['key']) ?>">Quantity of <?= e($l['name']) ?></label>
                            <input type="number" id="q-<?= e($l['key']) ?>" name="quantity" min="1" max="<?= MAX_QTY_PER_LINE ?>" value="<?= $l['qty'] ?>" required>
                            <button type="submit" class="button-small">Update</button>
                        </form>
                    </td>
                    <td><?= e(formatMoney($l['line_cents'])) ?></td>
                    <td>
                        <form method="post" action="cart_action.php">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="key" value="<?= e($l['key']) ?>">
                            <input type="hidden" name="return" value="shoppingcart.php">
                            <button type="submit" class="button-small button-outline" aria-label="Remove <?= e($l['name']) ?> size <?= $l['size'] ?>">Remove</button>
                        </form>
                    </td>
                </tr>
<?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <section class="cart-totals" aria-label="Order summary">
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
        <p class="form-hint">Prices already include VAT; the net amount and the VAT are shown for information. Shipping is free.</p>

        <div class="cart-actions">
            <form method="post" action="cart_action.php">
                <?= csrfField() ?><input type="hidden" name="action" value="clear"><input type="hidden" name="return" value="shoppingcart.php">
                <button type="submit" class="button-outline">Empty cart</button>
            </form>
            <a class="button" href="checkout.php"><?= $user === null ? 'Log in to order' : 'Proceed to checkout' ?></a>
        </div>
<?php if ($user === null): ?>
        <p class="form-hint">You will be asked to log in (or register) before you can order. Your cart is kept.</p>
<?php elseif (isBlocked($user)): ?>
        <p class="notice notice-error">Your account is blocked. You cannot place orders.</p>
<?php endif; ?>
    </section>
<?php endif; ?>
</main>
<?php siteFooter();