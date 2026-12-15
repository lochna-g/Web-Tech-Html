<?php
/* Shopping cart kept on the SERVER in $_SESSION['cart'].
   The session stores only product ID, size and quantity. Names and prices are always looked up again
   in data/products.json, so a visitor can never change a price.
   Prices in products.json are the shop prices including 19 % VAT. Money is calculated in cents (integers). */
require_once __DIR__ . '/auth.php';

const VAT_RATE = 0.19;
const MAX_QTY_PER_LINE = 20;

function cartKey(int $pid, int $size): string
{
    return $pid . '-' . $size;                 // same product + same size = one cart line
}

function cartData(): array
{
    return is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
}

function cartCount(): int
{
    $count = 0;
    foreach (cartData() as $item) {
        $count += (int)($item['qty'] ?? 0);
    }
    return $count;
}

/* Returns [ok, message]. */
function cartAdd(int $pid, int $size, int $qty): array
{
    $product = findProduct(loadProducts(), $pid);
    if ($product === null) {
        return [false, 'This product does not exist.'];
    }
    if (!in_array($size, array_map('intval', $product['sizes'] ?? []), true)) {
        return [false, 'Please choose one of the offered sizes.'];
    }
    if ($qty < 1) {
        return [false, 'The quantity must be at least 1.'];
    }
    $cart = cartData();
    $key = cartKey($pid, $size);
    $newQty = (int)($cart[$key]['qty'] ?? 0) + $qty;
    if ($newQty > MAX_QTY_PER_LINE) {
        return [false, 'You can order at most ' . MAX_QTY_PER_LINE . ' pairs of the same shoe and size.'];
    }
    $cart[$key] = ['pid' => $pid, 'size' => $size, 'qty' => $newQty];
    $_SESSION['cart'] = $cart;
    return [true, $qty . ' x ' . $product['name'] . ' (EU ' . $size . ') added to your cart.'];
}

function cartUpdate(string $key, int $qty): array
{
    $cart = cartData();
    if (!isset($cart[$key])) {
        return [false, 'This item is not in your cart.'];
    }
    if ($qty < 1) {
        return cartRemove($key);
    }
    if ($qty > MAX_QTY_PER_LINE) {
        return [false, 'You can order at most ' . MAX_QTY_PER_LINE . ' pairs of the same shoe and size.'];
    }
    $cart[$key]['qty'] = $qty;
    $_SESSION['cart'] = $cart;
    return [true, 'Quantity updated.'];
}

function cartRemove(string $key): array
{
    $cart = cartData();
    if (!isset($cart[$key])) {
        return [false, 'This item is not in your cart.'];
    }
    unset($cart[$key]);
    $_SESSION['cart'] = $cart;
    return [true, 'Item removed from your cart.'];
}

function cartClear(): void
{
    $_SESSION['cart'] = [];
}

function toCents(float $euro): int
{
    return (int)round($euro * 100);
}

function formatMoney(int $cents): string
{
    return "\u{20AC} " . number_format($cents / 100, 2, '.', '');
}

/* The cart lines with current data from products.json (lines of products that no longer exist are dropped). */
function cartLines(): array
{
    $products = loadProducts();
    $cart = cartData();
    $lines = [];
    $changed = false;
    foreach ($cart as $key => $item) {
        $p = findProduct($products, (int)($item['pid'] ?? 0));
        if ($p === null) {
            unset($cart[$key]);
            $changed = true;
            continue;
        }
        $qty = max(1, (int)$item['qty']);
        $unit = toCents((float)$p['price']);
        $lines[] = [
            'key' => (string)$key, 'pid' => (int)$p['pid'], 'sku' => (string)($p['sku'] ?? ''),
            'name' => (string)$p['name'], 'image' => (string)$p['imagepath'],
            'size' => (int)$item['size'], 'qty' => $qty,
            'unit_cents' => $unit, 'line_cents' => $unit * $qty,
        ];
    }
    if ($changed) {
        $_SESSION['cart'] = $cart;
    }
    return $lines;
}

/* Totals including the loyalty discount. The shop prices already contain VAT, so VAT is the part of the
   final total that belongs to the tax: net = total / 1.19, VAT = total - net. */
function calculateTotals(array $lines, int $discountPercent = 0): array
{
    $itemsGross = 0;
    foreach ($lines as $line) {
        $itemsGross += $line['line_cents'];
    }
    $discount = (int)round($itemsGross * $discountPercent / 100);
    $total = $itemsGross - $discount;
    $net = (int)round($total / (1 + VAT_RATE));
    return [
        'items_gross' => $itemsGross, 'discount_percent' => $discountPercent, 'discount' => $discount,
        'total' => $total, 'net' => $net, 'tax' => $total - $net, 'vat_rate' => VAT_RATE,
    ];
}

/* Empty (outline) and filled cart icon, used on the cart page. js/cart.js draws the same icons in the menu. */
function cartIcon(bool $filled): string
{
    $fill = $filled ? 'currentColor' : 'none';
    return '<svg viewBox="0 0 24 24" width="48" height="48" fill="' . $fill . '" stroke="currentColor" stroke-width="2" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/>'
         . '<circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>';
}
