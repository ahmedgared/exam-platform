<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Result;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalExams = Exam::count();
        $totalAttempts = ExamAttempt::count();
        $averageScore = Result::avg('percentage') ?? 0;

        $latestResults = Result::with(['student', 'exam'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalStudents', 
            'totalExams', 
            'totalAttempts', 
            'averageScore',
            'latestResults'
        ));
    }
}
