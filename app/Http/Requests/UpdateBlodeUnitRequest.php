<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBlodeUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity_ml' => 'sometimes|integer|min:1',
            'status' => 'sometimes|in:available,reserved,used',
            'expiry_date' => 'sometimes|date',
        ];
    }
}