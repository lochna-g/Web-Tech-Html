<?php
/* Receives add / update / remove / clear for the shopping cart (POST only, CSRF protected).
   Normal form post  -> message + redirect back (works without JavaScript).
   js/cart.js (fetch) -> JSON answer, the page is not reloaded. */
require_once __DIR__ . '/includes/cart.php';

$wantsJson = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

function answer(bool $ok, string $message, bool $wantsJson, string $return): void
{
    if ($wantsJson) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'count' => cartCount()]);
        exit;
    }
    flash($message, $ok ? 'success' : 'error', $ok ? ['href' => 'shoppingcart.php', 'label' => 'View cart'] : null);
    redirect($return);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    redirect('shoppingcart.php');
}
$return = safeLocalUrl($_POST['return'] ?? null, 'shoppingcart.php');
if (!verifyCsrf()) {
    http_response_code(400);
    answer(false, 'Your session expired. Please try again.', $wantsJson, $return);
}

$action = (string)($_POST['action'] ?? '');
$qty = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
$qty = $qty === false ? 0 : $qty;

switch ($action) {
    case 'add':
        $pid = filter_var($_POST['pid'] ?? '', FILTER_VALIDATE_INT);
        $size = filter_var($_POST['size'] ?? '', FILTER_VALIDATE_INT);
        if ($pid === false || $size === false) {
            [$ok, $msg] = [false, 'Please choose a size before adding the shoe to your cart.'];
        } else {
            [$ok, $msg] = cartAdd($pid, $size, $qty);
        }
        break;
    case 'update':
        [$ok, $msg] = cartUpdate((string)($_POST['key'] ?? ''), $qty);
        break;
    case 'remove':
        [$ok, $msg] = cartRemove((string)($_POST['key'] ?? ''));
        break;
    case 'clear':
        cartClear();
        [$ok, $msg] = [true, 'Your cart is empty now.'];
        break;
    default:
        [$ok, $msg] = [false, 'Unknown action.'];
}
if (!$ok && $wantsJson) {
    http_response_code(422);
}
answer($ok, $msg, $wantsJson, $return);
