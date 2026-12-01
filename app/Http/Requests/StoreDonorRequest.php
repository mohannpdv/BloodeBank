<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'email' => 'required|email|unique:donors,email',
            'phone' => 'required|string',
            'birth_date' => 'required|date',
            'blode_type_id' => 'required|exists:blode_types,id',
        ];
    }
}