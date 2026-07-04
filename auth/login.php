<?php
/**
 * ============================================
 * Login Page
 * ============================================
 * Handles user authentication with email and
 * password. Sets session variables on success.
 * Uses password_verify() for secure checking.
 * ============================================
 */

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard/index.php');
    exit();
}

// Include database connection
require_once '../config/database.php';

// Initialize variables
$email = '';
$error = '';

// ============================================
// Handle Login Form Submission
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and sanitize inputs
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Look up user by email using prepared statement
        $stmt = $pdo->prepare("SELECT id, fullname, email, password, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful — set session variables
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_fullname'] = $user['fullname'];
            $_SESSION['user_email']    = $user['email'];
            $_SESSION['user_role']     = $user['role'];
            
            // Redirect to dashboard
            header('Location: ../dashboard/index.php');
            exit();
        } else {
            // Invalid credentials
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to the Inventory Management System">
    <title>Login — Inventory System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Login Page Container -->
    <div class="login-page">
        <div class="login-card">
            
            <!-- Login Header -->
            <div class="login-header">
                <div class="login-logo">📦</div>
                <h1>Welcome Back</h1>
                <p>Sign in to your inventory dashboard</p>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <span>⚠️</span>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="" data-validate>
                
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control" 
                        placeholder="Enter your email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                        autofocus
                    >
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="loginBtn">
                    Sign In
                </button>
            </form>

            <!-- Footer Info -->
            <p class="text-center text-muted text-small mt-2">
                Default: admin@admin.com / admin123
            </p>
        </div>
    </div>

    <!-- JavaScript for form validation -->
    <script src="../assets/js/app.js"></script>
</body>
</html>
