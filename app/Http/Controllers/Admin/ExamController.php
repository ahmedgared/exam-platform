<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['grade', 'subject'])->latest()->paginate(10);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        $grades = Grade::all();
        $subjects = Subject::all();
        return view('admin.exams.create', compact('grades', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'subject_id' => 'required|exists:subjects,id',
            'duration_minutes' => 'required|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        Exam::create($validated);
        return redirect()->route('admin.exams.index')->with('success', 'تم إنشاء الاختبار بنجاح.');
    }

    public function show(Exam $exam)
    {
        $exam->load('questions');
        return view('admin.exams.show', compact('exam'));
    }

    public function edit(Exam $exam)
    {
        $grades = Grade::all();
        $subjects = Subject::all();
        return view('admin.exams.edit', compact('exam', 'grades', 'subjects'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'subject_id' => 'required|exists:subjects,id',
            'duration_minutes' => 'required|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        $exam->update($validated);
        return redirect()->route('admin.exams.index')->with('success', 'تم تعديل الاختبار بنجاح.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')->with('success', 'تم حذف الاختبار بنجاح.');
    }
}
