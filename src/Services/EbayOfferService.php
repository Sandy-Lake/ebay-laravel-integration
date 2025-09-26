<?php

namespace SandyLake\EbayIntegration\Services;

class EbayOfferService
{
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    public function getOffer(string $offerId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "offer/{$offerId}"
        );
    }

    public function getOffers(string $sku): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "offer?sku={$sku}"
        );
    }

    public function createOffer(array $offerData): array
    {
        $additionalHeaders = ['Content-Language' => 'en-GB'];

        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'offer',
            $offerData,
            $additionalHeaders
        );
    }

    public function updateOffer(string $offerId, array $offerData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "offer/{$offerId}",
            $offerData
        );
    }

    public function deleteOffer(string $offerId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "offer/{$offerId}"
        );
    }

    public function publishOffer(string $offerId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "offer/{$offerId}/publish"
        );
    }

    public function withdrawOffer(string $offerId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "offer/{$offerId}/withdraw"
        );
    }

    public function bulkCreateOffers(array $data): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'bulk_create_offer',
            ['requests' => $data]
        );
    }

    public function bulkPublishOffers(array $offerIds): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'bulk_publish_offer',
            ['requests' => $offerIds]
        );
    }

    public function getListingFees(array $offerIds): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'offer/get_listing_fees',
            ['offers' => $offerIds]
        );
    }

    public function publishOfferByGroup(array $data): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "offer/publish_by_inventory_item_group",
            $data
        );
    }

    public function withdrawOfferByGroup(array $data): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "offer/withdraw_by_inventory_item_group",
            $data
        );
    }
}
