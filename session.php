<?php

// Configure secure session cookie parameters
session_set_cookie_params([
    'lifetime' => 0,           // Session cookie expires when browser closes
    'path' => '/',             // Available on entire domain
    'domain' => '',            // Current domain
    'secure' => false,         // Set to true if using HTTPS
    'httponly' => true,        // Prevent JavaScript access to session cookies
    'samesite' => 'Lax'        // CSRF protection - Lax is a good balance
]);

// Start the session
session_start();

// Regenerate session ID periodically for added security
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if (time() - $_SESSION['CREATED'] > 1800) {
    // Regenerate after 30 minutes
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}
?>
