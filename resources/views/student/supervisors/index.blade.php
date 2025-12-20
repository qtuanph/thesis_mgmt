@extends('layouts.student_layout')

@section('page-title', 'Giảng viên hướng dẫn - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1><i class="bi bi-person-video2 me-2"></i>Giảng viên hướng dẫn</h1>
        <p class="text-muted mb-0">Thông tin liên hệ và quản lý giảng viên hướng dẫn</p>
        <hr>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Project Info -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <i class="bi bi-diagram-3 me-2"></i>Thông tin đồ án
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h6 class="fw-bold text-primary">{{ $project->title }}</h6>
                    <p class="text-muted mb-2">Mã đồ án: {{ $project->code }}</p>
                    <p class="text-muted mb-2">Đợt: {{ $project->batch->name }}</p>
                    <p class="text-muted mb-0">Trạng thái:
                        <span class="badge bg-{{ $project->status === 'in_progress' ? 'primary' : 'secondary' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-grid gap-2">
                        @if($canRequestChange && !$existingRequest)
                            <button type="button" class="btn btn-secondary-clean btn-sm" data-bs-toggle="modal"
                                data-bs-target="#changeRequestModal">
                                <i class="bi bi-arrow-left-right me-1"></i> Yêu cầu thay đổi GVHD
                            </button>
                        @endif

                        @if($canAddSupervisor2 && !$project->supervisor2)
                            <button type="button" class="btn btn-primary-clean btn-sm" data-bs-toggle="modal"
                                data-bs-target="#addSupervisor2Modal">
                                <i class="bi bi-person-plus me-1"></i> Thêm GVHD 2
                            </button>
                        @endif

                        @if($existingRequest)
                            <span class="badge bg-warning fs-6">Yêu cầu đang chờ xử lý</span>
                        @endif

                        @if(!$canRequestChange && !$canAddSupervisor2)
                            <span class="badge bg-secondary fs-6">Không thể thay đổi GVHD</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Supervisor 1 -->
    @if($project->supervisor1)
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <i class="bi bi-person-check me-2"></i>Giảng viên hướng dẫn chính
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <i class="bi bi-person-fill text-primary icon-3rem"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="mb-2">{{ $project->supervisor1->display_name ?? $project->supervisor1->username }}</h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-building me-2"></i>{{ $project->supervisor1->major ?? 'Khoa Công nghệ thông tin' }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            @if($project->supervisor1->email)
                                <a href="mailto:{{ $project->supervisor1->email }}" class="text-decoration-none">
                                    {{ $project->supervisor1->email }}
                                </a>
                            @else
                                Chưa cập nhật email
                            @endif
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-telephone me-2"></i>
                            @if($project->supervisor1->phone)
                                <a href="tel:{{ $project->supervisor1->phone }}" class="text-decoration-none">
                                    {{ $project->supervisor1->phone }}
                                </a>
                            @else
                                Chưa cập nhật số điện thoại
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="d-grid gap-2">
                            @if($project->supervisor1->email)
                                <a href="mailto:{{ $project->supervisor1->email }}" class="btn btn-secondary-clean btn-sm">
                                    <i class="bi bi-envelope me-1"></i> Gửi email
                                </a>
                            @endif
                            @if($project->supervisor1->phone)
                                <a href="tel:{{ $project->supervisor1->phone }}" class="btn btn-secondary-clean btn-sm">
                                    <i class="bi bi-telephone me-1"></i> Gọi điện
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Supervisor 2 -->
    @if($project->supervisor2)
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <i class="bi bi-person-plus me-2"></i>Giảng viên hướng dẫn phụ
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 text-center">
                        <i class="bi bi-person-fill text-success icon-3rem"></i>
                    </div>
                    <div class="col-md-7">
                        <h5 class="mb-2">{{ $project->supervisor2->display_name ?? $project->supervisor2->username }}</h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-building me-2"></i>{{ $project->supervisor2->major ?? 'Khoa Công nghệ thông tin' }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            @if($project->supervisor2->email)
                                <a href="mailto:{{ $project->supervisor2->email }}" class="text-decoration-none">
                                    {{ $project->supervisor2->email }}
                                </a>
                            @else
                                Chưa cập nhật email
                            @endif
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-telephone me-2"></i>
                            @if($project->supervisor2->phone)
                                <a href="tel:{{ $project->supervisor2->phone }}" class="text-decoration-none">
                                    {{ $project->supervisor2->phone }}
                                </a>
                            @else
                                Chưa cập nhật số điện thoại
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="d-grid gap-2">
                            @if($project->supervisor2->email)
                                <a href="mailto:{{ $project->supervisor2->email }}" class="btn btn-secondary-clean btn-sm">
                                    <i class="bi bi-envelope me-1"></i> Gửi email
                                </a>
                            @endif
                            @if($project->supervisor2->phone)
                                <a href="tel:{{ $project->supervisor2->phone }}" class="btn btn-secondary-clean btn-sm">
                                    <i class="bi bi-telephone me-1"></i> Gọi điện
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- NO SUPERVISOR 2 - SHOW ADD OPTION -->
        @if($canAddSupervisor2)
            <div class="card-clean mb-4">
                <div class="card-body text-center py-5">
                    <i class="bi bi-person-plus text-success icon-3rem"></i>
                    <h5 class="mt-3">Chưa có GVHD 2</h5>
                    <p class="text-muted mb-3">Bạn có thể thêm giảng viên hướng dẫn phụ cho đồ án của mình</p>
                    <a href="{{ route('student.supervisors.add-supervisor2') }}" class="btn btn-primary-clean">
                        <i class="bi bi-person-plus me-1"></i> Thêm GVHD 2 ngay
                    </a>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            GVHD 2 sẽ hỗ trợ thêm trong quá trình thực hiện đồ án
                        </small>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Change Request Status -->
    @if($existingRequest)
        <div class="card-clean">
            <div class="card-header-clean d-flex align-items-center justify-content-between">
                <div><i class="bi bi-hourglass-split me-2"></i>Yêu cầu thay đổi GVHD đang chờ xử lý</div>
                <span class="badge bg-warning text-dark">{{ ucfirst($existingRequest->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <p class="mb-2"><strong>Yêu cầu từ:</strong> {{ $existingRequest->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-2"><strong>Loại:</strong>
                            {{ $existingRequest->supervisor_type === 'supervisor1' ? 'GVHD chính' : 'GVHD phụ' }}</p>
                        <p class="mb-2"><strong>Lý do:</strong></p>
                        <p class="text-muted text-prewrap">{{ $existingRequest->reason }}</p>
                    </div>
                    <div class="col-md-4 text-end"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- Guidelines -->
    <div class="card-clean mt-4">
        <div class="card-header-clean">
            <i class="bi bi-info-circle me-2"></i>Hướng dẫn
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <h6 class="text-primary"><i class="bi bi-envelope-fill me-2"></i>Liên hệ qua email</h6>
                        <small class="text-muted">
                            Gửi email chính thức cho các vấn đề học thuật, yêu cầu hướng dẫn, hoặc báo cáo tiến độ.
                        </small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <h6 class="text-success"><i class="bi bi-telephone-fill me-2"></i>Liên hệ qua điện thoại</h6>
                        <small class="text-muted">
                            Gọi điện trong trường hợp khẩn cấp hoặc cần trao đổi trực tiếp về đồ án.
                        </small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <h6 class="text-warning"><i class="bi bi-person-plus-fill me-2"></i>Thêm GVHD 2</h6>
                        <small class="text-muted">
                            Có thể thêm GVHD 2 trong thời gian "{{ \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT }}"
                            để được hỗ trợ thêm.
                        </small>
                    </div>
                </div>
            </div>

            <div class="alert alert-info mt-3 mb-0">
                <small>
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Lưu ý:</strong>
                    - Chỉ có thể thêm/thay đổi GVHD trong thời gian
                    "{{ \App\Constants\MilestoneName::SUPERVISOR_ASSIGNMENT }}"
                    - GVHD 2 là tùy chọn, không bắt buộc
                    - Mỗi đồ án chỉ được gửi 1 yêu cầu thay đổi trong mỗi giai đoạn
                    - Quyết định cuối cùng thuộc về Ban quản lý đào tạo
                </small>
            </div>
        </div>
    </div>

    {{-- Change Request Modal --}}
    @include('student.change-requests.create')

    {{-- Add Supervisor 2 Modal --}}
    <div class="modal fade" id="addSupervisor2Modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Thêm giảng viên hướng dẫn phụ</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('student.supervisors.add-supervisor2.submit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Chọn giảng viên hướng dẫn phụ cho đồ án của bạn
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Chọn giảng viên <span class="text-danger">*</span></label>
                            <select class="form-select" name="supervisor_id2" required>
                                <option value="">-- Chọn giảng viên --</option>
                                @foreach($lecturers as $lecturer)
                                    @if($lecturer->id != $project->supervisor_id1)
                                        <option value="{{ $lecturer->id }}">
                                            {{ $lecturer->display_name ?? $lecturer->username }}
                                            @if($lecturer->email)
                                                ({{ $lecturer->email }})
                                            @endif
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Xác nhận thêm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection