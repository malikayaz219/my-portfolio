<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public const BUDGETS = ['Not sure', 'Under $500', '$500 to $2,000', '$2,000+'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:190'],
            'budget' => ['nullable', Rule::in(self::BUDGETS)],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Honeypot: must stay empty. Bots fill it, humans never see it.
            'website' => ['nullable', 'max:0'],
        ];
    }
}
