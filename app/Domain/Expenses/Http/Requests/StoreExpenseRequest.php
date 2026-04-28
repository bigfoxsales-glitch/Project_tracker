<?php

namespace App\Domain\Expenses\Http\Requests;

use App\Domain\Expenses\Models\Expense;
use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('create', Expense::class); }
    public function rules(): array
    {
        return [
            'project_id' => ['required','exists:projects,id'],
            'daily_update_id' => ['nullable','exists:daily_updates,id'],
            'expense_category_id' => ['required','exists:expense_categories,id'],
            'vendor_id' => ['nullable','exists:vendors,id'],
            'expense_date' => ['required','date'],
            'description' => ['required','string','max:255'],
            'amount' => ['required','numeric','min:0'],
            'tax_amount' => ['nullable','numeric','min:0'],
            'payment_mode' => ['nullable','string','max:40'],
            'reference_number' => ['nullable','string','max:120'],
        ];
    }
}
