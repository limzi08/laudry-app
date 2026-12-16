<?php

namespace App\Http\Requests;

class CashierOrderRequest extends StoreOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() ?? false;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'customer_id' => ['nullable', 'exists:users,id'],
            'new_name'    => ['required_without:customer_id', 'nullable', 'string', 'max:100'],
            'new_phone'   => ['nullable', 'string', 'max:20'],
        ]);
    }
}