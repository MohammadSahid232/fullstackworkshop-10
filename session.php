<?php
// session.php - Handles session management

if (session_status() === PHP_SESSION_NONE) {
    // Secure Session Cookie Configuration (Duplicate of db.php or centralized here)
    // Ideally, db.php starts the session, but we'll ensure it's started here if not.
    // Given db.php already starts session, we might just rely on that, 
    // but strictly, session.php should manage session logic.
    // For this setup, we assume db.php is valid, but let's add the check.
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => 'localhost', // Adjust as needed
        'secure' => false, // Set to true if using HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
?>