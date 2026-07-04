<?php
/**
 * ============================================
 * Stock — Stock In
 * ============================================
 * Adds stock to a product. Updates the
 * product quantity and records the transaction
 * in stock_history.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Stock In';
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
        
        // Verify product exists
        $stmt = $pdo->prepare("SELECT id, product_name FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            $error = 'Selected product does not exist.';
        } else {
            // Begin transaction for data integrity
            $pdo->beginTransaction();
            
            try {
                // Update product quantity (increase)
                $stmt = $pdo->prepare("UPDATE products SET quantity = quantity + ? WHERE id = ?");
                $stmt->execute([$qty, $productId]);
                
                // Record in stock history
                $stmt = $pdo->prepare("
                    INSERT INTO stock_history (product_id, transaction_type, quantity) 
                    VALUES (?, 'in', ?)
                ");
                $stmt->execute([$productId, $qty]);
                
                $pdo->commit();
                
                header('Location: index.php?success=' . urlencode($qty . ' unit(s) added to "' . $product['product_name'] . '" successfully!'));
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
    <h1>📥 Stock In</h1>
    <a href="index.php" class="btn btn-outline">← Back to Stock</a>
</div>

<!-- Stock In Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <div class="alert alert-info">
        <span>ℹ️</span>
        <span>Stock In adds quantity to the selected product's inventory.</span>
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
                        (Current: <?php echo $prod['quantity']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Quantity -->
        <div class="form-group">
            <label for="quantity" class="form-label">Quantity to Add <span class="text-danger">*</span></label>
            <input 
                type="number" id="quantity" name="quantity" class="form-control" 
                placeholder="Enter quantity" min="1"
                value="<?php echo htmlspecialchars($quantity); ?>" required
            >
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-success btn-lg">📥 Add Stock</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
