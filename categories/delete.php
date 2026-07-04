<?php
/**
 * ============================================
 * Categories — Delete
 * ============================================
 * Deletes a category by ID after checking
 * that no products are associated with it.
 * ============================================
 */

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Get category ID from URL
$id = intval($_GET['id'] ?? 0);

// Validate ID
if ($id <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid category ID.'));
    exit();
}

// ============================================
// Check for Associated Products
// ============================================
$stmt = $pdo->prepare("SELECT COUNT(*) AS count FROM products WHERE category_id = ?");
$stmt->execute([$id]);
$productCount = $stmt->fetch()['count'];

if ($productCount > 0) {
    // Cannot delete: category has associated products
    header('Location: index.php?error=' . urlencode('Cannot delete this category. It has ' . $productCount . ' product(s) associated with it.'));
    exit();
}

// ============================================
// Delete the Category
// ============================================
$stmt = $pdo->prepare("SELECT category_name FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: index.php?error=' . urlencode('Category not found.'));
    exit();
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$id]);

// Redirect with success message
header('Location: index.php?success=' . urlencode('Category "' . $category['category_name'] . '" deleted successfully!'));
exit();
