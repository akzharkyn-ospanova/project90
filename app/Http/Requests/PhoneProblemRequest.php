<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneProblemRequest extends FormRequest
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
            'title' => 'required|string|min:5|max:50',
            'description' => 'required|string|min:5|max:255',
        ];
    }

    public function messages(): array
    {
        $errors = [
            'title.required' => 'Заполните поле "Название поломки".',
            'title.min' => 'Название поломки должно содержать не менее 5 символов.',
            'title.max' => 'Название поломки должно содержать не более 50 символов.',
            'description.required' => 'Заполните поле "Описание поломки".',
            'description.min' => 'Описание поломки должно содержать не менее 5 символов.',
            'description.max' => 'Описание поломки должно содержать не более 255 символов.'
        ];

        return $errors;
    }
}
