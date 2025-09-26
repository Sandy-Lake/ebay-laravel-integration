<?php

namespace SandyLake\EbayIntegration\Http\Requests\InventoryItem;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;
use SandyLake\EbayIntegration\Enums\EbayAvailabilityTypeEnum;
use SandyLake\EbayIntegration\Enums\EbayConditionEnum;
use SandyLake\EbayIntegration\Enums\EbayLengthUnitOfMeasureEnum;
use SandyLake\EbayIntegration\Enums\EbayTimeDurationUnitEnum;
use SandyLake\EbayIntegration\Enums\EbayWeightUnitOfMeasureEnum;
use Illuminate\Validation\Rule;

class CreateOrReplaceInventoryItemRequest extends EbayFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sku'    => ['required', 'string', 'max:50'], // eBay allows max 50 chars
            'locale' => ['nullable', 'string', 'size:5'], // Must be a valid locale like 'en_GB'

            // Product Details
            'title'       => ['required', 'string', 'max:80'], // eBay limits titles to 80 characters
            'description' => ['nullable', 'string', 'max:4000'], // Max 4000 chars
            'aspects'     => ['nullable', 'array'], // Should be a key-value array
            'brand'       => ['nullable', 'string', 'max:65'], // Brand names up to 65 chars
            'mpn'         => ['nullable', 'string', 'max:65'], // Manufacturer Part Number (MPN)
            'imageUrls'   => ['nullable', 'array'], // Array of image URLs
            'imageUrls.*' => ['url', 'max:2000'], // eBay allows max 2000 chars per URL

            // Condition
            'condition'            => ['nullable', 'string', Rule::in(EbayConditionEnum::values())],
            'conditionDescription' => ['nullable', 'string', 'max:1000'], // Max 1000 chars

            // Availability (Pickup)
            'availabilityType'         => ['nullable', 'string', Rule::in(EbayAvailabilityTypeEnum::values())],
            'merchantLocationKey'      => ['nullable', 'string', 'max:50'], // Location identifier
            'pickupAtLocationQuantity' => ['nullable', 'integer', 'min:0'],
            'timeDurationUnit'         => ['nullable', 'string', Rule::in(EbayTimeDurationUnitEnum::values())],
            'timeDurationValue'        => ['nullable', 'integer', 'min:1'],

            // Availability (Ship-To)
            'quantity'                          => ['nullable', 'integer', 'min:0'],
            'shipToLocationMerchantLocationKey' => ['nullable', 'string', 'max:50'],
            'shipToLocationQuantity'            => ['nullable', 'integer', 'min:0'],
            'fulfillmentTime'                   => ['nullable', 'string', Rule::in(EbayTimeDurationUnitEnum::values())],
            'fulfillmentTimeValue'              => ['nullable', 'integer', 'min:1'],

            // Package Dimensions & Weight
            'height'     => ['nullable', 'numeric', 'min:0'],
            'length'     => ['nullable', 'numeric', 'min:0'],
            'width'      => ['nullable', 'numeric', 'min:0'],
            'unit'       => ['nullable', 'string', Rule::in(EbayLengthUnitOfMeasureEnum::values())],
            'weight'     => ['nullable', 'numeric', 'min:0'],
            'weightUnit' => ['nullable', 'string', Rule::in(EbayWeightUnitOfMeasureEnum::values())],
        ];
    }
}
