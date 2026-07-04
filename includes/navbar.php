<?php
/**
 * ============================================
 * Top Navbar
 * ============================================
 * Top navigation bar with page title,
 * hamburger toggle (mobile), and user info.
 * 
 * Usage: Set $pageTitle before including.
 * Requires auth.php to be included first
 * for getCurrentUser() and getUserInitials().
 * ============================================
 */

// Get current user data
$currentUser = getCurrentUser();
$userInitials = getUserInitials($currentUser['fullname']);
?>
<!-- Main Content Area -->
<main class="main-content">
    
    <!-- Top Navbar -->
    <header class="navbar">
        <div class="navbar-left">
            <!-- Hamburger Toggle (visible on mobile) -->
            <button class="navbar-toggle" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                ☰
            </button>
            <h1 class="navbar-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
        </div>

        <div class="navbar-right">
            <!-- User Profile -->
            <a href="<?php echo $basePath; ?>profile/index.php" class="navbar-user">
                <div class="navbar-avatar">
                    <?php echo htmlspecialchars($userInitials); ?>
                </div>
                <div class="navbar-user-info">
                    <span class="navbar-user-name"><?php echo htmlspecialchars($currentUser['fullname']); ?></span>
                    <span class="navbar-user-role"><?php echo htmlspecialchars(ucfirst($currentUser['role'])); ?></span>
                </div>
            </a>
        </div>
    </header>

    <!-- Page Content -->
    <div class="content-wrapper">
