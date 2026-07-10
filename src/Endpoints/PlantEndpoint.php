<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Endpoints;

use Hellojb\Foxess\Resources\Plant;

class PlantEndpoint extends BaseEndpoint
{
    /**
     * @return array{data: Plant[], total: int}
     */
    public function list(int $page = 1, int $pageSize = 10): array
    {
        $response = $this->client->request(
            $this->builder()
                ->method('POST')
                ->path('/op/v0/plant/list')
                ->body([
                    'currentPage' => $page,
                    'pageSize' => $pageSize,
                ])
        );

        $items = [];
        foreach ($response['result']['data'] ?? [] as $item) {
            $items[] = $this->mapPlant($item);
        }

        return [
            'data' => $items,
            'total' => (int) ($response['result']['total'] ?? 0),
        ];
    }

    public function detail(string $stationID): Plant
    {
        $response = $this->client->request(
            $this->builder()
                ->method('GET')
                ->path('/op/v0/plant/detail')
                ->query(['id' => $stationID])
        );

        return $this->mapPlant($response['result'] ?? []);
    }

    private function mapPlant(array $data): Plant
    {
        return new Plant(
            stationID: $data['stationID'] ?? $data['id'] ?? '',
            name: $data['stationName'] ?? $data['name'] ?? '',
            capacity: isset($data['capacity']) ? (float) $data['capacity'] : null,
            timezone: $data['timezone'] ?? null,
            modules: $data['modules'] ?? [],
        );
    }
}