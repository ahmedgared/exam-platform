@extends('admin.layouts.app')

@section('header', 'تعديل بيانات المدير')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 text-center text-primary"><i class="fa-solid fa-user-pen me-2"></i> تعديل بيانات: {{ $admin->name }}</h5>
            
            <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">الاسم الكامل</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-muted"></i></span>
                        <input type="text" name="name" class="form-control bg-light border-start-0" required value="{{ old('name', $admin->name) }}">
                    </div>
                    @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control bg-light border-start-0" required value="{{ old('email', $admin->email) }}">
                    </div>
                    @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label text-muted fw-bold">كلمة المرور الجديدة (اختياري)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="اتركه فارغاً إذا لم ترد تغييره">
                    </div>
                    <small class="text-muted mt-1 d-block">لا تقم بكتابة شيء هنا إلا إذا كنت ترغب في تغيير كلمة المرور الحالية.</small>
                    @error('password')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-light px-4 rounded-pill">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill"><i class="fa-solid fa-save me-1"></i> حفظ التعديلات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
