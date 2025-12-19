<div class="alert alert-success text-center py-5 mb-4">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
    <h2 class="mt-3 fw-bold">Đăng ký thành công!</h2>
    <p class="text-muted fs-5">Hồ sơ đồ án của bạn đã được khởi tạo.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title">Thông tin chi tiết</div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5 class="fw-bold text-primary">{{ $project->title }}</h5>
                    <div class="text-muted small">Mã đồ án: <span class="fw-bold text-dark">{{ $project->code }}</span>
                    </div>
                </div>

                <h6 class="fw-bold border-bottom pb-2 mb-3">Mô tả</h6>
                <p class="text-prewrap text-muted">{{ $project->description }}</p>

                @if($project->supervisor1)
                    <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4">Giảng viên hướng dẫn</h6>
                @else
                    <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4">Nguyện vọng GVHD <span
                            class="badge bg-warning text-dark fw-normal ms-2">Đang chờ duyệt</span></h6>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded h-100">
                            <div class="small text-muted mb-1">
                                {{ $project->supervisor1 ? 'GVHD Chính' : 'Nguyện vọng 1' }}</div>
                            <div class="fw-semibold text-primary">
                                {{ $project->supervisor1->display_name ?? (optional($aspiration)->lecturer1->display_name ?? 'Chưa phân công') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded h-100">
                            <div class="small text-muted mb-1">
                                {{ $project->supervisor2 ? 'GVHD Phụ' : 'Nguyện vọng 2' }}</div>
                            <div class="fw-semibold text-primary">
                                {{ $project->supervisor2->display_name ?? (optional($aspiration)->lecturer2->display_name ?? 'Không có') }}
                            </div>
                        </div>
                    </div>
                </div>

                @if(isset($canRequestChange) && $canRequestChange)
                    <div class="alert alert-warning d-flex justify-content-between align-items-center mt-3 mb-0">
                        <div>
                            <i class="bi bi-info-circle me-1"></i>Bạn có thể yêu cầu thay đổi GVHD trong thời gian này.
                        </div>
                        @if(isset($hasPendingRequest) && $hasPendingRequest)
                            <a href="{{ route('student.change-requests.index') }}" class="btn btn-sm btn-warning">Đang chờ
                                duyệt</a>
                        @else
                            <a href="{{ route('student.change-requests.create') }}" class="btn btn-sm btn-outline-dark">Yêu cầu
                                thay đổi</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-clean h-100">
            <div class="card-header-clean">
                <div class="section-title">Bước tiếp theo</div>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item px-0 d-flex align-items-start">
                        <i class="bi bi-1-circle-fill text-primary me-2 mt-1"></i>
                        <div>
                            <strong>Liên hệ GVHD</strong>
                            <div class="small text-muted">Trao đổi kế hoạch làm việc</div>
                        </div>
                    </li>
                    <li class="list-group-item px-0 d-flex align-items-start">
                        <i class="bi bi-2-circle-fill text-primary me-2 mt-1"></i>
                        <div>
                            <strong>Viết đề cương</strong>
                            <div class="small text-muted">Thống nhất nội dung chi tiết</div>
                        </div>
                    </li>
                    <li class="list-group-item px-0 d-flex align-items-start">
                        <i class="bi bi-3-circle-fill text-primary me-2 mt-1"></i>
                        <div>
                            <strong>Theo dõi tiến độ</strong>
                            <div class="small text-muted">Cập nhật báo cáo định kỳ</div>
                        </div>
                    </li>
                </ul>

                <a href="{{ route('student.dashboard') }}" class="btn btn-primary-clean w-100 mb-2">
                    <i class="bi bi-house me-2"></i>Về Dashboard
                </a>
                <a href="{{ route('student.project') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-eye me-2"></i>Xem chi tiết đồ án
                </a>
            </div>
        </div>
    </div>
</div>