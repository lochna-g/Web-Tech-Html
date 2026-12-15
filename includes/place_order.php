<?php
/* Creates an order and saves it in data/orders.json. Used by checkout.php. */
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/discounts.php';

/* Returns [true, orderId] or [false, errorMessage]. Everything is recalculated on the server. */
function placeOrder(array $user, array $lines): array
{
    if (!$lines) {
        return [false, 'Your cart is empty.'];
    }
    // read the customer again: a customer who was blocked in the meantime must not order
    $fresh = findUserByName((string)$user['username']);
    if ($fresh === null || isBlocked($fresh)) {
        return [false, 'Your account is blocked, so you cannot place orders. Please contact support.'];
    }

    $result = [false, 'The order could not be saved. Please try again.'];
    $saved = modifyJsonFile('orders.json', function (array $data) use ($fresh, $lines, &$result) {
        $orders = is_array($data['orders'] ?? null) ? $data['orders'] : [];

        // order number and discount are decided inside the lock, so two parallel orders cannot get the same number
        $orderNumber = countCustomerOrders($fresh['username'], $orders) + 1;
        $percent = discountPercentForOrderNumber($orderNumber);
        $totals = calculateTotals($lines, $percent);

        $ids = array_column($orders, 'id');
        $id = $ids ? max($ids) + 1 : 1;
        $now = date('Y-m-d H:i:s');

        $items = [];
        foreach ($lines as $line) {
            $items[] = [
                'pid' => $line['pid'], 'sku' => $line['sku'], 'name' => $line['name'], 'size' => $line['size'],
                'qty' => $line['qty'], 'unit_price' => $line['unit_cents'] / 100, 'line_total' => $line['line_cents'] / 100,
            ];
        }
        $orders[] = [
            'id' => $id, 'order_number' => $orderNumber, 'user' => $fresh['username'],
            'created' => $now, 'updated' => $now, 'status' => 'new', 'reject_reason' => null,
            'items' => $items,
            'subtotal' => $totals['items_gross'] / 100, 'discount_percent' => $percent,
            'discount_amount' => $totals['discount'] / 100, 'total' => $totals['total'] / 100,
            'net' => $totals['net'] / 100, 'tax' => $totals['tax'] / 100, 'vat_rate' => VAT_RATE,
        ];
        $data['orders'] = $orders;
        $result = [true, $id];
        return $data;
    }, ['orders' => []]);

    return $saved === null ? [false, 'The order could not be saved. Please try again.'] : $result;
}
