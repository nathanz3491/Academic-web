<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

// Clear session
$_SESSION = [];

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

set_flash('success', 'You have been logged out successfully.');
redirect('/');
