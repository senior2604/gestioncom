<?php
// app/Http/Requests/StoreJournalEntryRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJournalEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'libelle' => ['required', 'string', 'max:255'],
            'magasin_id' => ['nullable', 'exists:magasins,id'],
            'piece_jointe' => ['nullable', 'file', 'mimes:pdf,jpg,png', 'max:5120'],
            'lines' => ['required', 'array', 'min:2'],
            'lines.*.account_id' => ['required', 'exists:accounts,id'],
            'lines.*.debit' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'lines.*.credit' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'lines.*.libelle' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $lines = $this->input('lines', []);
            $totalDebit = collect($lines)->sum('debit');
            $totalCredit = collect($lines)->sum('credit');

            if (abs($totalDebit - $totalCredit) > 0.01) {
                $validator->errors()->add('lines', 'L\'écriture doit être équilibrée. Total Débit: ' . number_format($totalDebit, 2) . ' != Total Crédit: ' . number_format($totalCredit, 2));
            }
        });
    }
}