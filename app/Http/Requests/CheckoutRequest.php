<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

class CheckoutRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->phone)) {
            $this->merge(['phone' => preg_replace('/[\s\-().]/', '', $this->phone)]);
        }
    }

    /**
     * @return array<string, list<string|Exists>>
     */
    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8\d{7,11}$/'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'delivery_area_id' => ['required', 'string', Rule::exists('delivery_areas', 'id')->where('is_active', true)],
            'expected_total' => ['required', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'delivery_area_id.exists' => 'Kecamatan ini belum kami layani.',
            'phone.regex' => 'Masukkan nomor HP Indonesia yang valid, misalnya 081234567890.',
        ];
    }
}
