<?php
/**
 * ============================================
 * Suppliers — Edit
 * ============================================
 * Form to edit an existing supplier.
 * Pre-fills with current data.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Edit Supplier';
$activePage = 'suppliers';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Get supplier ID
$id = intval($_GET['id'] ?? 0);
$error = '';

// ============================================
// Fetch Existing Supplier Data
// ============================================
$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch();

if (!$supplier) {
    header('Location: index.php?error=' . urlencode('Supplier not found.'));
    exit();
}

// Pre-fill form values
$supplierName = $supplier['supplier_name'];
$phone        = $supplier['phone'];
$email        = $supplier['email'];
$address      = $supplier['address'];

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $supplierName = trim($_POST['supplier_name'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    
    if (empty($supplierName)) {
        $error = 'Supplier name is required.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Update supplier
        $stmt = $pdo->prepare("
            UPDATE suppliers 
            SET supplier_name = ?, phone = ?, email = ?, address = ? 
            WHERE id = ?
        ");
        $stmt->execute([$supplierName, $phone, $email, $address, $id]);
        
        header('Location: index.php?success=' . urlencode('Supplier updated successfully!'));
        exit();
    }
}

// --- Include Layout ---
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1>🚚 Edit Supplier</h1>
    <a href="index.php" class="btn btn-outline">← Back to Suppliers</a>
</div>

<!-- Edit Supplier Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <form method="POST" action="" data-validate>
        
        <div class="form-row">
            <div class="form-group">
                <label for="supplier_name" class="form-label">Supplier Name <span class="text-danger">*</span></label>
                <input 
                    type="text" id="supplier_name" name="supplier_name" class="form-control" 
                    placeholder="Enter supplier name"
                    value="<?php echo htmlspecialchars($supplierName); ?>" required autofocus
                >
            </div>
            <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input 
                    type="text" id="phone" name="phone" class="form-control" 
                    placeholder="e.g., +1-555-0101"
                    value="<?php echo htmlspecialchars($phone); ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input 
                type="email" id="email" name="email" class="form-control" 
                placeholder="e.g., supplier@example.com"
                value="<?php echo htmlspecialchars($email); ?>"
            >
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" class="form-control" placeholder="Enter full address" rows="3"><?php echo htmlspecialchars($address); ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">✓ Update Supplier</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
