<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Student;
use App\Models\ExamAttempt;
use App\Models\Answer;
use App\Models\Result;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExamController extends Controller
{
    public function index()
    {
        $grades = Grade::all();
        // Students would select grade, then subject, then see active exams.
        // For simplicity, we just pass active exams grouped by grades.
        $exams = Exam::where('is_active', true)->with(['subject', 'grade'])->get();
        return view('student.index', compact('grades', 'exams'));
    }

    public function start(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'exam_id' => 'required|exists:exams,id',
        ]);

        $student = Student::firstOrCreate(
            ['name' => $request->student_name, 'grade_id' => $request->grade_id]
        );

        $exam = Exam::findOrFail($request->exam_id);

        $attempt = ExamAttempt::create([
            'student_id' => $student->id,
            'exam_id' => $exam->id,
            'start_time' => Carbon::now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('student.exam.show', $attempt);
    }

    public function show(ExamAttempt $exam_attempt)
    {
        if ($exam_attempt->status === 'completed') {
            return redirect()->route('student.exam.result', $exam_attempt);
        }

        $exam_attempt->load('exam.questions');
        $exam = $exam_attempt->exam;
        
        $endTime = $exam_attempt->start_time->addMinutes($exam->duration_minutes);
        
        if (Carbon::now()->greaterThanOrEqualTo($endTime)) {
            return $this->submit($exam_attempt);
        }

        return view('student.exam', compact('exam_attempt', 'exam', 'endTime'));
    }

    public function saveAnswer(Request $request, ExamAttempt $exam_attempt)
    {
        if ($exam_attempt->status === 'completed') {
            return response()->json(['error' => 'Exam already completed'], 400);
        }

        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'nullable|string',
        ]);

        Answer::updateOrCreate(
            [
                'exam_attempt_id' => $exam_attempt->id,
                'question_id' => $request->question_id
            ],
            [
                'selected_option' => $request->selected_option
            ]
        );

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, ExamAttempt $exam_attempt)
    {
        if ($exam_attempt->status === 'completed') {
            return redirect()->route('student.exam.result', $exam_attempt);
        }

        $exam_attempt->update([
            'end_time' => Carbon::now(),
            'status' => 'completed'
        ]);

        // Calculate Result
        $exam = $exam_attempt->exam;
        $exam->load('questions');
        
        $totalMark = 0;
        $correctCount = 0;
        $wrongCount = 0;

        foreach ($exam->questions as $question) {
            $answer = Answer::where('exam_attempt_id', $exam_attempt->id)
                            ->where('question_id', $question->id)
                            ->first();
            
            $isCorrect = false;
            $markAwarded = 0;

            if ($answer && trim(strtolower($answer->selected_option)) === trim(strtolower($question->correct_option))) {
                $isCorrect = true;
                $markAwarded = $question->mark;
                $totalMark += $markAwarded;
                $correctCount++;
            } else {
                $wrongCount++;
            }

            if ($answer) {
                $answer->update([
                    'is_correct' => $isCorrect,
                    'mark_awarded' => $markAwarded
                ]);
            }
        }

        $percentage = $exam->total_mark > 0 ? ($totalMark / $exam->total_mark) * 100 : 0;

        Result::create([
            'exam_attempt_id' => $exam_attempt->id,
            'student_id' => $exam_attempt->student_id,
            'exam_id' => $exam->id,
            'total_mark' => $totalMark,
            'percentage' => $percentage,
            'correct_answers' => $correctCount,
            'wrong_answers' => $wrongCount,
        ]);

        return redirect()->route('student.exam.result', $exam_attempt);
    }

    public function result(ExamAttempt $exam_attempt)
    {
        $exam_attempt->load(['result', 'exam', 'student']);
        return view('student.result', compact('exam_attempt'));
    }
}
