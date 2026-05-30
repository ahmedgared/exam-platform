@extends('admin.layouts.app')

@section('header', 'إدارة الطلاب')

@section('content')
<div class="card p-4 border-0 shadow-sm rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-users text-primary me-2"></i> قائمة الطلاب المسجلين</h5>
        <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">إجمالي الطلاب: {{ $students->total() }}</span>
    </div>

    <div class="table-responsive">
        <table class="table text-center align-middle">
            <thead class="bg-light text-muted">
                <tr>
                    <th class="py-3">الاسم</th>
                    <th class="py-3">الصف الدراسي</th>
                    <th class="py-3">تاريخ التسجيل</th>
                    <th class="py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="fw-bold text-primary">{{ $student->name }}</td>
                    <td class="text-muted">{{ $student->grade->name ?? 'غير محدد' }}</td>
                    <td class="text-muted small">{{ $student->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary px-3" title="تعديل بيانات الطالب"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3" onclick="return confirm('تحذير: سيتم حذف الطالب وجميع نتائج اختباراته بشكل نهائي. هل أنت متأكد؟')" title="حذف نهائي"><i class="fa-solid fa-user-xmark"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-5 text-muted">
                        <i class="fa-solid fa-users-slash d-block mb-3" style="font-size: 3rem; opacity: 0.2;"></i>
                        لا يوجد طلاب مسجلين حتى الآن.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($students->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection
