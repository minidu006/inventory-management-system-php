<?php
/**
 * ============================================
 * Suppliers — List All
 * ============================================
 * Displays all suppliers in a searchable table
 * with add, edit, and delete options.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Suppliers';
$activePage = 'suppliers';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Handle messages from redirects
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

// ============================================
// Fetch All Suppliers with Product Counts
// ============================================
$stmt = $pdo->query("
    SELECT 
        s.id, 
        s.supplier_name,
        s.phone,
        s.email,
        s.address,
        COUNT(p.id) AS product_count
    FROM suppliers s
    LEFT JOIN products p ON s.id = p.supplier_id
    GROUP BY s.id, s.supplier_name, s.phone, s.email, s.address
    ORDER BY s.supplier_name ASC
");
$suppliers = $stmt->fetchAll();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>🚚 Suppliers</h1>
    <a href="create.php" class="btn btn-primary">+ Add Supplier</a>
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

<!-- Suppliers Table Card -->
<div class="card">
    <!-- Search Toolbar -->
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Search suppliers..." autocomplete="off">
            </div>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo count($suppliers); ?> total suppliers</span>
        </div>
    </div>

    <?php if (count($suppliers) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Supplier Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suppliers as $index => $sup): ?>
                        <tr>
                            <td data-label="#"><?php echo $index + 1; ?></td>
                            <td data-label="Supplier Name">
                                <strong><?php echo htmlspecialchars($sup['supplier_name']); ?></strong>
                                <?php if (!empty($sup['address'])): ?>
                                    <br><span class="text-muted text-small"><?php echo htmlspecialchars(substr($sup['address'], 0, 50)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Phone">
                                <?php echo htmlspecialchars($sup['phone'] ?: '—'); ?>
                            </td>
                            <td data-label="Email">
                                <?php echo htmlspecialchars($sup['email'] ?: '—'); ?>
                            </td>
                            <td data-label="Products">
                                <span class="badge badge-primary"><?php echo $sup['product_count']; ?></span>
                            </td>
                            <td data-label="Actions">
                                <div class="table-actions">
                                    <a href="edit.php?id=<?php echo $sup['id']; ?>" class="btn btn-sm btn-warning">
                                        ✏️ Edit
                                    </a>
                                    <button 
                                        class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete('delete.php?id=<?php echo $sup['id']; ?>', '<?php echo htmlspecialchars(addslashes($sup['supplier_name'])); ?>')"
                                    >
                                        🗑️ Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🚚</div>
            <h3>No Suppliers Found</h3>
            <p>Start by adding your first supplier.</p>
            <a href="create.php" class="btn btn-primary">+ Add Supplier</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
