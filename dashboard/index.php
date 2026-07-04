<?php
/**
 * ============================================
 * Dashboard Page
 * ============================================
 * Displays summary cards with key metrics and
 * a table of recent stock activities.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
$basePath   = '../';

// --- Authentication Check ---
require_once '../includes/auth.php';

// --- Database Connection ---
require_once '../config/database.php';

// ============================================
// Fetch Dashboard Statistics
// ============================================

// Total Products
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $stmt->fetch()['total'];

// Total Categories
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM categories");
$totalCategories = $stmt->fetch()['total'];

// Total Suppliers
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM suppliers");
$totalSuppliers = $stmt->fetch()['total'];

// Low Stock Products (quantity < 10)
$stmt = $pdo->query("SELECT COUNT(*) AS total FROM products WHERE quantity < 10");
$lowStockCount = $stmt->fetch()['total'];

// Total Stock Quantity
$stmt = $pdo->query("SELECT COALESCE(SUM(quantity), 0) AS total FROM products");
$totalStock = $stmt->fetch()['total'];

// ============================================
// Fetch Recent Stock Activities (last 10)
// ============================================
$stmt = $pdo->query("
    SELECT 
        sh.id,
        sh.transaction_type,
        sh.quantity,
        sh.transaction_date,
        p.product_name
    FROM stock_history sh
    JOIN products p ON sh.product_id = p.id
    ORDER BY sh.transaction_date DESC
    LIMIT 10
");
$recentActivities = $stmt->fetchAll();

// --- Include Layout Components ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- ============================================
     Dashboard Summary Cards
     ============================================ -->
<div class="dashboard-cards">

    <!-- Total Products Card -->
    <div class="summary-card card-primary">
        <div class="card-icon">🏷️</div>
        <div class="card-info">
            <h3><?php echo number_format($totalProducts); ?></h3>
            <p>Total Products</p>
        </div>
    </div>

    <!-- Categories Card -->
    <div class="summary-card card-accent">
        <div class="card-icon">📁</div>
        <div class="card-info">
            <h3><?php echo number_format($totalCategories); ?></h3>
            <p>Categories</p>
        </div>
    </div>

    <!-- Suppliers Card -->
    <div class="summary-card card-success">
        <div class="card-icon">🚚</div>
        <div class="card-info">
            <h3><?php echo number_format($totalSuppliers); ?></h3>
            <p>Suppliers</p>
        </div>
    </div>

    <!-- Low Stock Card -->
    <div class="summary-card card-warning">
        <div class="card-icon">⚠️</div>
        <div class="card-info">
            <h3><?php echo number_format($lowStockCount); ?></h3>
            <p>Low Stock Items</p>
        </div>
    </div>

    <!-- Total Stock Card -->
    <div class="summary-card card-danger">
        <div class="card-icon">📦</div>
        <div class="card-info">
            <h3><?php echo number_format($totalStock); ?></h3>
            <p>Total Stock Qty</p>
        </div>
    </div>

</div>

<!-- ============================================
     Recent Stock Activities Table
     ============================================ -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Recent Stock Activities</h2>
        <a href="../stock/index.php" class="btn btn-sm btn-outline">View All</a>
    </div>

    <?php if (count($recentActivities) > 0): ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentActivities as $activity): ?>
                        <tr>
                            <td data-label="Product">
                                <?php echo htmlspecialchars($activity['product_name']); ?>
                            </td>
                            <td data-label="Type">
                                <?php if ($activity['transaction_type'] === 'in'): ?>
                                    <span class="badge badge-success">Stock In</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Stock Out</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Quantity">
                                <?php echo number_format($activity['quantity']); ?>
                            </td>
                            <td data-label="Date">
                                <?php echo date('M d, Y h:i A', strtotime($activity['transaction_date'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>No Recent Activities</h3>
            <p>Stock movements will appear here once you start adding them.</p>
        </div>
    <?php endif; ?>
</div>

<?php
// --- Include Footer ---
include '../includes/footer.php';
?>
