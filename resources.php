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
    <title>Resources - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <script src="https://code.highcharts.com/highcharts.js"></script>
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="cards-grid">
                    <div class="card" id="cpuCard">
                        <div class="card-header">
                            <h3 class="card-title">CPU</h3>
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
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">CPU History</h3>
                    </div>
                    <div class="chart-wrapper">
                        <div id="cpuChart"></div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">Memory History</h3>
                    </div>
                    <div class="chart-wrapper">
                        <div id="memoryChart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?php echo BASE_URL; ?>/js/app.js"></script>
    <script>
        let cpuChart, memoryChart;
        
        async function loadResourcesData() {
            try {
                const data = await app.fetchData('get_data.php?type=resources');
                
                if (data.data) {
                    updateResourceCards(data.data);
                    updateResourceCharts(data.data);
                }
            } catch (error) {
                console.error('Failed to load resources:', error);
            }
        }
        
        function updateResourceCards(resources) {
            if (resources.cpu_load) {
                document.querySelector('#cpuCard .card-value').textContent = resources.cpu_load + '%';
            }
            
            if (resources.free_memory && resources.total_memory) {
                const memUsed = parseInt(resources.total_memory) - parseInt(resources.free_memory);
                const memPercent = ((memUsed / parseInt(resources.total_memory)) * 100).toFixed(1);
                document.querySelector('#memoryCard .card-value').textContent = memPercent + '%';
            }
            
            if (resources.free_hdd && resources.total_hdd) {
                const hddUsed = parseInt(resources.total_hdd) - parseInt(resources.free_hdd);
                const hddPercent = ((hddUsed / parseInt(resources.total_hdd)) * 100).toFixed(1);
                document.querySelector('#diskCard .card-value').textContent = hddPercent + '%';
            }
            
            if (resources.uptime) {
                document.querySelector('#uptimeCard .card-value').textContent = app.formatUptime(parseInt(resources.uptime));
            }
        }
        
        function updateResourceCharts(resources) {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const textColor = isDark ? '#e0e0e0' : '#212529';
            
            if (!cpuChart) {
                cpuChart = app.createChart('cpuChart', {
                    chart: {
                        type: 'line',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: 'CPU Load Over Time',
                        style: { color: textColor }
                    },
                    xAxis: {
                        type: 'datetime',
                        labels: { style: { color: textColor } }
                    },
                    yAxis: {
                        title: { text: 'CPU Load (%)', style: { color: textColor } },
                        labels: { style: { color: textColor } },
                        max: 100
                    },
                    series: [{
                        name: 'CPU Load',
                        data: []
                    }]
                });
            }
            
            if (!memoryChart) {
                memoryChart = app.createChart('memoryChart', {
                    chart: {
                        type: 'line',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: 'Memory Usage Over Time',
                        style: { color: textColor }
                    },
                    xAxis: {
                        type: 'datetime',
                        labels: { style: { color: textColor } }
                    },
                    yAxis: {
                        title: { text: 'Memory (MB)', style: { color: textColor } },
                        labels: { style: { color: textColor } }
                    },
                    series: [{
                        name: 'Memory Used',
                        data: []
                    }]
                });
            }
        }
        
        loadResourcesData();
        setInterval(loadResourcesData, 5000);
    </script>
</body>
</html>