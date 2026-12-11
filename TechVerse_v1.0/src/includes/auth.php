<?php
/**
 * TechVerse - Authentication & Access Control
 *
 * Manages user sessions, authentication state, and CSRF tokens.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if the active session is authenticated
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Access Control Middleware: Requires active session or redirects to login
 */
function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Authentication required to access this resource.';
        header('Location: login.php');
        exit;
    }
}

/**
 * Retrieve active authenticated user profile
 */
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? 'Editorial Desk',
        'email' => $_SESSION['user_email'] ?? 'admin@techverse.io',
        'role' => $_SESSION['user_role'] ?? 'admin',
    ];
}

/**
 * Retrieve or generate session CSRF token
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Cryptographically verify CSRF token against active session
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
