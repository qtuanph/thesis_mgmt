@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Đợt đồ án - Admin')
@section('nav-batches', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Chi tiết đợt đồ án</h1>
            <div class="breadcrumb-text">Quản trị / Đợt đồ án / Chi tiết</div>
        </div>
        <a href="{{ route('admin.batches.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>
    <div class="mt-3 text-muted fs-0875">{{ $batch->name }} — Xem chi tiết đợt đồ án và các mốc thời gian</div>
</div>

<div class="row g-4 mb-4">
    <!-- Batch Info -->
    <div class="col-lg-8">
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin đợt đồ án</div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Mã đợt:</strong> {{ $batch->code }}</p>
                        <p><strong>Tên đợt:</strong> {{ $batch->name }}</p>
                        <p><strong>Học kỳ:</strong> {{ $batch->semester->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Năm học:</strong> {{ $batch->semester->academic_year }}</p>
                        <p><strong>Thời gian:</strong> 
                            {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                        </p>
                        <p><strong>Số milestones:</strong> {{ $batch->milestones->count() }}</p>
                    </div>
                </div>
                
                @php
                    $today = \Carbon\Carbon::now();
                    $startDate = \Carbon\Carbon::parse($batch->start_date);
                    $endDate = \Carbon\Carbon::parse($batch->end_date);
                    
                    if ($today->gt($endDate)) {
                        $status = 'Đã kết thúc';
                        $statusClass = 'secondary';
                    } elseif ($today->between($startDate, $endDate)) {
                        $status = 'Đang diễn ra';
                        $statusClass = 'success';
                    } else {
                        $status = 'Sắp tới';
                        $statusClass = 'primary';
                    }
                @endphp
                
                <div class="mt-3">
                    <span class="badge bg-{{ $statusClass }} fs-6">{{ $status }}</span>
                    @if($status === 'Đang diễn ra')
                        <small class="text-muted ms-2">
                            Còn {{ $today->diffInDays($endDate, false) }} ngày
                        </small>
                    @elseif($status === 'Sắp tới')
                        <small class="text-muted ms-2">
                            Bắt đầu sau {{ $startDate->diffInDays($today, false) }} ngày
                        </small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-lightning me-2"></i>Thao tác</div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.batches.edit', $batch) }}" class="btn btn-secondary-clean">
                        <i class="bi bi-pencil me-2"></i>Chỉnh sửa đợt đồ án
                    </a>
                    <a href="{{ route('admin.milestones.index') }}?batch_id={{ $batch->id }}" class="btn btn-primary-clean">
                        <i class="bi bi-flag me-2"></i>Quản lý Milestones
                    </a>
                    <a href="{{ route('admin.batches.index') }}" class="btn btn-secondary-clean">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Milestones List -->
<div class="card-clean">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-flag me-2"></i>Danh sách Milestones ({{ $batch->milestones->count() }})</div>
    </div>
    <div class="card-body p-0">
        @if($batch->milestones->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên Milestone</th>
                            <th>Mô tả</th>
                            <th>Thời gian</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($batch->milestones->sortBy('start_date') as $index => $milestone)
                        @php
                            $milestoneStart = \Carbon\Carbon::parse($milestone->start_date);
                            $milestoneEnd = \Carbon\Carbon::parse($milestone->end_date);
                            
                            if ($today->gt($milestoneEnd)) {
                                $milestoneStatus = 'Hoàn thành';
                                $milestoneClass = 'success';
                            } elseif ($today->between($milestoneStart, $milestoneEnd)) {
                                $milestoneStatus = 'Đang diễn ra';
                                $milestoneClass = 'primary';
                            } else {
                                $milestoneStatus = 'Chưa bắt đầu';
                                $milestoneClass = 'secondary';
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $milestone->name }}</div>
                            </td>
                            <td>
                                <small class="text-muted text-prewrap">{{ $milestone->description }}</small>
                            </td>
                            <td>
                                <small>
                                    {{ $milestoneStart->format('d/m/Y') }} -<br>
                                    {{ $milestoneEnd->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $milestoneClass }}">{{ $milestoneStatus }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-flag text-muted icon-4rem"></i>
                <h5 class="text-muted mt-3">Chưa có milestone nào</h5>
                <p class="text-muted">Vui lòng truy cập Quản lý Milestones để thêm các mốc thời gian</p>
                <a href="{{ route('admin.milestones.index') }}?batch_id={{ $batch->id }}" class="btn btn-primary-clean">
                    <i class="bi bi-plus-circle me-2"></i>Thêm Milestones
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
