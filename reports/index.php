<?php
/**
 * ============================================
 * Reports — Navigation / Overview
 * ============================================
 * Landing page for the reports module.
 * Provides links to all available reports.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Reports';
$activePage = 'reports';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Quick stats for report cards
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$lowStock      = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity < 10")->fetchColumn();
$stockInCount  = $pdo->query("SELECT COUNT(*) FROM stock_history WHERE transaction_type = 'in'")->fetchColumn();
$stockOutCount = $pdo->query("SELECT COUNT(*) FROM stock_history WHERE transaction_type = 'out'")->fetchColumn();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>📋 Reports</h1>
</div>

<!-- Report Cards Grid -->
<div class="dashboard-cards">
    
    <!-- Current Stock Report -->
    <a href="current_stock.php" class="summary-card card-primary" style="cursor:pointer;text-decoration:none;">
        <div class="card-icon">📦</div>
        <div class="card-info">
            <h3><?php echo number_format($totalProducts); ?></h3>
            <p>Current Stock Report</p>
        </div>
    </a>

    <!-- Low Stock Report -->
    <a href="low_stock.php" class="summary-card card-warning" style="cursor:pointer;text-decoration:none;">
        <div class="card-icon">⚠️</div>
        <div class="card-info">
            <h3><?php echo number_format($lowStock); ?></h3>
            <p>Low Stock Report</p>
        </div>
    </a>

    <!-- Stock In History -->
    <a href="stock_in_history.php" class="summary-card card-success" style="cursor:pointer;text-decoration:none;">
        <div class="card-icon">📥</div>
        <div class="card-info">
            <h3><?php echo number_format($stockInCount); ?></h3>
            <p>Stock In History</p>
        </div>
    </a>

    <!-- Stock Out History -->
    <a href="stock_out_history.php" class="summary-card card-danger" style="cursor:pointer;text-decoration:none;">
        <div class="card-icon">📤</div>
        <div class="card-info">
            <h3><?php echo number_format($stockOutCount); ?></h3>
            <p>Stock Out History</p>
        </div>
    </a>

</div>

<?php include '../includes/footer.php'; ?>
