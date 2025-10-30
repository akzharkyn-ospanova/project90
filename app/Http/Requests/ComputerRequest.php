<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComputerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // RCL00001 → ровно 8 (RCL + 5 цифр)
        $sys = ['string', 'size:8', 'regex:/^[RCL]{3}[0-9]{5}$/u'];
        // S123456789 → ровно 10 (S + 9 цифр)
        $sn  = ['string', 'size:10', 'regex:/^S[0-9]{9}$/u'];

        if ($this->isMethod('post')) {
            return [
                'system_id'     => array_merge(['required'], $sys),
                'address'       => ['required', 'string', 'min:5', 'max:255'],
                'serial_number' => array_merge(['required'], $sn),
            ];
        }

        // PATCH/PUT — частичное обновление
        return [
            'system_id'     => array_merge(['sometimes'], $sys),
            'address'       => ['sometimes', 'string', 'min:5', 'max:255'],
            'serial_number' => array_merge(['sometimes'], $sn),
        ];
    }

    public function messages(): array
    {
        return [
            'system_id.required'     => 'Заполните поле "Системный номер".',
            'system_id.size'         => 'Длина системного номера строго 8 символов.',
            'system_id.regex'        => 'Формат: RCL + 5 цифр (например, RCL00001).',

            'address.required'       => 'Заполните поле "Адрес".',
            'address.min'            => 'Адрес должен содержать не менее 5 символов.',
            'address.max'            => 'Адрес должен содержать не более 255 символов.',

            'serial_number.required' => 'Заполните поле "Серийный номер".',
            'serial_number.size'     => 'Длина серийного номера строго 10 символов.',
            'serial_number.regex'    => 'Формат: S + 9 цифр (например, S123456789).',
        ];
    }
}
