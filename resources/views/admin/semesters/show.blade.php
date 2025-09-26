@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết Học kỳ - Admin')
@section('nav-semesters', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-calendar-event me-3"></i>{{ $semester->name }}
    </h1>
    <p class="lead text-muted">Xem chi tiết học kỳ và các đợt đồ án</p>
</div>

<div class="row g-4 mb-4">
    <!-- Semester Info -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin học kỳ
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Mã học kỳ:</strong> {{ $semester->code }}</p>
                        <p><strong>Tên học kỳ:</strong> {{ $semester->name }}</p>
                        <p><strong>Loại học kỳ:</strong> {{ $semester->semester }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Năm học:</strong> {{ $semester->academic_year }}</p>
                        <p><strong>Thời gian:</strong> {{ \Carbon\Carbon::parse($semester->start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($semester->end_date)->format('d/m/Y') }}</p>
                        <p><strong>Số đợt đồ án:</strong> {{ $semester->batches->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-lightning me-2"></i>Thao tác
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.semesters.edit', $semester) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-2"></i>Chỉnh sửa học kỳ
                    </a>
                    <a href="{{ route('admin.batches.create') }}?semester_id={{ $semester->id }}" class="btn btn-outline-success">
                        <i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án mới
                    </a>
                    <a href="{{ route('admin.semesters.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Batches List -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-diagram-3 me-2"></i>Danh sách đợt đồ án ({{ $semester->batches->count() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($semester->batches->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đợt</th>
                            <th>Tên đợt</th>
                            <th>Thời gian</th>
                            <th>Milestones</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semester->batches as $batch)
                        <tr>
                            <td>
                                <div class="fw-semibold text-success">{{ $batch->code }}</div>
                            </td>
                            <td>{{ $batch->name }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $batch->milestones->count() }} mốc</span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.batches.show', $batch) }}" 
                                       class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.batches.edit', $batch) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-diagram-3 text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">Chưa có đợt đồ án</h5>
                <p class="text-muted">Hãy tạo đợt đồ án đầu tiên cho học kỳ này</p>
                <a href="{{ route('admin.batches.create') }}?semester_id={{ $semester->id }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-2"></i>Tạo đợt đồ án
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
