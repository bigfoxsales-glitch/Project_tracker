<?php

namespace App\Domain\Projects\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('update', $this->route('project')); }
    public function rules(): array
    {
        return [
            'customer_id' => ['required','exists:customers,id'],
            'manager_id' => ['required','exists:users,id'],
            'sales_order_number' => ['required','string','max:100', Rule::unique('projects')->ignore($this->route('project'))],
            'title' => ['required','string','max:220'],
            'scope' => ['nullable','string'],
            'priority' => ['required', Rule::in(['low','normal','high','urgent'])],
            'status' => ['required', Rule::in(['draft','active','on_hold','completed','cancelled'])],
            'so_value' => ['required','numeric','min:0'],
            'budget_limit' => ['required','numeric','min:0'],
            'start_date' => ['nullable','date'],
            'target_date' => ['required','date'],
            'notes' => ['nullable','string'],
        ];
    }
}
