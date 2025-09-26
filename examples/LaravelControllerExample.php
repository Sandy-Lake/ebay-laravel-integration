<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use SandyLake\EbayIntegration\Services\EbayAuthService;
use SandyLake\EbayIntegration\Services\InventoryItemApiService;
use SandyLake\EbayIntegration\Services\EbayOfferService;

/**
 * Example Laravel Controller showing how to use the eBay Integration Package
 */
class EbayController extends Controller
{
    private EbayAuthService $authService;
    private InventoryItemApiService $inventoryService;
    private EbayOfferService $offerService;

    public function __construct(
        EbayAuthService $authService,
        InventoryItemApiService $inventoryService,
        EbayOfferService $offerService
    ) {
        $this->authService = $authService;
        $this->inventoryService = $inventoryService;
        $this->offerService = $offerService;
    }

    /**
     * Display eBay integration dashboard
     */
    public function dashboard()
    {
        $tokenStatus = $this->authService->getTokenStatisticData();
        
        return view('ebay.dashboard', compact('tokenStatus'));
    }

    /**
     * Get all inventory items with pagination
     */
    public function inventory(Request $request): JsonResponse
    {
        $limit = $request->get('limit', '20');
        $offset = $request->get('offset', '0');
        
        $result = $this->inventoryService->getInventoryItems($limit, $offset);
        
        return response()->json($result);
    }

    /**
     * Create new inventory item from form data
     */
    public function createInventory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => 'required|string|unique:inventory_items,sku',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'condition' => 'required|in:NEW,USED_EXCELLENT,USED_GOOD',
            'quantity' => 'required|integer|min:1',
            'brand' => 'required|string',
            'model' => 'required|string',
            'images' => 'array',
            'images.*' => 'url'
        ]);

        $inventoryData = [
            'product' => [
                'title' => $validated['title'],
                'description' => $validated['description'],
                'aspects' => [
                    'Brand' => [$validated['brand']],
                    'Model' => [$validated['model']]
                ],
                'imageUrls' => $validated['images'] ?? []
            ],
            'condition' => $validated['condition'],
            'availability' => [
                'shipToLocationAvailability' => [
                    'quantity' => $validated['quantity']
                ]
            ]
        ];

        $result = $this->inventoryService->createOrReplaceInventoryItem(
            $validated['sku'],
            $inventoryData
        );

        return response()->json($result, $result['status'] === 'Success' ? 201 : 400);
    }

    /**
     * Create and publish offer for existing inventory
     */
    public function createOffer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:1',
            'category_id' => 'required|string',
            'marketplace_id' => 'required|string',
            'listing_description' => 'string',
            'fulfillment_policy_id' => 'required|string',
            'payment_policy_id' => 'required|string',
            'return_policy_id' => 'required|string',
            'merchant_location_key' => 'string'
        ]);

        // Create offer
        $offerData = [
            'sku' => $validated['sku'],
            'marketplaceId' => $validated['marketplace_id'],
            'format' => 'FIXED_PRICE',
            'availableQuantity' => $validated['quantity'],
            'categoryId' => $validated['category_id'],
            'pricingSummary' => [
                'price' => [
                    'currency' => 'USD',
                    'value' => number_format($validated['price'], 2, '.', '')
                ]
            ],
            'listingDescription' => $validated['listing_description'] ?? '',
            'listingPolicies' => [
                'fulfillmentPolicyId' => $validated['fulfillment_policy_id'],
                'paymentPolicyId' => $validated['payment_policy_id'],
                'returnPolicyId' => $validated['return_policy_id']
            ]
        ];

        if (!empty($validated['merchant_location_key'])) {
            $offerData['merchantLocationKey'] = $validated['merchant_location_key'];
        }

        $result = $this->offerService->createOffer($offerData);

        if ($result['status'] === 'Success') {
            // Auto-publish if requested
            if ($request->get('auto_publish')) {
                $publishResult = $this->offerService->publishOffer($result['data']['offerId']);
                $result['publish_result'] = $publishResult;
            }
        }

        return response()->json($result, $result['status'] === 'Success' ? 201 : 400);
    }

    /**
     * Bulk update prices for multiple SKUs
     */
    public function bulkUpdatePrices(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'updates' => 'required|array',
            'updates.*.sku' => 'required|string',
            'updates.*.price' => 'required|numeric|min:0.01',
            'updates.*.quantity' => 'integer|min:0',
            'updates.*.offer_id' => 'required|string'
        ]);

        $bulkData = [
            'requests' => array_map(function ($update) {
                $request = [
                    'sku' => $update['sku'],
                    'offers' => [
                        [
                            'offerId' => $update['offer_id'],
                            'price' => [
                                'currency' => 'USD',
                                'value' => number_format($update['price'], 2, '.', '')
                            ]
                        ]
                    ]
                ];

                if (isset($update['quantity'])) {
                    $request['shipToLocationAvailability'] = [
                        'quantity' => $update['quantity']
                    ];
                }

                return $request;
            }, $validated['updates'])
        ];

        $result = $this->inventoryService->bulkUpdatePriceQuantity($bulkData);

        return response()->json($result);
    }

    /**
     * Get offers for specific SKU
     */
    public function getOffers(string $sku): JsonResponse
    {
        $result = $this->offerService->getOffers($sku);
        
        return response()->json($result);
    }

    /**
     * Withdraw (end) an active listing
     */
    public function withdrawOffer(string $offerId): JsonResponse
    {
        $result = $this->offerService->withdrawOffer($offerId);
        
        return response()->json($result);
    }

    /**
     * Get authentication status and token information
     */
    public function authStatus(): JsonResponse
    {
        $tokenData = $this->authService->getTokenStatisticData();
        
        if (!$tokenData) {
            return response()->json([
                'authenticated' => false,
                'message' => 'No valid tokens found'
            ]);
        }

        return response()->json([
            'authenticated' => true,
            'token_expires_at' => $tokenData['access_token_expires_at'],
            'refresh_token_expires_at' => $tokenData['refresh_token_expires_at']
        ]);
    }

    /**
     * Force refresh access token
     */
    public function refreshToken(): JsonResponse
    {
        $result = $this->authService->refreshAccessToken();
        
        if (isset($result['error'])) {
            return response()->json([
                'success' => false,
                'error' => $result['error']
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed successfully'
        ]);
    }

    /**
     * Export inventory data as CSV
     */
    public function exportInventory(Request $request)
    {
        $limit = $request->get('limit', '100');
        $result = $this->inventoryService->getInventoryItems($limit, '0');

        if ($result['status'] !== 'Success') {
            return response()->json(['error' => 'Failed to fetch inventory'], 500);
        }

        $filename = 'ebay_inventory_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($result) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['SKU', 'Title', 'Condition', 'Quantity', 'Description']);
            
            foreach ($result['data']['inventoryItems'] ?? [] as $item) {
                fputcsv($file, [
                    $item['sku'],
                    $item['product']['title'] ?? '',
                    $item['condition'] ?? '',
                    $item['availability']['shipToLocationAvailability']['quantity'] ?? 0,
                    strip_tags($item['product']['description'] ?? '')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
