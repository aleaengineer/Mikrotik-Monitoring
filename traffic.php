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
    <title>Traffic - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    <script src="https://code.highcharts.com/highcharts.js"></script>
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3 class="chart-title">Real-time Traffic</h3>
                    </div>
                    <div class="chart-wrapper">
                        <div id="trafficChart"></div>
                    </div>
                </div>
                
                <div class="cards-grid">
                    <div class="card" id="totalInboundCard">
                        <div class="card-header">
                            <h3 class="card-title">Total Inbound</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Inbound Traffic</div>
                        </div>
                    </div>
                    
                    <div class="card" id="totalOutboundCard">
                        <div class="card-header">
                            <h3 class="card-title">Total Outbound</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Outbound Traffic</div>
                        </div>
                    </div>
                    
                    <div class="card" id="topInterfaceCard">
                        <div class="card-header">
                            <h3 class="card-title">Top Interface</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Highest Traffic</div>
                        </div>
                    </div>
                </div>
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="trafficTable">
                            <thead>
                                <tr>
                                    <th>Interface</th>
                                    <th>Inbound</th>
                                    <th>Outbound</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="5" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?php echo BASE_URL; ?>/js/app.js"></script>
    <script>
        let trafficChart;
        
        async function loadTrafficData() {
            try {
                const response = await app.fetchData('get_data.php?type=traffic');
                
                if (response.data && Array.isArray(response.data)) {
                    updateTrafficChart(response.data);
                    updateTrafficCards(response.data);
                    updateTrafficTable(response.data);
                }
            } catch (error) {
                console.error('Failed to load traffic:', error);
            }
        }
        
        function updateTrafficChart(traffic) {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const textColor = isDark ? '#e0e0e0' : '#212529';
            
            const categories = traffic.map(t => t.name || 'Unknown');
            const inboundData = traffic.map(t => parseFloat(t.rx) || 0);
            const outboundData = traffic.map(t => parseFloat(t.tx) || 0);
            
            if (!trafficChart) {
                trafficChart = app.createChart('trafficChart', {
                    chart: {
                        type: 'column',
                        backgroundColor: 'transparent'
                    },
                    title: {
                        text: 'Interface Traffic (bps)',
                        style: { color: textColor }
                    },
                    xAxis: {
                        categories: categories,
                        labels: { style: { color: textColor } }
                    },
                    yAxis: {
                        title: {
                            text: 'Bits per Second',
                            style: { color: textColor }
                        },
                        labels: {
                            formatter: function() {
                                return app.formatBytes(this.value, 1);
                            },
                            style: { color: textColor }
                        }
                    },
                    tooltip: {
                        formatter: function() {
                            return `<strong>${this.x}</strong><br/>
                                    Inbound: ${app.formatBytes(this.y, 2)}/s<br/>
                                    Outbound: ${app.formatBytes(this.point.stackTotal - this.y, 2)}/s`;
                        }
                    },
                    plotOptions: {
                        column: {
                            stacking: 'normal'
                        }
                    },
                    series: [
                        {
                            name: 'Inbound',
                            data: inboundData,
                            color: '#28a745'
                        },
                        {
                            name: 'Outbound',
                            data: outboundData,
                            color: '#007bff'
                        }
                    ]
                });
            } else {
                trafficChart.update({
                    xAxis: { categories: categories },
                    series: [
                        { data: inboundData },
                        { data: outboundData }
                    ]
                });
            }
        }
        
        function updateTrafficCards(traffic) {
            let totalInbound = 0;
            let totalOutbound = 0;
            let topInterface = null;
            let topTraffic = 0;
            
            traffic.forEach(item => {
                const rx = parseFloat(item.rx) || 0;
                const tx = parseFloat(item.tx) || 0;
                const total = rx + tx;
                
                totalInbound += rx;
                totalOutbound += tx;
                
                if (total > topTraffic) {
                    topTraffic = total;
                    topInterface = item.name;
                }
            });
            
            document.querySelector('#totalInboundCard .card-value').textContent = app.formatBytes(totalInbound, 2) + '/s';
            document.querySelector('#totalOutboundCard .card-value').textContent = app.formatBytes(totalOutbound, 2) + '/s';
            document.querySelector('#topInterfaceCard .card-value').textContent = topInterface || '--';
        }
        
        function updateTrafficTable(traffic) {
            const tbody = document.querySelector('#trafficTable tbody');
            
            if (traffic.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No traffic data available</td></tr>';
                return;
            }
            
            tbody.innerHTML = traffic.map(item => {
                const rx = parseFloat(item.rx) || 0;
                const tx = parseFloat(item.tx) || 0;
                const total = rx + tx;
                
                return `
                    <tr>
                        <td><strong>${item.name}</strong></td>
                        <td>${app.formatBytes(rx, 2)}/s</td>
                        <td>${app.formatBytes(tx, 2)}/s</td>
                        <td>${app.formatBytes(total, 2)}/s</td>
                        <td><span class="status-badge online">Active</span></td>
                    </tr>
                `;
            }).join('');
        }
        
        loadTrafficData();
        setInterval(loadTrafficData, 5000);
    </script>
</body>
</html>