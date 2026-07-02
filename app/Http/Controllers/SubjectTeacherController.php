<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectTeacherRequest;
use App\Http\Requests\UpdateSubjectTeacherRequest;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class SubjectTeacherController extends Controller
{
    public function index()
    {
        $assignments = DB::table('subject_teacher')
            ->join('subjects', 'subject_teacher.subject_id', '=', 'subjects.id')
            ->join('teachers', 'subject_teacher.teacher_id', '=', 'teachers.id')
            ->select('subject_teacher.subject_id', 'subject_teacher.teacher_id', 'subjects.sigla as subject_sigla', 'subjects.nombre as subject_name', 'teachers.prefijo_academico', 'teachers.nombre_completo')
            ->paginate(15);

        return view('subject-teacher.index', compact('assignments'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('subject-teacher.create', compact('subjects', 'teachers'));
    }

    public function store(StoreSubjectTeacherRequest $request)
    {
        DB::table('subject_teacher')->insert($request->validated());

        return redirect()->route('subject-teacher.index')
            ->with('success', 'Asignacion registrada correctamente.');
    }

    public function show(Subject $subject, Teacher $teacher)
    {
        return view('subject-teacher.show', compact('subject', 'teacher'));
    }

    public function edit(Subject $subject, Teacher $teacher)
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('subject-teacher.edit', compact('subject', 'teacher', 'subjects', 'teachers'));
    }

    public function update(UpdateSubjectTeacherRequest $request, Subject $subject, Teacher $teacher)
    {
        DB::table('subject_teacher')
            ->where('subject_id', $subject->id)
            ->where('teacher_id', $teacher->id)
            ->delete();

        DB::table('subject_teacher')->insert($request->validated());

        return redirect()->route('subject-teacher.index')
            ->with('success', 'Asignacion actualizada correctamente.');
    }

    public function destroy(Subject $subject, Teacher $teacher)
    {
        DB::table('subject_teacher')
            ->where('subject_id', $subject->id)
            ->where('teacher_id', $teacher->id)
            ->delete();

        return redirect()->route('subject-teacher.index')
            ->with('success', 'Asignacion eliminada correctamente.');
    }
}
