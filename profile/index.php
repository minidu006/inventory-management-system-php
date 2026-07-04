<?php
/**
 * ============================================
 * Profile — View & Edit Profile
 * ============================================
 * Allows users to view and update their
 * profile information (fullname and email).
 * ============================================
 */

// --- Page Configuration ---
$pageTitle  = 'My Profile';
$activePage = 'profile';
$basePath   = '../';

// --- Authentication & Database ---
require_once '../includes/auth.php';
require_once '../config/database.php';

// Messages
$success = $_GET['success'] ?? '';
$error   = '';

// ============================================
// Fetch Current User Data from Database
// ============================================
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: ../auth/logout.php');
    exit();
}

$fullname = $user['fullname'];
$email    = $user['email'];

// ============================================
// Handle Profile Update
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    
    // Validation
    if (empty($fullname)) {
        $error = 'Full name is required.';
    } elseif (empty($email)) {
        $error = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check for duplicate email (excluding current user)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        
        if ($stmt->fetch()) {
            $error = 'This email is already used by another account.';
        } else {
            // Update user profile
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $_SESSION['user_id']]);
            
            // Update session variables
            $_SESSION['user_fullname'] = $fullname;
            $_SESSION['user_email']    = $email;
            
            header('Location: index.php?success=' . urlencode('Profile updated successfully!'));
            exit();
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
    <h1>👤 My Profile</h1>
    <a href="change_password.php" class="btn btn-outline">🔒 Change Password</a>
</div>

<!-- Messages -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <span>✓</span>
        <span><?php echo htmlspecialchars($success); ?></span>
        <button class="alert-close">&times;</button>
    </div>
<?php endif; ?>

<!-- Profile Card -->
<div class="card">
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <span>✕</span>
            <span><?php echo htmlspecialchars($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
    <?php endif; ?>

    <!-- User Info Header -->
    <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:2rem;padding-bottom:1.5rem;border-bottom:1px solid var(--gray-300);">
        <div class="navbar-avatar" style="width:72px;height:72px;font-size:1.5rem;">
            <?php echo htmlspecialchars(getUserInitials($fullname)); ?>
        </div>
        <div>
            <h2 style="font-size:1.3rem;font-weight:700;margin-bottom:0.25rem;"><?php echo htmlspecialchars($fullname); ?></h2>
            <p class="text-muted"><?php echo htmlspecialchars($email); ?></p>
            <span class="badge badge-primary"><?php echo htmlspecialchars(ucfirst($user['role'])); ?></span>
            <span class="text-muted text-small" style="margin-left:0.5rem;">
                Member since <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
            </span>
        </div>
    </div>

    <!-- Edit Profile Form -->
    <form method="POST" action="" data-validate>
        
        <div class="form-group">
            <label for="fullname" class="form-label">Full Name <span class="text-danger">*</span></label>
            <input 
                type="text" id="fullname" name="fullname" class="form-control" 
                placeholder="Enter your full name"
                value="<?php echo htmlspecialchars($fullname); ?>" required
            >
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
            <input 
                type="email" id="email" name="email" class="form-control" 
                placeholder="Enter your email"
                value="<?php echo htmlspecialchars($email); ?>" required
            >
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-lg">✓ Update Profile</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
