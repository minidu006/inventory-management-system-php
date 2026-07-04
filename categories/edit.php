<?php
/**
 * ============================================
 * Categories — Edit
 * ============================================
 * Form to edit an existing category.
 * Pre-fills with current data and validates.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Edit Category';
$activePage = 'categories';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Get category ID from URL
$id = intval($_GET['id'] ?? 0);
$error = '';

// ============================================
// Fetch Existing Category Data
// ============================================
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

// Redirect if category not found
if (!$category) {
    header('Location: index.php?error=' . urlencode('Category not found.'));
    exit();
}

$categoryName = $category['category_name'];

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $categoryName = trim($_POST['category_name'] ?? '');
    
    // Validate: not empty
    if (empty($categoryName)) {
        $error = 'Category name is required.';
    } else {
        // Check for duplicate (excluding current category)
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE category_name = ? AND id != ?");
        $stmt->execute([$categoryName, $id]);
        
        if ($stmt->fetch()) {
            $error = 'A category with this name already exists.';
        } else {
            // Update category
            $stmt = $pdo->prepare("UPDATE categories SET category_name = ? WHERE id = ?");
            $stmt->execute([$categoryName, $id]);
            
            header('Location: index.php?success=' . urlencode('Category updated successfully!'));
            exit();
        }
    }
}

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>📁 Edit Category</h1>
    <a href="index.php" class="btn btn-outline">← Back to Categories</a>
</div>

<!-- Edit Category Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <form method="POST" action="" data-validate>
        
        <!-- Category Name -->
        <div class="form-group">
            <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
            <input 
                type="text" 
                id="category_name" 
                name="category_name" 
                class="form-control" 
                placeholder="Enter category name"
                value="<?php echo htmlspecialchars($categoryName); ?>"
                required
                autofocus
            >
        </div>

        <!-- Submit Button -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">
                ✓ Update Category
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
