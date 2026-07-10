<?php

declare(strict_types=1);

namespace Hellojb\Foxess\Resources;

use DateTimeImmutable;

readonly class RealTimeData
{
    public array $variables;

    public function __construct(
        public string $deviceSN,
        public ?DateTimeImmutable $time = null,
        array $datas = [],
    ) {
        $parsed = [];
        foreach ($datas as $item) {
            $varName = $item['variable'] ?? null;
            if ($varName === null) {
                continue;
            }
            $parsed[$varName] = [
                'value' => $item['value'] ?? null,
                'unit' => $item['unit'] ?? '',
            ];
        }
        $this->variables = $parsed;
    }

    public function get(string $variable): ?array
    {
        return $this->variables[$variable] ?? null;
    }

    public function getValue(string $variable): mixed
    {
        return $this->get($variable)['value'] ?? null;
    }

    public function getFloat(string $variable): ?float
    {
        $val = $this->getValue($variable);
        if ($val === null) {
            return null;
        }
        return (float) $val;
    }

    public function soc(): ?float
    {
        return $this->getFloat('SoC');
    }

    public function soh(): ?float
    {
        return $this->getFloat('SOH');
    }

    public function pvPower(): ?float
    {
        return $this->getFloat('pvPower');
    }

    public function loadsPower(): ?float
    {
        return $this->getFloat('loadsPower');
    }

    public function generationPower(): ?float
    {
        return $this->getFloat('generationPower');
    }

    public function gridConsumptionPower(): ?float
    {
        return $this->getFloat('gridConsumptionPower');
    }

    public function feedinPower(): ?float
    {
        return $this->getFloat('feedinPower');
    }

    public function batChargePower(): ?float
    {
        return $this->getFloat('batChargePower');
    }

    public function batDischargePower(): ?float
    {
        return $this->getFloat('batDischargePower');
    }

    public function invBatPower(): ?float
    {
        return $this->getFloat('invBatPower');
    }

    public function batteryPower(): ?float
    {
        if (($inv = $this->invBatPower()) !== null) {
            return $inv;
        }

        $charge = $this->batChargePower();
        $discharge = $this->batDischargePower();

        if ($charge !== null && $charge > 0) {
            return -$charge;
        }

        if ($discharge !== null && $discharge > 0) {
            return $discharge;
        }

        return null;
    }

    public function isCharging(): bool
    {
        $power = $this->batteryPower();
        return $power !== null && $power < 0;
    }

    public function isDischarging(): bool
    {
        $power = $this->batteryPower();
        return $power !== null && $power > 0;
    }

    public function gridImportPower(): ?float
    {
        return $this->gridConsumptionPower();
    }

    public function gridExportPower(): ?float
    {
        return $this->feedinPower();
    }

    public function isImporting(): bool
    {
        return ($this->gridImportPower() ?? 0) > 0;
    }

    public function isExporting(): bool
    {
        return ($this->gridExportPower() ?? 0) > 0;
    }

    public function todayYield(): ?float
    {
        return $this->getFloat('todayYield');
    }

    public function residualEnergy(): ?float
    {
        return $this->getFloat('ResidualEnergy');
    }
}