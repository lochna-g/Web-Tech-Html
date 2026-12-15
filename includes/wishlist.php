<?php
/* Customer wishlist, stored per user in data/wishlists.json:  { "wishlists": { "Sneaker_Fan": [6, 11] } } */
require_once __DIR__ . '/auth.php';

function wishlistFor(string $username): array
{
    $data = readJsonFile('wishlists.json', ['wishlists' => []]);
    $list = $data['wishlists'][$username] ?? [];
    return is_array($list) ? array_map('intval', $list) : [];
}

function wishlistHas(?array $user, int $pid): bool
{
    return $user !== null && in_array($pid, wishlistFor($user['username']), true);
}

function wishlistCount(?array $user): int
{
    return $user === null ? 0 : count(wishlistFor($user['username']));
}

/* mode: 'toggle', 'add' or 'remove'. Returns [ok, isOnWishlist, message]. */
function wishlistChange(array $user, int $pid, string $mode): array
{
    if (findProduct(loadProducts(), $pid) === null) {
        return [false, false, 'This product does not exist.'];
    }
    $now = false;
    $saved = modifyJsonFile('wishlists.json', function (array $data) use ($user, $pid, $mode, &$now) {
        $lists = is_array($data['wishlists'] ?? null) ? $data['wishlists'] : [];
        $list = array_map('intval', $lists[$user['username']] ?? []);
        $has = in_array($pid, $list, true);
        $add = $mode === 'add' || ($mode === 'toggle' && !$has);
        if ($add && !$has) {
            $list[] = $pid;
        } elseif (!$add) {
            $list = array_values(array_diff($list, [$pid]));
        }
        $now = $add;
        $lists[$user['username']] = array_values($list);
        $data['wishlists'] = $lists;
        return $data;
    }, ['wishlists' => []]);
    if ($saved === null) {
        return [false, false, 'The wishlist could not be saved.'];
    }
    return [true, $now, $now ? 'Added to your wishlist.' : 'Removed from your wishlist.'];
}
