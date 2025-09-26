<?php

namespace SandyLake\EbayIntegration\Services\TradingAPI;

use App\Models\ChannelDevice;
use SandyLake\EbayIntegration\Services\EbayRequestService;
use Illuminate\Support\Facades\Log;

class ListingUpdateService
{
    private ?string $authToken;
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
        $this->authToken = config('ebay.auth_n_auth_token');
    }

    public function updateStock(ChannelDevice $channelDevice, int $quantity): array
    {
        $sku = $channelDevice->device->sku;
        $itemData = $channelDevice->data;

        [$itemId, $isVariation] = $this->resolveItemInfo($itemData, $sku);

        $view = $isVariation
            ? 'ebay.requests.revise_fixed_price_item_stock_variation'
            : 'ebay.requests.revise_fixed_price_item_stock_single';

        $xmlBody = view($view, [
            'authToken' => $this->authToken,
            'itemId'    => $itemId,
            'sku'       => $sku,
            'quantity'  => $quantity,
        ])->render();

        $response = $this->ebayRequestService->createXmlRequest('ReviseFixedPriceItem', $xmlBody);

        return $this->prepareResponse($response, 'quantity', $quantity);
    }

    public function updatePrice(ChannelDevice $channelDevice, float $price): array
    {
        $sku = $channelDevice->device->sku;
        $itemData = $channelDevice->data;

        [$itemId, $isVariation] = $this->resolveItemInfo($itemData, $sku);

        $view = $isVariation
            ? 'ebay.requests.revise_fixed_price_item_price_variation'
            : 'ebay.requests.revise_fixed_price_item_price_single';

        $xmlBody = view($view, [
            'authToken' => $this->authToken,
            'itemId'    => $itemId,
            'sku'       => $sku,
            'price'     => $price,
        ])->render();

        $response = $this->ebayRequestService->createXmlRequest('ReviseFixedPriceItem', $xmlBody);

        return $this->prepareResponse($response, 'price', $price);
    }

    public function createTestListing(): array
    {
        $view = 'ebay.requests.add_fixed_price_item';

        $xmlBody = view($view, [
            'authToken'            => $this->authToken,
            'title'                => 'Samsung Galaxy S20 FE - 128GB - Navy Blue - Unlocked - TEST',
            'sku'                  => 'SAM_SM-G780F/DS_128GB_BLUE_UNL_GRA_MVAT',
            'price'                => 2999.99,
            'quantity'             => 1,
            'pictureUrl'           => 'https://i.ebayimg.com/images/g/pTEAAOSw0NNnLJr9/s-l140.jpg',
            'shippingProfileId'    => '214238508012',
            'returnProfileId'      => '216213700012',
            'paymentProfileId'     => '216213701012',
            'categoryId'           => '9355', // Mobile Phones
            'description'          => 'This is a test listing created from Laravel using the eBay API.',
        ])->render();

        $response = $this->ebayRequestService->createXmlRequest('AddFixedPriceItem', $xmlBody);

        return $this->prepareResponse($response, 'test_listing', null);
    }

    private function resolveItemInfo(array $data, string $sku): array
    {
        $itemId = $data['ItemID'];

        // If the item has variations, find if the given SKU is one of them
        $isVariation = false;

        if (isset($data['Variations']['Variation'])) {
            $variations = $data['Variations']['Variation'];

            // Normalize to array of variations
            if (isset($variations['SKU'])) {
                $variations = [$variations];
            }

            foreach ($variations as $variation) {
                if (($variation['SKU'] ?? null) === $sku) {
                    $isVariation = true;
                    break;
                }
            }
        }

        return [$itemId, $isVariation];
    }

    private function prepareResponse(array $response, string $type, $value): array
    {
        if ($response['status'] === 'Success') {
            return [
                'status' => 'Success',
                'message' => "Updated {$type} to {$value}",
                'value' => $value
            ];
        }

        Log::channel('ebay_request_logs')->error("Failed to update {$type}: " . json_encode($response));
        return [
            'status' => 'Error',
            'message' => $response['message'] ?? 'Unknown error',
        ];
    }
}
