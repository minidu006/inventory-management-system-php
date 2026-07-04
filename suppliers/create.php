<?php
/**
 * ============================================
 * Suppliers — Create New
 * ============================================
 * Form to add a new supplier with name, phone,
 * email, and address fields.
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Add Supplier';
$activePage = 'suppliers';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Initialize form values
$supplierName = '';
$phone = '';
$email = '';
$address = '';
$error = '';

// ============================================
// Handle Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $supplierName = trim($_POST['supplier_name'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    
    // Validate required fields
    if (empty($supplierName)) {
        $error = 'Supplier name is required.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Insert new supplier
        $stmt = $pdo->prepare("
            INSERT INTO suppliers (supplier_name, phone, email, address) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$supplierName, $phone, $email, $address]);
        
        header('Location: index.php?success=' . urlencode('Supplier "' . $supplierName . '" added successfully!'));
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
    <h1>🚚 Add New Supplier</h1>
    <a href="index.php" class="btn btn-outline">← Back to Suppliers</a>
</div>

<!-- Create Supplier Form -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <form method="POST" action="" data-validate>
        
        <!-- Row: Name and Phone -->
        <div class="form-row">
            <div class="form-group">
                <label for="supplier_name" class="form-label">Supplier Name <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    id="supplier_name" 
                    name="supplier_name" 
                    class="form-control" 
                    placeholder="Enter supplier name"
                    value="<?php echo htmlspecialchars($supplierName); ?>"
                    required
                    autofocus
                >
            </div>
            <div class="form-group">
                <label for="phone" class="form-label">Phone Number</label>
                <input 
                    type="text" 
                    id="phone" 
                    name="phone" 
                    class="form-control" 
                    placeholder="e.g., +1-555-0101"
                    value="<?php echo htmlspecialchars($phone); ?>"
                >
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                class="form-control" 
                placeholder="e.g., supplier@example.com"
                value="<?php echo htmlspecialchars($email); ?>"
            >
        </div>

        <!-- Address -->
        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea 
                id="address" 
                name="address" 
                class="form-control" 
                placeholder="Enter full address"
                rows="3"
            ><?php echo htmlspecialchars($address); ?></textarea>
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">
                ✓ Save Supplier
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
