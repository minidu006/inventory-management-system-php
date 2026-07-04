<?php
/**
 * ============================================
 * Categories — List All
 * ============================================
 * Displays all categories in a searchable table
 * with options to add, edit, and delete.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Categories';
$activePage = 'categories';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// ============================================
// Handle Success/Error Messages from Redirects
// ============================================
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

// ============================================
// Fetch All Categories
// ============================================
$stmt = $pdo->query("
    SELECT 
        c.id, 
        c.category_name,
        COUNT(p.id) AS product_count
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.category_name
    ORDER BY c.category_name ASC
");
$categories = $stmt->fetchAll();

// --- Include Layout Components ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header with Add Button -->
<div class="page-header">
    <h1>📁 Categories</h1>
    <a href="create.php" class="btn btn-primary">+ Add Category</a>
</div>

<!-- Success/Error Messages -->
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

<!-- Categories Table Card -->
<div class="card">
    <!-- Search Toolbar -->
    <div class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search categories..."
                    autocomplete="off"
                >
            </div>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo count($categories); ?> total categories</span>
        </div>
    </div>

    <!-- Table -->
    <?php if (count($categories) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $index => $cat): ?>
                        <tr>
                            <td data-label="#"><?php echo $index + 1; ?></td>
                            <td data-label="Category Name">
                                <strong><?php echo htmlspecialchars($cat['category_name']); ?></strong>
                            </td>
                            <td data-label="Products">
                                <span class="badge badge-primary"><?php echo $cat['product_count']; ?></span>
                            </td>
                            <td data-label="Actions">
                                <div class="table-actions">
                                    <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                        ✏️ Edit
                                    </a>
                                    <button 
                                        class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete('delete.php?id=<?php echo $cat['id']; ?>', '<?php echo htmlspecialchars(addslashes($cat['category_name'])); ?>')"
                                        title="Delete"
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
            <div class="empty-icon">📁</div>
            <h3>No Categories Found</h3>
            <p>Start by adding your first category.</p>
            <a href="create.php" class="btn btn-primary">+ Add Category</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
