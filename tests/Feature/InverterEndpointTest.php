<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Hellojb\Foxess\FoxEss;
use PHPUnit\Framework\TestCase;

class InverterEndpointTest extends TestCase
{
    public function test_list_inverters(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'errno' => 0,
                'result' => [
                    'data' => [
                        [
                            'deviceSN' => 'SN001',
                            'status' => 1,
                            'hasPV' => true,
                            'hasBattery' => true,
                        ],
                    ],
                    'total' => 1,
                ],
            ])),
        ]);

        $client = new FoxEss([
            'base_url' => 'https://www.foxesscloud.com/',
            'token' => 'test-token',
            'http_client' => new Client(['handler' => HandlerStack::create($mock)]),
        ]);

        $result = $client->inverters()->list();

        $this->assertCount(1, $result['data']);
        $this->assertSame('SN001', $result['data'][0]->deviceSN);
        $this->assertTrue($result['data'][0]->isOnline());
        $this->assertTrue($result['data'][0]->hasBattery);
    }

    public function test_device_detail(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode([
                'errno' => 0,
                'result' => [
                    'deviceSN' => 'SN001',
                    'status' => 1,
                    'batteryList' => [
                        ['batterySN' => 'BAT001', 'model' => 'H4800', 'capicty' => 4.8],
                    ],
                ],
            ])),
        ]);

        $client = new FoxEss([
            'base_url' => 'https://www.foxesscloud.com/',
            'token' => 'test-token',
            'http_client' => new Client(['handler' => HandlerStack::create($mock)]),
        ]);

        $device = $client->inverters()->detail('SN001');

        $this->assertSame('SN001', $device->deviceSN);
        $this->assertCount(1, $device->batteries);
        $this->assertSame('BAT001', $device->batteries[0]->batterySN);
    }
}