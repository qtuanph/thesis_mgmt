@extends('layouts.student_layout')

@section('page-title', 'Chi tiết đợt - Sinh viên')
@section('nav-batches', 'active')

@section('dashboard-content')

    <div class="page-header d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1"><i class="bi bi-calendar-event me-2"></i>Chi tiết đợt đồ án</h1>
            <div class="breadcrumb-text">Thông tin chi tiết về đợt {{ $batch->name }}</div>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('student.batches.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách đợt
        </a>
    </div>

    <!-- Batch Overview -->
    <div class="card-clean mb-3">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin tổng quan</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-1">{{ $batch->name }}</h5>
                    <div class="text-muted mb-3">{{ $batch->code }}</div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-calendar3 text-primary me-2"></i>
                                <strong>Thời gian:</strong>
                            </div>
                            <div class="text-muted ms-4">
                                {{ \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') }} -
                                {{ \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-book text-primary me-2"></i>
                                <strong>Học kỳ:</strong>
                            </div>
                            <div class="text-muted ms-4">{{ $batch->semester->name }}</div>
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
                        <span class="badge badge-simple bg-primary mb-2">Đang diễn ra</span>
                    @elseif($isUpcoming)
                        <span class="badge badge-simple bg-warning mb-2">Sắp tới</span>
                    @else
                        <span class="badge badge-simple bg-secondary mb-2">Đã hoàn thành</span>
                    @endif

                    <br>

                    @if($canRegister && !$studentBatch)
                        <a href="{{ route('student.register.index') }}" class="btn btn-primary-clean mt-2">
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
    <div class="card-clean mb-3">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-flag me-2"></i>Lịch trình các mốc thời gian
                ({{ $batch->milestones->count() }} mốc)</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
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
                                    <small
                                        class="text-muted text-prewrap">{{ $milestone->description ?? 'Không có mô tả' }}</small>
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

    <!-- Lecturers List -->
    <div class="card-clean mb-3">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-people me-2"></i>Danh sách giảng viên hướng dẫn
                ({{ $batch->lecturers->count() }} giảng viên)</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">STT</th>
                            <th width="40%">Giảng viên</th>
                            <th width="35%">Email / Liên hệ</th>
                            <th width="20%">Đơn vị công tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($batch->lecturers as $index => $lecturer)
                            <tr>
                                <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold me-2"
                                            style="width: 32px; height: 32px;">
                                            {{ strtoupper(substr($lecturer->display_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $lecturer->display_name }}</div>
                                            <div class="small text-muted">{{ $lecturer->username }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><i class="bi bi-envelope me-1 text-muted"></i>{{ $lecturer->email }}</div>
                                    @if($lecturer->phone)
                                        <div class="small text-muted mt-1"><i
                                                class="bi bi-telephone me-1"></i>{{ $lecturer->phone }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-simple bg-light text-dark border">
                                        {{ $lecturer->major ?? 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="bi bi-people-fill fs-3 mb-2 d-block"></i>
                                    Chưa có giảng viên nào được phân công cho đợt này
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Student Registration Status -->
    @if($studentBatch)
        <div class="card-clean mb-3">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-check-circle me-2"></i>Trạng thái đăng ký của bạn</div>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p class="mb-2">
                            <strong>Đã đăng ký:</strong> {{ $studentBatch->registered_at->format('d/m/Y H:i') }}
                        </p>
                        @if($hasProject)
                            <p class="mb-2">
                                <strong>Trạng thái đồ án:</strong>
                                <span class="badge bg-primary">{{ ucfirst($user->projects->status) }}</span>
                            </p>
                            <p class="mb-0">
                                <strong>Đề tài:</strong> {{ $user->projects->title }}
                            </p>
                        @else
                            <p class="text-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Bạn đã đăng ký đợt nhưng chưa có đồ án. Vui lòng chọn giảng viên hướng dẫn.
                            </p>
                        @endif
                    </div>
                    <div class="col-md-4 text-end">
                        @if($hasProject)
                            <a href="{{ route('student.project') }}" class="btn btn-secondary-clean">
                                <i class="bi bi-eye me-1"></i>Xem đồ án
                            </a>
                        @else
                            <a href="{{ route('student.register.index') }}" class="btn btn-primary-clean">
                                <i class="bi bi-person-plus me-1"></i>Chọn GVHD
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif



@endsection