<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherRequest;
use App\Http\Requests\UpdateTeacherRequest;
use App\Models\Subject;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::withCount('subjects')->latest()->paginate(15);

        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        $subjects = Subject::orderBy('nombre')->get();

        return view('teachers.create', compact('subjects'));
    }

    public function store(StoreTeacherRequest $request)
    {
        $data = $request->validated();

        $teacher = Teacher::create([
            'prefijo_academico' => $data['prefijo_academico'],
            'nombre_completo' => $data['nombre_completo'],
        ]);

        $teacher->subjects()->sync($data['subjects'] ?? []);

        return redirect()->route('teachers.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    public function show(Teacher $teacher)
    {
        $teacher->load('subjects');

        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        $subjects = Subject::orderBy('nombre')->get();
        $selectedSubjects = $teacher->subjects()->pluck('subjects.id')->toArray();

        return view('teachers.edit', compact('teacher', 'subjects', 'selectedSubjects'));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        $data = $request->validated();

        $teacher->update([
            'prefijo_academico' => $data['prefijo_academico'],
            'nombre_completo' => $data['nombre_completo'],
        ]);

        $teacher->subjects()->sync($data['subjects'] ?? []);

        return redirect()->route('teachers.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->subjects()->detach();
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Docente eliminado correctamente.');
    }
}