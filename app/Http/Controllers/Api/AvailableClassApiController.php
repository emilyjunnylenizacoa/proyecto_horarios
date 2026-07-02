<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ScheduleConflictService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailableClassApiController extends Controller
{
    public function checkConflicts(Request $request, ScheduleConflictService $conflictService): JsonResponse
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:teachers,id'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'group_id' => ['required', 'exists:groups,id'],
            'time_slot_id' => ['required', 'exists:time_slots,id'],
            'semester_id' => ['required', 'exists:semesters,id'],
            'exclude_id' => ['nullable', 'integer', 'exists:available_classes,id'],
        ]);

        $conflicts = $conflictService->checkAll(
            teacherId: (int) $validated['teacher_id'],
            classroomId: (int) $validated['classroom_id'],
            groupId: (int) $validated['group_id'],
            timeSlotId: (int) $validated['time_slot_id'],
            semesterId: (int) $validated['semester_id'],
            excludeId: isset($validated['exclude_id']) ? (int) $validated['exclude_id'] : null,
        );

        return response()->json([
            'has_conflicts' => ! empty($conflicts),
            'conflicts' => $conflicts,
        ]);
    }
}
