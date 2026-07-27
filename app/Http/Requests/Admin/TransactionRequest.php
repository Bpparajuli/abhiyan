<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Please select transaction type',
            'category.required' => 'Please select a category',
            'amount.required' => 'Please enter the amount',
            'amount.min' => 'Amount must be greater than 0',
            'transaction_date.required' => 'Please select the transaction date',
            'account_id.required' => 'Please select an account',
        ];
    }
}
