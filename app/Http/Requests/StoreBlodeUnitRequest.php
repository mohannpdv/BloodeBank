<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBlodeUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donation_id' => 'required|exists:donations,id',
            'blood_type_id' => 'required|exists:blood_types,id',
            'quantity_ml' => 'required|integer|min:1',
            'status' => 'required|in:available,reserved,used',
            'expiry_date' => 'required|date|after:today',
        ];
    }
}