<?php

namespace SandyLake\EbayIntegration\Http\Requests\Location;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;
use SandyLake\EbayIntegration\Enums\EbayStoreTypeEnum;
use Illuminate\Validation\Rule;

class UpdateLocationRequest extends EbayFormRequest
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
            'name'                     => ['sometimes', 'string', 'max:255'],
            'locationType'             => ['nullable', 'string', Rule::in(EbayStoreTypeEnum::values())],
            'address.addressLine1'     => ['sometimes', 'string', 'max:255'],
            'address.addressLine2'     => ['nullable', 'string', 'max:255'],
            'address.city'             => ['sometimes', 'string', 'max:100'],
            'address.stateOrProvince'  => ['sometimes', 'string', 'max:100'],
            'address.postalCode'       => ['sometimes', 'string', 'max:20'],
            'address.country'          => ['nullable', 'string', 'size:2'],
            'geoCoordinates.latitude'  => ['nullable', 'numeric', 'between:-90,90'],
            'geoCoordinates.longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
