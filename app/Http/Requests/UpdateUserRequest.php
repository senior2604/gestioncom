<?php
// app/Http/Requests/UpdateUserRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        
        return [
            'name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:200', Rule::unique('users')->ignore($userId)],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'accountant', 'stock_manager', 'commercial', 'cashier'])],
            'magasin_id' => ['nullable', 'exists:magasins,id'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Cet email est déjà utilisé par un autre utilisateur.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'role.in' => 'Le rôle sélectionné n\'est pas valide.',
        ];
    }
}