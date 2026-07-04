<?php
/**
 * ============================================
 * First-Time Setup Script
 * ============================================
 * Run this ONCE after importing the database
 * to set up the admin user with a properly
 * hashed password.
 * 
 * ACCESS: http://localhost/inventory-system/setup.php
 * DELETE THIS FILE after running it!
 * ============================================
 */

require_once 'config/database.php';

$message = '';
$messageType = '';

try {
    // Generate proper password hash for 'admin123'
    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Check if admin user already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['admin@admin.com']);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // Update existing admin password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, 'admin@admin.com']);
        $message = 'Admin password has been updated successfully!';
    } else {
        // Insert admin user
        $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Administrator', 'admin@admin.com', $hashedPassword, 'admin']);
        $message = 'Admin user created successfully!';
    }
    
    $messageType = 'success';
    $message .= '<br><br><strong>Login Credentials:</strong><br>Email: admin@admin.com<br>Password: admin123';
    $message .= '<br><br><span style="color:#d63031;">⚠️ DELETE this file (setup.php) after setup is complete!</span>';
    
} catch (Exception $e) {
    $message = 'Setup failed: ' . $e->getMessage();
    $messageType = 'error';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup — Inventory System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">⚙️</div>
                <h1>System Setup</h1>
                <p>First-time configuration</p>
            </div>

            <?php if ($messageType === 'success'): ?>
                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>
                <a href="auth/login.php" class="btn btn-primary btn-block btn-lg">Go to Login →</a>
            <?php else: ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
