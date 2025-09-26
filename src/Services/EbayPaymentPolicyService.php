<?php

namespace SandyLake\EbayIntegration\Services;

class EbayPaymentPolicyService
{
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    public function getPaymentPolicies(string $marketplaceId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "payment_policy?marketplace_id={$marketplaceId}"
        );
    }

    public function getPaymentPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "payment_policy/{$policyId}"
        );
    }

    public function createPaymentPolicy(array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            'payment_policy',
            $policyData
        );
    }

    public function updatePaymentPolicy(string $policyId, array $policyData): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "payment_policy/{$policyId}",
            $policyData
        );
    }

    public function deletePaymentPolicy(string $policyId): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "payment_policy/{$policyId}"
        );
    }

    public function getPaymentPolicyByName(string $name, string $marketplaceId): ?array
    {
        $policies = $this->getPaymentPolicies($marketplaceId);

        foreach ($policies['paymentPolicies'] ?? [] as $policy) {
            if ($policy['name'] === $name) {
                return $policy;
            }
        }

        return null;
    }
}
