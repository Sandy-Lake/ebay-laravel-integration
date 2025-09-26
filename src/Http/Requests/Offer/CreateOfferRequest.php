<?php

namespace SandyLake\EbayIntegration\Http\Requests\Offer;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;
use SandyLake\EbayIntegration\Enums\EbayListingDurationEnum;
use SandyLake\EbayIntegration\Enums\EbayMarketplaceEnum;
use Illuminate\Validation\Rule;
use SandyLake\EbayIntegration\Enums\EbayFormatTypeEnum;

class CreateOfferRequest extends EbayFormRequest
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
            'sku'                                 => ['required', 'string'],
            'marketplaceId'                       => ['required', Rule::in(EbayMarketplaceEnum::EBAY_GB->value)],
            'format'                              => ['required', Rule::in(EbayFormatTypeEnum::FIXED_PRICE->value)],
            'availableQuantity'                   => ['required', 'integer', 'min:1'],
            'categoryId'                          => ['required', 'string'],
            'merchantLocationKey'                 => ['required', 'string'],
            'listingDuration'                     => ['required', Rule::in(EbayListingDurationEnum::GTC->value)],

            'pricingSummary.price.value'          => ['required', 'numeric', 'min:0.01'],
            'pricingSummary.price.currency'       => ['required', 'string', 'in:USD,GBP'],

            'listingPolicies.fulfillmentPolicyId' => ['required', 'string'],
            'listingPolicies.paymentPolicyId'     => ['required', 'string'],
            'listingPolicies.returnPolicyId'      => ['required', 'string'],
        ];
    }
}
