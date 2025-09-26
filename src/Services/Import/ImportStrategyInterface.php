<?php

namespace SandyLake\EbayIntegration\Services\Import;

use Illuminate\Http\UploadedFile;

interface ImportStrategyInterface
{
    public function import(UploadedFile $file): array;
}
