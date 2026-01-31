<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cust_id' => ['required', 'string', 'max:50', 'unique:customers,cust_id'],
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:200'],
            'branch_code' => ['nullable', 'string', 'max:5'],
            'phone_no' => ['nullable', 'string', 'max:50'],
        ];
    }
}
