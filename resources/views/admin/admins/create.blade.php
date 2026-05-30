@extends('admin.layouts.app')

@section('header', 'إضافة مدير جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4 border-0 shadow-sm rounded-4">
            <h5 class="fw-bold mb-4 text-center text-primary"><i class="fa-solid fa-user-shield me-2"></i> بيانات المدير الجديد</h5>
            
            <form action="{{ route('admin.admins.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">الاسم الكامل</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-muted"></i></span>
                        <input type="text" name="name" class="form-control bg-light border-start-0" placeholder="اسم المدير" required value="{{ old('name') }}">
                    </div>
                    @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted fw-bold">البريد الإلكتروني</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="admin@example.com" required value="{{ old('email') }}">
                    </div>
                    @error('email')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="mb-5">
                    <label class="form-label text-muted fw-bold">كلمة المرور</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                    </div>
                    @error('password')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.admins.index') }}" class="btn btn-light px-4 rounded-pill">إلغاء</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill"><i class="fa-solid fa-check me-1"></i> حفظ المدير</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
