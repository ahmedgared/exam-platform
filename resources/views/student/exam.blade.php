@extends('student.layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <!-- Header & Timer -->
        <div class="card mb-4 p-3 d-flex flex-row justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 text-primary">{{ $exam->title }}</h5>
                <small class="text-muted">المادة: {{ $exam->subject->name ?? '' }} | الدرجة: {{ $exam->total_mark }}</small>
            </div>
            <div class="text-center">
                <small class="d-block text-muted">الوقت المتبقي</small>
                <div class="timer" id="countdownTimer">00:00</div>
            </div>
        </div>

        <form id="examForm" action="{{ route('student.exam.submit', $exam_attempt) }}" method="POST">
            @csrf
            
            <div class="card p-4 mb-4">
                @foreach($exam->questions as $index => $question)
                <div class="question-card {{ $index === 0 ? 'active' : '' }}" id="question-{{ $index }}">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="fw-bold">السؤال {{ $index + 1 }} من {{ $exam->questions->count() }}</h5>
                        <span class="badge bg-secondary">{{ $question->mark }} درجة</span>
                    </div>
                    
                    <p class="fs-5 mb-4">{{ $question->text }}</p>

                    @if($question->type === 'mcq')
                        <div class="options">
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_a" value="option_a" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_a">{{ $question->option_a }}</label>
                            </div>
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_b" value="option_b" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_b">{{ $question->option_b }}</label>
                            </div>
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_c" value="option_c" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_c">{{ $question->option_c }}</label>
                            </div>
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_d" value="option_d" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_d">{{ $question->option_d }}</label>
                            </div>
                        </div>
                    @elseif($question->type === 'true_false')
                        <div class="options">
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_true" value="true" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_true">صح</label>
                            </div>
                            <div class="form-check mb-3 p-0">
                                <input class="form-check-input d-none option-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}_false" value="false" data-question="{{ $question->id }}">
                                <label class="option-label" for="q{{ $question->id }}_false">خطأ</label>
                            </div>
                        </div>
                    @elseif($question->type === 'fill_blank')
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-lg option-input" name="answers[{{ $question->id }}]" placeholder="اكتب إجابتك هنا..." data-question="{{ $question->id }}">
                        </div>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-secondary" id="prevBtn" onclick="navigate(-1)" disabled>السابق</button>
                <div class="text-muted" id="progressText">1 / {{ $exam->questions->count() }}</div>
                <button type="button" class="btn btn-primary" id="nextBtn" onclick="navigate(1)">التالي</button>
                <button type="submit" class="btn btn-success d-none" id="submitBtn" onclick="return confirm('هل أنت متأكد من تسليم الاختبار؟')">تسليم الاختبار</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Timer Logic
    const endTime = new Date("{{ $endTime->toIso8601String() }}").getTime();
    
    const timerInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = endTime - now;
        
        if (distance <= 0) {
            clearInterval(timerInterval);
            document.getElementById("countdownTimer").innerHTML = "انتهى الوقت";
            document.getElementById("examForm").submit();
            return;
        }
        
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById("countdownTimer").innerHTML = 
            (minutes < 10 ? "0" + minutes : minutes) + ":" + 
            (seconds < 10 ? "0" + seconds : seconds);
            
    }, 1000);

    // Navigation Logic
    let currentQuestion = 0;
    const totalQuestions = {{ $exam->questions->count() }};
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    const progressText = document.getElementById('progressText');

    function navigate(direction) {
        document.getElementById(`question-${currentQuestion}`).classList.remove('active');
        currentQuestion += direction;
        document.getElementById(`question-${currentQuestion}`).classList.add('active');
        
        progressText.innerText = `${currentQuestion + 1} / ${totalQuestions}`;
        
        prevBtn.disabled = currentQuestion === 0;
        
        if (currentQuestion === totalQuestions - 1) {
            nextBtn.classList.add('d-none');
            submitBtn.classList.remove('d-none');
        } else {
            nextBtn.classList.remove('d-none');
            submitBtn.classList.add('d-none');
        }
    }

    // Auto-save Logic (AJAX)
    const saveUrl = "{{ route('student.exam.save', $exam_attempt) }}";
    const inputs = document.querySelectorAll('.option-input');
    
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            let qId = this.getAttribute('data-question');
            let val = this.value;

            fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    question_id: qId,
                    selected_option: val
                })
            }).catch(error => console.error('Error saving answer:', error));
        });
    });
</script>
@endpush
@endsection
