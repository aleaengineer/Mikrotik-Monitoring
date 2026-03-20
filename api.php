<?php
require_once 'vendor/autoload.php';

use PEAR2\Net\RouterOS;

class MikrotikAPI {
    private $client;
    private $ip;
    private $port;
    private $username;
    private $password;
    private $connected = false;

    public function __construct($ip, $port, $username, $password) {
        $this->ip = $ip;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
    }

    public function connect() {
        try {
            $this->client = new RouterOS\Client(
                $this->ip,
                $this->username,
                $this->password,
                $this->port
            );
            $this->connected = true;
            return true;
        } catch (Exception $e) {
            $this->connected = false;
            error_log("Mikrotik Connection Error: " . $e->getMessage());
            return false;
        }
    }

    public function disconnect() {
        if ($this->client) {
            $this->client->close();
            $this->connected = false;
        }
    }

    public function isConnected() {
        return $this->connected;
    }

    public function getResource() {
        if (!$this->connected) return null;

        try {
            $request = new RouterOS\Request('/system/resource/print');
            $response = $this->client->sendSync($request);
            
            if ($response->getType() === RouterOS\Response::TYPE_DATA) {
                return $response->getAllArguments();
            }
        } catch (Exception $e) {
            error_log("Resource Error: " . $e->getMessage());
        }
        return null;
    }

    public function getInterfaces() {
        if (!$this->connected) return [];

        try {
            $request = new RouterOS\Request('/interface/print');
            $response = $this->client->sendSync($request);
            
            $interfaces = [];
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    $interfaces[] = $item->getAllArguments();
                }
            }
            return $interfaces;
        } catch (Exception $e) {
            error_log("Interfaces Error: " . $e->getMessage());
            return [];
        }
    }

    public function getInterfaceTraffic($interfaceName) {
        if (!$this->connected) return null;

        try {
            $request = new RouterOS\Request('/interface/monitor-traffic');
            $request->setArgument('interface', $interfaceName);
            $request->setArgument('once', '');
            $response = $this->client->sendSync($request);
            
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    return [
                        'rx' => $item->getArgument('rx-bits-per-second'),
                        'tx' => $item->getArgument('tx-bits-per-second')
                    ];
                }
            }
        } catch (Exception $e) {
            error_log("Traffic Error: " . $e->getMessage());
        }
        return null;
    }

    public function getAllInterfaceTraffic() {
        if (!$this->connected) return [];

        try {
            $interfaces = $this->getInterfaces();
            $traffic = [];
            
            foreach ($interfaces as $interface) {
                $name = $interface['name'];
                if (!in_array($name, ['lo', 'all-interfaces'])) {
                    $request = new RouterOS\Request('/interface/monitor-traffic');
                    $request->setArgument('interface', $name);
                    $request->setArgument('once', '');
                    $response = $this->client->sendSync($request);
                    
                    foreach ($response as $item) {
                        if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                            $traffic[] = [
                                'name' => $name,
                                'rx' => $item->getArgument('rx-bits-per-second') ?: 0,
                                'tx' => $item->getArgument('tx-bits-per-second') ?: 0
                            ];
                            break;
                        }
                    }
                }
            }
            return $traffic;
        } catch (Exception $e) {
            error_log("All Traffic Error: " . $e->getMessage());
            return [];
        }
    }

    public function getHotspotUsers() {
        if (!$this->connected) return [];

        try {
            $request = new RouterOS\Request('/ip/hotspot/active/print');
            $response = $this->client->sendSync($request);
            
            $users = [];
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    $users[] = $item->getAllArguments();
                }
            }
            return $users;
        } catch (Exception $e) {
            error_log("Hotspot Users Error: " . $e->getMessage());
            return [];
        }
    }

    public function getPPPUsers() {
        if (!$this->connected) return [];

        try {
            $request = new RouterOS\Request('/ppp/active/print');
            $response = $this->client->sendSync($request);
            
            $users = [];
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    $users[] = $item->getAllArguments();
                }
            }
            return $users;
        } catch (Exception $e) {
            error_log("PPP Users Error: " . $e->getMessage());
            return [];
        }
    }

    public function getLogs($limit = 100) {
        if (!$this->connected) return [];

        try {
            $request = new RouterOS\Request('/log/print');
            $request->setArgument('.proplist', 'topics,time,message');
            $request->setArgument('count', $limit);
            $response = $this->client->sendSync($request);
            
            $logs = [];
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    $logs[] = $item->getAllArguments();
                }
            }
            return $logs;
        } catch (Exception $e) {
            error_log("Logs Error: " . $e->getMessage());
            return [];
        }
    }

    public function getSystemInfo() {
        if (!$this->connected) return null;

        try {
            $request = new RouterOS\Request('/system/resource/print');
            $response = $this->client->sendSync($request);
            
            if ($response->getType() === RouterOS\Response::TYPE_DATA) {
                return $response->getAllArguments();
            }
        } catch (Exception $e) {
            error_log("System Info Error: " . $e->getMessage());
        }
        return null;
    }

    public function getIdentity() {
        if (!$this->connected) return null;

        try {
            $request = new RouterOS\Request('/system/identity/print');
            $response = $this->client->sendSync($request);
            
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    return $item->getArgument('name');
                }
            }
        } catch (Exception $e) {
            error_log("Identity Error: " . $e->getMessage());
        }
        return null;
    }

    public function executeCommand($command) {
        if (!$this->connected) return null;

        try {
            $request = new RouterOS\Request($command);
            $response = $this->client->sendSync($request);
            
            $results = [];
            foreach ($response as $item) {
                if ($item->getType() === RouterOS\Response::TYPE_DATA) {
                    $results[] = $item->getAllArguments();
                }
            }
            return $results;
        } catch (Exception $e) {
            error_log("Command Error: " . $e->getMessage());
            return null;
        }
    }
}
?>