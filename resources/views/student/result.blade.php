@extends('student.layouts.app')

@section('content')
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card-premium text-center">
        <div class="card-content">
            @php
                $isPassed = $exam_attempt->result->percentage >= 50;
                $icon = $isPassed ? 'fa-trophy text-warning' : 'fa-face-frown text-secondary';
                $message = $isPassed ? 'مبارك! لقد اجتزت الاختبار بنجاح' : 'حظ أوفر في المرات القادمة';
                $colorClass = $isPassed ? 'text-success' : 'text-danger';
            @endphp
            <div class="mb-4">
                <div style="background: rgba(255,255,255,0.1); width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 20px rgba(0,0,0,0.05);">
                    <i class="fa-solid {{ $icon }}" style="font-size: 3.5rem;"></i>
                </div>
            </div>
            
            <h2 class="fw-bold mb-3 {{ $colorClass }}">{{ $message }}</h2>
            <h4 class="text-muted mb-4">{{ $exam_attempt->student->name }}</h4>

            <div class="row g-3 justify-content-center mb-5">
                <div class="col-6">
                    <div class="p-4 rounded-4" style="background: var(--bg-main);">
                        <p class="text-muted mb-1 fw-bold">الدرجة النهائية</p>
                        <h3 class="fw-bold mb-0 text-primary" dir="ltr">{{ $exam_attempt->result->total_mark }} / {{ $exam_attempt->exam->total_mark }}</h3>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-4 rounded-4" style="background: var(--bg-main);">
                        <p class="text-muted mb-1 fw-bold">النسبة المئوية</p>
                        <h3 class="fw-bold mb-0 {{ $colorClass }}">{{ $exam_attempt->result->percentage }}%</h3>
                    </div>
                </div>
            </div>

            <a href="{{ route('student.index') }}" class="btn-start text-decoration-none d-inline-block" style="width: auto; padding: 15px 40px;">
                <i class="fa-solid fa-house me-2"></i> العودة للصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

@if($isPassed)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    var duration = 3 * 1000;
    var animationEnd = Date.now() + duration;
    var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

    function randomInRange(min, max) {
        return Math.random() * (max - min) + min;
    }

    var interval = setInterval(function() {
        var timeLeft = animationEnd - Date.now();

        if (timeLeft <= 0) {
            return clearInterval(interval);
        }

        var particleCount = 50 * (timeLeft / duration);
        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
    }, 250);
</script>
@endpush
@endif
@endsection
