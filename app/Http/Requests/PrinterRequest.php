<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrinterRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|integer|in:0,1',
            'system_id' => [
                'required',
                'string',
                'size:8',
                'regex:/^[RCL]{3}[0-9]{5}$/u',
            ],
            'address' => 'required|string|min:5|max:30',
            'serial_number' => [
                'required',
                'string',
                'size:10',
                'regex:/^S[0-9]{9}$/u',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Необходимо выбрать статус: "Активен/Неактивен".',

            'system_id.required' => 'Заполните поле "Системный номер".',
            'system_id.size' => 'Системный номер должен содержать ровно 8 символов.',
            'system_id.regex' => 'Формат системного номера: 3 латинские буквы (RCL) + 5 цифр (например, RCL12345).',

            'address.required' => 'Заполните поле "Адрес".',
            'address.min' => 'Адрес должен содержать не менее 5 символов.',
            'address.max' => 'Адрес должен содержать не более 30 символов.',

            'serial_number.required' => 'Заполните поле "Серийный номер".',
            'serial_number.size' => 'Серийный номер должен содержать ровно 10 символов.',
            'serial_number.regex' => 'Формат серийного номера: латинская S + 9 цифр (например, S123456789).',
        ];
    }
}
