<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone_id' => 'required',
            'problem_id' => 'required',
            'status' => 'nullable|integer|in:0,1,2,3,4',
        ];
    }

    public function messages(): array
    {
        $errors = [
            'phone_id.required' => 'Заполните поле "Телефон".',
            'problem_id.required' => 'Заполните поле "Поломка".',
        ];

        return $errors;
    }
}
