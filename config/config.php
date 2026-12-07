<?php
/**
 * CIS324 Web Engineering - Global Application Configuration
 * Implements session hardening, environment constants, and base path detection.
 */

// Prevent multiple declarations
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Fashion Store');
    define('APP_VERSION', '1.0.0');
    define('CURRENCY', '$');
    
    // Base URL resolution (works seamlessly in root, subfolder, or localhost:8080)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim($scriptDir, '/');
    define('BASE_URL', $protocol . $host . $basePath);
    define('APP_ROOT', dirname(__DIR__));
    
    // Security & Session Hardening
    if (session_status() === PHP_SESSION_NONE) {
        $cookieParams = [
            'lifetime' => 0,                      // Session expires when browser closes
            'path'     => '/',                    // Global path ensures cookie is sent across URL encodings
            'domain'   => '',                     // Current host
            'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'), // Send only over HTTPS if available
            'httponly' => true,                   // Prevent JavaScript document.cookie access (Mitigates XSS cookie theft)
            'samesite' => 'Lax'                   // CSRF mitigation
        ];
        
        ini_set('session.use_only_cookies', 1);   // Disallow session ID in URL parameters (session.use_trans_sid = 0)
        ini_set('session.use_strict_mode', 1);    // Reject uninitialized session IDs
        session_set_cookie_params($cookieParams);
        session_name('CIS324_SESSID');
        session_start();
    }
}

