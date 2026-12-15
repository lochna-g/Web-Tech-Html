<?php
/* Automatic loyalty discounts: every 10th order of a customer gets 10 %, every 20th order gets 20 %. */
require_once __DIR__ . '/order_store.php';

/* "every N-th order" => percent. The highest rule comes first, because every 20th order is also a 10th. */
const DISCOUNT_RULES = [20 => 20, 10 => 10];

function discountPercentForOrderNumber(int $orderNumber): int
{
    foreach (DISCOUNT_RULES as $every => $percent) {
        if ($orderNumber > 0 && $orderNumber % $every === 0) {
            return $percent;
        }
    }
    return 0;
}

/* Smallest order number >= $from that gets a discount: [order_number, percent]. */
function nextDiscountOrder(int $from): array
{
    for ($n = max(1, $from); $n < $from + 25; $n++) {
        $percent = discountPercentForOrderNumber($n);
        if ($percent > 0) {
            return ['order_number' => $n, 'percent' => $percent];
        }
    }
    return ['order_number' => 10, 'percent' => 10];
}

function ordinal(int $n): string
{
    if (in_array($n % 100, [11, 12, 13], true)) {
        return $n . 'th';
    }
    return $n . (['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'][$n % 10]);
}

/* Discount information for the cart page. $user = null for guests. */
function customerDiscount(?array $user): array
{
    if ($user === null) {
        return ['order_number' => null, 'percent' => 0, 'next' => null];
    }
    $n = countCustomerOrders($user['username']) + 1;
    $percent = discountPercentForOrderNumber($n);
    $next = $percent > 0 ? nextDiscountOrder($n + 1) : nextDiscountOrder($n);
    return ['order_number' => $n, 'percent' => $percent, 'next' => $next];
}

/* One sentence for the cart / checkout page. */
function discountMessage(?array $user, array $discount): string
{
    if ($user === null) {
        return 'Log in to get automatic loyalty discounts: every 10th order gets 10 % off and every 20th order gets 20 % off.';
    }
    $n = $discount['order_number'];
    if ($discount['percent'] > 0) {
        return 'Congratulations! This is your ' . ordinal($n) . ' order, so ' . $discount['percent'] . ' % discount has been applied automatically.';
    }
    $next = $discount['next'];
    return 'This will be your ' . ordinal($n) . ' order. Your ' . ordinal($next['order_number']) . ' order gets ' . $next['percent'] . ' % off.';
}
