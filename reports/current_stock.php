<?php
/**
 * ============================================
 * Reports — Current Stock
 * ============================================
 * Displays all products with their current
 * stock quantities, sorted by name.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Current Stock Report';
$activePage = 'reports';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// ============================================
// Fetch All Products with Stock Info
// ============================================
$stmt = $pdo->query("
    SELECT 
        p.id, p.product_name, p.price, p.quantity,
        c.category_name,
        s.supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    ORDER BY p.product_name ASC
");
$products = $stmt->fetchAll();

// Calculate totals
$totalQty   = array_sum(array_column($products, 'quantity'));
$totalValue = 0;
foreach ($products as $p) {
    $totalValue += $p['price'] * $p['quantity'];
}

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>📦 Current Stock Report</h1>
    <a href="index.php" class="btn btn-outline">← Back to Reports</a>
</div>

<!-- Summary Stats -->
<div class="dashboard-cards" style="margin-bottom:1.5rem;">
    <div class="summary-card card-primary">
        <div class="card-icon">📦</div>
        <div class="card-info">
            <h3><?php echo number_format($totalQty); ?></h3>
            <p>Total Units</p>
        </div>
    </div>
    <div class="summary-card card-success">
        <div class="card-icon">💰</div>
        <div class="card-info">
            <h3>$<?php echo number_format($totalValue, 2); ?></h3>
            <p>Total Stock Value</p>
        </div>
    </div>
</div>

<!-- Stock Table -->
<div class="card">
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search products..." autocomplete="off">
            </div>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo count($products); ?> product(s)</span>
        </div>
    </div>

    <?php if (count($products) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $p): ?>
                        <tr>
                            <td data-label="#"><?php echo $i + 1; ?></td>
                            <td data-label="Product"><strong><?php echo htmlspecialchars($p['product_name']); ?></strong></td>
                            <td data-label="Category"><?php echo htmlspecialchars($p['category_name']); ?></td>
                            <td data-label="Supplier"><?php echo htmlspecialchars($p['supplier_name']); ?></td>
                            <td data-label="Price">$<?php echo number_format($p['price'], 2); ?></td>
                            <td data-label="Qty"><?php echo number_format($p['quantity']); ?></td>
                            <td data-label="Value">$<?php echo number_format($p['price'] * $p['quantity'], 2); ?></td>
                            <td data-label="Status">
                                <?php if ($p['quantity'] == 0): ?>
                                    <span class="badge badge-danger">Out of Stock</span>
                                <?php elseif ($p['quantity'] < 10): ?>
                                    <span class="badge badge-warning">Low Stock</span>
                                <?php else: ?>
                                    <span class="badge badge-success">In Stock</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No Products</h3>
            <p>Add products to see stock levels.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
