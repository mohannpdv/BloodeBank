<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donor_id' => 'required|exists:donors,id',
            'donation_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }
}