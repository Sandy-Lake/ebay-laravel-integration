<?php

namespace SandyLake\EbayIntegration\Services\TradingAPI;

use SandyLake\EbayIntegration\Services\EbayRequestService;
use Generator;

class SellerListService
{
    private ?string $authToken;
    private EbayRequestService $ebayRequestService;

    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
        $this->authToken = config('ebay.auth_n_auth_token');
    }

    public function getMyeBaySelling(int $entriesPerPage, int $page): array
    {
        $xmlBody = view('ebay.requests.get_my_ebay_selling', [
            'authToken'      => $this->authToken,
            'entriesPerPage' => $entriesPerPage,
            'pageNumber'     => $page,
        ])->render();

        $response = $this->ebayRequestService->createXmlRequest('GetMyeBaySelling', $xmlBody);

        if ($response['status'] !== 'Success') {
            return $response;
        }

        $activeList = $response['data']['ActiveList'] ?? [];

        $items = $activeList['ItemArray']['Item'] ?? [];
        $pagination = $activeList['PaginationResult'] ?? [];

        // If only one item, wrap it in an array
        $items = isset($items['ItemID']) ? [$items] : $items;

        return [
            'status'     => 'Success',
            'items'      => $items,
            'pagination' => $pagination
        ];
    }

    public function getAllEbayItems(?int $entriesPerPage = 100, ?int $page = 1): Generator
    {
        do {
            $response = $this->getMyeBaySelling($entriesPerPage, $page);

            if ($response['status'] !== 'Success') {
                break;
            }

            $items = $response['items'] ?? [];
            $pagination = $response['pagination'] ?? [];

            foreach ($items as $item) {
                // Handle item with variations
                if (isset($item['Variations']['Variation'])) {
                    $variations = $item['Variations']['Variation'];

                    // eBay sometimes returns a single variation as an associative array, not an array of arrays
                    if (isset($variations['SKU'])) {
                        $variations = [$variations];
                    }

                    foreach ($variations as $variation) {
                        yield [
                            'sku'   => $variation['SKU'] ?? null,
                            'title' => $variation['VariationTitle'] ?? $item['Title'],
                            'price' => $variation['StartPrice'] ?? 0,
                            'data'  => $item, // Keep original item if needed
                        ];
                    }
                } else {
                    // Simple item with a single SKU
                    yield [
                        'sku'   => $item['SKU'] ?? null,
                        'title' => $item['Title'],
                        'price' => $item['BuyItNowPrice'] ?? ($item['SellingStatus']['CurrentPrice'] ?? 0),
                        'data'  => $item,
                    ];
                }
            }

            $totalPages = $pagination['TotalNumberOfPages'] ?? 1;
            $page++;

            usleep(150000); // throttle to avoid eBay request limits

        } while ($page <= $totalPages);
    }
}

