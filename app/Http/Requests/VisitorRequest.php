<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['bail', 'required', 'string', 'max:150'],
            'department_id' => [
                'bail',
                'nullable',
                'integer',
                Rule::exists('departments', 'id')->whereNull('deleted_at'),
            ],
            'birth_date' => ['bail', 'required', 'date'],
            'position' => ['bail', 'required', 'string', 'max:150'],
            'phone' => ['bail', 'required', 'string', 'regex:/^\d{11}$/'],
            'document_type' => ['bail', 'required', Rule::in(['passport', 'license', 'other'])],
            'document_data' => ['bail', 'required', 'array'],
            'document_data.issued_at' => ['bail', 'required', 'date'],
            'document_data.issued_by' => ['bail', 'required', 'string', 'max:250'],
            'entry_at' => ['bail', 'required', 'date'],
            'exit_at' => ['bail', 'nullable', 'date', 'after_or_equal:entry_at'],
            'remark' => ['nullable', 'string', 'max:256'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Поле «ФИО» обязательно для заполнения.',
            'full_name.max' => 'Поле «ФИО» не должно превышать 150 символов.',
            'birth_date.required' => 'Поле «Дата рождения» обязательно для заполнения.',
            'birth_date.date' => 'Поле «Дата рождения» должно содержать корректную дату.',
            'position.required' => 'Поле «Должность» обязательно для заполнения.',
            'position.max' => 'Поле «Должность» не должно превышать 150 символов.',
            'phone.required' => 'Поле «Номер телефона» обязательно для заполнения.',
            'phone.regex' => 'Введите корректный номер телефона в формате +7(xxx)xxx-xx-xx.',
            'document_type.required' => 'Выберите тип документа.',
            'document_data.issued_at.required' => 'Поле «Дата выдачи» обязательно для заполнения.',
            'document_data.issued_at.date' => 'Поле «Дата выдачи» должно содержать корректную дату.',
            'document_data.issued_by.required' => 'Поле «Кем выдан» обязательно для заполнения.',
            'document_data.issued_by.max' => 'Поле «Кем выдан» не должно превышать 250 символов.',
            'document_data.series.required' => 'Поле «Серия» обязательно для заполнения.',
            'document_data.number.required' => 'Поле «Номер» обязательно для заполнения.',
            'document_data.code.required' => 'Поле «Код подразделения» обязательно для заполнения.',
            'document_data.code.regex' => 'Код подразделения должен состоять из 6 цифр.',
            'document_data.region.required' => 'Поле «Регион» обязательно для заполнения.',
            'document_data.name.required' => 'Поле «Название документа» обязательно для заполнения.',
            'entry_at.required' => 'Поле «Дата и время входа» обязательно для заполнения.',
            'entry_at.date' => 'Поле «Дата и время входа» должно содержать корректную дату.',
            'exit_at.date' => 'Поле «Дата и время выхода» должно содержать корректную дату.',
            'exit_at.after_or_equal' => 'Дата выхода не может быть раньше даты входа.',
            'remark.max' => 'Поле «Замечание» не должно превышать 256 символов.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->sometimes('document_data.series', ['bail', 'required', 'string', 'max:150'], function () {
            return $this->input('document_type') === 'passport';
        });

        $validator->sometimes('document_data.number', ['bail', 'required', 'string', 'max:150'], function () {
            return in_array($this->input('document_type'), ['passport', 'license', 'other'], true);
        });

        $validator->sometimes('document_data.code', ['bail', 'required', 'regex:/^\d{6}$/'], function () {
            return $this->input('document_type') === 'passport';
        });

        $validator->sometimes('document_data.region', ['bail', 'required', 'string', 'max:150'], function () {
            return $this->input('document_type') === 'license';
        });

        $validator->sometimes('document_data.name', ['bail', 'required', 'string', 'max:150'], function () {
            return $this->input('document_type') === 'other';
        });
    }
}
