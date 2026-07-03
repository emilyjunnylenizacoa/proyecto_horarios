<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubjectTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => 'required|integer|exists:subjects,id',
            'teacher_id' => [
                'required',
                'integer',
                'exists:teachers,id',
                Rule::unique('subject_teacher', 'teacher_id')
                    ->where('subject_id', $this->subject_id)
                    ->ignore($this->route('teacher')->id, 'teacher_id'),
            ],
        ];
    }
}
