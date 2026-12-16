<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route sudah dijaga middleware auth
    }

    public function rules(): array
    {
        return [
            'pickup_type'        => ['required', 'in:pickup_delivery,walk_in'],
            'address'            => ['required_if:pickup_type,pickup_delivery', 'nullable', 'string', 'max:500'],
            'notes'              => ['nullable', 'string', 'max:500'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', Rule::exists('services', 'id')->where('is_active', true)],
            'items.*.quantity'   => ['required', 'numeric', 'min:0.1', 'max:999'],
        ];
    }

    public function messages(): array
    {
        return [
            'address.required_if'      => 'Alamat jemput wajib diisi untuk antar-jemput.',
            'items.required'           => 'Pilih minimal satu layanan.',
            'items.*.service_id.required' => 'Layanan belum dipilih.',
            'items.*.service_id.exists'   => 'Layanan tidak valid.',
            'items.*.quantity.required'   => 'Jumlah wajib diisi.',
        ];
    }
}