<?php
/**
 * ============================================
 * Root Index — Entry Point
 * ============================================
 * Redirects users to the dashboard if logged in,
 * or to the login page if not authenticated.
 * ============================================
 */

session_start();

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to dashboard
    header('Location: dashboard/index.php');
    exit();
} else {
    // Redirect to login page
    header('Location: auth/login.php');
    exit();
}
