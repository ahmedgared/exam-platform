<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create(Exam $exam)
    {
        return view('admin.questions.create', compact('exam'));
    }

    public function store(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'type' => 'required|in:mcq,true_false,fill_blank',
            'text' => 'required|string',
            'option_a' => 'nullable|string',
            'option_b' => 'nullable|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_option' => 'required|string',
            'mark' => 'required|numeric|min:0.5',
            'order' => 'integer|default:0',
        ]);

        $exam->questions()->create($validated);
        
        // Update exam total mark
        $exam->increment('total_mark', $validated['mark']);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'تمت إضافة السؤال بنجاح.');
    }

    public function edit(Exam $exam, Question $question)
    {
        return view('admin.questions.edit', compact('exam', 'question'));
    }

    public function update(Request $request, Exam $exam, Question $question)
    {
        $validated = $request->validate([
            'type' => 'required|in:mcq,true_false,fill_blank',
            'text' => 'required|string',
            'option_a' => 'nullable|string',
            'option_b' => 'nullable|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_option' => 'required|string',
            'mark' => 'required|numeric|min:0.5',
            'order' => 'integer',
        ]);

        $oldMark = $question->mark;
        $question->update($validated);
        
        // Update exam total mark
        $exam->total_mark = $exam->total_mark - $oldMark + $validated['mark'];
        $exam->save();

        return redirect()->route('admin.exams.show', $exam)->with('success', 'تم تعديل السؤال بنجاح.');
    }

    public function destroy(Exam $exam, Question $question)
    {
        $exam->decrement('total_mark', $question->mark);
        $question->delete();
        return redirect()->route('admin.exams.show', $exam)->with('success', 'تم حذف السؤال بنجاح.');
    }
}
