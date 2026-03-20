<?php
$user = getCurrentUser();
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';
?>
<nav class="navbar">
    <div class="navbar-left">
        <button class="btn btn-icon toggle-sidebar" id="toggleSidebar">
            <i class="icon-menu"></i>
        </button>
        <div class="page-title" id="pageTitle">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            $page_titles = [
                'dashboard.php' => 'Dashboard',
                'resources.php' => 'Resources',
                'interfaces.php' => 'Interfaces',
                'traffic.php' => 'Traffic',
                'users.php' => 'Users',
                'logs.php' => 'Logs'
            ];
            echo isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'Dashboard';
            ?>
        </div>
    </div>
    
    <div class="navbar-right">
        <div class="theme-toggle">
            <button class="btn btn-icon" id="themeToggle" data-theme="<?php echo $theme; ?>">
                <i class="icon-<?php echo $theme == 'dark' ? 'sun' : 'moon'; ?>"></i>
            </button>
        </div>
        
        <div class="user-info">
            <span class="user-name">
                <i class="icon-user"></i>
                <?php echo htmlspecialchars($user['username']); ?>
            </span>
        </div>
        
        <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-icon btn-logout" title="Logout">
            <i class="icon-logout"></i>
        </a>
    </div>
</nav>