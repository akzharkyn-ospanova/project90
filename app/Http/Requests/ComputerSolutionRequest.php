<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComputerSolutionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'problem_id' => ['required', 'integer', 'exists:computer_problems,id'],
            'title'      => ['required', 'string', 'max:50'],
        ];
    }
}
