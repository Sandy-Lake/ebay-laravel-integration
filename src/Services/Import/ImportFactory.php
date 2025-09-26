<?php

namespace SandyLake\EbayIntegration\Services\Import;

use App\Services\Ebay\Import\Strategies\CSVImportStrategy;
use App\Services\Ebay\Import\Strategies\XlsxImportStrategy;
use Illuminate\Http\UploadedFile;

class ImportFactory
{
    public static function create(UploadedFile $file): ImportStrategyInterface
    {
        $extension = $file->getClientOriginalExtension();

        return match (strtolower($extension)) {
            'csv'  => new CSVImportStrategy(),
            'xlsx' => app(XlsxImportStrategy::class),
            default => throw new \Exception("Unsupported file format: $extension"),
        };
    }
}
