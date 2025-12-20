<div class="alert alert-success d-flex align-items-center py-2 mb-3">
    <i class="bi bi-check-circle-fill me-2"></i>
    <strong>Đăng ký thành công!</strong>
</div>

<div class="card-clean mb-3">
    <div class="card-header-clean">
        <div class="section-title">Thông tin đồ án</div>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <h5 class="fw-bold text-primary mb-1">{{ $project->title }}</h5>
            <div class="text-muted small">Mã: <span class="fw-bold">{{ $project->code }}</span></div>
        </div>

        <p class="text-muted mb-3">{{ $project->description }}</p>

        @if($project->supervisor1)
            {{-- Đã phân công GVHD --}}
            <div class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="p-2 bg-light rounded">
                        <div class="small text-muted">GVHD Chính</div>
                        <div class="fw-semibold small text-success">{{ $project->supervisor1->display_name }}</div>
                    </div>
                </div>
                @if($project->supervisor2)
                    <div class="col-md-6">
                        <div class="p-2 bg-light rounded">
                            <div class="small text-muted">GVHD Phụ</div>
                            <div class="fw-semibold small text-success">{{ $project->supervisor2->display_name }}</div>
                        </div>
                    </div>
                @endif
            </div>
        @else
            {{-- Chưa phân công - hiển thị nguyện vọng --}}
            <div class="alert alert-warning py-2 mb-3">
                <small><i class="bi bi-hourglass-split me-1"></i>Đang chờ phân công GVHD</small>
            </div>
            @if($aspiration)
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="p-2 bg-light rounded">
                            <div class="small text-muted">Nguyện vọng 1</div>
                            <div class="fw-semibold small">{{ $aspiration->lecturer1->display_name ?? 'Chưa chọn' }}</div>
                        </div>
                    </div>
                    @if($aspiration->lecturer2)
                        <div class="col-md-6">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Nguyện vọng 2</div>
                                <div class="fw-semibold small">{{ $aspiration->lecturer2->display_name }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        @endif

        @if(isset($canRequestChange) && $canRequestChange && $project->supervisor1)
            <div class="alert alert-info d-flex justify-content-between align-items-center py-2 mb-0">
                <small><i class="bi bi-info-circle me-1"></i>Có thể yêu cầu thay đổi GVHD</small>
                @if(isset($hasPendingRequest) && $hasPendingRequest)
                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                        data-bs-target="#changeRequestModal">Đang chờ</button>
                @else
                    <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal"
                        data-bs-target="#changeRequestModal">Yêu cầu</button>
                @endif
            </div>
        @endif
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('student.dashboard') }}" class="btn btn-primary-clean">
        <i class="bi bi-house me-1"></i>Dashboard
    </a>
    <a href="{{ route('student.project') }}" class="btn btn-outline-primary">
        <i class="bi bi-eye me-1"></i>Xem đồ án
    </a>
</div>