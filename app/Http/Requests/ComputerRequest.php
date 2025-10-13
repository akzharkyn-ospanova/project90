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
        // Regex: ровно нужная длина и минимум одна буква
        $systemIdRule     = ['required', 'string', 'size:8',  'regex:/^(?=.*[A-Za-z])[A-Za-z0-9]{8}$/'];
        $serialNumberRule = ['required', 'string', 'size:10', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9]{10}$/'];

        if ($this->isMethod('post')) { // store
            return [
                'system_id'     => $systemIdRule,
                'address'       => ['required', 'string', 'max:255'],
                'serial_number' => $serialNumberRule,
            ];
        }

        if ($this->isMethod('put') || $this->isMethod('patch')) { // update
            return [
                'system_id'     => ['sometimes', 'string', 'size:8',  'regex:/^(?=.*[A-Za-z])[A-Za-z0-9]{8}$/'],
                'address'       => ['sometimes', 'string', 'max:255'],
                'serial_number' => ['sometimes', 'string', 'size:10', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9]{10}$/'],
            ];
        }

        return [];
    }

    public function messages(): array
    {
        return [
            'system_id.regex'     => 'System ID должен содержать буквы и цифры (ровно 8 симв.).',
            'serial_number.regex' => 'Serial Number должен содержать буквы и цифры (ровно 10 симв.).',
        ];
    }
}
