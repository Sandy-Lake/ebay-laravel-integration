<?php

namespace SandyLake\EbayIntegration\Http\Controllers;

use SandyLake\EbayIntegration\Http\Requests\Location\StoreLocationRequest;
use SandyLake\EbayIntegration\Http\Requests\Location\UpdateLocationRequest;
use SandyLake\EbayIntegration\Services\EbayLocationService;
use SandyLake\EbayIntegration\Transformers\Location\HandleLocationTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends AbstractEbayController
{
    private EbayLocationService $locationService;

    public function __construct(EbayLocationService $locationService)
    {
        $this->locationService = $locationService;
    }

    /**
     * Retrieve all inventory locations with optional pagination.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $limit  = $request->query('limit') ?? null;
        $offset = $request->query('offset') ?? null;

        return $this->response($this->locationService->getInventoryLocations($limit, $offset));
    }

    /**
     * Get a specific inventory location by its key.
     *
     * @param string $locationKey
     * @return JsonResponse
     */
    public function show(string $locationKey): JsonResponse
    {
        return $this->response($this->locationService->getInventoryLocation($locationKey));
    }

    /**
     * Create a new inventory location.
     *
     * @param StoreLocationRequest $request
     * @return JsonResponse
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $locationKey = $validatedData['locationKey'];

        $data = HandleLocationTransformer::transform($validatedData, true);

        return $this->response($this->locationService->createInventoryLocation($locationKey, $data));
    }

    /**
     * Update an existing inventory location.
     *
     * @param UpdateLocationRequest $request
     * @param string $locationKey
     * @return JsonResponse
     */
    public function update(UpdateLocationRequest $request, string $locationKey): JsonResponse
    {
        $data = HandleLocationTransformer::transform($request->validated(), false);

        return $this->response($this->locationService->updateInventoryLocation($locationKey, $data));
    }

    /**
     * Delete an inventory location.
     *
     * @param string $locationKey
     * @return JsonResponse
     */
    public function delete(string $locationKey): JsonResponse
    {
        return $this->response($this->locationService->deleteInventoryLocation($locationKey));
    }

    /**
     * Enable a disabled inventory location.
     *
     * @param string $locationKey
     * @return JsonResponse
     */
    public function enable(string $locationKey): JsonResponse
    {
        return $this->response($this->locationService->enableInventoryLocation($locationKey));
    }

    /**
     * Disable an inventory location.
     *
     * @param string $locationKey
     * @return JsonResponse
     */
    public function disable(string $locationKey): JsonResponse
    {
        return $this->response($this->locationService->disableInventoryLocation($locationKey));
    }
}
