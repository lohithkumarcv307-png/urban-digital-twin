<?php
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

<div class="dashboard-wrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-city" style="font-size: 40px;"></i>
            <h3>Urban Digital Twin</h3>
            <p class="small">Smart City Management</p>
        </div>
        
        <div class="sidebar-menu">
            <?php if ($is_admin): ?>
                <div class="menu-item <?php echo $current_page == 'admin.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/dashboard/admin.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'manage.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/issues/manage.php">
                        <i class="fas fa-tasks"></i>
                        <span>Manage Issues</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'live-map.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/maps/live-map.php">
                        <i class="fas fa-map-marked-alt"></i>
                        <span>Live Map</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/analytics/analytics.php">
                        <i class="fas fa-chart-line"></i>
                        <span>Analytics</span>
                    </a>
                </div>
            <?php else: ?>
                <div class="menu-item <?php echo $current_page == 'citizen.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/dashboard/citizen.php">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'create.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/issues/create.php">
                        <i class="fas fa-plus-circle"></i>
                        <span>Report Issue</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'my-issues.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/issues/my-issues.php">
                        <i class="fas fa-list"></i>
                        <span>My Issues</span>
                    </a>
                </div>
                <div class="menu-item <?php echo $current_page == 'live-map.php' ? 'active' : ''; ?>">
                    <a href="/urban-digital-twin/maps/live-map.php">
                        <i class="fas fa-map-marked-alt"></i>
                        <span>Live Map</span>
                    </a>
                </div>
            <?php endif; ?>
            
            <div class="menu-item">
                <a href="/urban-digital-twin/auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-navbar">
            <div class="page-title">
                <h2>
                    <?php
                    if ($current_page == 'admin.php') echo 'Admin Dashboard';
                    elseif ($current_page == 'citizen.php') echo 'Citizen Dashboard';
                    elseif ($current_page == 'create.php') echo 'Report New Issue';
                    elseif ($current_page == 'manage.php') echo 'Manage Issues';
                    elseif ($current_page == 'live-map.php') echo 'Live City Map';
                    elseif ($current_page == 'analytics.php') echo 'Analytics Dashboard';
                    elseif ($current_page == 'my-issues.php') echo 'My Reported Issues';
                    else echo 'Dashboard';
                    ?>
                </h2>
            </div>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?></span>
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>