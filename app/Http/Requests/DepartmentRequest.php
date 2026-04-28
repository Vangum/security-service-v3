<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $departmentId = $this->route('department');

        return [
            'name' => [
                'bail', 'required', 'string', 'max:150',
                Rule::unique('departments', 'name')
                    ->ignore($departmentId)
                    ->whereNull('deleted_at'),
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название отдела обязательно для заполнения',
            'name.string' => 'Введенное значение должно быть строкой',
            'name.max' => 'Название отдела не может быть длиннее 150 символов',
            'name.unique' => 'Такое значение уже существует',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'название',
        ];
    }
}
