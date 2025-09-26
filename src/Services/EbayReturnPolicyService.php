<?php

namespace SandyLake\EbayIntegration\Services;

class EbayReturnPolicyService
{
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    public function getReturnPolicies(string $marketplaceId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "return_policy?marketplace_id={$marketplaceId}"
        );
    }

    public function getReturnPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "return_policy/{$policyId}"
        );
    }

    public function createReturnPolicy(array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'return_policy',
            $policyData
        );
    }

    public function updateReturnPolicy(string $policyId, array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "return_policy/{$policyId}",
            $policyData
        );
    }

    public function deleteReturnPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "return_policy/{$policyId}"
        );
    }

    public function getReturnPolicyByName(string $name, string $marketplaceId): ?array
    {
        $policies = $this->getReturnPolicies($marketplaceId);

        foreach ($policies['returnPolicies'] ?? [] as $policy) {
            if ($policy['name'] === $name) {
                return $policy;
            }
        }

        return null;
    }
}
