@extends('admin.layouts.app')

@section('header', 'إدارة الاختبارات')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-list-check text-primary me-2"></i> قائمة الاختبارات الحالية</h5>
        <a href="{{ route('admin.exams.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fa-solid fa-plus"></i> إضافة اختبار جديد
        </a>
    </div>

    <div class="table-responsive">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>الصف</th>
                    <th>المادة</th>
                    <th>المدة</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exams as $exam)
                <tr>
                    <td class="fw-bold text-primary">{{ $exam->title }}</td>
                    <td>{{ $exam->grade->name ?? 'غير محدد' }}</td>
                    <td>{{ $exam->subject->name ?? 'غير محدد' }}</td>
                    <td><span class="badge bg-light text-dark border"><i class="fa-regular fa-clock me-1"></i> {{ $exam->duration_minutes }} دقيقة</span></td>
                    <td>
                        <span class="badge rounded-pill bg-{{ $exam->is_active ? 'success' : 'secondary' }} px-3 py-2">
                            {{ $exam->is_active ? 'نشط' : 'متوقف' }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <a href="{{ route('admin.exams.show', $exam->id) }}" class="btn btn-sm btn-outline-info" title="إدارة الأسئلة والتفاصيل"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('admin.exams.edit', $exam->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.exams.destroy', $exam->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الاختبار نهائياً؟')" title="حذف"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-5 text-muted">
                        <i class="fa-solid fa-folder-open mb-3 d-block" style="font-size: 3rem; opacity: 0.2;"></i>
                        لا توجد أي اختبارات حتى الآن. قم بإنشاء أول اختبار لك!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if(method_exists($exams, 'links'))
        <div class="mt-4">
            {{ $exams->links() }}
        </div>
    @endif
</div>
@endsection
