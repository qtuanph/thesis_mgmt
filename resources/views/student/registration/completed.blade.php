@extends('layouts.student_layout')

@section('page-title', 'Hoàn tất đăng ký')
@section('nav-register', 'active')

@section('dashboard-content')

    <!-- Page header -->
    <div class="page-header text-center mb-4">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        <h1 class="mt-3 mb-2">Đăng ký thành công!</h1>
        <div class="breadcrumb-text">Đồ án của bạn đã sẵn sàng để bắt đầu thực hiện.</div>
    </div>

    <!-- Step indicators -->
    <div class="card-clean mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4">
                    <a href="{{ route('student.register.index', ['step' => 1]) }}" class="text-decoration-none text-dark">
                        <div class="p-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                            <div class="mt-2 text-primary small"><i class="bi bi-pencil-square me-1"></i>Chỉnh sửa</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('student.register.index', ['step' => 2]) }}" class="text-decoration-none text-dark">
                        <div class="p-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                            <div class="mt-2 text-primary small"><i class="bi bi-pencil-square me-1"></i>Chỉnh sửa</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('student.register.index', ['step' => 3]) }}" class="text-decoration-none text-dark">
                        <div class="p-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                            <div class="mt-2 text-primary small"><i class="bi bi-pencil-square me-1"></i>Chỉnh sửa</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- PROJECT INFO CARD -->
    <div class="card-clean mb-4">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title">Thông tin đồ án của bạn</div>
            <span class="badge bg-success">Đã tạo</span>
        </div>
        <div class="card-body">
            <!-- Quick Info -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Mã đồ án</div>
                        <div class="fw-bold text-success fs-5">{{ $project->code }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Trạng thái</div>
                        <div><span class="badge bg-success">{{ $project->status_display }}</span></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Đợt đồ án</div>
                        <div class="fw-semibold">{{ $studentBatch->batch->name }}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Học kỳ</div>
                        <div class="fw-semibold">{{ $studentBatch->batch->semester->name }}</div>
                    </div>
                </div>
            </div>

            <!-- Detailed Info -->
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="mb-4">
                        <h5 class="fw-bold text-primary mb-2">Đề tài đồ án</h5>
                        <p class="fs-5 fw-semibold">{{ $project->title }}</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Mô tả đề tài</h6>
                        <p class="text-muted text-prewrap">{{ $project->description }}</p>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-2">Thông tin giảng viên hướng dẫn</h6>
                        <div class="card-clean">
                            <div class="card-body">
                                @if($project->supervisor1)
                                    <div class="mb-2">
                                        <strong>GVHD chính:</strong>
                                        <span
                                            class="text-primary">{{ $project->supervisor1->display_name ?? $project->supervisor1->username }}</span>
                                    </div>
                                    @if($project->supervisor2)
                                        <div>
                                            <strong>GVHD phụ:</strong>
                                            <span
                                                class="text-primary">{{ $project->supervisor2->display_name ?? $project->supervisor2->username }}</span>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-warning fw-bold">
                                        <i class="bi bi-exclamation-circle me-1"></i> Chưa phân công giảng viên
                                    </div>
                                    <div class="small text-muted mt-1">
                                        Đồ án của bạn đang ở trạng thái chờ phân công GVHD. Vui lòng theo dõi thông báo từ Khoa.
                                    </div>
                                @endif
                            </div>
                            @if(isset($canRequestChange) && $canRequestChange)
                                <div class="card-footer-clean border-top p-3 bg-light">
                                    @if(isset($hasPendingRequest) && $hasPendingRequest)
                                        <a href="{{ route('student.change-requests.index') }}" class="btn btn-warning btn-sm w-100">
                                            <i class="bi bi-hourglass-split me-1"></i>Đang chờ duyệt thay đổi
                                        </a>
                                    @else
                                        <a href="{{ route('student.change-requests.create') }}"
                                            class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-arrow-repeat me-1"></i>Yêu cầu thay đổi GVHD
                                        </a>
                                        <div class="form-text text-center small mt-1 text-muted">Chỉ khả dụng trong đợt phân công
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-clean bg-success bg-opacity-10 border border-success h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <i class="bi bi-trophy-fill text-success" style="font-size: 4rem;"></i>
                            <h4 class="text-success mt-3 mb-2">ĐĂNG KÝ THÀNH CÔNG</h4>
                            <p class="text-muted mb-0">Chúc mừng bạn đã hoàn tất đăng ký đề tài!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NEXT STEPS -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title">Các bước tiếp theo</div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-clean h-100 border border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-person-video2 text-primary" style="font-size: 3rem;"></i>
                            <h5 class="fw-semibold mt-3 mb-2">Liên hệ GVHD</h5>
                            <p class="text-muted mb-0">Trao đổi đề tài và kế hoạch thực hiện với giảng viên hướng dẫn</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean h-100 border border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text text-primary" style="font-size: 3rem;"></i>
                            <h5 class="fw-semibold mt-3 mb-2">Chuẩn bị đề cương</h5>
                            <p class="text-muted mb-0">Soạn thảo đề cương chi tiết theo hướng dẫn của GVHD</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean h-100 border border-primary">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar-check text-primary" style="font-size: 3rem;"></i>
                            <h5 class="fw-semibold mt-3 mb-2">Theo dõi timeline</h5>
                            <p class="text-muted mb-0">Bám sát các mốc thời gian và deadline quan trọng</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Important Note -->
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-start">
            <i class="bi bi-lightbulb-fill me-3" style="font-size: 1.5rem;"></i>
            <div>
                <h6 class="fw-bold mb-1">Lưu ý quan trọng</h6>
                <p class="mb-0">Hãy lưu lại thông tin này và liên hệ với GVHD trong thời gian sớm nhất để thảo luận chi tiết
                    về đề tài và lập kế hoạch thực hiện.</p>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('student.project') }}" class="btn btn-primary-clean w-100 py-3">
                <i class="bi bi-eye me-2"></i>Xem chi tiết đồ án
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('student.submissions.index') }}" class="btn btn-primary-clean w-100 py-3">
                <i class="bi bi-upload me-2"></i>Chuẩn bị nộp bài
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('student.notifications.index') }}" class="btn btn-secondary-clean w-100 py-3">
                <i class="bi bi-bell me-2"></i>Xem thông báo
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean w-100 py-3">
                <i class="bi bi-house me-2"></i>Về Dashboard
            </a>
        </div>
    </div>

@endsection