<?php
namespace SandyLake\EbayIntegration\Services\Import\Strategies;

use App\Models\DeviceSource;
use App\Services\CsvService;
use App\Services\Ebay\Import\ImportStrategyInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CSVImportStrategy implements ImportStrategyInterface
{
    public function import(UploadedFile $file): array
    {
        $fileToString = $file->openFile('r')->fread($file->getSize());

        // Assuming you have a CsvService for parsing CSVs
        $csvData = app(CsvService::class)->getCsvDataAsArrayFromStream($fileToString, ';');

        return collect($csvData)->map(function ($row) {
            return [
                'sku'              => trim($row['PART NUMBER']),
                'device_name'      => $row['PART DESCRIPTION'],
                'qty'              => (int)$row['FREE STOCK'],
                'device_source_id' => DeviceSource::SHARK_NINJA_ID,
                'category_id'      => 1, // Replace with an appropriate default category ID
                'guid'             => Str::uuid()->toString(), // Generates a unique GUID
                'manufacturer'     => 'Unknown', // Default value for manufacturer
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        })->toArray();
    }
}
