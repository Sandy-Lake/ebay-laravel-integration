<?php

namespace SandyLake\EbayIntegration\Services\Import\Strategies;

use App\Models\DeviceSource;
use SandyLake\EbayIntegration\Services\Import\ImportStrategyInterface;
use Exception;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Excel;
use Illuminate\Support\Str;

class XlsxImportStrategy implements ImportStrategyInterface
{
    protected Excel $excel;

    public function __construct(Excel $excel)
    {
        $this->excel = $excel;
    }

    /**
     * @throws Exception
     */
    public function import(UploadedFile $file): array
    {
        $data = $this->excel->toArray([], $file)[0]; // Get first sheet

        if (empty($data)) {
            throw new Exception('Empty file uploaded');
        }

        // Extract headers
        $headers = array_map(fn($header) => trim($header), $data[0]);
        $rows = array_slice($data, 1);

        return collect($rows)->map(function ($row) use ($headers) {
            $rowAssoc = array_combine($headers, $row);

            return [
                'sku'              => isset($rowAssoc['PartNumber']) ? trim($rowAssoc['PartNumber']) : null,
                'device_name'      => isset($rowAssoc['PartNumber']) ? trim($rowAssoc['PartNumber']) : null,
                'qty'              => isset($rowAssoc['Quantity']) ? (int)$rowAssoc['Quantity'] : 0,
                'device_source_id' => DeviceSource::SHARK_NINJA_ID,
                'category_id'      => 1,
                'guid'             => Str::uuid()->toString(),
                'manufacturer'     => 'Unknown',
                'created_at'       => now(),
                'updated_at'       => now(),
                'pallets'          => isset($rowAssoc['QuarQuantity']) ? (int)$rowAssoc['QuarQuantity'] : 0,
                'product_type'     => null,
                'lot_number'       => isset($rowAssoc['LotNumber']) ? trim($rowAssoc['LotNumber']) : null,
            ];
        })
            ->filter(fn($item) => $item['lot_number'] !== null)
            ->toArray();
    }
}
