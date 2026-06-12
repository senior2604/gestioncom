<?php
// app/Http/Requests/StoreMagasinRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMagasinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // La sécurité est gérée par le middleware et la Policy
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'code' => ['required', 'string', 'max:50', 'unique:magasins,code'],
            'type' => ['required', Rule::in(['entrepot', 'magasin', 'pdv'])],
            'parent_id' => ['nullable', 'exists:magasins,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:200'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 200 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.unique' => 'Ce code est déjà utilisé.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'type.required' => 'Le type de structure est obligatoire.',
            'type.in' => 'Le type doit être : entrepôt, magasin ou point de vente.',
            'parent_id.exists' => 'Le magasin parent sélectionné n\'existe pas.',
            'email.email' => 'L\'adresse email n\'est pas valide.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 50 caractères.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $data = $this->all();
            
            // Un PDV doit avoir un parent
            if (isset($data['type']) && $data['type'] === 'pdv' && empty($data['parent_id'])) {
                $validator->errors()->add('parent_id', 'Un point de vente doit avoir un magasin parent.');
            }

            // Un entrepôt ne peut pas avoir de parent
            if (isset($data['type']) && $data['type'] === 'entrepot' && !empty($data['parent_id'])) {
                $validator->errors()->add('parent_id', 'Un entrepôt ne peut pas avoir de magasin parent.');
            }
        });
    }
}