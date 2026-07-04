<?php
/**
 * ============================================
 * Products — Create New
 * ============================================
 * Form to add a new product with image upload,
 * category/supplier dropdowns, and validation.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Add Product';
$activePage = 'products';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Initialize form values
$productName = '';
$categoryId  = 0;
$supplierId  = 0;
$price       = '';
$quantity    = '';
$description = '';
$error       = '';

// Fetch categories and suppliers for dropdowns
$categories = $pdo->query("SELECT id, category_name FROM categories ORDER BY category_name")->fetchAll();
$suppliers  = $pdo->query("SELECT id, supplier_name FROM suppliers ORDER BY supplier_name")->fetchAll();

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $productName = trim($_POST['product_name'] ?? '');
    $categoryId  = intval($_POST['category_id'] ?? 0);
    $supplierId  = intval($_POST['supplier_id'] ?? 0);
    $price       = trim($_POST['price'] ?? '');
    $quantity    = trim($_POST['quantity'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageName   = null;
    
    // ---- Validation ----
    if (empty($productName)) {
        $error = 'Product name is required.';
    } elseif ($categoryId <= 0) {
        $error = 'Please select a category.';
    } elseif ($supplierId <= 0) {
        $error = 'Please select a supplier.';
    } elseif (!is_numeric($price) || floatval($price) < 0) {
        $error = 'Please enter a valid price.';
    } elseif (!is_numeric($quantity) || intval($quantity) < 0) {
        $error = 'Please enter a valid quantity.';
    } else {
        // ---- Handle Image Upload ----
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileSize    = $_FILES['image']['size'];
            $fileType    = $_FILES['image']['type'];
            $fileName    = $_FILES['image']['name'];
            
            // Allowed file types
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $allowedExts  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $fileExt      = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Validate file type
            if (!in_array($fileType, $allowedTypes) || !in_array($fileExt, $allowedExts)) {
                $error = 'Invalid image format. Allowed: JPG, PNG, GIF, WEBP.';
            }
            // Validate file size (max 2MB)
            elseif ($fileSize > 2 * 1024 * 1024) {
                $error = 'Image size must be less than 2MB.';
            } else {
                // Generate unique filename
                $imageName = 'product_' . uniqid() . '.' . $fileExt;
                $uploadDir = '../assets/uploads/';
                
                // Create upload directory if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Move uploaded file
                if (!move_uploaded_file($fileTmpPath, $uploadDir . $imageName)) {
                    $error = 'Failed to upload image. Please try again.';
                    $imageName = null;
                }
            }
        }
        
        // ---- Insert Product if no errors ----
        if (empty($error)) {
            $stmt = $pdo->prepare("
                INSERT INTO products (category_id, supplier_id, product_name, description, price, quantity, image)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $categoryId, $supplierId, $productName,
                $description, floatval($price), intval($quantity), $imageName
            ]);
            
            header('Location: index.php?success=' . urlencode('Product "' . $productName . '" added successfully!'));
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
    <h1>🏷️ Add New Product</h1>
    <a href="index.php" class="btn btn-outline">← Back to Products</a>
</div>

<!-- Create Product Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data" data-validate>
        
        <!-- Product Name -->
        <div class="form-group">
            <label for="product_name" class="form-label">Product Name <span class="text-danger">*</span></label>
            <input 
                type="text" id="product_name" name="product_name" class="form-control" 
                placeholder="Enter product name"
                value="<?php echo htmlspecialchars($productName); ?>" required autofocus
            >
        </div>

        <!-- Category & Supplier Row -->
        <div class="form-row">
            <div class="form-group">
                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">— Select Category —</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($categoryId == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                <select id="supplier_id" name="supplier_id" class="form-control" required>
                    <option value="">— Select Supplier —</option>
                    <?php foreach ($suppliers as $sup): ?>
                        <option value="<?php echo $sup['id']; ?>" <?php echo ($supplierId == $sup['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sup['supplier_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Price & Quantity Row -->
        <div class="form-row">
            <div class="form-group">
                <label for="price" class="form-label">Price ($) <span class="text-danger">*</span></label>
                <input 
                    type="number" id="price" name="price" class="form-control" 
                    placeholder="0.00" step="0.01" min="0"
                    value="<?php echo htmlspecialchars($price); ?>" required
                >
            </div>
            <div class="form-group">
                <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                <input 
                    type="number" id="quantity" name="quantity" class="form-control" 
                    placeholder="0" min="0"
                    value="<?php echo htmlspecialchars($quantity); ?>" required
                >
            </div>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description" class="form-label">Description</label>
            <textarea 
                id="description" name="description" class="form-control" 
                placeholder="Enter product description" rows="4"
            ><?php echo htmlspecialchars($description); ?></textarea>
        </div>

        <!-- Image Upload -->
        <div class="form-group">
            <label for="image" class="form-label">Product Image</label>
            <input 
                type="file" id="image" name="image" class="form-control" 
                accept="image/jpeg,image/png,image/gif,image/webp"
                onchange="previewImage(this, 'imagePreview')"
            >
            <span class="form-text">Max 2MB. Allowed: JPG, PNG, GIF, WEBP</span>
            <div class="image-preview" id="imagePreview">
                <span class="placeholder-text">No image selected</span>
            </div>
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">✓ Save Product</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
