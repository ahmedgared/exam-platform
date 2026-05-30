@extends('admin.layouts.app')

@section('header', 'تفاصيل الاختبار: ' . $exam->title)

@section('content')
<div class="row">
    <!-- Exam Info Card -->
    <div class="col-md-4 mb-4">
        <div class="card p-4 h-100 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-circle-info me-2"></i> معلومات الاختبار</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                    <span class="text-muted">الصف:</span>
                    <span class="fw-bold">{{ $exam->grade->name ?? '-' }}</span>
                </li>
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                    <span class="text-muted">المادة:</span>
                    <span class="fw-bold">{{ $exam->subject->name ?? '-' }}</span>
                </li>
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                    <span class="text-muted">المدة:</span>
                    <span class="fw-bold">{{ $exam->duration_minutes }} دقيقة</span>
                </li>
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0">
                    <span class="text-muted">الدرجة الإجمالية:</span>
                    <span class="fw-bold">{{ $exam->total_mark }} درجة</span>
                </li>
                <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center px-0 border-0">
                    <span class="text-muted">الحالة:</span>
                    <span class="badge rounded-pill bg-{{ $exam->is_active ? 'success' : 'secondary' }}">
                        {{ $exam->is_active ? 'نشط' : 'متوقف' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Questions Area -->
    <div class="col-md-8 mb-4">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0"><i class="fa-solid fa-clipboard-question text-primary me-2"></i> أسئلة الاختبار ({{ $exam->questions->count() }})</h5>
                <a href="{{ route('admin.exams.questions.create', $exam->id) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="fa-solid fa-plus me-1"></i> إضافة سؤال جديد
                </a>
            </div>

            @forelse($exam->questions as $index => $question)
                <div class="p-4 mb-4 border rounded-4 bg-light position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold m-0 text-dark" style="line-height: 1.6;">{{ $index + 1 }}. {{ $question->text }}</h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-secondary d-flex align-items-center">{{ $question->mark }} درجات</span>
                            <a href="{{ route('admin.exams.questions.edit', [$exam->id, $question->id]) }}" class="btn btn-sm btn-outline-primary border-0"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.exams.questions.destroy', [$exam->id, $question->id]) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('تأكيد حذف السؤال نهائياً؟')"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="row g-3 text-muted mt-2">
                        <div class="col-md-6"><div class="p-2 rounded {{ $question->correct_option === 'option_a' ? 'bg-success text-white fw-bold' : 'border' }}"><i class="fa-solid {{ $question->correct_option === 'option_a' ? 'fa-check-circle' : 'fa-circle-dot' }} me-2"></i> {{ $question->option_a }}</div></div>
                        <div class="col-md-6"><div class="p-2 rounded {{ $question->correct_option === 'option_b' ? 'bg-success text-white fw-bold' : 'border' }}"><i class="fa-solid {{ $question->correct_option === 'option_b' ? 'fa-check-circle' : 'fa-circle-dot' }} me-2"></i> {{ $question->option_b }}</div></div>
                        @if($question->option_c)<div class="col-md-6"><div class="p-2 rounded {{ $question->correct_option === 'option_c' ? 'bg-success text-white fw-bold' : 'border' }}"><i class="fa-solid {{ $question->correct_option === 'option_c' ? 'fa-check-circle' : 'fa-circle-dot' }} me-2"></i> {{ $question->option_c }}</div></div>@endif
                        @if($question->option_d)<div class="col-md-6"><div class="p-2 rounded {{ $question->correct_option === 'option_d' ? 'bg-success text-white fw-bold' : 'border' }}"><i class="fa-solid {{ $question->correct_option === 'option_d' ? 'fa-check-circle' : 'fa-circle-dot' }} me-2"></i> {{ $question->option_d }}</div></div>@endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-clipboard-question d-block mb-3" style="font-size: 4rem; opacity: 0.1;"></i>
                    <h5 class="fw-bold">لا توجد أي أسئلة في هذا الاختبار بعد.</h5>
                    <p class="text-muted">اضغط على زر إضافة سؤال جديد للبدء ببناء اختبارك.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
