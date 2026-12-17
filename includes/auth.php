<?php
/* Login, session, CSRF token and flash messages. Include with require_once at the very top of a page
   (before any HTML), because it starts the session. */
require_once __DIR__ . '/storage.php';
require_once __DIR__ . '/products.php';     // provides e() for escaping

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- users (data/users.json) ---------- */
function loadUsers(): array
{
    $data = readJsonFile('users.json', ['users' => []]);
    return is_array($data['users'] ?? null) ? $data['users'] : [];
}

function findUserByName(string $username): ?array
{
    foreach (loadUsers() as $user) {
        if (($user['username'] ?? '') === $username) {
            return $user;
        }
    }
    return null;
}

/* The logged-in user, read fresh from the file so a block by the administrator takes effect immediately. */
function currentUser(): ?array
{
    $name = $_SESSION['user'] ?? null;
    if (!is_string($name)) {
        return null;
    }
    $user = findUserByName($name);
    if ($user === null) {
        unset($_SESSION['user']);
    }
    return $user;
}

function isBlocked(?array $user): bool
{
    return $user !== null && !empty($user['blocked']);
}

function isAdmin(?array $user): bool
{
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function loginUser(string $username, string $password): bool
{
    $user = findUserByName($username);
    if ($user === null || !password_verify($password, (string)($user['password_hash'] ?? ''))) {
        return false;
    }
    session_regenerate_id(true);            // protects against session fixation; the cart stays in the session
    $_SESSION['user'] = $user['username'];
    return true;
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* Same rules as js/validation.js, but checked on the server (JavaScript can be bypassed). */
function usernameError(string $username): ?string
{
    if (strlen($username) < 5) {
        return 'Username must contain at least 5 characters.';
    }
    if (!preg_match('/[A-Z]/', $username)) {
        return 'Username must contain an uppercase letter.';
    }
    if (!preg_match('/[a-z]/', $username)) {
        return 'Username must contain a lowercase letter.';
    }
    if (!preg_match('/^[A-Za-z0-9_.\-]+$/', $username)) {
        return "Username may only contain letters, digits, '_', '.' and '-'.";
    }
    return null;
}

function passwordError(string $password): ?string
{
    return strlen($password) < 10 ? 'Password must contain at least 10 characters.' : null;
}

/* Creates a customer account. Returns [ok, errorMessage]. */
function registerUser(string $username, string $password): array
{
    $error = usernameError($username) ?? passwordError($password);
    if ($error !== null) {
        return [false, $error];
    }
    $saved = modifyJsonFile('users.json', function (array $data) use ($username, $password, &$error) {
        $users = is_array($data['users'] ?? null) ? $data['users'] : [];
        foreach ($users as $u) {
            if (strcasecmp((string)($u['username'] ?? ''), $username) === 0) {
                $error = 'This username is already taken.';
                return $data;
            }
        }
        $ids = array_column($users, 'id');
        $users[] = [
            'id'            => $ids ? max($ids) + 1 : 1,
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'customer',
            'blocked'       => false,
            'registered'    => date('Y-m-d H:i:s'),
        ];
        $data['users'] = $users;
        return $data;
    }, ['users' => []]);
    if ($saved === null) {
        return [false, 'The account could not be saved. Please try again.'];
    }
    return [$error === null, $error];
}

/* ---------- CSRF protection for every POST form ---------- */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): bool
{
    $sent = $_POST['csrf'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $sent);
}

/* ---------- redirects and one-time messages ---------- */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* Only allows redirects to pages of this shop, e.g. "checkout.php" or "product.php?pid=6". */
function safeLocalUrl($url, string $fallback): string
{
    if (is_string($url) && preg_match('/^[A-Za-z][A-Za-z0-9_\-\/]*\.php(\?[A-Za-z0-9_=&%.\-]*)?$/', $url)) {
        return $url;
    }
    return $fallback;
}

function flash(string $text, string $type = 'info', ?array $link = null): void
{
    $_SESSION['flash'][] = ['text' => $text, 'type' => $type, 'link' => $link];
}

function renderFlashes(): string
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    $html = '';
    foreach ($messages as $m) {
        $html .= '<div class="notice notice-' . e($m['type']) . '" role="status">' . e($m['text']);
        if (!empty($m['link'])) {
            $html .= ' <a href="' . e($m['link']['href']) . '">' . e($m['link']['label']) . '</a>';
        }
        $html .= '</div>';
    }
    return $html;
}

function setCustomerBlocked(int $userId, bool $blocked): bool
{
    $updated = false;

    $saved = modifyJsonFile('users.json', function (array $data)
        use ($userId, $blocked, &$updated) {

        foreach ($data['users'] as &$user) {

            if ($user['id'] === $userId &&
                $user['role'] === 'customer') {

                $user['blocked'] = $blocked;

                $updated = true;
                break;
            }
        }

        return $data;

    }, ['users' => []]);

    return $saved !== null && $updated;
}
