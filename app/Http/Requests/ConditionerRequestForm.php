<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConditionerRequestForm extends FormRequest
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
            'conditioner_id' => 'sometimes|required|exists:conditioners,id',
            'problem_id' => 'sometimes|required|exists:conditioner_problems,id',
            'solution_id' => 'sometimes|nullable|exists:conditioner_solutions,id',
            'status' => 'sometimes|nullable|in:0,1,2,3,4',
        ];
    }
}