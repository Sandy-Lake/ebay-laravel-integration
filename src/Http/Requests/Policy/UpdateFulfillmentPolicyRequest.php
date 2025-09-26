<?php

namespace SandyLake\EbayIntegration\Http\Requests\Policy;

use SandyLake\EbayIntegration\Http\Requests\EbayFormRequest;

class UpdateFulfillmentPolicyRequest extends EbayFormRequest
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
            'policyId' => $this->route('policyId'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return (new CreateFulfillmentPolicyRequest())->rules();
    }
}
