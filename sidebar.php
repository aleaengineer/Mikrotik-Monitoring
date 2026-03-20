<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h2><i class="router-icon"></i> Mikrotik Monitor</h2>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/dashboard.php">
                    <i class="icon-dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'resources.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/resources.php">
                    <i class="icon-resources"></i>
                    <span>Resources</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'interfaces.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/interfaces.php">
                    <i class="icon-interfaces"></i>
                    <span>Interfaces</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'traffic.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/traffic.php">
                    <i class="icon-traffic"></i>
                    <span>Traffic</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/users.php">
                    <i class="icon-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li class="<?php echo $current_page == 'logs.php' ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>/logs.php">
                    <i class="icon-logs"></i>
                    <span>Logs</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="sidebar-footer">
        <div class="router-status">
            <span class="status-indicator" id="routerStatusIndicator"></span>
            <span id="routerStatusText">Checking...</span>
        </div>
    </div>
</aside>