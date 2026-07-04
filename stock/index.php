<?php
/**
 * ============================================
 * Stock — Transaction History
 * ============================================
 * Displays all stock in/out transactions
 * with filtering options and links to
 * stock in/out operations.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Stock Management';
$activePage = 'stock';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Handle messages
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

// ============================================
// Filter Parameters
// ============================================
$typeFilter = $_GET['type'] ?? '';
$search     = trim($_GET['search'] ?? '');

// Build WHERE clause
$where = [];
$params = [];

if ($typeFilter === 'in' || $typeFilter === 'out') {
    $where[] = "sh.transaction_type = ?";
    $params[] = $typeFilter;
}

if (!empty($search)) {
    $where[] = "p.product_name LIKE ?";
    $params[] = "%{$search}%";
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

// ============================================
// Fetch Stock History
// ============================================
$sql = "
    SELECT 
        sh.id,
        sh.transaction_type,
        sh.quantity,
        sh.transaction_date,
        p.product_name,
        p.id AS product_id
    FROM stock_history sh
    JOIN products p ON sh.product_id = p.id
    {$whereClause}
    ORDER BY sh.transaction_date DESC
    LIMIT 100
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$history = $stmt->fetchAll();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>📈 Stock Management</h1>
    <div class="d-flex gap-1">
        <a href="stock_in.php" class="btn btn-success">+ Stock In</a>
        <a href="stock_out.php" class="btn btn-danger">− Stock Out</a>
    </div>
</div>

<!-- Messages -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <span>✓</span>
        <span><?php echo htmlspecialchars($success); ?></span>
        <button class="alert-close">&times;</button>
    </div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <span>✕</span>
        <span><?php echo htmlspecialchars($error); ?></span>
        <button class="alert-close">&times;</button>
    </div>
<?php endif; ?>

<!-- Stock History Card -->
<div class="card">
    <!-- Filter Toolbar -->
    <form method="GET" action="" class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" name="search" placeholder="Search by product name..."
                    value="<?php echo htmlspecialchars($search); ?>" autocomplete="off"
                >
            </div>
            <select name="type" class="filter-select" onchange="this.form.submit()">
                <option value="">All Transactions</option>
                <option value="in" <?php echo ($typeFilter === 'in') ? 'selected' : ''; ?>>Stock In</option>
                <option value="out" <?php echo ($typeFilter === 'out') ? 'selected' : ''; ?>>Stock Out</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline">Filter</button>
            <?php if (!empty($search) || !empty($typeFilter)): ?>
                <a href="index.php" class="btn btn-sm btn-outline">Clear</a>
            <?php endif; ?>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo count($history); ?> transaction(s)</span>
        </div>
    </form>

    <?php if (count($history) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $index => $h): ?>
                        <tr>
                            <td data-label="#"><?php echo $index + 1; ?></td>
                            <td data-label="Product">
                                <a href="../products/view.php?id=<?php echo $h['product_id']; ?>">
                                    <?php echo htmlspecialchars($h['product_name']); ?>
                                </a>
                            </td>
                            <td data-label="Type">
                                <?php if ($h['transaction_type'] === 'in'): ?>
                                    <span class="badge badge-success">Stock In</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Stock Out</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Quantity"><?php echo number_format($h['quantity']); ?></td>
                            <td data-label="Date">
                                <?php echo date('M d, Y h:i A', strtotime($h['transaction_date'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📈</div>
            <h3>No Transactions Found</h3>
            <p>Start by adding a stock in or stock out transaction.</p>
            <div class="d-flex gap-1" style="justify-content:center;">
                <a href="stock_in.php" class="btn btn-success">+ Stock In</a>
                <a href="stock_out.php" class="btn btn-danger">− Stock Out</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
