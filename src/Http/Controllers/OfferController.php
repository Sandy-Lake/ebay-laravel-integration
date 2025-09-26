<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use SandyLake\EbayIntegration\Http\Requests\Offer\CreateOfferRequest;
use SandyLake\EbayIntegration\Services\EbayOfferService;
use SandyLake\EbayIntegration\Transformers\Offer\CreateOrUpdateOfferTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OfferController extends AbstractEbayController
{
    private EbayOfferService $offerService;

    public function __construct(EbayOfferService $offerService)
    {
        $this->offerService = $offerService;
    }

    public function getOffer(string $offerId): JsonResponse
    {
        return response()->json($this->offerService->getOffer($offerId));
    }

    public function getOffers(Request $request): JsonResponse
    {
        return response()->json($this->offerService->getOffers($request->query('sku')));
    }

    public function createOffer(CreateOfferRequest $request): JsonResponse
    {
        $data = CreateOrUpdateOfferTransformer::transform($request->validated());

        return response()->json($this->offerService->createOffer($data));
    }

    public function updateOffer(Request $request): JsonResponse
    {
        return response()->json($this->offerService->updateOffer($request->offer_id, $request->all()));
    }

    public function deleteOffer(string $offerId): JsonResponse
    {
        return response()->json($this->offerService->deleteOffer($offerId));
    }

    public function publishOffer(string $offerId): JsonResponse
    {
        return response()->json($this->offerService->publishOffer($offerId));
    }

    public function withdrawOffer(string $offerId): JsonResponse
    {
        return response()->json($this->offerService->withdrawOffer($offerId));
    }
}
