<?php

namespace App\Domain\Projects\Http\Requests;

use App\Domain\Projects\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('create', Project::class); }
    public function rules(): array
    {
        return [
            'customer_id' => ['required','exists:customers,id'],
            'manager_id' => ['required','exists:users,id'],
            'sales_order_number' => ['required','string','max:100','unique:projects,sales_order_number'],
            'title' => ['required','string','max:220'],
            'scope' => ['nullable','string'],
            'priority' => ['required', Rule::in(['low','normal','high','urgent'])],
            'so_value' => ['required','numeric','min:0'],
            'budget_limit' => ['required','numeric','min:0'],
            'start_date' => ['nullable','date'],
            'target_date' => ['required','date'],
            'notes' => ['nullable','string'],
        ];
    }
}
