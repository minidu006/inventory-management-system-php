<?php
/**
 * ============================================
 * Products — Delete
 * ============================================
 * Deletes a product and its associated image
 * file from the uploads directory.
 * ============================================
 */

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid product ID.'));
    exit();
}

// ============================================
// Fetch Product to Get Image Filename
// ============================================
$stmt = $pdo->prepare("SELECT product_name, image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php?error=' . urlencode('Product not found.'));
    exit();
}

// ============================================
// Delete Associated Stock History
// ============================================
$stmt = $pdo->prepare("DELETE FROM stock_history WHERE product_id = ?");
$stmt->execute([$id]);

// ============================================
// Delete the Product
// ============================================
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
$stmt->execute([$id]);

// ============================================
// Remove Image File if it Exists
// ============================================
if (!empty($product['image'])) {
    $imagePath = '../assets/uploads/' . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Redirect with success message
header('Location: index.php?success=' . urlencode('Product "' . $product['product_name'] . '" deleted successfully!'));
exit();
