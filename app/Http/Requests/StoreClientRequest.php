<?php
// app/Http/Requests/StoreClientRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:200'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'num_fiscal' => ['nullable', 'string', 'max:100'],
            'credit_limit' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'category' => ['required', Rule::in(['vip', 'regular', 'occasional'])],
            'payment_mode' => ['required', Rule::in(['cash', 'check', 'transfer', 'card', 'credit'])],
            'zone' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du client est obligatoire.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'category.in' => 'La catégorie doit être vip, regular ou occasional.',
            'payment_mode.in' => 'Le mode de paiement doit être cash, check, transfer, card ou credit.',
        ];
    }
}