<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subject = $this->route('subject');
        $teacher = $this->route('teacher');

        $subjectId = $subject instanceof \App\Models\Subject ? $subject->id : $subject;
        $teacherId = $teacher instanceof \App\Models\Teacher ? $teacher->id : $teacher;

        return [
            'subject_id' => 'required|integer|exists:subjects,id',
            'teacher_id' => [
                'required',
                'integer',
                'exists:teachers,id',
                'unique:subject_teacher,teacher_id,NULL,id,subject_id,' . $this->subject_id,
            ],
        ];
    }
}
