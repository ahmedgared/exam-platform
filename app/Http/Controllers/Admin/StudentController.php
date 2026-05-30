<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('grade')->orderBy('id', 'desc')->paginate(20);
        return view('admin.students.index', compact('students'));
    }

    public function edit(Student $student)
    {
        $grades = Grade::all();
        return view('admin.students.edit', compact('student', 'grades'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
        ]);

        $student->update([
            'name' => $request->name,
            'grade_id' => $request->grade_id,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }

    public function destroy(Student $student)
    {
        // This will also cascade delete exam attempts and results if migrations are set up with cascading,
        // otherwise, we should delete them manually. Let's assume Laravel handles it or we manually delete them.
        $student->examAttempts()->delete();
        $student->results()->delete();
        $student->delete();
        
        return redirect()->route('admin.students.index')->with('success', 'تم حذف الطالب وجميع نتائجه بنجاح.');
    }
}
