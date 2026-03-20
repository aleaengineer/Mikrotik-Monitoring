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
    <title>Logs - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="cards-grid">
                    <div class="card" id="totalLogsCard">
                        <div class="card-header">
                            <h3 class="card-title">Total Logs</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Total Log Entries</div>
                        </div>
                    </div>
                    
                    <div class="card" id="criticalLogsCard">
                        <div class="card-header">
                            <h3 class="card-title">Critical</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Critical Logs</div>
                        </div>
                    </div>
                    
                    <div class="card" id="errorLogsCard">
                        <div class="card-header">
                            <h3 class="card-title">Error</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Error Logs</div>
                        </div>
                    </div>
                </div>
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="logsTable">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Topics</th>
                                    <th>Message</th>
                                    <th>Severity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center">Loading...</td>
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
        let allLogs = [];
        
        async function loadLogsData() {
            try {
                const response = await app.fetchData('get_data.php?type=logs&limit=100');
                
                if (response.data && Array.isArray(response.data)) {
                    allLogs = response.data;
                    updateLogsTable(allLogs);
                    updateLogsCards(allLogs);
                }
            } catch (error) {
                console.error('Failed to load logs:', error);
                const tbody = document.querySelector('#logsTable tbody');
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">Failed to load logs</td></tr>';
            }
        }
        
        function updateLogsTable(logs) {
            const tbody = document.querySelector('#logsTable tbody');
            
            if (logs.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">No logs available</td></tr>';
                return;
            }
            
            tbody.innerHTML = logs.map(log => {
                const time = log.time || '--';
                const topics = log.topics || log.topic || '--';
                const message = log.message || '--';
                const severity = getSeverity(topics);
                
                return `
                    <tr>
                        <td>${time}</td>
                        <td>${topics}</td>
                        <td>${message}</td>
                        <td><span class="status-badge ${severity.class}">${severity.label}</span></td>
                    </tr>
                `;
            }).join('');
        }
        
        function updateLogsCards(logs) {
            const total = logs.length;
            let critical = 0;
            let error = 0;
            
            logs.forEach(log => {
                const severity = getSeverity(log.topics || log.topic || '');
                
                if (severity.label === 'Critical') {
                    critical++;
                } else if (severity.label === 'Error') {
                    error++;
                }
            });
            
            document.querySelector('#totalLogsCard .card-value').textContent = total;
            document.querySelector('#criticalLogsCard .card-value').textContent = critical;
            document.querySelector('#errorLogsCard .card-value').textContent = error;
        }
        
        function getSeverity(topics) {
            const lowerTopics = topics.toLowerCase();
            
            if (lowerTopics.includes('critical') || lowerTopics.includes('emergency')) {
                return { label: 'Critical', class: 'offline' };
            } else if (lowerTopics.includes('error') || lowerTopics.includes('alert')) {
                return { label: 'Error', class: 'offline' };
            } else if (lowerTopics.includes('warning') || lowerTopics.includes('warn')) {
                return { label: 'Warning', class: 'warning' };
            } else if (lowerTopics.includes('info') || lowerTopics.includes('informational')) {
                return { label: 'Info', class: 'online' };
            } else {
                return { label: 'Debug', class: 'online' };
            }
        }
        
        loadLogsData();
        setInterval(loadLogsData, 30000);
    </script>
</body>
</html>