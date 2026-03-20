<?php
require_once 'config.php';
require_once 'auth.php';
checkAuth();

$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo $theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>/favicon.ico">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.3.3/highcharts.js"></script>
</head>
<body class="dashboard-page">
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="cards-grid">
                    <div class="card" id="cpuCard">
                        <div class="card-header">
                            <h3 class="card-title">CPU Load</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">CPU Load</div>
                        </div>
                    </div>
                    
                    <div class="card" id="memoryCard">
                        <div class="card-header">
                            <h3 class="card-title">Memory</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Memory Usage</div>
                        </div>
                    </div>
                    
                    <div class="card" id="diskCard">
                        <div class="card-header">
                            <h3 class="card-title">Disk</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Disk Usage</div>
                        </div>
                    </div>
                    
                    <div class="card" id="uptimeCard">
                        <div class="card-header">
                            <h3 class="card-title">Uptime</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Uptime</div>
                        </div>
                    </div>
                    
                    <div class="card" id="usersCard">
                        <div class="card-header">
                            <h3 class="card-title">Active Users</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Active Users</div>
                        </div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">Interface Traffic</h3>
                    </div>
                    <div class="chart-wrapper">
                        <div id="trafficChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?php echo BASE_URL; ?>/js/app.js"></script>
    <script src="<?php echo BASE_URL; ?>/js/dashboard.js"></script>
</body>
</html>