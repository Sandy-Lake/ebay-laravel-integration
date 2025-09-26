<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use SandyLake\EbayIntegration\Services\TradingAPI\ListingUpdateService;
use SandyLake\EbayIntegration\Services\TradingAPI\SellerListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TradingApiController extends AbstractEbayController
{
    private SellerListService $sellerListService;
    private ListingUpdateService $listingUpdateService;

    public function __construct(SellerListService $sellerListService, ListingUpdateService $listingUpdateService)
    {
        $this->sellerListService = $sellerListService;
        $this->listingUpdateService = $listingUpdateService;
    }

    public function getMyeBaySelling(Request $request): JsonResponse
    {
        $response = $this->sellerListService->getMyeBaySelling($request->limit, $request->page);

        return response()->json($response);
    }

    public function addTestDevice(): JsonResponse
    {
        return response()->json($this->listingUpdateService->createTestListing());
    }
}
