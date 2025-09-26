<?php

namespace EbayIntegration\Http\Controllers;

use EbayIntegration\Http\Requests\InventoryItem\CreateOrReplaceInventoryItemRequest;
use EbayIntegration\Enums\EbayAvailabilityTypeEnum;
use EbayIntegration\Enums\EbayConditionEnum;
use EbayIntegration\Enums\EbayLengthUnitOfMeasureEnum;
use EbayIntegration\Enums\EbayTimeDurationUnitEnum;
use EbayIntegration\Enums\EbayWeightUnitOfMeasureEnum;
use EbayIntegration\Services\InventoryItemApiService;
use EbayIntegration\Transformers\InventoryItem\CreateOrReplaceInventoryItemTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryItemController extends AbstractEbayController
{
    private InventoryItemApiService $inventoryItemApiService;

    public function __construct(InventoryItemApiService $inventoryItemApiService)
    {
        $this->inventoryItemApiService = $inventoryItemApiService;
    }

    public function getInventoryItem(string $itemId): JsonResponse
    {
        return $this->response($this->inventoryItemApiService->getInventoryItem($itemId));
    }

    public function getInventoryItems(Request $request): JsonResponse
    {
        return $this->response(
            $this->inventoryItemApiService->getInventoryItems($request->limit ?? null, $request->offset ?? null)
        );
    }

    public function createOrReplaceInventoryItem(CreateOrReplaceInventoryItemRequest $request): JsonResponse
    {
        $data = CreateOrReplaceInventoryItemTransformer::transform($request->validated());

        return $this->response(
            $this->inventoryItemApiService->createOrReplaceInventoryItem(
                $request->sku,
                $data
            )
        );
    }

    public function deleteInventoryItem(string $itemId): JsonResponse
    {
        return $this->response($this->inventoryItemApiService->deleteInventoryItem($itemId));
    }
}
