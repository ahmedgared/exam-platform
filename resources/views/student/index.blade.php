@extends('student.layouts.app')

@section('content')
<div class="col-md-8 col-lg-6">
    <div class="card-premium">
        <div class="card-content text-center">
            <div class="mb-4">
                <div style="background: rgba(79, 70, 229, 0.1); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                    <i class="fa-solid fa-laptop-code" style="font-size: 2.5rem; color: var(--primary);"></i>
                </div>
            </div>
            <h3 class="fw-bold mb-2">مرحباً بك يا بطل! 👋</h3>
            <p class="text-muted mb-4">أكمل بياناتك بالأسفل لتبدأ رحلة التفوق</p>
            
            <form action="{{ route('student.start') }}" method="POST" class="text-start">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-bold text-muted ms-2">اسمك بالكامل</label>
                    <input type="text" name="student_name" class="form-control" placeholder="اكتب اسمك الثلاثي هنا..." required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-muted ms-2">صفك الدراسي</label>
                    <select name="grade_id" class="form-select" required>
                        <option value="">-- اختر من القائمة --</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold text-muted ms-2">الاختبار المتاح لك</label>
                    <select name="exam_id" class="form-select" required>
                        <option value="">-- اختر الاختبار --</option>
                        @foreach($exams as $exam)
                            <option value="{{ $exam->id }}">
                                {{ $exam->title }} ({{ $exam->subject->name ?? '' }}) - ⏱️ {{ $exam->duration_minutes }} دقيقة
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-start">
                    ابدأ الاختبار الآن <i class="fa-solid fa-paper-plane ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
