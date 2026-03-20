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
    <title>Users - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="cards-grid">
                    <div class="card" id="hotspotUsersCard">
                        <div class="card-header">
                            <h3 class="card-title">Hotspot Users</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Active Hotspot Users</div>
                        </div>
                    </div>
                    
                    <div class="card" id="pppUsersCard">
                        <div class="card-header">
                            <h3 class="card-title">PPP Users</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Active PPP Users</div>
                        </div>
                    </div>
                    
                    <div class="card" id="totalUsersCard">
                        <div class="card-header">
                            <h3 class="card-title">Total Users</h3>
                        </div>
                        <div class="card-body">
                            <div class="card-value">--</div>
                            <div class="card-label">Total Active Users</div>
                        </div>
                    </div>
                </div>
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="hotspotUsersTable">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>IP Address</th>
                                    <th>MAC Address</th>
                                    <th>Uptime</th>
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
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="pppUsersTable">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>IP Address</th>
                                    <th>Caller ID</th>
                                    <th>Uptime</th>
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
        async function loadUsersData() {
            try {
                const response = await app.fetchData('get_data.php?type=users');
                
                if (response.data) {
                    const { hotspot, ppp } = response.data;
                    
                    updateUserCards(hotspot, ppp);
                    updateHotspotTable(hotspot);
                    updatePPPTable(ppp);
                }
            } catch (error) {
                console.error('Failed to load users:', error);
                document.querySelector('#hotspotUsersTable tbody').innerHTML = '<tr><td colspan="5" class="text-center">Failed to load users</td></tr>';
                document.querySelector('#pppUsersTable tbody').innerHTML = '<tr><td colspan="5" class="text-center">Failed to load users</td></tr>';
            }
        }
        
        function updateUserCards(hotspot, ppp) {
            const hotspotCount = hotspot ? hotspot.length : 0;
            const pppCount = ppp ? ppp.length : 0;
            const total = hotspotCount + pppCount;
            
            document.querySelector('#hotspotUsersCard .card-value').textContent = hotspotCount;
            document.querySelector('#pppUsersCard .card-value').textContent = pppCount;
            document.querySelector('#totalUsersCard .card-value').textContent = total;
        }
        
        function updateHotspotTable(users) {
            const tbody = document.querySelector('#hotspotUsersTable tbody');
            
            if (!users || users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hotspot users online</td></tr>';
                return;
            }
            
            tbody.innerHTML = users.map(user => {
                const uptime = user.uptime ? app.formatUptime(parseInt(user.uptime)) : '--';
                
                return `
                    <tr>
                        <td><strong>${user.user || user.username || '-'}</strong></td>
                        <td>${user.address || user['ip-address'] || '-'}</td>
                        <td>${user['mac-address'] || user.mac_address || '-'}</td>
                        <td>${uptime}</td>
                        <td><span class="status-badge online">Active</span></td>
                    </tr>
                `;
            }).join('');
        }
        
        function updatePPPTable(users) {
            const tbody = document.querySelector('#pppUsersTable tbody');
            
            if (!users || users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No PPP users online</td></tr>';
                return;
            }
            
            tbody.innerHTML = users.map(user => {
                const uptime = user.uptime ? app.formatUptime(parseInt(user.uptime)) : '--';
                
                return `
                    <tr>
                        <td><strong>${user.name || user.user || '-'}</strong></td>
                        <td>${user.address || user['ip-address'] || '-'}</td>
                        <td>${user['caller-id'] || user.caller_id || '-'}</td>
                        <td>${uptime}</td>
                        <td><span class="status-badge online">Active</span></td>
                    </tr>
                `;
            }).join('');
        }
        
        loadUsersData();
        setInterval(loadUsersData, 10000);
    </script>
</body>
</html>