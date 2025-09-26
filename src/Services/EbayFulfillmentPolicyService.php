<?php

namespace SandyLake\EbayIntegration\Services;

class EbayFulfillmentPolicyService
{
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    /**
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/getFulfillmentPolicies
     */
    public function getFulfillmentPolicies(string $marketplaceId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "fulfillment_policy?marketplace_id={$marketplaceId}"
        );
    }

    /**
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/getFulfillmentPolicy
     */
    public function getFulfillmentPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "fulfillment_policy/{$policyId}"
        );
    }

    /**
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/createFulfillmentPolicy
     */
    public function createFulfillmentPolicy(array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'fulfillment_policy',
            $policyData
        );
    }

    /**
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/updateFulfillmentPolicy
     */
    public function updateFulfillmentPolicy(string $policyId, array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "fulfillment_policy/{$policyId}",
            $policyData
        );
    }

    /**
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/deleteFulfillmentPolicy
     */
    public function deleteFulfillmentPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "fulfillment_policy/{$policyId}"
        );
    }

    /**
     * Get Fulfillment Policy by name
     *
     * @see https://developer.ebay.com/api-docs/sell/account/resources/fulfillment_policy/methods/getFulfillmentPolicies
     */
    public function getFulfillmentPolicyByName(string $name, string $marketplaceId): ?array
    {
        $policies = $this->getFulfillmentPolicies($marketplaceId);

        foreach ($policies['fulfillmentPolicies'] ?? [] as $policy) {
            if ($policy['name'] === $name) {
                return $policy;
            }
        }

        return null;
    }
}
