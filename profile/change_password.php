<?php
/**
 * ============================================
 * Profile — Change Password
 * ============================================
 * Allows users to change their password.
 * Requires current password verification.
 * Uses password_hash() and password_verify().
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'Change Password';
$activePage = 'profile';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

$error   = '';
$success = '';

// ============================================
// Handle Password Change
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($currentPassword)) {
        $error = 'Current password is required.';
    } elseif (empty($newPassword)) {
        $error = 'New password is required.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'New password must be at least 6 characters long.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New password and confirmation do not match.';
    } else {
        // Verify current password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            // Hash and update new password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $_SESSION['user_id']]);
            
            $success = 'Password changed successfully!';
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
    <h1>🔒 Change Password</h1>
    <a href="index.php" class="btn btn-outline">← Back to Profile</a>
</div>

<!-- Change Password Form -->
<div class="card">
    
    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?php echo htmlspecialchars($success); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <div class="alert alert-info">
        <span>ℹ️</span>
        <span>Password must be at least 6 characters long.</span>
    </div>

    <form method="POST" action="" data-validate>
        
        <!-- Current Password -->
        <div class="form-group">
            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
            <input 
                type="password" id="current_password" name="current_password" class="form-control" 
                placeholder="Enter your current password" required
            >
        </div>

        <!-- New Password -->
        <div class="form-group">
            <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
            <input 
                type="password" id="new_password" name="new_password" class="form-control" 
                placeholder="Enter new password (min 6 characters)" required minlength="6"
            >
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
            <input 
                type="password" id="confirm_password" name="confirm_password" class="form-control" 
                placeholder="Re-enter new password" required
            >
        </div>

        <!-- Submit -->
        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">🔒 Change Password</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
