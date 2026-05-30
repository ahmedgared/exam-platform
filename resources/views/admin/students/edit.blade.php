@extends('admin.layouts.app')

@section('header', 'تعديل بيانات الطالب')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 text-center text-primary"><i class="fa-solid fa-user-pen me-2"></i> تعديل بيانات: {{ $student->name }}</h5>
            
            <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">الاسم الكامل للطالب</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-muted"></i></span>
                        <input type="text" name="name" class="form-control bg-light border-start-0" required value="{{ old('name', $student->name) }}">
                    </div>
                    @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label text-muted fw-bold">الصف الدراسي</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-graduation-cap text-muted"></i></span>
                        <select name="grade_id" class="form-select bg-light border-start-0" required>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}" {{ $student->grade_id == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('grade_id')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-light px-4 rounded-pill">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill"><i class="fa-solid fa-save me-1"></i> حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
