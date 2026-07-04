<?php
/**
 * ============================================
 * Stock — Stock Out
 * ============================================
 * Removes stock from a product. Validates
 * that sufficient stock exists. Updates the
 * product quantity and records the transaction.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Stock Out';
$activePage = 'stock';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

$productId = 0;
$quantity   = '';
$error      = '';

// Fetch all products for dropdown
$products = $pdo->query("
    SELECT id, product_name, quantity 
    FROM products 
    ORDER BY product_name
")->fetchAll();

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity  = trim($_POST['quantity'] ?? '');
    
    // Validation
    if ($productId <= 0) {
        $error = 'Please select a product.';
    } elseif (!is_numeric($quantity) || intval($quantity) <= 0) {
        $error = 'Please enter a valid quantity (greater than 0).';
    } else {
        $qty = intval($quantity);
        
        // Fetch product to check current stock
        $stmt = $pdo->prepare("SELECT id, product_name, quantity FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            $error = 'Selected product does not exist.';
        } elseif ($qty > $product['quantity']) {
            // Prevent negative stock
            $error = 'Insufficient stock! Available: ' . $product['quantity'] . ' units. You requested: ' . $qty . ' units.';
        } else {
            // Begin transaction
            $pdo->beginTransaction();
            
            try {
                // Update product quantity (decrease)
                $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                $stmt->execute([$qty, $productId]);
                
                // Record in stock history
                $stmt = $pdo->prepare("
                    INSERT INTO stock_history (product_id, transaction_type, quantity) 
                    VALUES (?, 'out', ?)
                ");
                $stmt->execute([$productId, $qty]);
                
                $pdo->commit();
                
                header('Location: index.php?success=' . urlencode($qty . ' unit(s) removed from "' . $product['product_name'] . '" successfully!'));
                exit();
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = 'An error occurred. Please try again.';
            }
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
    <h1>📤 Stock Out</h1>
    <a href="index.php" class="btn btn-outline">← Back to Stock</a>
</div>

<!-- Stock Out Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <div class="alert alert-warning">
        <span>⚠️</span>
        <span>Stock Out removes quantity from the selected product. Ensure sufficient stock is available.</span>
    </div>

    <form method="POST" action="" data-validate>
        
        <!-- Product Selection -->
        <div class="form-group">
            <label for="product_id" class="form-label">Select Product <span class="text-danger">*</span></label>
            <select id="product_id" name="product_id" class="form-control" required>
                <option value="">— Select Product —</option>
                <?php foreach ($products as $prod): ?>
                    <option value="<?php echo $prod['id']; ?>" <?php echo ($productId == $prod['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($prod['product_name']); ?> 
                        (Available: <?php echo $prod['quantity']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Quantity -->
        <div class="form-group">
            <label for="quantity" class="form-label">Quantity to Remove <span class="text-danger">*</span></label>
            <input 
                type="number" id="quantity" name="quantity" class="form-control" 
                placeholder="Enter quantity" min="1"
                value="<?php echo htmlspecialchars($quantity); ?>" required
            >
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-danger btn-lg">📤 Remove Stock</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
