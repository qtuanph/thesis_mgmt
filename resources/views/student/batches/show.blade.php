@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết đợt - Sinh viên')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-calendar-event me-3"></i>CHI TIẾT ĐỢT ĐỒ ÁN
    </h1>
    <p class="lead text-muted">Thông tin chi tiết về đợt {{ $batch->name }}</p>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.batches.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách đợt
    </a>
</div>

<!-- Batch Overview -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-info-circle me-2"></i>Thông tin tổng quan
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h4 class="fw-bold text-primary">{{ $batch->name }}</h4>
                <p class="text-muted mb-3">{{ $batch->code }}</p>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-calendar3 text-primary me-2"></i>
                            <strong>Thời gian:</strong>
                        </div>
                        <p class="text-muted ms-4">
                            {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-book text-primary me-2"></i>
                            <strong>Học kỳ:</strong>
                        </div>
                        <p class="text-muted ms-4">{{ $batch->semester->name }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                @php
                    $now = now();
                    $isCurrentBatch = $now->between($batch->start_date, $batch->end_date);
                    $isUpcoming = $now->lt($batch->start_date);
                @endphp
                
                @if($isCurrentBatch)
                    <span class="badge bg-primary mb-2 fs-6">Đang diễn ra</span>
                @elseif($isUpcoming)
                    <span class="badge bg-warning mb-2 fs-6">Sắp tới</span>
                @else
                    <span class="badge bg-secondary mb-2 fs-6">Đã hoàn thành</span>
                @endif
                
                <br>
                
                @if($canRegister && !$studentBatch)
                    <a href="{{ route('student.register.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-pen me-1"></i>Đăng ký ngay
                    </a>
                @elseif($studentBatch)
                    <span class="badge bg-success mt-2 fs-6">Đã đăng ký</span>
                @else
                    <span class="badge bg-danger mt-2 fs-6">Hết hạn đăng ký</span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Milestones Timeline -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-flag me-2"></i>Lịch trình các mốc thời gian ({{ $batch->milestones->count() }} mốc)
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">STT</th>
                        <th width="30%">Tên mốc</th>
                        <th width="35%">Mô tả</th>
                        <th width="15%">Bắt đầu</th>
                        <th width="15%">Kết thúc</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($batch->milestones->sortBy('start_date') as $index => $milestone)
                        @php
                            $now = now();
                            $start = \Carbon\Carbon::parse($milestone->start_date);
                            $end = \Carbon\Carbon::parse($milestone->end_date);
                            
                            if ($now->gt($end)) {
                                $statusClass = 'table-success';
                                $statusIcon = 'bi-check-circle-fill text-success';
                            } elseif ($now->between($start, $end)) {
                                $statusClass = 'table-primary';
                                $statusIcon = 'bi-clock-fill text-primary';
                            } else {
                                $statusClass = '';
                                $statusIcon = 'bi-hourglass text-muted';
                            }
                        @endphp
                        
                        <tr class="{{ $statusClass }}">
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                <i class="{{ $statusIcon }} me-2"></i>
                                {{ $milestone->name }}
                            </td>
                            <td>
                                <small class="text-muted">{{ $milestone->description ?? 'Không có mô tả' }}</small>
                            </td>
                            <td>{{ $start->format('d/m/Y') }}</td>
                            <td>{{ $end->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Student Registration Status -->
@if($studentBatch)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="card-title mb-0">
                <i class="bi bi-check-circle me-2"></i>Trạng thái đăng ký của bạn
            </h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="mb-2">
                        <strong>Đã đăng ký:</strong> {{ $studentBatch->registered_at->format('d/m/Y H:i') }}
                    </p>
                    @if($hasProject)
                        <p class="mb-2">
                            <strong>Trạng thái dự án:</strong> 
                            <span class="badge bg-primary">{{ ucfirst($user->projects->status) }}</span>
                        </p>
                        <p class="mb-0">
                            <strong>Đề tài:</strong> {{ $user->projects->title }}
                        </p>
                    @else
                        <p class="text-warning mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Bạn đã đăng ký đợt nhưng chưa có dự án. Vui lòng chọn giảng viên hướng dẫn.
                        </p>
                    @endif
                </div>
                <div class="col-md-4 text-end">
                    @if($hasProject)
                        <a href="{{ route('student.project') }}" class="btn btn-outline-primary">
                            <i class="bi bi-eye me-1"></i>Xem dự án
                        </a>
                    @else
                        <a href="{{ route('student.register.index') }}" class="btn btn-warning">
                            <i class="bi bi-person-plus me-1"></i>Chọn GVHD
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Projects Statistics -->
@if($batch->projects->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-bar-chart me-2"></i>Thống kê dự án đợt này
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="fw-bold text-primary">{{ $batch->projects->count() }}</h4>
                        <small class="text-muted">Tổng dự án</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="fw-bold text-success">{{ $batch->projects->where('status', 'in_progress')->count() }}</h4>
                        <small class="text-muted">Đang thực hiện</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="fw-bold text-warning">{{ $batch->projects->where('status', 'submitted')->count() }}</h4>
                        <small class="text-muted">Đã nộp</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h4 class="fw-bold text-info">{{ $batch->projects->where('status', 'graded')->count() }}</h4>
                        <small class="text-muted">Đã chấm điểm</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body text-center py-5">
            <i class="bi bi-folder-x text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3 text-muted">Chưa có dự án nào</h5>
            <p class="text-muted">Đợt này chưa có sinh viên nào đăng ký dự án</p>
        </div>
    </div>
@endif

@endsection
