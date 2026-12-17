<?php

require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/order_store.php';

$user = currentUser();

if (!isAdmin($user)) {
    flash('Access denied. Administrators only.', 'error');
    redirect('login.php?next=admin.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf()) {
        flash('Invalid request.', 'error');
        redirect('admin.php');
    }

    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = $_POST['new_status'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if (updateOrderStatus($orderId, $newStatus, $reason)) {

        flash('Order updated successfully.', 'success');

        redirect('admin.php?status=' . urlencode($newStatus));

    } else {

        flash('The order could not be updated.', 'error');

        redirect('admin.php');
    }
}

$status = $_GET['status'] ?? 'new';

if (!in_array($status, ORDER_STATUSES, true)) {
    $status = 'new';
}

$orders = loadOrders();

$filteredOrders = [];

foreach ($orders as $order) {
    if ($order['status'] === $status) {
        $filteredOrders[] = $order;
    }
}

pageHead('Admin Dashboard');
siteHeader();
?>

<main>

    <h2>Administrator Dashboard</h2>
    <p>
        <a href="admin-customers.php" class="button-outline">
            Manage Customers
        </a>
    </p>

    <?= renderFlashes() ?>

    <section class="section">

        <h3>Manage orders</h3>

        <a class="button-outline" href="admin.php?status=new">
            New orders
        </a>

        <a class="button-outline" href="admin.php?status=processing">
            Orders in process
        </a>

        <a class="button-outline" href="admin.php?status=rejected">
            Rejected orders
        </a>

        <a class="button-outline" href="admin.php?status=finished">
            Finished orders
        </a>

        <a class="button-outline" href="admin.php?status=cancelled">
            Cancelled orders
        </a>

    </section>

    <section class="section">

        <h3><?= e(ucfirst($status)) ?> orders</h3>

        <?php if (empty($filteredOrders)): ?>

            <p>No orders found.</p>

        <?php else: ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($filteredOrders as $order): ?>

                        <tr>
                            <td>#<?= (int)$order['id'] ?></td>

                            <td><?= e($order['user']) ?></td>

                            <td><?= e($order['created']) ?></td>

                            <td>
                                <?= number_format($order['total'], 2) ?> €
                            </td>

                            <td>
    <?= e(ucfirst($order['status'])) ?>

    <?php if (!empty($order['reject_reason'])): ?>
        <p><?= e($order['reject_reason']) ?></p>
    <?php endif; ?>
</td>

<td>

    <?php if ($order['status'] === 'new'): ?>

        <form method="post" action="admin.php">

            <?= csrfField() ?>

            <input type="hidden" name="order_id"
                   value="<?= (int)$order['id'] ?>">

            <button type="submit"
                    name="new_status"
                    value="processing"
                    class="button-outline">
                Ship order
            </button>

        </form>

        <form method="post" action="admin.php">

            <?= csrfField() ?>

            <input type="hidden" name="order_id"
                   value="<?= (int)$order['id'] ?>">

            <label for="reason-<?= (int)$order['id'] ?>">
                Rejection reason
            </label>

            <input type="text"
                   id="reason-<?= (int)$order['id'] ?>"
                   name="reason"
                   placeholder="Reason for rejection"
                   required>

            <button type="submit"
                    name="new_status"
                    value="rejected"
                    class="button-outline">
                Reject order
            </button>

        </form>

    <?php elseif ($order['status'] === 'processing'): ?>

        <form method="post" action="admin.php">

            <?= csrfField() ?>

            <input type="hidden" name="order_id"
                   value="<?= (int)$order['id'] ?>">

            <button type="submit"
                    name="new_status"
                    value="finished"
                    class="button-outline">
                Finish order
            </button>

        </form>

    <?php else: ?>

        -

    <?php endif; ?>

</td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </section>

</main>

<?php siteFooter(); ?>