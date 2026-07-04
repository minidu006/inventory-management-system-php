<?php
/**
 * ============================================
 * Products — View Detail
 * ============================================
 * Displays full details of a single product
 * including image, category, supplier, and
 * stock history.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Product Details';
$activePage = 'products';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);

// ============================================
// Fetch Product with Category & Supplier
// ============================================
$stmt = $pdo->prepare("
    SELECT 
        p.*,
        c.category_name,
        s.supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php?error=' . urlencode('Product not found.'));
    exit();
}

// Update page title
$pageTitle = $product['product_name'];

// Fetch recent stock history for this product
$stmt = $pdo->prepare("
    SELECT * FROM stock_history 
    WHERE product_id = ? 
    ORDER BY transaction_date DESC 
    LIMIT 10
");
$stmt->execute([$id]);
$stockHistory = $stmt->fetchAll();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>🏷️ <?php echo htmlspecialchars($product['product_name']); ?></h1>
    <div class="d-flex gap-1">
        <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn btn-warning">✏️ Edit</a>
        <a href="index.php" class="btn btn-outline">← Back</a>
    </div>
</div>

<!-- Product Detail Card -->
<div class="card mb-2">
    <div class="product-detail">
        <!-- Product Image -->
        <div>
            <?php if (!empty($product['image']) && file_exists('../assets/uploads/' . $product['image'])): ?>
                <img src="../assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                     class="product-image-large">
            <?php else: ?>
                <div class="product-image-large" style="display:flex;align-items:center;justify-content:center;font-size:4rem;background:var(--gray-100);border-radius:var(--border-radius-lg);">
                    📷
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Product Info -->
        <div>
            <div class="detail-row">
                <span class="detail-label">Product Name</span>
                <span class="detail-value"><?php echo htmlspecialchars($product['product_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Category</span>
                <span class="detail-value">
                    <span class="badge badge-primary"><?php echo htmlspecialchars($product['category_name']); ?></span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Supplier</span>
                <span class="detail-value"><?php echo htmlspecialchars($product['supplier_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Price</span>
                <span class="detail-value font-bold">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Quantity</span>
                <span class="detail-value">
                    <?php if ($product['quantity'] < 10): ?>
                        <span class="badge badge-danger"><?php echo $product['quantity']; ?> (Low Stock)</span>
                    <?php else: ?>
                        <span class="badge badge-success"><?php echo $product['quantity']; ?></span>
                    <?php endif; ?>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Description</span>
                <span class="detail-value"><?php echo nl2br(htmlspecialchars($product['description'] ?: 'No description provided.')); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Added On</span>
                <span class="detail-value"><?php echo date('F d, Y h:i A', strtotime($product['created_at'])); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Stock History for this Product -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Stock History</h2>
    </div>

    <?php if (count($stockHistory) > 0): ?>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stockHistory as $sh): ?>
                        <tr>
                            <td data-label="Type">
                                <?php if ($sh['transaction_type'] === 'in'): ?>
                                    <span class="badge badge-success">Stock In</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Stock Out</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Quantity"><?php echo number_format($sh['quantity']); ?></td>
                            <td data-label="Date"><?php echo date('M d, Y h:i A', strtotime($sh['transaction_date'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3>No Stock History</h3>
            <p>No stock movements recorded for this product yet.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
