<?php

namespace SandyLake\EbayIntegration\Services;

class EbayLocationService
{
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    public function getInventoryLocations(?string $limit = null, ?string $offset = null): array
    {
        $endpoint = EbayRequestService::buildQueryString('location', $limit, $offset);

        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            $endpoint
        );
    }

    public function getInventoryLocation(string $merchantLocationKey): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "location/{$merchantLocationKey}"
        );
    }

    public function createInventoryLocation(string $merchantLocationKey, array $locationData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "location/{$merchantLocationKey}",
            $locationData
        );
    }

    public function updateInventoryLocation(string $merchantLocationKey, array $locationData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "location/{$merchantLocationKey}",
            $locationData
        );
    }

    public function deleteInventoryLocation(string $merchantLocationKey): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "location/{$merchantLocationKey}"
        );
    }

    public function enableInventoryLocation(string $merchantLocationKey): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "location/{$merchantLocationKey}/enable"
        );
    }

    public function disableInventoryLocation(string $merchantLocationKey): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "location/{$merchantLocationKey}/disable"
        );
    }
}
