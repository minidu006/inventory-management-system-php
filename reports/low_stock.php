<?php
/**
 * ============================================
 * Reports — Low Stock
 * ============================================
 * Displays products with quantity less than 10.
 * Helps identify items needing restocking.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Low Stock Report';
$activePage = 'reports';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Low stock threshold
$threshold = 10;

// ============================================
// Fetch Low Stock Products
// ============================================
$stmt = $pdo->prepare("
    SELECT 
        p.id, p.product_name, p.price, p.quantity,
        c.category_name,
        s.supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    WHERE p.quantity < ?
    ORDER BY p.quantity ASC
");
$stmt->execute([$threshold]);
$products = $stmt->fetchAll();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>⚠️ Low Stock Report</h1>
    <a href="index.php" class="btn btn-outline">← Back to Reports</a>
</div>

<div class="alert alert-warning">
    <span>⚠️</span>
    <span>Showing products with quantity below <strong><?php echo $threshold; ?> units</strong>. Consider restocking these items.</span>
</div>

<!-- Low Stock Table -->
<div class="card">
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search products..." autocomplete="off">
            </div>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo count($products); ?> low stock item(s)</span>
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
                        <th>Status</th>
                        <th>Action</th>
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
                            <td data-label="Qty">
                                <?php if ($p['quantity'] == 0): ?>
                                    <span class="badge badge-danger"><?php echo $p['quantity']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-warning"><?php echo $p['quantity']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <?php echo ($p['quantity'] == 0) ? '<span class="badge badge-danger">Out of Stock</span>' : '<span class="badge badge-warning">Low Stock</span>'; ?>
                            </td>
                            <td data-label="Action">
                                <a href="../stock/stock_in.php" class="btn btn-sm btn-success">+ Restock</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">✅</div>
            <h3>All Stock Levels OK</h3>
            <p>No products are below the low stock threshold of <?php echo $threshold; ?> units.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
