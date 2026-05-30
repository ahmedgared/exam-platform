@extends('admin.layouts.app')

@section('header', 'نظرة عامة')

@section('content')

<style>
    .stat-card {
        padding: 25px;
        border-radius: 20px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 25px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .stat-card .icon {
        position: absolute;
        top: 20px;
        left: 20px;
        font-size: 3rem;
        opacity: 0.2;
    }
    .stat-card.bg-1 { background: linear-gradient(135deg, #4318FF 0%, #8561FF 100%); }
    .stat-card.bg-2 { background: linear-gradient(135deg, #01B574 0%, #05CD85 100%); }
    .stat-card.bg-3 { background: linear-gradient(135deg, #FFB547 0%, #FFC977 100%); }
    .stat-card.bg-4 { background: linear-gradient(135deg, #EE5D50 0%, #FF867C 100%); }
</style>

<div class="row">
    <div class="col-md-3">
        <div class="stat-card bg-1">
            <i class="fa-solid fa-users icon"></i>
            <p class="mb-1 opacity-75">إجمالي الطلاب</p>
            <h2 class="fw-bold mb-0">{{ $totalStudents }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-2">
            <i class="fa-solid fa-file-lines icon"></i>
            <p class="mb-1 opacity-75">إجمالي الاختبارات</p>
            <h2 class="fw-bold mb-0">{{ $totalExams }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-3">
            <i class="fa-solid fa-pen-to-square icon"></i>
            <p class="mb-1 opacity-75">محاولات الاختبار</p>
            <h2 class="fw-bold mb-0">{{ $totalAttempts }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-4">
            <i class="fa-solid fa-chart-simple icon"></i>
            <p class="mb-1 opacity-75">متوسط الدرجات</p>
            <h2 class="fw-bold mb-0">{{ number_format($averageScore, 2) }}%</h2>
        </div>
    </div>
</div>

<div class="card p-4 mt-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold m-0"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i> أحدث النتائج</h5>
    </div>
    <div class="table-responsive">
        <table class="table text-center align-middle">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>الاختبار</th>
                    <th>الدرجة</th>
                    <th>النسبة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestResults as $result)
                <tr>
                    <td class="fw-bold">{{ $result->student->name }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $result->exam->title }}</span></td>
                    <td class="fw-bold text-primary">{{ $result->total_mark }} / {{ $result->exam->total_mark }}</td>
                    <td>
                        <span class="badge rounded-pill bg-{{ $result->percentage >= 50 ? 'success' : 'danger' }} px-3 py-2">
                            {{ $result->percentage }}%
                        </span>
                    </td>
                    <td class="text-muted small">{{ $result->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 text-muted">لا توجد أية نتائج حتى الآن.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
