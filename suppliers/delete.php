<?php
/**
 * ============================================
 * Suppliers — Delete
 * ============================================
 * Deletes a supplier by ID after checking
 * that no products are associated with it.
 * ============================================
 */

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid supplier ID.'));
    exit();
}

// ============================================
// Check for Associated Products
// ============================================
$stmt = $pdo->prepare("SELECT COUNT(*) AS count FROM products WHERE supplier_id = ?");
$stmt->execute([$id]);
$productCount = $stmt->fetch()['count'];

if ($productCount > 0) {
    header('Location: index.php?error=' . urlencode('Cannot delete this supplier. It has ' . $productCount . ' product(s) associated with it.'));
    exit();
}

// ============================================
// Delete the Supplier
// ============================================
$stmt = $pdo->prepare("SELECT supplier_name FROM suppliers WHERE id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch();

if (!$supplier) {
    header('Location: index.php?error=' . urlencode('Supplier not found.'));
    exit();
}

$stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php?success=' . urlencode('Supplier "' . $supplier['supplier_name'] . '" deleted successfully!'));
exit();
