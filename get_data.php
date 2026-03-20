<?php
require_once 'config.php';
require_once 'functions.php';
require_once 'auth.php';
require_once 'api.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$type = $_GET['type'] ?? '';

$demo_mode = isset($_GET['demo']);

if ($demo_mode) {
    $data = [
        'demo' => true,
        'message' => 'Demo mode - no router connection'
    ];
    json_response(['data' => $data]);
}

$mikrotik = new MikrotikAPI(ROUTER_IP, ROUTER_PORT, ROUTER_USER, ROUTER_PASS);

if (!$mikrotik->connect()) {
    echo json_encode(['error' => 'Failed to connect to router. Please check: router IP ' . ROUTER_IP . ', port ' . ROUTER_PORT . ', and API credentials.']);
    exit;
}

try {
    switch ($type) {
        case 'dashboard':
            $data = [
                'resources' => $mikrotik->getResource(),
                'traffic' => $mikrotik->getAllInterfaceTraffic(),
                'users' => [
                    'hotspot' => $mikrotik->getHotspotUsers(),
                    'ppp' => $mikrotik->getPPPUsers()
                ],
                'router_status' => 'online'
            ];
            json_response(['data' => $data]);
            break;

        case 'resources':
            $data = $mikrotik->getResource();
            json_response(['data' => $data]);
            break;

        case 'interfaces':
            $data = $mikrotik->getInterfaces();
            json_response(['data' => $data]);
            break;

        case 'traffic':
            $data = $mikrotik->getAllInterfaceTraffic();
            json_response(['data' => $data]);
            break;

        case 'users':
            $data = [
                'hotspot' => $mikrotik->getHotspotUsers(),
                'ppp' => $mikrotik->getPPPUsers()
            ];
            json_response(['data' => $data]);
            break;

        case 'logs':
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
            $data = $mikrotik->getLogs($limit);
            json_response(['data' => $data]);
            break;

        case 'interface_traffic':
            $interface = $_GET['interface'] ?? '';
            if (empty($interface)) {
                error_response('Interface name is required');
            }
            $data = $mikrotik->getInterfaceTraffic($interface);
            json_response(['data' => $data]);
            break;

        case 'system_info':
            $data = [
                'resource' => $mikrotik->getResource(),
                'identity' => $mikrotik->getIdentity()
            ];
            json_response(['data' => $data]);
            break;

        default:
            error_response('Invalid request type');
    }
} catch (Exception $e) {
    error_log("API Error: " . $e->getMessage());
    error_response('Failed to retrieve data: ' . $e->getMessage());
}

$mikrotik->disconnect();
?>