@extends('admin.layouts.app')

@section('header', 'إضافة سؤال لـ: ' . $exam->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 text-center text-primary"><i class="fa-solid fa-plus-circle me-2"></i> صياغة سؤال جديد</h5>
            
            <form action="{{ route('admin.exams.questions.store', $exam->id) }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="mcq">

                <div class="mb-4">
                    <label class="form-label fw-bold text-muted">نص السؤال</label>
                    <textarea name="text" class="form-control bg-light fs-5" rows="3" placeholder="اكتب السؤال هنا بوضوح..." required style="resize: none;">{{ old('text') }}</textarea>
                    @error('text')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label fw-bold text-muted mb-3">الخيارات المتاحة والإجابة الصحيحة</label>
                    <div class="alert alert-info border-0 rounded-3 small">
                        <i class="fa-solid fa-circle-info me-1"></i> اكتب الخيارات ثم قم بتحديد <strong>الزر الدائري</strong> بجانب الخيار لجعله الإجابة الصحيحة.
                    </div>

                    <div class="row g-3">
                        <!-- Option A -->
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-text bg-light border-end-0">
                                    <input class="form-check-input mt-0" type="radio" name="correct_option" value="option_a" required {{ old('correct_option') == 'option_a' ? 'checked' : '' }}>
                                </div>
                                <input type="text" name="option_a" class="form-control bg-light border-start-0" placeholder="الخيار الأول (أ)" required value="{{ old('option_a') }}">
                            </div>
                        </div>

                        <!-- Option B -->
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-text bg-light border-end-0">
                                    <input class="form-check-input mt-0" type="radio" name="correct_option" value="option_b" required {{ old('correct_option') == 'option_b' ? 'checked' : '' }}>
                                </div>
                                <input type="text" name="option_b" class="form-control bg-light border-start-0" placeholder="الخيار الثاني (ب)" required value="{{ old('option_b') }}">
                            </div>
                        </div>

                        <!-- Option C -->
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-text bg-light border-end-0">
                                    <input class="form-check-input mt-0" type="radio" name="correct_option" value="option_c" {{ old('correct_option') == 'option_c' ? 'checked' : '' }}>
                                </div>
                                <input type="text" name="option_c" class="form-control bg-light border-start-0" placeholder="الخيار الثالث (ج) - اختياري" value="{{ old('option_c') }}">
                            </div>
                        </div>

                        <!-- Option D -->
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-text bg-light border-end-0">
                                    <input class="form-check-input mt-0" type="radio" name="correct_option" value="option_d" {{ old('correct_option') == 'option_d' ? 'checked' : '' }}>
                                </div>
                                <input type="text" name="option_d" class="form-control bg-light border-start-0" placeholder="الخيار الرابع (د) - اختياري" value="{{ old('option_d') }}">
                            </div>
                        </div>
                    </div>
                    @error('correct_option')<span class="text-danger small mt-2 d-block">يرجى تحديد الإجابة الصحيحة.</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-muted">الدرجة المخصصة للسؤال</label>
                    <div class="input-group" style="max-width: 200px;">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-star text-warning"></i></span>
                        <input type="number" name="mark" class="form-control bg-light border-start-0 text-center fw-bold" value="{{ old('mark', 1) }}" min="0.5" step="0.5" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-5 pt-3 border-top">
                    <a href="{{ route('admin.exams.show', $exam->id) }}" class="btn btn-light px-4 rounded-pill">إلغاء والعودة</a>
                    <button type="submit" class="btn btn-primary px-5 rounded-pill shadow-sm"><i class="fa-solid fa-save me-1"></i> إضافة السؤال الآن</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
