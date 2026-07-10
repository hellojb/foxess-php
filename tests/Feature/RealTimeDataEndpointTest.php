<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Hellojb\Foxess\FoxEss;
use PHPUnit\Framework\TestCase;

class RealTimeDataEndpointTest extends TestCase
{
    public function test_query_real_time_data(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'errno' => 0,
                'result' => [
                    [
                        'deviceSN' => 'SN001',
                        'time' => '2024-01-15T12:00:00Z',
                        'datas' => [
                            ['variable' => 'SoC', 'value' => 85.5, 'unit' => '%'],
                            ['variable' => 'pvPower', 'value' => 3.2, 'unit' => 'kW'],
                            ['variable' => 'loadsPower', 'value' => 1.5, 'unit' => 'kW'],
                            ['variable' => 'feedinPower', 'value' => 0.8, 'unit' => 'kW'],
                            ['variable' => 'gridConsumptionPower', 'value' => 0, 'unit' => 'kW'],
                            ['variable' => 'batChargePower', 'value' => 1.2, 'unit' => 'kW'],
                            ['variable' => 'invBatPower', 'value' => -1.2, 'unit' => 'kW'],
                        ],
                    ],
                ],
            ])),
        ]);

        $client = new FoxEss([
            'base_url' => 'https://www.foxesscloud.com/',
            'token' => 'test-token',
            'http_client' => new Client(['handler' => HandlerStack::create($mock)]),
        ]);

        $results = $client->realTimeData()->query(['SN001']);

        $this->assertCount(1, $results);
        $data = $results[0];

        $this->assertSame('SN001', $data->deviceSN);
        $this->assertSame(85.5, $data->soc());
        $this->assertSame(3.2, $data->pvPower());
        $this->assertSame(1.5, $data->loadsPower());
        $this->assertSame(0.8, $data->feedinPower());
        $this->assertSame(0.0, $data->gridConsumptionPower());
        $this->assertSame(1.2, $data->batChargePower());
        $this->assertSame(-1.2, $data->invBatPower());
        $this->assertSame(-1.2, $data->batteryPower());
        $this->assertTrue($data->isCharging());
        $this->assertFalse($data->isDischarging());
        $this->assertTrue($data->isExporting());
        $this->assertFalse($data->isImporting());
    }
}