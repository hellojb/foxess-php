<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Endpoints;

use Hellojb\Foxess\Resources\RealTimeData;

class RealTimeDataEndpoint extends BaseEndpoint
{
    /**
     * Query real-time data for one or more devices.
     *
     * @param array<int, string> $sns Device serial numbers (up to 50)
     * @param array<int, string>|null $variables Specific variables, or null for all
     * @return RealTimeData[]
     */
    public function query(array $sns, ?array $variables = null): array
    {
        $body = ['sns' => $sns];
        if ($variables !== null) {
            $body['variables'] = $variables;
        }

        $response = $this->client->request(
            $this->builder()
                ->method('POST')
                ->path('/op/v1/device/real/query')
                ->body($body)
        );

        $items = [];
        foreach ($response['result'] ?? [] as $item) {
            $items[] = new RealTimeData(
                deviceSN: $item['deviceSN'] ?? '',
                time: isset($item['time']) ? new \DateTimeImmutable($item['time']) : null,
                datas: $item['datas'] ?? [],
            );
        }

        return $items;
    }
}