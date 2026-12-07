<?php
/**
 * CIS324 Web Engineering - Global Helper Functions
 * Includes Sanitization, Validation, Security Guards, and Utility Helpers
 */

require_once __DIR__ . '/../config/config.php';

/**
 * Escapes output to prevent Cross-Site Scripting (XSS)
 * @param mixed $value
 * @return string
 */
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Generates an absolute application URL
 * @param string $path
 * @return string
 */
function url(string $path = ''): string {
    $cleanPath = ltrim($path, '/');
    return BASE_URL . ($cleanPath ? '/' . $cleanPath : '');
}

/**
 * Generates an asset URL
 * @param string $path
 * @return string
 */
function asset(string $path): string {
    return url($path);
}

/**
 * Performs safe HTTP redirection
 * @param string $path
 */
function redirect(string $path): void {
    if (strpos($path, 'http') !== 0) {
        $path = url($path);
    }
    header("Location: " . $path);
    exit;
}

/**
 * Sets a flash notification message into the session
 * @param string $type success|danger|warning|info
 * @param string $message
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Retrieves and clears the current flash notification
 * @return array|null
 */
function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Checks if the current session belongs to an authenticated user
 * @return bool
 */
function is_authenticated(): bool {
    return !empty($_SESSION['user']['id']);
}

/**
 * Checks if the authenticated user has administrative privileges
 * @return bool
 */
function is_admin(): bool {
    return is_authenticated() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

/**
 * Route Guard: Enforces authentication
 */
function require_auth(): void {
    if (!is_authenticated()) {
        set_flash('warning', 'Please sign in to proceed with your order.');
        redirect('index.php?page=login');
    }
}

/**
 * Route Guard: Enforces Admin role (Role-Based Access Control)
 */
function require_admin(): void {
    if (!is_admin()) {
        http_response_code(403);
        set_flash('danger', 'Access denied. Administrator privileges required.');
        redirect('index.php?page=home');
    }
}

/**
 * Generates or retrieves the active CSRF token for the session
 * @return string
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verifies a submitted CSRF token using constant-time comparison
 * @param string|null $token
 * @return bool
 */
function verify_csrf_token(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Server-side input sanitization pipeline
 * @param mixed $input
 * @return mixed
 */
function sanitize_input($input) {
    if (is_array($input)) {
        return array_map('sanitize_input', $input);
    }
    $trimmed = trim((string)$input);
    $stripped = strip_tags($trimmed);
    return $stripped;
}

/**
 * Server-side validation using Regular Expressions
 * @param string $type
 * @param string $value
 * @return bool
 */
function validate_field(string $type, string $value): bool {
    switch ($type) {
        case 'email':
            return (bool)filter_var($value, FILTER_VALIDATE_EMAIL) &&
                   (bool)preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $value);
        case 'phone':
            // Accepts local and international formats (+880..., 017..., (123) 456-7890)
            return (bool)preg_match('/^(\+?[0-9]{1,4}[\s-]?)?(\(?[0-9]{2,4}\)?[\s-]?)?[0-9]{3,4}[\s-]?[0-9]{3,6}$/', $value);
        case 'password':
            // Minimum 8 chars, at least 1 uppercase, 1 lowercase, 1 digit
            return (bool)preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $value);
        case 'price':
            return (bool)preg_match('/^\d+(\.\d{1,2})?$/', $value);
        case 'integer':
            return (bool)preg_match('/^\d+$/', $value);
        default:
            return !empty(trim($value));
    }
}

/**
 * Returns formatted currency amount
 * @param float $amount
 * @return string
 */
function format_price(float $amount): string {
    return CURRENCY . number_format($amount, 2);
}

/**
 * Computes total item count currently in the session shopping cart
 * @return int
 */
function cart_count(): int {
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    return array_sum($_SESSION['cart']);
}

