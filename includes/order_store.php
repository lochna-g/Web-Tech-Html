<?php
/* Reading orders (data/orders.json). Shared with the order management pages.

   Order record:
   { "id": 1, "order_number": 3, "user": "Sneaker_Fan", "created": "2026-12-15 17:00:00", "updated": "...",
     "status": "new", "reject_reason": null,
     "items": [ { "pid": 6, "sku": "sneaker006", "name": "UrbanCourt Men", "size": 42, "qty": 2,
                  "unit_price": 69.99, "line_total": 139.98 } ],
     "subtotal": 139.98, "discount_percent": 0, "discount_amount": 0.0,
     "total": 139.98, "net": 117.63, "tax": 22.35, "vat_rate": 0.19 }
   Status values: new, processing, finished, rejected, cancelled */
require_once __DIR__ . '/storage.php';

const ORDER_STATUSES = ['new', 'processing', 'finished', 'rejected', 'cancelled'];
const STATUSES_NOT_COUNTED = ['rejected', 'cancelled'];   // these orders do not count towards the "every 10th order" discount

function loadOrders(): array
{
    $data = readJsonFile('orders.json', ['orders' => []]);
    return is_array($data['orders'] ?? null) ? $data['orders'] : [];
}

function ordersOfCustomer(string $username): array
{
    return array_values(array_filter(loadOrders(), fn($o) => ($o['user'] ?? '') === $username));
}

/* Number of orders of this customer that count for the loyalty discount. */
function countCustomerOrders(string $username, ?array $orders = null): int
{
    $orders = $orders ?? loadOrders();
    $count = 0;
    foreach ($orders as $order) {
        if (($order['user'] ?? '') === $username && !in_array($order['status'] ?? 'new', STATUSES_NOT_COUNTED, true)) {
            $count++;
        }
    }
    return $count;
}
