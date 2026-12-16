<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
{
    return $this->user()?->isStaff() ?? false;
}

public function rules(): array
{
    return [
        'name'               => ['required', 'string', 'max:100'],
        'price'              => ['required', 'numeric', 'min:0'],
        'unit'               => ['required', 'in:kg,pcs'],
        'est_duration_hours' => ['required', 'integer', 'min:1'],
        'is_active'          => ['boolean'],
    ];
}

protected function prepareForValidation(): void
{
    $this->merge(['is_active' => $this->boolean('is_active')]);
}
}
