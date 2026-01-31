<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerTthStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tth_no' => ['required', 'string', 'max:30'],
            'sales_id' => ['required', 'string', 'max:50'],
            'ttottp_no' => ['required', 'string', 'max:30'],
            'cust_id' => ['required', 'string', 'exists:customers,cust_id'],
            'doc_date' => ['nullable', 'date'],
            'received' => ['nullable', 'boolean'],
            'received_date' => ['nullable', 'date'],
            'failed_reason' => ['nullable', 'string', 'max:100'],

            'details' => ['required', 'array', 'min:1'],
            'details.*.jenis' => ['required', 'string', 'max:50'],
            'details.*.qty' => ['required', 'integer', 'min:1'],
        ];
    }
}
