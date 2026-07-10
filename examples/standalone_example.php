<?php

require __DIR__ . '/../vendor/autoload.php';

use Hellojb\Foxess\Auth\AccessToken;
use Hellojb\Foxess\FoxEss;

// You have already obtained an access token via OAuth2
$token = new AccessToken('your-access-token');

$client = new FoxEss([
    'base_url' => 'https://www.foxesscloud.com/',
    'token' => $token,
]);

// List your inverters
$inverters = $client->inverters()->list();
foreach ($inverters['data'] as $inverter) {
    echo "Device: {$inverter->deviceSN} (Status: {$inverter->status})\n";
}

// Query real-time data
$realTime = $client->realTimeData()->query(['YOUR_DEVICE_SN']);

foreach ($realTime as $data) {
    echo "SoC: {$data->soc()}%\n";
    echo "PV Power: {$data->pvPower()} kW\n";
    echo "Load: {$data->loadsPower()} kW\n";
    echo "Battery Power: {$data->batteryPower()} kW\n";
    echo "Charging: " . ($data->isCharging() ? 'Yes' : 'No') . "\n";
    echo "Grid Exporting: " . ($data->isExporting() ? 'Yes' : 'No') . "\n";
}