<?php
/**
 * Homepage - Redirects to appropriate page
 */

require_once __DIR__ . '/bootstrap.php';

// Check if user is logged in
if (Auth::check()) {
    // Redirect to dashboard
    header('Location: dashboard.php');
} else {
    // Redirect to login
    header('Location: login.php');
}
exit;
