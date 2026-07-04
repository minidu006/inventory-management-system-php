<?php
/**
 * ============================================
 * Header Include
 * ============================================
 * Contains the HTML head section with meta tags,
 * CSS links, and opens the body/app container.
 * Include this at the top of every page.
 * 
 * Usage: Set $pageTitle before including.
 * ============================================
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default page title if not set
if (!isset($pageTitle)) {
    $pageTitle = 'Inventory System';
}

// Determine base path for assets (relative to current file)
if (!isset($basePath)) {
    $basePath = '../';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inventory Management System - Manage products, categories, suppliers, and stock efficiently.">
    <title><?php echo htmlspecialchars($pageTitle); ?> — Inventory System</title>
    
    <!-- Global Stylesheet -->
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>
    <!-- App Container: Wraps sidebar and main content -->
    <div class="app-container">

    <!-- Sidebar Overlay (mobile backdrop) -->
    <div class="sidebar-overlay"></div>
