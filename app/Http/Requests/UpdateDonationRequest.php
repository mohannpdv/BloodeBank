<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donor_id' => 'sometimes|exists:donors,id',
            'donation_date' => 'sometimes|date',
            'notes' => 'nullable|string',
        ];
    }
}