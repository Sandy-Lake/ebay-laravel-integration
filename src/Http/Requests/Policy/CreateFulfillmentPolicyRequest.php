<?php

namespace SandyLake\EbayIntegration\Http\Requests\Policy;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;
use SandyLake\EbayIntegration\Enums\EbayTimeDurationUnitEnum;
use SandyLake\EbayIntegration\Enums\ShippingCostTypeEnum;
use SandyLake\EbayIntegration\Enums\ShippingOptionTypeEnum;
use Illuminate\Validation\Rule;

class CreateFulfillmentPolicyRequest extends EbayFormRequest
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
            'policyId'           => ['sometimes', 'string'],
            'name'               => ['required', 'string', 'max:100'],
            'marketplaceId'      => ['nullable', 'string'], // default is GB in transformer
            'handlingTime.unit'  => ['nullable', Rule::in(EbayTimeDurationUnitEnum::values())],
            'handlingTime.value' => ['nullable', 'integer', 'min:0'],
            'shippingOptions'    => ['required', 'array', 'min:1'],
            'shippingOptions.*.optionType' => ['required', Rule::in(ShippingOptionTypeEnum::values())],
            'shippingOptions.*.costType'   => ['required', Rule::in(ShippingCostTypeEnum::values())],
            'shippingOptions.*.shippingServices'                       => ['required', 'array', 'min:1'],
            'shippingOptions.*.shippingServices.*.freeShipping'        => ['nullable', 'boolean'],
            'shippingOptions.*.shippingServices.*.shippingServiceCode' => ['required', 'string'],
            'freightShipping'    => ['nullable', 'boolean'],
            'localPickup'        => ['nullable', 'boolean'],
            'shippingDiscountProfileId' => ['nullable', 'string'],
            'globalShipping'     => ['nullable', 'boolean'],
            'rateTableId'        => ['nullable', 'string'],
        ];
    }
}
