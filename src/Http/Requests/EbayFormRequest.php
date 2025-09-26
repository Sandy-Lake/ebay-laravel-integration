<?php

namespace SandyLake\EbayIntegration\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EbayFormRequest extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator, response()->json([
            'status'  => 'Error',
            'message' => 'Validation failed',
            'details' => $validator->errors()
        ], 422)
        );
    }
}
