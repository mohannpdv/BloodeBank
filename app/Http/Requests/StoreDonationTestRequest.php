<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationTestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donation_id' => 'required|exists:donations,id',
            'test_type' => 'required|string',
            'result' => 'required|string',
        ];
    }
}