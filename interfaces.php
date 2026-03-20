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
    <title>Interfaces - Mikrotik Monitor</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
</head>
<body>
    <div class="main-container">
        <?php require_once 'sidebar.php'; ?>
        
        <div class="main-content">
            <?php require_once 'navbar.php'; ?>
            
            <div class="content-area">
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="interfacesTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>MTU</th>
                                    <th>Status</th>
                                    <th>TX</th>
                                    <th>RX</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center">Loading...</td>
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
        async function loadInterfacesData() {
            try {
                const response = await app.fetchData('get_data.php?type=interfaces');
                
                if (response.data && Array.isArray(response.data)) {
                    updateInterfacesTable(response.data);
                }
            } catch (error) {
                console.error('Failed to load interfaces:', error);
                const tbody = document.querySelector('#interfacesTable tbody');
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Failed to load interfaces</td></tr>';
            }
        }
        
        async function loadInterfaceTraffic() {
            try {
                const response = await app.fetchData('get_data.php?type=traffic');
                
                if (response.data && Array.isArray(response.data)) {
                    updateInterfaceTraffic(response.data);
                }
            } catch (error) {
                console.error('Failed to load traffic:', error);
            }
        }
        
        function updateInterfacesTable(interfaces) {
            const tbody = document.querySelector('#interfacesTable tbody');
            
            if (interfaces.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No interfaces found</td></tr>';
                return;
            }
            
            tbody.innerHTML = interfaces.map(iface => {
                const status = iface.running === 'true' ? 'active' : 'inactive';
                const statusClass = iface.running === 'true' ? 'online' : 'offline';
                
                return `
                    <tr data-name="${iface.name}">
                        <td><strong>${iface.name}</strong></td>
                        <td>${iface.type || '-'}</td>
                        <td>${iface.mtu || '-'}</td>
                        <td><span class="status-badge ${statusClass}">${status}</span></td>
                        <td class="tx-traffic">--</td>
                        <td class="rx-traffic">--</td>
                    </tr>
                `;
            }).join('');
            
            loadInterfaceTraffic();
        }
        
        function updateInterfaceTraffic(traffic) {
            traffic.forEach(item => {
                const row = document.querySelector(`tr[data-name="${item.name}"]`);
                if (row) {
                    const txCell = row.querySelector('.tx-traffic');
                    const rxCell = row.querySelector('.rx-traffic');
                    
                    if (txCell && rxCell) {
                        txCell.textContent = app.formatBytes(item.tx, 2) + '/s';
                        rxCell.textContent = app.formatBytes(item.rx, 2) + '/s';
                    }
                }
            });
        }
        
        loadInterfacesData();
        setInterval(() => {
            loadInterfaceTraffic();
        }, 5000);
    </script>
</body>
</html>