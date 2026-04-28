<?php

namespace App\Domain\Settings\Http\Requests;

use App\Domain\Settings\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('update', Setting::class); }
    public function rules(): array { return ['settings' => ['required','array']]; }
}
