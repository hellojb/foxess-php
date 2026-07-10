<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Endpoints;

use Hellojb\Foxess\Resources\Battery;
use Hellojb\Foxess\Resources\Device;

class InverterEndpoint extends BaseEndpoint
{
    /**
     * @return array{data: Device[], total: int}
     */
    public function list(int $page = 1, int $pageSize = 500): array
    {
        $response = $this->client->request(
            $this->builder()
                ->method('POST')
                ->path('/op/v0/device/list')
                ->body([
                    'currentPage' => $page,
                    'pageSize' => $pageSize,
                ])
        );

        $items = [];
        foreach ($response['result']['data'] ?? [] as $item) {
            $items[] = $this->mapDevice($item);
        }

        return [
            'data' => $items,
            'total' => (int) ($response['result']['total'] ?? 0),
        ];
    }

    public function detail(string $deviceSN): Device
    {
        $response = $this->client->request(
            $this->builder()
                ->method('GET')
                ->path('/op/v1/device/detail')
                ->query(['sn' => $deviceSN])
        );

        return $this->mapDevice($response['result'] ?? []);
    }

    /**
     * @return array<string, array{name: string, unit: string}>
     */
    public function variables(): array
    {
        $response = $this->client->request(
            $this->builder()
                ->method('GET')
                ->path('/op/v0/device/variable/get')
        );

        $result = [];
        foreach ($response['result'] ?? [] as $group) {
            foreach ($group as $name => $info) {
                if (is_array($info)) {
                    $result[$name] = [
                        'name' => $info['name']['en'] ?? $name,
                        'unit' => $info['unit'] ?? '',
                    ];
                }
            }
        }

        return $result;
    }

    private function mapDevice(array $data): Device
    {
        $batteries = [];
        foreach ($data['batteryList'] ?? [] as $bat) {
            $batteries[] = new Battery(
                batterySN: $bat['batterySN'] ?? null,
                model: $bat['model'] ?? null,
                capacity: isset($bat['capicty']) ? (float) $bat['capicty'] : null,
            );
        }

        return new Device(
            deviceSN: $data['deviceSN'] ?? $data['moduleSN'] ?? '',
            moduleSN: $data['moduleSN'] ?? null,
            stationID: $data['stationID'] ?? null,
            status: (int) ($data['status'] ?? 0),
            capacity: isset($data['capacity']) ? (float) $data['capacity'] : null,
            hasPV: (bool) ($data['hasPV'] ?? false),
            hasBattery: (bool) ($data['hasBattery'] ?? false),
            batteries: $batteries,
        );
    }
}