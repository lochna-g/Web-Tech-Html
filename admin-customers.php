<?php

require_once __DIR__ . '/includes/layout.php';

$user = currentUser();

if (!isAdmin($user)) {
    flash('Access denied. Administrators only.', 'error');
    redirect('login.php?next=admin-customers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf()) {
        flash('Invalid request.', 'error');
        redirect('admin-customers.php');
    }

    $userId = (int)($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'block' || $action === 'unblock') {

        $blocked = $action === 'block';

        if (setCustomerBlocked($userId, $blocked)) {

            if ($blocked) {
                flash('Customer successfully blocked.', 'success');
            } else {
                flash('Customer successfully unblocked.', 'success');
            }

        } else {
            flash('Customer could not be updated.', 'error');
        }
    }

    redirect('admin-customers.php');
}

$customers = [];

foreach (loadUsers() as $account) {
    if ($account['role'] === 'customer') {
        $customers[] = $account;
    }
}

pageHead('Manage Customers');
siteHeader();
?>

<main>

    <h2>Manage Customers</h2>

    <?= renderFlashes() ?>

    <p>
        <a href="admin.php" class="button-outline">
            Back to orders
        </a>
    </p>

    <section class="section">

        <h3>Registered customers</h3>

        <?php if (empty($customers)): ?>

            <p>No registered customers found.</p>

        <?php else: ?>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Username</th>
                            <th scope="col">Registered</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($customers as $customer): ?>

                        <tr>
                            <td><?= (int)$customer['id'] ?></td>

                            <td><?= e($customer['username']) ?></td>

                            <td>
                                <?= e(substr($customer['registered'], 0, 10)) ?>
                            </td>

                            <td>
                                <?= isBlocked($customer)
                                    ? 'Blocked' : 'Active' ?>
                            </td>

                            <td>
                                <form method="post"
                                      action="admin-customers.php">

                                    <?= csrfField() ?>

                                    <input type="hidden"
                                           name="user_id"
                                           value="<?= (int)$customer['id'] ?>">

                                    <?php if (isBlocked($customer)): ?>

                                        <button type="submit"
                                                name="action"
                                                value="unblock"
                                                class="button-outline">
                                            Unblock
                                        </button>

                                    <?php else: ?>

                                        <button type="submit"
                                                name="action"
                                                value="block"
                                                class="button-outline">
                                            Block
                                        </button>

                                    <?php endif; ?>

                                </form>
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