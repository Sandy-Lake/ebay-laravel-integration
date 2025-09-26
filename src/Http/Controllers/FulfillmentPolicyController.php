<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use SandyLake\EbayIntegration\Transformers\Policy\CreateOrUpdateFulfillmentPolicyTransformer;
use Illuminate\Http\JsonResponse;
use SandyLake\EbayIntegration\Services\EbayFulfillmentPolicyService;
use SandyLake\EbayIntegration\Http\Requests\Policy\CreateFulfillmentPolicyRequest;
use SandyLake\EbayIntegration\Http\Requests\Policy\UpdateFulfillmentPolicyRequest;

class FulfillmentPolicyController extends AbstractEbayController
{
    private EbayFulfillmentPolicyService $policyService;

    public function __construct(EbayFulfillmentPolicyService $policyService)
    {
        $this->policyService = $policyService;
    }

    public function getPolicy(string $policyId): JsonResponse
    {
        return $this->response($this->policyService->getFulfillmentPolicy($policyId));
    }

    public function getPolicies(string $marketplaceId): JsonResponse
    {
        return $this->response($this->policyService->getFulfillmentPolicies($marketplaceId));
    }

    public function createPolicy(CreateFulfillmentPolicyRequest $request): JsonResponse
    {
        $data = CreateOrUpdateFulfillmentPolicyTransformer::transform($request->validated(), true);

        return $this->response($this->policyService->createFulfillmentPolicy($data));
    }

    public function updatePolicy(UpdateFulfillmentPolicyRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $policyId = $validatedData['policyId'];

        return $this->response($this->policyService->updateFulfillmentPolicy($policyId, $validatedData));
    }

    public function deletePolicy(string $policyId): JsonResponse
    {
        return $this->response($this->policyService->deleteFulfillmentPolicy($policyId));
    }
}
