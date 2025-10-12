<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConditionerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'required|in:0,1', // 0 - inactive, 1 - active
            'system_id' => [
                'required',
                'string',
                'size:8',
                'regex:/^RCL[0-9]{5}$/'
            ],
            'address' => 'required|string|max:255',
            'serial_number' => [
                'required',
                'string',
                'size:10',
                'regex:/^S[0-9]{9}$/'
            ],
        ];
    }


}
