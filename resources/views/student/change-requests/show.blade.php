@extends('layouts.student_layout')

@section('page-title', 'Chi tiết yêu cầu đổi GVHD - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h1 class="mb-1"><i class="bi bi-file-earmark-text me-2"></i>Chi tiết yêu cầu đổi GVHD</h1>
        <div class="breadcrumb-text">Thông tin yêu cầu và phản hồi</div>
    </div>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.change-requests.index') }}" class="btn btn-secondary-clean">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
</div>

<!-- Main Card -->
<div class="card-clean">
    <div class="card-header-clean d-flex align-items-center justify-content-between">
        <div>
            <div class="section-title">
                @if($changeRequest->request_type === 'change_supervisor1')
                    Yêu cầu đổi GVHD chính
                @elseif($changeRequest->request_type === 'change_supervisor2')
                    Yêu cầu đổi GVHD phụ
                @else
                    Yêu cầu thêm GVHD phụ
                @endif
            </div>
            <div class="text-muted small"><i class="bi bi-calendar me-1"></i>Ngày gửi: {{ $changeRequest->submitted_at->format('d/m/Y H:i') }}</div>
        </div>
        <span class="badge badge-simple {{ $changeRequest->status === 'pending' ? 'bg-warning' : ($changeRequest->status === 'approved' ? 'bg-success' : 'bg-danger') }}">
            @if($changeRequest->status === 'pending')
                <i class="bi bi-clock me-1"></i>Chờ xử lý
            @elseif($changeRequest->status === 'approved')
                <i class="bi bi-check-circle me-1"></i>Đã duyệt
            @else
                <i class="bi bi-x-circle me-1"></i>Từ chối
            @endif
        </span>
    </div>
    
    <div class="card-body">
        <!-- Supervisor Change Info -->
        <div class="row g-4 mb-4">
            @if($changeRequest->currentSupervisor)
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded border-start border-4 border-primary">
                        <h6 class="text-muted mb-2">GVHD hiện tại</h6>
                        <h5 class="mb-1">{{ $changeRequest->currentSupervisor->display_name ?? $changeRequest->currentSupervisor->username }}</h5>
                        @if($changeRequest->currentSupervisor->email)
                            <div class="small text-muted">
                                <i class="bi bi-envelope me-1"></i>{{ $changeRequest->currentSupervisor->email }}
                            </div>
                        @endif
                        @if($changeRequest->currentSupervisor->department)
                            <div class="small text-muted">
                                <i class="bi bi-building me-1"></i>{{ $changeRequest->currentSupervisor->department }}
                            </div>
                        @endif
                    </div>
                </div>
            @endif
            
            <div class="col-md-6">
                <div class="p-3 bg-light rounded border-start border-4 border-success">
                    <h6 class="text-muted mb-2">GVHD mong muốn</h6>
                    <h5 class="mb-1">{{ $changeRequest->requestedSupervisor->display_name ?? $changeRequest->requestedSupervisor->username }}</h5>
                    @if($changeRequest->requestedSupervisor->email)
                        <div class="small text-muted">
                            <i class="bi bi-envelope me-1"></i>{{ $changeRequest->requestedSupervisor->email }}
                        </div>
                    @endif
                    @if($changeRequest->requestedSupervisor->department)
                        <div class="small text-muted">
                            <i class="bi bi-building me-1"></i>{{ $changeRequest->requestedSupervisor->department }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Project Info -->
        <div class="mb-4">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-diagram-3 me-2"></i>Thông tin dự án
            </h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small text-muted">Tên dự án</div>
                    <div class="fw-semibold">{{ $changeRequest->project->title }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Mã dự án</div>
                    <div class="fw-semibold">{{ $changeRequest->project->code }}</div>
                </div>
            </div>
        </div>
        
        <!-- Reason -->
        <div class="mb-4">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-chat-text me-2"></i>Lý do đổi GVHD
            </h6>
            <div class="p-3 bg-light rounded border-soft text-prewrap">
                {!! nl2br(e($changeRequest->reason)) !!}
            </div>
        </div>
        
        <!-- Admin Response -->
        @if($changeRequest->admin_notes)
            <div class="mb-4">
                <h6 class="fw-bold mb-2">
                    <i class="bi bi-{{ $changeRequest->status === 'approved' ? 'check-circle' : 'x-circle' }} me-2"></i>
                    Phản hồi từ admin
                </h6>
                <div class="alert alert-{{ $changeRequest->status === 'approved' ? 'success' : 'danger' }}">
                    {!! nl2br(e($changeRequest->admin_notes)) !!}
                </div>
            </div>
        @endif
        
        <!-- Status Info -->
        @if($changeRequest->status === 'pending')
            <div class="alert alert-warning">
                <i class="bi bi-hourglass-split me-2"></i>
                <strong>Yêu cầu đang chờ admin xem xét</strong>
                <div class="mt-2">Thời gian xử lý dự kiến: 1-2 ngày làm việc. Bạn sẽ nhận thông báo khi có kết quả.</div>
            </div>
        @elseif($changeRequest->status === 'approved')
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Yêu cầu đã được phê duyệt!</strong>
                <div class="mt-2">
                    Giảng viên hướng dẫn trong dự án của bạn đã được cập nhật. 
                    <a href="{{ route('student.project') }}" class="alert-link">Xem dự án</a>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                <i class="bi bi-x-circle me-2"></i>
                <strong>Yêu cầu đã bị từ chối</strong>
                <div class="mt-2">
                    Nếu cần, bạn có thể tạo yêu cầu mới với lý do rõ ràng hơn.
                    <a href="{{ route('student.change-requests.create') }}" class="alert-link">Tạo yêu cầu mới</a>
                </div>
            </div>
        @endif
        
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <a href="{{ route('student.change-requests.index') }}" class="btn btn-secondary-clean">
                <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
            </a>
            
            @if($changeRequest->status === 'pending')
                <form method="POST" action="{{ route('student.change-requests.destroy', $changeRequest->id) }}" 
                      style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-clean"
                            onclick="return confirm('Bạn có chắc muốn hủy yêu cầu này? Hành động này không thể hoàn tác.')">
                        <i class="bi bi-trash me-2"></i>Hủy yêu cầu
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

@endsection
