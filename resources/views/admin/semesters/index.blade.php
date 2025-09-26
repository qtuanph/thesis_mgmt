@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Học kỳ - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-calendar-event me-3"></i>QUẢN LÝ HỌC KỲ
    </h1>
    <p class="lead text-muted">Tạo và quản lý các học kỳ trong năm học</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Danh sách Học kỳ ({{ $semesters->total() }})</h4>
    <a href="{{ route('admin.semesters.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-circle me-2"></i>Tạo học kỳ mới
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-body p-0">
        @if($semesters->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã học kỳ</th>
                            <th>Tên học kỳ</th>
                            <th>Năm học</th>
                            <th>Thời gian</th>
                            <th>Đợt đồ án</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semesters as $semester)
                        @php
                            $statusClass = $semester->isCurrent() ? 'success' : 
                                          ($semester->isUpcoming() ? 'primary' : 'secondary');
                            $statusText = $semester->isCurrent() ? 'Đang diễn ra' : 
                                         ($semester->isUpcoming() ? 'Sắp tới' : 'Đã kết thúc');
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold text-danger">{{ $semester->code }}</div>
                                <small class="text-muted">{{ $semester->semester }}</small>
                            </td>
                            <td>
                                {{ $semester->name }}
                                <span class="badge bg-{{ $statusClass }} ms-2">{{ $statusText }}</span>
                            </td>
                            <td>{{ $semester->academic_year }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($semester->start_date)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($semester->end_date)->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $semester->batches->count() }} đợt</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.semesters.show', $semester) }}" 
                                       class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.semesters.edit', $semester) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.semesters.destroy', $semester) }}" 
                                          class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa học kỳ này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">Chưa có học kỳ nào</h5>
                <p class="text-muted">Hãy tạo học kỳ đầu tiên để bắt đầu</p>
                <a href="{{ route('admin.semesters.create') }}" class="btn btn-danger">
                    <i class="bi bi-plus-circle me-2"></i>Tạo học kỳ mới
                </a>
            </div>
        @endif
    </div>
</div>

@if($semesters->hasPages())
    <div class="mt-4">
        {{ $semesters->links() }}
    </div>
@endif

@endsection
