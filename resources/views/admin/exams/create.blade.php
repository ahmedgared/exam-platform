@extends('admin.layouts.app')

@section('header', 'إضافة اختبار جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4 text-center">تفاصيل الاختبار الجديد</h5>
            
            <form action="{{ route('admin.exams.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">عنوان الاختبار</label>
                    <input type="text" name="title" class="form-control bg-light" placeholder="مثال: اختبار منتصف الفصل الدراسي الأول" required value="{{ old('title') }}">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted fw-bold">الصف الدراسي</label>
                        <select name="grade_id" class="form-select bg-light" required>
                            <option value="">اختر الصف...</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted fw-bold">المادة الدراسية</label>
                        <select name="subject_id" class="form-select bg-light" required>
                            <option value="">اختر المادة...</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">مدة الاختبار (بالدقائق)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fa-regular fa-clock"></i></span>
                        <input type="number" name="duration_minutes" class="form-control bg-light" value="{{ old('duration_minutes', 60) }}" min="5" required>
                    </div>
                </div>

                <div class="mb-4 form-check form-switch p-0 d-flex justify-content-between align-items-center bg-light p-3 rounded-3">
                    <label class="form-check-label fw-bold text-muted m-0">تفعيل الاختبار فوراً ليراه الطلاب</label>
                    <input class="form-check-input ms-0" type="checkbox" name="is_active" value="1" checked style="width: 2.5em; height: 1.25em; cursor: pointer;">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.exams.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill"><i class="fa-solid fa-save me-1"></i> حفظ الاختبار</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
