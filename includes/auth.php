<?php
/**
 * ============================================
 * Authentication Guard
 * ============================================
 * Include this file at the top of every
 * protected page to ensure only logged-in
 * users can access the page.
 * ============================================
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    // Calculate relative path to auth/login.php
    $loginPath = getLoginPath();
    header('Location: ' . $loginPath);
    exit();
}

/**
 * Determines the relative path to the login page
 * based on the current script's directory depth.
 * @return string Relative path to auth/login.php
 */
function getLoginPath() {
    $docRoot = $_SERVER['DOCUMENT_ROOT'];
    $scriptDir = dirname($_SERVER['SCRIPT_FILENAME']);
    
    // Calculate depth from inventory-system root
    // We need to go up from current directory to project root, then into auth/
    $currentDir = basename(dirname($_SERVER['SCRIPT_NAME']));
    
    return '../auth/login.php';
}

/**
 * Get the current logged-in user's data.
 * @return array User session data
 */
function getCurrentUser() {
    return [
        'id'       => $_SESSION['user_id'] ?? 0,
        'fullname' => $_SESSION['user_fullname'] ?? 'User',
        'email'    => $_SESSION['user_email'] ?? '',
        'role'     => $_SESSION['user_role'] ?? 'user',
    ];
}

/**
 * Get the user's initials for the avatar.
 * @param string $fullname The user's full name
 * @return string First letters of first and last name
 */
function getUserInitials($fullname) {
    $parts = explode(' ', trim($fullname));
    $initials = strtoupper(substr($parts[0], 0, 1));
    if (count($parts) > 1) {
        $initials .= strtoupper(substr(end($parts), 0, 1));
    }
    return $initials;
}
