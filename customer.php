<?php
/* Customer area. Only for logged-in customers. (Order history with statuses / cancel is added by order management.) */
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/discounts.php';

$user = currentUser();
if ($user === null) {
    flash('Please log in to see your customer area.', 'info');
    redirect('login.php?next=' . urlencode('customer.php'));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf()) {
        flash('Invalid request.', 'error');
        redirect('customer.php');
    }

    if (($_POST['action'] ?? '') === 'cancel') {

        $orderId = (int)($_POST['order_id'] ?? 0);

        if (cancelOrder($orderId, $user['username'])) {
            flash('Your order has been cancelled.', 'success');
        } else {
            flash('This order cannot be cancelled.', 'error');
        }
    }

    redirect('customer.php');
}

$orders = array_reverse(ordersOfCustomer($user['username']));
$discount = customerDiscount($user);

pageHead('Customer Area');
siteHeader();
?>
<main>
    <h2>Your customer area</h2>
    <?= renderFlashes() ?>

    <section class="section">
        <h3>Personal information</h3>
        <ul>
            <li>Username: <strong><?= e($user['username']) ?></strong></li>
            <li>Customer since: <?= e(substr((string)($user['registered'] ?? ''), 0, 10)) ?></li>
            <li>Wishlist: <a href="wishlist.php"><?= wishlistCount($user) ?> item(s)</a></li>
<?php if (isBlocked($user)): ?>
            <li class="notice notice-error">Your account is blocked. You cannot place orders.</li>
<?php endif; ?>
        </ul>
        <p class="discount-info<?= $discount['percent'] > 0 ? ' discount-active' : '' ?>"><?= e(discountMessage($user, $discount)) ?></p>
    </section>

    <section class="section">
        <h3>Your orders</h3>
<?php if (!$orders): ?>
        <p>You have not placed any orders yet. <a href="category.php?category=men">Start shopping</a></p>
<?php else: ?>
        <div class="table-wrap"><table>
            <caption class="visually-hidden">Your orders</caption>
            <thead><tr><th scope="col">Order</th><th scope="col">Date</th><th scope="col">Items</th><th scope="col">Discount</th><th scope="col">Total</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
            <tbody>
<?php foreach ($orders as $o): ?>
                <tr><td>#<?= (int)$o['id'] ?></td><td><?= e(substr($o['created'], 0, 10)) ?></td>
                    <td><?= e(implode(', ', array_map(fn($i) => $i['qty'] . ' x ' . $i['name'] . ' (EU ' . $i['size'] . ')', $o['items']))) ?></td>
                    <td><?= $o['discount_percent'] > 0 ? (int)$o['discount_percent'] . ' %' : '-' ?></td>
                    <td><?= e(formatMoney(toCents((float)$o['total']))) ?></td>
                    <td>
                            <?= e(ucfirst($o['status'])) ?>

                            <?= !empty($o['reject_reason'])
                                ? ' (' . e($o['reject_reason']) . ')'
                                : '' ?>
                        </td>

                        <td>
                            <?php if ($o['status'] === 'new'): ?>

                                <form method="post" action="customer.php">

                                    <?= csrfField() ?>

                                    <input type="hidden" name="action" value="cancel">

                                    <input type="hidden" name="order_id"
                                        value="<?= (int)$o['id'] ?>">

                                    <button type="submit" class="button-outline">
                                        Cancel order
                                    </button>

                                </form>

                            <?php else: ?>

                                -

                            <?php endif; ?>
                        </td>
                        </tr>
<?php endforeach; ?>
            </tbody>
        </table></div>
<?php endif; ?>
    </section>

    <p><a class="button" href="shoppingcart.php">Go to cart</a> <a class="button button-outline" href="logout.php">Logout</a></p>
</main>
<?php siteFooter();