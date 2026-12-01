<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string',
            'email' => 'sometimes|email|unique:donors,email,' . $this->route('donor')->id,
            'phone' => 'sometimes|string',
            'birth_date' => 'sometimes|date',
            'blode_type_id' => 'sometimes|exists:blode_types,id',
        ];
    }
}