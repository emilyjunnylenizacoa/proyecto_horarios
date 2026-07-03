<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectTeacherRequest;
use App\Http\Requests\UpdateSubjectTeacherRequest;
use App\Models\Subject;
use App\Models\Teacher;

class SubjectTeacherController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('teachers')->paginate(15);

        return view('subject-teacher.index', compact('subjects'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('subject-teacher.create', compact('subjects', 'teachers'));
    }

    public function store(StoreSubjectTeacherRequest $request)
    {
        $subject = Subject::findOrFail($request->subject_id);
        $subject->teachers()->attach($request->teacher_id);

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
        $subject->teachers()->detach($teacher->id);

        $newSubject = Subject::findOrFail($request->subject_id);
        $newSubject->teachers()->attach($request->teacher_id);

        return redirect()->route('subject-teacher.index')
            ->with('success', 'Asignacion actualizada correctamente.');
    }

    public function destroy(Subject $subject, Teacher $teacher)
    {
        $subject->teachers()->detach($teacher->id);

        return redirect()->route('subject-teacher.index')
            ->with('success', 'Asignacion eliminada correctamente.');
    }
}
