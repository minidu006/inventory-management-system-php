<?php
/**
 * ============================================
 * Products — List All
 * ============================================
 * Displays products in a paginated, searchable
 * table with category filtering.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Products';
$activePage = 'products';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Handle messages
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

// ============================================
// Pagination & Filtering Parameters
// ============================================
$perPage     = 10;
$currentPage = max(1, intval($_GET['page'] ?? 1));
$search      = trim($_GET['search'] ?? '');
$categoryFilter = intval($_GET['category'] ?? 0);

// Build WHERE clause dynamically
$where = [];
$params = [];

if (!empty($search)) {
    $where[] = "(p.product_name LIKE ? OR p.description LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

if ($categoryFilter > 0) {
    $where[] = "p.category_id = ?";
    $params[] = $categoryFilter;
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

// ============================================
// Count Total Products (for pagination)
// ============================================
$countSql = "SELECT COUNT(*) AS total FROM products p {$whereClause}";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalProducts = $stmt->fetch()['total'];
$totalPages = max(1, ceil($totalProducts / $perPage));

// Ensure current page is within bounds
$currentPage = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $perPage;

// ============================================
// Fetch Products for Current Page
// ============================================
$sql = "
    SELECT 
        p.id, p.product_name, p.price, p.quantity, p.image, p.created_at,
        c.category_name,
        s.supplier_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    {$whereClause}
    ORDER BY p.created_at DESC
    LIMIT {$perPage} OFFSET {$offset}
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// ============================================
// Fetch All Categories (for filter dropdown)
// ============================================
$categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name")->fetchAll();

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>🏷️ Products</h1>
    <a href="create.php" class="btn btn-primary">+ Add Product</a>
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

<!-- Products Table Card -->
<div class="card">
    <!-- Search & Filter Toolbar -->
    <form method="GET" action="" class="toolbar">
        <div class="toolbar-left">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search products..."
                    value="<?php echo htmlspecialchars($search); ?>"
                    autocomplete="off"
                >
            </div>
            <select name="category" class="filter-select" onchange="this.form.submit()">
                <option value="0">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($categoryFilter === $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-outline">Search</button>
            <?php if (!empty($search) || $categoryFilter > 0): ?>
                <a href="index.php" class="btn btn-sm btn-outline">Clear</a>
            <?php endif; ?>
        </div>
        <div>
            <span class="text-muted text-small"><?php echo $totalProducts; ?> product(s) found</span>
        </div>
    </form>

    <?php if (count($products) > 0): ?>
        <div class="table-container">
            <table class="data-table" id="dataTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td data-label="Image">
                                <?php if (!empty($prod['image']) && file_exists('../assets/uploads/' . $prod['image'])): ?>
                                    <img src="../assets/uploads/<?php echo htmlspecialchars($prod['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($prod['product_name']); ?>"
                                         class="product-image-thumb">
                                <?php else: ?>
                                    <div class="product-image-thumb" style="background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">📷</div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Product">
                                <strong><?php echo htmlspecialchars($prod['product_name']); ?></strong>
                            </td>
                            <td data-label="Category">
                                <span class="badge badge-primary"><?php echo htmlspecialchars($prod['category_name']); ?></span>
                            </td>
                            <td data-label="Supplier">
                                <?php echo htmlspecialchars($prod['supplier_name']); ?>
                            </td>
                            <td data-label="Price">
                                $<?php echo number_format($prod['price'], 2); ?>
                            </td>
                            <td data-label="Qty">
                                <?php if ($prod['quantity'] < 10): ?>
                                    <span class="badge badge-danger"><?php echo $prod['quantity']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-success"><?php echo $prod['quantity']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Actions">
                                <div class="table-actions">
                                    <a href="view.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-outline" title="View">
                                        👁️
                                    </a>
                                    <a href="edit.php?id=<?php echo $prod['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                        ✏️
                                    </a>
                                    <button 
                                        class="btn btn-sm btn-danger" 
                                        onclick="confirmDelete('delete.php?id=<?php echo $prod['id']; ?>', '<?php echo htmlspecialchars(addslashes($prod['product_name'])); ?>')"
                                        title="Delete"
                                    >
                                        🗑️
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php
                // Build base URL for pagination links
                $queryParams = [];
                if (!empty($search)) $queryParams['search'] = $search;
                if ($categoryFilter > 0) $queryParams['category'] = $categoryFilter;
                ?>

                <!-- Previous Button -->
                <?php if ($currentPage > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($queryParams, ['page' => $currentPage - 1])); ?>">← Prev</a>
                <?php else: ?>
                    <span class="disabled">← Prev</span>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $currentPage): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?<?php echo http_build_query(array_merge($queryParams, ['page' => $i])); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <!-- Next Button -->
                <?php if ($currentPage < $totalPages): ?>
                    <a href="?<?php echo http_build_query(array_merge($queryParams, ['page' => $currentPage + 1])); ?>">Next →</a>
                <?php else: ?>
                    <span class="disabled">Next →</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🏷️</div>
            <h3>No Products Found</h3>
            <p>
                <?php if (!empty($search) || $categoryFilter > 0): ?>
                    Try adjusting your search or filter criteria.
                <?php else: ?>
                    Start by adding your first product.
                <?php endif; ?>
            </p>
            <a href="create.php" class="btn btn-primary">+ Add Product</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
