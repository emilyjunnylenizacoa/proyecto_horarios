<?php

namespace App\Http\Requests;

use App\Services\ScheduleConflictService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateAvailableClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'time_slot_id' => ['required', 'exists:time_slots,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'group_id' => ['required', 'exists:groups,id'],
            'specialty_id' => ['nullable', 'exists:specialties,id'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->any()) {
                    return;
                }

                $currentId = $this->route('available_class')?->id;

                $conflicts = app(ScheduleConflictService::class)->checkAll(
                    teacherId: (int) $this->input('teacher_id'),
                    classroomId: (int) $this->input('classroom_id'),
                    groupId: (int) $this->input('group_id'),
                    timeSlotId: (int) $this->input('time_slot_id'),
                    semesterId: (int) $this->input('semester_id'),
                    excludeId: $currentId,
                );

                foreach ($conflicts as $field => $message) {
                    $validator->errors()->add($field, $message);
                }
            },
        ];
    }
}
