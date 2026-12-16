<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date'],
            'to'   => [
                'nullable',
                'date',
                // after_or_equal hanya dicek kalau "from" diisi
                Rule::when($this->filled('from'), ['after_or_equal:from']),
            ],
        ];
    }

    /** Rentang tanggal: default dari awal bulan sampai hari ini */
    public function range(): array
    {
        $from = $this->date('from') ?? now()->startOfMonth();
        $to   = $this->date('to') ?? now();

        return [$from->copy()->startOfDay(), $to->copy()->endOfDay()];
    }
}