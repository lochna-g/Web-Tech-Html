<?php
/* Shared page frame (head, header with navigation + cart icon, footer), so the menu exists only once.
   Usage:  require_once 'includes/layout.php';  pageHead('Title');  siteHeader();  ... siteFooter();
   Pages inside a sub-folder (category/men.php) first write:  define('SITE_ROOT_PREFIX', '../');  so all links get a "../". */
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/wishlist.php';

/* "" for pages in the main folder, "../" for pages in category/ */
function rootPrefix(): string
{
    return defined('SITE_ROOT_PREFIX') ? SITE_ROOT_PREFIX : '';
}

function pageHead(string $title, array $extraCss = [], array $extraJs = [], string $bodyClass = 'hs'): void
{
    $r = rootPrefix();
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
       . '<link rel="preconnect" href="https://fonts.googleapis.com">'
       . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
       . '<link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">'
       . '<link rel="stylesheet" href="' . $r . 'style.css">';
    foreach ($extraCss as $css) {
        echo '<link rel="stylesheet" href="' . e($r . $css) . '">';
    }
    echo '<link rel="stylesheet" href="' . $r . 'css/cart.css"><link rel="stylesheet" href="' . $r . 'css/dark.css">'
       . '<script src="' . $r . 'js/theme.js"></script>';
    foreach ($extraJs as $js) {
        echo '<script src="' . e($r . $js) . '" defer></script>';
    }
    echo '<script src="' . $r . 'js/cart.js" defer></script><script src="' . $r . 'js/wishlist.js" defer></script>'
       . '<title>' . e($title) . ' - HypeStep</title></head><body class="' . e($bodyClass) . '">';
}

/* The cart link in the menu: outline icon when empty, filled icon + number when it contains items. */
function cartNavLink(): string
{
    $count = cartCount();
    $filled = $count > 0;
    $label = $filled ? "Cart, $count item" . ($count === 1 ? '' : 's') : 'Cart, empty';
    return '<a href="' . rootPrefix() . 'shoppingcart.php" class="cart-link' . ($filled ? ' is-filled' : '') . '" aria-label="' . e($label) . '">'
         . '<span class="cart-icon">' . cartIcon($filled) . '</span> Cart '
         . '<span class="cart-badge" data-cart-count' . ($filled ? '' : ' hidden') . '>' . $count . '</span></a>';
}

/* $withSearch = true adds the search box of the home page. */
function siteHeader(bool $withSearch = false): void
{
    $r = rootPrefix();
    $user = currentUser();
    echo '<header class="site-header"><nav class="site-nav" aria-label="Main navigation">'
       . '<a href="' . $r . 'index.php" class="logo"><img src="' . $r . 'Images/HypeStep sneaker logo with motion emblem.png" alt="HypeStep home" width="200" height="100"></a>'
       . '<ul class="nav-links">'
       . '<li><a href="' . $r . 'customer.php">Profile</a></li>'
       . (isAdmin($user)? '<li><a href="' . $r . 'admin.php">Admin</a></li>': '')
       . '<li><a href="' . $r . 'category/women.php">Women</a></li>'
       . '<li><a href="' . $r . 'category/men.php">Men</a></li>'
       . '<li><a href="' . $r . 'wishlist.php">Wishlist</a></li>'
       . '<li>' . cartNavLink() . '</li>'
       . ($user ? '<li><a href="' . $r . 'logout.php">Logout</a></li>'
                : '<li><a href="' . $r . 'login.php">Login</a></li><li><a href="' . $r . 'registration.php">Registration</a></li>')
       . '<li><a href="' . $r . 'about.php">About</a></li></ul>';
    if ($withSearch) {
        echo '<form class="header-search" role="search" action="' . $r . 'search.php" method="get">'
           . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>'
           . '<input type="search" name="search" placeholder="Search for sneakers..." aria-label="Search for sneakers"></form>';
    }
    echo '</nav></header>';
    if ($user !== null) {
        echo '<p class="login-info">Logged in as <strong>' . e($user['username']) . '</strong>'
           . (isBlocked($user) ? ' (account blocked)' : '') . '</p>';
    }
}

/* $newsletter = true adds the newsletter box; $extraScripts are loaded at the end of the page. */
function siteFooter(bool $newsletter = false, string $description = 'Sneakers that fit your style and make every step count.', array $extraScripts = []): void
{
    $r = rootPrefix();
    echo '<footer class="site-footer">';
    if ($newsletter) {
        echo '<div class="newsletter"><h3>Stay up to date about our latest offers</h3><form action="#" method="post">'
           . '<label for="newsletter-email" class="visually-hidden">E-mail address</label>'
           . '<input type="email" id="newsletter-email" name="newsletter-email" placeholder="Enter your email address" autocomplete="email" required>'
           . '<button type="submit">Subscribe to Newsletter</button></form></div>';
    }
    echo '<div class="footer-inner">'
       . '<div><p class="footer-brand">HypeStep</p><p>' . e($description) . '</p></div>'
       . '<div><h4>Shop</h4><ul><li><a href="' . $r . 'category/women.php">Women</a></li><li><a href="' . $r . 'category/men.php">Men</a></li>'
       . '<li><a href="' . $r . 'wishlist.php">Wishlist</a></li><li><a href="' . $r . 'shoppingcart.php">Cart</a></li></ul></div>'
       . '<div><h4>Account</h4><ul><li><a href="' . $r . 'customer.php">Profile</a></li><li><a href="' . $r . 'login.php">Login</a></li>'
       . '<li><a href="' . $r . 'registration.php">Registration</a></li><li><a href="' . $r . 'logout.php">Logout</a></li></ul></div>'
       . '<div><h4>Company</h4><ul><li><a href="' . $r . 'about.php">About</a></li></ul></div></div>'
       . '<div class="footer-bottom"><p>&copy; 2026 HypeStep</p></div></footer>';
    foreach ($extraScripts as $js) {
        echo '<script src="' . e($r . $js) . '"></script>';
    }
    echo '</body></html>';
}

/* Wishlist heart button (a small POST form; js/wishlist.js turns it into an AJAX call). */
function wishlistButton(int $pid, ?array $user, string $return): string
{
    $on = wishlistHas($user, $pid);
    return '<form method="post" action="' . rootPrefix() . 'wishlist.php" class="wishlist-form js-wishlist-form">' . csrfField()
         . '<input type="hidden" name="action" value="toggle"><input type="hidden" name="pid" value="' . $pid . '">'
         . '<input type="hidden" name="return" value="' . e($return) . '">'
         . '<button type="submit" class="wishlist-btn' . ($on ? ' is-on' : '') . '" aria-pressed="' . ($on ? 'true' : 'false') . '">'
         . '<span class="heart" aria-hidden="true">' . ($on ? '&#9829;' : '&#9825;') . '</span> '
         . '<span class="wl-text">' . ($on ? 'On your wishlist' : 'Add to wishlist') . '</span></button></form>';
}