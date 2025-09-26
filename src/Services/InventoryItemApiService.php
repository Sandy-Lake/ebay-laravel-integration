<?php

namespace SandyLake\EbayIntegration\Services;

class InventoryItemApiService
{
    private EbayRequestService $ebayRequestService;

    /**
     * @param EbayRequestService $ebayRequestService
     */
    public function __construct(EbayRequestService $ebayRequestService)
    {
        $this->ebayRequestService = $ebayRequestService;
    }

    /**
     * This call retrieves all inventory item records defined for the seller's account.
     * The limit query parameter allows the seller to control how many records are returned per page,
     * and the offset query parameter is used to retrieve a specific page of records.
     * The seller can make multiple calls to scan through multiple pages of records. There is no request payload for this call.
     * The authorization header is the only required HTTP header for this call, and it is required for all Inventory API calls.
     * For those who prefer to retrieve numerous inventory item records by SKU value with one call (up to 25 at a time),
     * the bulkGetInventoryItem method can be used.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/getInventoryItems
     *
     * @param string|null $limit
     * @param string|null $offset
     * @return array
     */
    public function getInventoryItems(
        ?string $limit = null,
        ?string $offset = null
    ): array
    {

        $endpoint = EbayRequestService::buildQueryString('inventory_item', $limit, $offset);

        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            $endpoint
        );
    }

    /**
     * This call retrieves the inventory item record for a given SKU. The SKU value is passed in at the end of the call URI.
     * There is no request payload for this call.
     * The authorization header is the only required HTTP header for this call, and it is required for all Inventory API calls.
     * For those who prefer to retrieve numerous inventory item records by SKU value with one call (up to 25 at a time),
     * the bulkGetInventoryItem method can be used.
     * To retrieve all inventory item records defined on the seller's account,
     * the getInventoryItems method can be used (with pagination control if desired).
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/getInventoryItem
     *
     * @param string $sku
     * @return array
     */
    public function getInventoryItem(string $sku): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            "inventory_item/{$sku}"
        );
    }

    /**
     * This call retrieves up to 25 inventory item records.
     * The SKU value of each inventory item record to retrieve is specified in the request payload.
     *
     * For those who prefer to retrieve only one inventory item record by SKU value,
     * the getInventoryItem method can be used.
     * To retrieve all inventory item records defined on the seller's account,
     * the getInventoryItems method can be used (with pagination control if desired).
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/bulkGetInventoryItem
     *
     * @param array $requests
     * @return array
     */
    public function bulkGetInventoryItem(array $requests): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "bulk_get_inventory_item",
            $requests
        );
    }

    /**
     * This call creates a new inventory item record or replaces an existing inventory item record.
     * It is up to sellers whether they want to create a complete inventory item record right from the start,
     * or sellers can provide only some information with the initial createOrReplaceInventoryItem call,
     * and then make one or more additional createOrReplaceInventoryItem calls to complete
     * all required fields for the inventory item record and prepare it for publishing.
     * Upon first creating an inventory item record, only the SKU value in the call path is required.
     *
     * In the case of replacing an existing inventory item record,
     * the createOrReplaceInventoryItem call will do a complete replacement of the existing inventory item record,
     * so all fields that are currently defined for the inventory item record are required in that update action,
     * regardless of whether their values changed.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/createOrReplaceInventoryItem
     *
     * @param string $sku
     * @param array $data
     * @return array
     */
    public function createOrReplaceInventoryItem(
        string $sku,
        array $data
    ): array
    {
        $additionalHeaders = ['Content-Language' => 'en-GB'];

        return $this->ebayRequestService->createRequest(
            EbayRequestService::PUT_METHOD,
            "inventory_item/{$sku}",
            $data,
            $additionalHeaders
        );
    }

    /**
     * This call can be used to create and/or update up to 25 new inventory item records.
     * It is up to sellers whether they want to create a complete inventory item records right from the start,
     * or sellers can provide only some information with the initial bulkCreateOrReplaceInventoryItem call,
     * and then make one or more additional bulkCreateOrReplaceInventoryItem calls to complete all required fields
     * for the inventory item records and prepare for publishing.
     * Upon first creating inventory item records, only the SKU values are required.
     *
     * In the case of updating existing inventory item records, the bulkCreateOrReplaceInventoryItem call will do
     * a complete replacement of the existing inventory item records, so all fields that are currently defined
     * for the inventory item record are required in that update action, regardless of whether their values changed.
     * So, when replacing/updating an inventory item record, it is advised that the seller run a 'Get' call
     * to retrieve the full details of the inventory item records and see all of its current values/settings
     * before attempting to update the records. Any changes that are made to inventory item records
     * that are part of one or more active eBay listings, a successful call will automatically update these active listings.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/bulkCreateOrReplaceInventoryItem
     *
     * @param array $data
     * @return array
     */
    public function bulkCreateOrReplaceInventoryItem(array $data): array
    {
        $additionalHeaders = ['Content-Language' => 'en-GB'];

        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "bulk_create_or_replace_inventory_item",
            $data,
            $additionalHeaders
        );
    }

    /**
     * This call is used by the seller to update the total ship-to-home quantity of one inventory item,
     * and/or to update the price and/or quantity of one or more offers associated with one inventory item.
     * Up to 25 offers associated with an inventory item may be updated with one bulkUpdatePriceQuantity call.
     * Only one SKU (one product) can be updated per call.
     *
     * Note: Each listing can be revised up to 250 times in one calendar day. If this revision threshold is reached,
     * the seller will be blocked from revising the item until the next calendar day.
     *
     * The getOffers call can be used to retrieve all offers associated with a SKU. The seller will just pass in
     * the correct SKU value through the sku query parameter. To update an offer, the offerId value is required,
     * and this value is returned in the getOffers call response. It is also useful to know
     * which offers are unpublished and which ones are published. To get this status,
     * look for the status value in the getOffers call response. Offers in the published state are live eBay listings,
     * and these listings will be revised with a successful bulkUpdatePriceQuantity call.
     *
     * An issue will occur if duplicate offerId values are passed through the same offers container,
     * or if one or more of the specified offers are associated with different products/SKUs.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/bulkUpdatePriceQuantity
     *
     * @param array $data
     * @return array
     *
     */
    public function bulkUpdatePriceQuantity(array $data): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::POST_METHOD,
            "bulk_update_price_quantity",
            $data
        );
    }

    /**
     * This call is used to delete an inventory item record associated with a specified SKU.
     * A successful call will not only delete that inventory item record, but will also have the following effects:
        - Delete any and all unpublished offers associated with that SKU;
        - Delete any and all single-variation eBay listings associated with that SKU;
        - Automatically remove that SKU from a multiple-variation listing
            and remove that SKU from any and all inventory item groups in which that SKU was a member.
        The authorization header is the only required HTTP header for this call.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/inventory_item/methods/deleteInventoryItem
     *
     * @param string $sku
     * @return array
     */
    public function deleteInventoryItem(string $sku): array
    {
        return $this->ebayRequestService->createRequest(
            EbayRequestService::DELETE_METHOD,
            "inventory_item/{$sku}"
        );
    }

    /**
     * This call retrieves all defined details for every inventory location associated with the seller's account.
     * There are no required parameters for this call and no request payload. However,
     * there are two optional query parameters, limit and offset.
     * The limit query parameter sets the maximum number of locations returned on one page of data,
     * and the offset query parameter specifies the page of data to return.
     * The authorization HTTP header is the only required request header for this call.
     *
     * @see https://developer.ebay.com/api-docs/sell/inventory/resources/location/methods/getInventoryLocations
     *
     * @param string|null $limit
     * @param string|null $offset
     * @return array
     */
    public function getInventoryLocations(
        ?string $limit  = null,
        ?string $offset = null
    ): array
    {
        $endpoint = EbayRequestService::buildQueryString('location', $limit, $offset);

        return $this->ebayRequestService->createRequest(
            EbayRequestService::GET_METHOD,
            $endpoint
        );
    }
}
