<?php
/**
 * ============================================
 * Sidebar Navigation
 * ============================================
 * Collapsible sidebar with navigation links.
 * Highlights the active page automatically.
 * 
 * Usage: Set $activePage before including.
 * Example: $activePage = 'dashboard';
 * ============================================
 */

// Default active page
if (!isset($activePage)) {
    $activePage = '';
}
?>
<!-- Sidebar Navigation -->
<aside class="sidebar" id="sidebar">
    
    <!-- Brand / Logo -->
    <div class="sidebar-brand">
        <div class="brand-icon">📦</div>
        <h2>Inven<span>tory</span></h2>
    </div>

    <!-- Navigation Links -->
    <nav class="sidebar-nav">
        
        <!-- Main Section -->
        <div class="nav-section-title">Main</div>
        
        <a href="<?php echo $basePath; ?>dashboard/index.php" 
           class="nav-link <?php echo ($activePage === 'dashboard') ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span>
            <span>Dashboard</span>
        </a>

        <!-- Inventory Section -->
        <div class="nav-section-title">Inventory</div>
        
        <a href="<?php echo $basePath; ?>products/index.php" 
           class="nav-link <?php echo ($activePage === 'products') ? 'active' : ''; ?>">
            <span class="nav-icon">🏷️</span>
            <span>Products</span>
        </a>
        
        <a href="<?php echo $basePath; ?>categories/index.php" 
           class="nav-link <?php echo ($activePage === 'categories') ? 'active' : ''; ?>">
            <span class="nav-icon">📁</span>
            <span>Categories</span>
        </a>
        
        <a href="<?php echo $basePath; ?>suppliers/index.php" 
           class="nav-link <?php echo ($activePage === 'suppliers') ? 'active' : ''; ?>">
            <span class="nav-icon">🚚</span>
            <span>Suppliers</span>
        </a>

        <!-- Operations Section -->
        <div class="nav-section-title">Operations</div>
        
        <a href="<?php echo $basePath; ?>stock/index.php" 
           class="nav-link <?php echo ($activePage === 'stock') ? 'active' : ''; ?>">
            <span class="nav-icon">📈</span>
            <span>Stock</span>
        </a>
        
        <a href="<?php echo $basePath; ?>reports/index.php" 
           class="nav-link <?php echo ($activePage === 'reports') ? 'active' : ''; ?>">
            <span class="nav-icon">📋</span>
            <span>Reports</span>
        </a>

        <!-- Account Section -->
        <div class="nav-section-title">Account</div>
        
        <a href="<?php echo $basePath; ?>profile/index.php" 
           class="nav-link <?php echo ($activePage === 'profile') ? 'active' : ''; ?>">
            <span class="nav-icon">👤</span>
            <span>My Profile</span>
        </a>
    </nav>

    <!-- Sidebar Footer: Logout -->
    <div class="sidebar-footer">
        <a href="<?php echo $basePath; ?>auth/logout.php">
            <span class="nav-icon">🚪</span>
            <span>Logout</span>
        </a>
    </div>
</aside>
