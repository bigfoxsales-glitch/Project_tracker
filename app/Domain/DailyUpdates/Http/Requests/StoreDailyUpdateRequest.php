<?php

namespace App\Domain\DailyUpdates\Http\Requests;

use App\Domain\DailyUpdates\Models\DailyUpdate;
use Illuminate\Foundation\Http\FormRequest;

class StoreDailyUpdateRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('create', DailyUpdate::class); }
    public function rules(): array
    {
        return [
            'update_date' => ['required','date'],
            'work_completed' => ['required','string'],
            'pending_items' => ['nullable','string'],
            'tomorrow_plan' => ['nullable','string'],
            'labour_count' => ['nullable','integer','min:0'],
            'fuel_amount' => ['nullable','numeric','min:0'],
            'food_amount' => ['nullable','numeric','min:0'],
            'travel_amount' => ['nullable','numeric','min:0'],
            'misc_amount' => ['nullable','numeric','min:0'],
            'remarks' => ['nullable','string'],
        ];
    }
}
