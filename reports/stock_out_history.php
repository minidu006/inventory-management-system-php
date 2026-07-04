<?php
/**
 * ============================================
 * Reports — Stock Out History
 * ============================================
 * Shows all stock-out transactions with
 * date range filtering.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Stock Out History';
$activePage = 'reports';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Date filter parameters
$dateFrom = $_GET['date_from'] ?? '';
$dateTo   = $_GET['date_to'] ?? '';

// Build query
$where = ["sh.transaction_type = 'out'"];
$params = [];

if (!empty($dateFrom)) {
    $where[] = "DATE(sh.transaction_date) >= ?";
    $params[] = $dateFrom;
}
if (!empty($dateTo)) {
    $where[] = "DATE(sh.transaction_date) <= ?";
    $params[] = $dateTo;
}

$whereClause = 'WHERE ' . implode(' AND ', $where);

// Fetch stock out transactions
$sql = "
    SELECT 
        sh.id, sh.quantity, sh.transaction_date,
        p.product_name
    FROM stock_history sh
    JOIN products p ON sh.product_id = p.id
    {$whereClause}
    ORDER BY sh.transaction_date DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Calculate total quantity
$totalQty = array_sum(array_column($transactions, 'quantity'));

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>📤 Stock Out History</h1>
    <a href="index.php" class="btn btn-outline">← Back to Reports</a>
</div>

<!-- Date Filter -->
<div class="card mb-2">
    <form method="GET" action="" class="toolbar">
        <div class="toolbar-left">
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" style="margin-bottom:0.25rem;">From Date</label>
                <input type="date" name="date_from" class="form-control" 
                       value="<?php echo htmlspecialchars($dateFrom); ?>" style="width:auto;">
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" style="margin-bottom:0.25rem;">To Date</label>
                <input type="date" name="date_to" class="form-control" 
                       value="<?php echo htmlspecialchars($dateTo); ?>" style="width:auto;">
            </div>
            <button type="submit" class="btn btn-primary" style="align-self:flex-end;">Filter</button>
            <?php if (!empty($dateFrom) || !empty($dateTo)): ?>
                <a href="stock_out_history.php" class="btn btn-outline" style="align-self:flex-end;">Clear</a>
            <?php endif; ?>
        </div>
        <div>
            <span class="text-muted text-small">
                <?php echo count($transactions); ?> transaction(s) | 
                Total: <?php echo number_format($totalQty); ?> units
            </span>
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search by product..." autocomplete="off">
            </div>
        </div>
    </div>

    <?php if (count($transactions) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $i => $t): ?>
                        <tr>
                            <td data-label="#"><?php echo $i + 1; ?></td>
                            <td data-label="Product"><?php echo htmlspecialchars($t['product_name']); ?></td>
                            <td data-label="Quantity">
                                <span class="badge badge-danger">-<?php echo number_format($t['quantity']); ?></span>
                            </td>
                            <td data-label="Date">
                                <?php echo date('M d, Y h:i A', strtotime($t['transaction_date'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📤</div>
            <h3>No Stock Out Transactions</h3>
            <p>No stock-out transactions found for the selected period.</p>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
