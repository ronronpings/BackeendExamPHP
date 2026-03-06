<?php

namespace App\Http\Requests\Payment;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Optional override for deterministic Postman testing.
            'force_status' => ['nullable', Rule::in([
                Payment::STATUS_SUCCESS,
                Payment::STATUS_FAILED,
            ])],
        ];
    }
}

