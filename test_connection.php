<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use PEAR2\Net\RouterOS;

echo "<h2>Mikrotik Connection Test</h2>";
echo "<p>Attempting to connect to:</p>";
echo "<ul>";
echo "<li>IP: " . ROUTER_IP . "</li>";
echo "<li>Port: " . ROUTER_PORT . "</li>";
echo "<li>Username: " . ROUTER_USER . "</li>";
echo "<li>Password: " . str_repeat('*', strlen(ROUTER_PASS)) . "</li>";
echo "</ul>";

try {
    echo "<p>Connecting...</p>";
    $client = new RouterOS\Client(ROUTER_IP, ROUTER_USER, ROUTER_PASS, ROUTER_PORT);
    echo "<p style='color: green;'><strong>Success! Connected to router.</strong></p>";

    echo "<h3>System Resource:</h3>";
    $request = new RouterOS\Request('/system/resource/print');
    $response = $client->sendSync($request);

    if ($response->getType() === RouterOS\Response::TYPE_DATA) {
        $data = $response->getAllArguments();
        echo "<pre>" . print_r($data, true) . "</pre>";
    }

} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Connection Failed:</strong></p>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Check if router IP is correct: " . ROUTER_IP . "</li>";
    echo "<li>Check if API port is correct (default: 8728, or 8729 for SSL)</li>";
    echo "<li>Check if username and password are correct</li>";
    echo "<li>Check if API service is enabled on the router (IP > Services > api)</li>";
    echo "<li>Check if firewall allows connections from your IP</li>";
    echo "<li>Try running from command line: ping " . ROUTER_IP . "</li>";
    echo "<li>Try running from command line: telnet " . ROUTER_IP . " " . ROUTER_PORT . "</li>";
    echo "</ul>";
}
?>
