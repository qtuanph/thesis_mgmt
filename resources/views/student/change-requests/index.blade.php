@extends('layouts.student_dashboard')

@section('page-title', 'Yêu cầu đổi GVHD - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<style>
    .request-card {
        border: none;
        border-radius: 15px;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }
    
    .request-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .status-pending { background: #fff3cd; color: #856404; }
    .status-approved { background: #d4edda; color: #155724; }
    .status-rejected { background: #f8d7da; color: #721c24; }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-arrow-left-right me-3"></i>YÊU CẦU ĐỔI GVHD
    </h1>
    <p class="lead text-muted">Quản lý các yêu cầu thay đổi giảng viên hướng dẫn</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Action Buttons -->
<div class="mb-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('student.supervisors.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Quay lại thông tin GVHD
    </a>
    
    @if(!$user->changeRequests()->where('status', 'pending')->exists())
        <a href="{{ route('student.change-requests.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Tạo yêu cầu mới
        </a>
    @else
        <button class="btn btn-secondary" disabled>
            <i class="bi bi-hourglass-split me-2"></i>Đang có yêu cầu chờ xử lý
        </button>
    @endif
</div>

<!-- Requests List -->
@if($changeRequests->count() > 0)
    <div class="row">
        @foreach($changeRequests as $request)
            <div class="col-12">
                <div class="card request-card shadow-sm">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <!-- Request Info -->
                            <div class="col-lg-7">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold text-primary mb-2">
                                            @if($request->request_type === 'change_supervisor1')
                                                Đổi GVHD chính
                                            @elseif($request->request_type === 'change_supervisor2')
                                                Đổi GVHD phụ
                                            @else
                                                Thêm GVHD phụ
                                            @endif
                                        </h5>
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar me-1"></i>Ngày gửi: {{ $request->submitted_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                    <span class="status-badge status-{{ $request->status }}">
                                        @if($request->status === 'pending')
                                            <i class="bi bi-clock me-1"></i>Chờ xử lý
                                        @elseif($request->status === 'approved')
                                            <i class="bi bi-check-circle me-1"></i>Đã duyệt
                                        @else
                                            <i class="bi bi-x-circle me-1"></i>Từ chối
                                        @endif
                                    </span>
                                </div>
                                
                                <!-- Supervisor Change Info -->
                                <div class="row g-3">
                                    @if($request->currentSupervisor)
                                        <div class="col-md-6">
                                            <div class="small text-muted mb-1">GVHD hiện tại:</div>
                                            <div class="fw-semibold">
                                                {{ $request->currentSupervisor->display_name ?? $request->currentSupervisor->username }}
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="col-md-6">
                                        <div class="small text-muted mb-1">GVHD mong muốn:</div>
                                        <div class="fw-semibold text-success">
                                            {{ $request->requestedSupervisor->display_name ?? $request->requestedSupervisor->username }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Reason Preview -->
                                <div class="mt-3">
                                    <div class="small text-muted mb-1">Lý do:</div>
                                    <p class="mb-0 text-muted">{{ Str::limit($request->reason, 100) }}</p>
                                </div>
                            </div>
                            
                            <!-- Actions & Status -->
                            <div class="col-lg-5 text-end">
                                @if($request->status === 'pending')
                                    <div class="alert alert-warning mb-3">
                                        <i class="bi bi-info-circle me-2"></i>
                                        <strong>Đang chờ admin xem xét</strong>
                                        <div class="small mt-1">Vui lòng đợi kết quả phê duyệt</div>
                                    </div>
                                @elseif($request->status === 'approved')
                                    <div class="alert alert-success mb-3">
                                        <i class="bi bi-check-circle me-2"></i>
                                        <strong>Đã được phê duyệt</strong>
                                        <div class="small mt-1">GVHD đã được cập nhật trong dự án của bạn</div>
                                    </div>
                                @else
                                    <div class="alert alert-danger mb-3">
                                        <i class="bi bi-x-circle me-2"></i>
                                        <strong>Yêu cầu bị từ chối</strong>
                                        @if($request->admin_notes)
                                            <div class="small mt-1">{{ Str::limit($request->admin_notes, 80) }}</div>
                                        @endif
                                    </div>
                                @endif
                                
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('student.change-requests.show', $request->id) }}" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>Chi tiết
                                    </a>
                                    
                                    @if($request->status === 'pending')
                                        <form method="POST" action="{{ route('student.change-requests.destroy', $request->id) }}" 
                                              style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    onclick="return confirm('Bạn có chắc muốn hủy yêu cầu này?')">
                                                <i class="bi bi-trash me-1"></i>Hủy yêu cầu
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <!-- Empty State -->
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">Chưa có yêu cầu nào</h4>
            <p class="text-muted mb-4">Bạn chưa từng gửi yêu cầu đổi giảng viên hướng dẫn</p>
            
            @if($user->projects && $user->projects->supervisor_id1)
                <a href="{{ route('student.change-requests.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Tạo yêu cầu đổi GVHD
                </a>
            @else
                <div class="alert alert-info mt-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Bạn cần có giảng viên hướng dẫn trước khi có thể gửi yêu cầu thay đổi
                </div>
            @endif
        </div>
    </div>
@endif

<!-- Help Section -->
<div class="card border-0 shadow-sm mt-4" style="border-radius: 15px;">
    <div class="card-header bg-info bg-opacity-10">
        <h6 class="text-info mb-0">
            <i class="bi bi-question-circle me-2"></i>Hướng dẫn
        </h6>
    </div>
    <div class="card-body">
        <ul class="mb-0">
            <li><strong>Thời điểm gửi yêu cầu:</strong> Chỉ được gửi trong giai đoạn milestone "Chọn GVHD"</li>
            <li><strong>Điều kiện:</strong> Phải đã có GVHD hiện tại trong dự án</li>
            <li><strong>Lý do hợp lệ:</strong> Cần nêu rõ lý do chính đáng (ít nhất 20 ký tự)</li>
            <li><strong>Chờ phê duyệt:</strong> Admin sẽ xem xét và phản hồi trong vòng 1-2 ngày</li>
            <li><strong>Kết quả:</strong> Nếu được duyệt, GVHD trong dự án sẽ tự động cập nhật</li>
        </ul>
    </div>
</div>

@endsection
