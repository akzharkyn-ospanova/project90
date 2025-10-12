<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|integer:0,1',
            'system_id' => 'required|string|size:8|regex:/^[R,C,L]{3}[0-9]{5}+$/u',
            'address' => 'required|string|min:5|max:30',
            'serial_number' => 'required|string|size:10|regex:/^[S]{1}[0-9]{9}+$/u',
        ];
    }

    public function messages(): array
    {
        $errors = [
            'status.required' => 'Необходимо выбрать статус: "Активен/Неактивен".',
            'system_id.required' => 'Заполните поле "Системный номер".',
            'system_id.size' => 'Длина строго 8 символов.',
            'system_id.regex' => 'Формат начинается с латинских букв (RCL), далее следует 5 цифр (0-9).',
            'address.required' => 'Заполните поле "Адрес".',
            'address.min' => 'Адрес должен содержать не менее 5 символов.',
            'address.max' => 'Адрес должен содержать не более 30 символов.',
            'serial_number.required' => 'Заполните поле "Серийный номер".',
            'serial_number.size' => 'Длина строго 10 символов.',
            'serial_number.regex' => 'Формат начинается с латинской буквы(S), далее следует 9 цифр (0-9).',
        ];

        return $errors;
    }
}
