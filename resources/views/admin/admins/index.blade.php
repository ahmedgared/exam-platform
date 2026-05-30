@extends('admin.layouts.app')

@section('header', 'إدارة المديرين')

@section('content')
<div class="card p-4 border-0 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-shield-halved text-primary me-2"></i> قائمة المديرين النشطين</h5>
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fa-solid fa-plus me-1"></i> إضافة مدير جديد
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-4"><i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table text-center align-middle">
            <thead class="bg-light text-muted">
                <tr>
                    <th class="py-3">الاسم</th>
                    <th class="py-3">البريد الإلكتروني</th>
                    <th class="py-3">تاريخ الإضافة</th>
                    <th class="py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $admin)
                <tr>
                    <td class="fw-bold">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                {{ mb_substr($admin->name, 0, 1) }}
                            </div>
                            {{ $admin->name }}
                            @if($admin->id === session('admin_id'))
                                <span class="badge bg-success ms-2 rounded-pill" style="font-size: 0.7rem;">أنت</span>
                            @endif
                        </div>
                    </td>
                    <td class="text-muted">{{ $admin->email }}</td>
                    <td class="text-muted small">{{ $admin->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-sm btn-outline-primary px-3" title="تعديل"><i class="fa-solid fa-pen"></i></a>
                            @if($admin->id !== session('admin_id'))
                            <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3" onclick="return confirm('هل أنت متأكد من حذف هذا المدير نهائياً؟')" title="حذف"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            @else
                            <button type="button" class="btn btn-sm btn-outline-secondary px-3" disabled title="لا يمكنك حذف حسابك"><i class="fa-solid fa-ban"></i></button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
