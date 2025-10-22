<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneSolutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'problem_id' => 'required',
            'title' => 'required|string|min:5|max:50',
        ];
    }

    public function messages(): array
    {
        $errors = [
            'problem_id.required' => 'Заполните поле "Название поломки".',
            'title.required' => 'Заполните поле "Название решения".',
            'title.min' => 'Название решения должно содержать не менее 5 символов.',
            'title.max' => 'Название решения должно содержать не более 50 символов.',
        ];

        return $errors;
    }
}
