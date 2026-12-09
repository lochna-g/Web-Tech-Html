<?php
/* Helper functions for reading the product data (Sheet 4, Task 3 + 4). */

const PRODUCTS_FILE = __DIR__ . '/../data/products.json';

/* Reads data/products.json and returns the list of products.
   Returns an empty array if the file is missing or contains invalid JSON. */
function loadProducts(): array
{
    if (!is_readable(PRODUCTS_FILE)) {
        return [];
    }
    $data = json_decode(file_get_contents(PRODUCTS_FILE), true);
    if (!is_array($data) || !isset($data['product']) || !is_array($data['product'])) {
        return [];
    }
    return $data['product'];
}

/* Returns the product with the given pid or null if it does not exist. */
function findProduct(array $products, int $pid): ?array
{
    foreach ($products as $product) {
        if ((int)$product['pid'] === $pid) {
            return $product;
        }
    }
    return null;
}

/* Checks one URL parameter. Returns [pid, errorMessage]; exactly one of them is null.
   Cases: parameter missing, empty, not a positive whole number, or unknown product. */
function checkPidParameter(string $name, array $products): array
{
    if (!isset($_GET[$name])) {
        return [null, "Parameter is missing!"];
    }
    $raw = $_GET[$name];
    if (is_array($raw)) {
        return [null, "Invalid value for the parameter!"];
    }
    $raw = trim($raw);
    if ($raw === '') {
        return [null, "No value for the parameter!"];
    }
    $pid = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($pid === false) {
        return [null, "The product ID must be a positive whole number."];
    }
    if (findProduct($products, $pid) === null) {
        return [null, "No product with the ID " . $pid . " exists."];
    }
    return [$pid, null];
}

/* Price in the same format as on the old pages, e.g. 69.99 */
function formatPrice(float $price): string
{
    return number_format($price, 2, '.', '');
}

/* Short HTML escape helper */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
