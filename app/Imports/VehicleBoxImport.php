<?php

namespace App\Imports;

use App\Models\VehicleBox;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\Importable;

class VehicleBoxImport implements ToModel, WithHeadingRow
{
    use Importable;

    protected int $vehicleId;

    public function __construct(int $vehicleId)
    {
        $this->vehicleId = $vehicleId;
    }

    public function model(array $row)
    {
        $name = trim((string)($row['name'] ?? ''));
        $description = (string)($row['description'] ?? '');
        $priceRaw = $row['price'] ?? 0;

        if ($name === '') {
            return null;
        }

        $price = is_numeric($priceRaw)
            ? (float)$priceRaw
            : (float)preg_replace('/[^0-9.\-]/', '', (string)$priceRaw);

        return new VehicleBox([
            'vehicle_id' => $this->vehicleId,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'is_active' => true,
        ]);
    }
}
