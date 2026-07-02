<?php

namespace App\Services;

use App\Models\AvailableClass;

class ScheduleConflictService
{
    public function checkTeacher(int $teacherId, int $timeSlotId, int $semesterId, ?int $excludeId = null): ?string
    {
        return $this->conflictExists('teacher_id', $teacherId, $timeSlotId, $semesterId, $excludeId)
            ? 'El profesor ya tiene una clase programada en este horario y semestre.'
            : null;
    }

    public function checkClassroom(int $classroomId, int $timeSlotId, int $semesterId, ?int $excludeId = null): ?string
    {
        return $this->conflictExists('classroom_id', $classroomId, $timeSlotId, $semesterId, $excludeId)
            ? 'El aula ya está ocupada en este horario y semestre.'
            : null;
    }

    public function checkGroup(int $groupId, int $timeSlotId, int $semesterId, ?int $excludeId = null): ?string
    {
        return $this->conflictExists('group_id', $groupId, $timeSlotId, $semesterId, $excludeId)
            ? 'El grupo ya tiene una clase programada en este horario y semestre.'
            : null;
    }

    public function checkAll(
        int $teacherId,
        int $classroomId,
        int $groupId,
        int $timeSlotId,
        int $semesterId,
        ?int $excludeId = null,
    ): array {
        return array_filter([
            'teacher_id' => $this->checkTeacher($teacherId, $timeSlotId, $semesterId, $excludeId),
            'classroom_id' => $this->checkClassroom($classroomId, $timeSlotId, $semesterId, $excludeId),
            'group_id' => $this->checkGroup($groupId, $timeSlotId, $semesterId, $excludeId),
        ]);
    }

    public function hasAnyConflict(
        int $teacherId,
        int $classroomId,
        int $groupId,
        int $timeSlotId,
        int $semesterId,
        ?int $excludeId = null,
    ): bool {
        return $this->conflictExists('teacher_id', $teacherId, $timeSlotId, $semesterId, $excludeId)
            || $this->conflictExists('classroom_id', $classroomId, $timeSlotId, $semesterId, $excludeId)
            || $this->conflictExists('group_id', $groupId, $timeSlotId, $semesterId, $excludeId);
    }

    private function conflictExists(string $column, int $value, int $timeSlotId, int $semesterId, ?int $excludeId): bool
    {
        return AvailableClass::where($column, $value)
            ->where('time_slot_id', $timeSlotId)
            ->where('semester_id', $semesterId)
            ->when($excludeId !== null, fn ($query) => $query->where('id', '!=', $excludeId))
            ->exists();
    }
}
