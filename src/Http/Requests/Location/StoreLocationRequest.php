<?php

namespace SandyLake\EbayIntegration\Http\Requests\Location;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;
use SandyLake\EbayIntegration\Enums\EbayStatusEnum;
use SandyLake\EbayIntegration\Enums\EbayStoreTypeEnum;
use Illuminate\Validation\Rule;

class StoreLocationRequest extends EbayFormRequest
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
     * Include route parameters in validation data
     */
    public function validationData(): array
    {
        return array_merge($this->all(), [
            'locationKey' => $this->route('locationKey'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'locationKey'              => ['required', 'string', 'max:36', 'regex:/^[a-zA-Z0-9-_]+$/'],
            'merchantLocationStatus'   => ['nullable', 'string', Rule::in(EbayStatusEnum::values())],
            'name'                     => ['required', 'string', 'max:255'],
            'locationType'             => ['nullable', 'string', Rule::in(EbayStoreTypeEnum::values())],
            'address.addressLine1'     => ['required', 'string', 'max:255'],
            'address.addressLine2'     => ['nullable', 'string', 'max:255'],
            'address.city'             => ['required', 'string', 'max:100'],
            'address.stateOrProvince'  => ['required', 'string', 'max:100'],
            'address.postalCode'       => ['required', 'string', 'max:20'],
            'address.country'          => ['nullable', 'string', 'size:2'],
            'geoCoordinates.latitude'  => ['nullable', 'numeric', 'between:-90,90'],
            'geoCoordinates.longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
