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
            'donor_id' => 'required|exists:donors,id',
            'campaign_id' => 'nullable|exists:campaigns,id',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,bank_transfer,gcash,credit_card',
            'status' => 'required|in:pending,completed,cancelled',
            'donated_at' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
