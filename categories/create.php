<?php
/**
 * ============================================
 * Categories — Create New
 * ============================================
 * Form to add a new category. Validates for
 * empty input and duplicate category names.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Add Category';
$activePage = 'categories';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Initialize variables
$categoryName = '';
$error = '';

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize input
    $categoryName = trim($_POST['category_name'] ?? '');
    
    // Validate: not empty
    if (empty($categoryName)) {
        $error = 'Category name is required.';
    } else {
        // Check for duplicate category name
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE category_name = ?");
        $stmt->execute([$categoryName]);
        
        if ($stmt->fetch()) {
            $error = 'A category with this name already exists.';
        } else {
            // Insert new category
            $stmt = $pdo->prepare("INSERT INTO categories (category_name) VALUES (?)");
            $stmt->execute([$categoryName]);
            
            // Redirect with success message
            header('Location: index.php?success=' . urlencode('Category "' . $categoryName . '" added successfully!'));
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
    <h1>📁 Add New Category</h1>
    <a href="index.php" class="btn btn-outline">← Back to Categories</a>
</div>

<!-- Create Category Form -->
<div class="card">
    
    <!-- Error Message -->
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
                placeholder="Enter category name (e.g., Electronics)"
                value="<?php echo htmlspecialchars($categoryName); ?>"
                required
                autofocus
            >
        </div>

        <!-- Submit Button -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">
                ✓ Save Category
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
