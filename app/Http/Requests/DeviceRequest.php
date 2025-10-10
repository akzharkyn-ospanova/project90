<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeviceRequest extends FormRequest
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
            'system_id' => 'required|string|max:8',
            'address' => 'required|string|max:255',
            'serial_number' => 'required|string|max:10',
        ];
    }
}
