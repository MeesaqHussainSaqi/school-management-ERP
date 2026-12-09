<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;
use App\Configurations\Constant;
class BaseRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    protected function prepareForValidation()
    {
        if ($this->route('id')) {
            $this->merge([
                'id' => $this->route('id'),
            ]);
        }
        // if ($this->has('rel') && is_string($this->rel)) {
        //     $decoded = json_decode($this->rel, true);
        //     $this->merge([
        //         'rel' => is_array($decoded) ? $decoded : [],
        //     ]);
        // }
        if ($this->has('rel') && is_string($this->rel)) {
            $raw = trim($this->rel, '[]');
            $keys = array_filter(array_map('trim', explode(',', $raw)));

            $this->merge(['rel' => $keys]);
        }
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'code' => Constant::BAD_REQUEST_CODE,
            'message' => 'Invalid request',
            'errors' => $validator->errors(),
        ]));
    }
}
