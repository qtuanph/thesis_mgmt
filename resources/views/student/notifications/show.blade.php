@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết thông báo - Sinh viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<style>
    .notification-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .notification-header {
        border-radius: 15px 15px 0 0;
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
    }
    
    .notification-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
    }
    
    .notification-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #495057;
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1.5rem;
    }
    
    .meta-info {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 8px;
        padding: 1rem;
        border: 1px solid #dee2e6;
    }
    
    .read-indicator {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-envelope-open me-3"></i>CHI TIẾT THÔNG BÁO
    </h1>
    <p class="lead text-muted">Xem chi tiết nội dung thông báo từ hệ thống</p>
</div>

<!-- Auto Read Notice -->
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle me-2"></i>
    <strong>Thông báo này đã được đánh dấu "đã đọc"</strong> - Tự động khi bạn mở xem
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.notifications.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách thông báo
    </a>
</div>

<!-- Notification Card -->
<div class="card notification-card">
    <div class="card-header notification-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h4 class="card-title text-white mb-2">
                    <i class="bi bi-bell-fill me-2"></i>{{ $notification->title }}
                </h4>
                <div class="d-flex gap-2 align-items-center">
                    <span class="notification-badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }} text-white">
                        {{ ucfirst($notification->type) }}
                    </span>
                    <span class="read-indicator">
                        <i class="bi bi-check-circle-fill"></i>Đã đọc
                    </span>
                </div>
            </div>
            <div class="text-end text-white">
                <div class="small opacity-75">
                    <i class="bi bi-calendar me-1"></i>{{ $notification->created_at->format('d/m/Y H:i') }}
                </div>
                <div class="small opacity-75">
                    <i class="bi bi-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-4">
        <!-- Notification Content -->
        <div class="notification-content mb-4">
            {!! nl2br(e($notification->message)) !!}
        </div>
        
        <!-- Meta Information -->
        <div class="meta-info">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-info-circle me-2 text-primary"></i>Thông tin chi tiết
            </h6>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="small text-muted mb-1">Loại thông báo</div>
                    <div class="fw-semibold">{{ ucfirst($notification->type) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted mb-1">Ngày nhận</div>
                    <div class="fw-semibold">{{ $notification->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted mb-1">Trạng thái</div>
                    <div class="fw-semibold text-success">
                        <i class="bi bi-check-circle me-1"></i>Đã đọc
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted mb-1">ID thông báo</div>
                    <div class="fw-semibold">
                        <code>#{{ str_pad($notification->id, 6, '0', STR_PAD_LEFT) }}</code>
                    </div>
                </div>
            </div>
            
            @if($notification->related_type && $notification->related_id)
            <hr class="my-3">
            <div class="row">
                <div class="col-md-6">
                    <div class="small text-muted mb-1">Liên quan đến</div>
                    <div class="fw-semibold">{{ ucfirst($notification->related_type) }} #{{ $notification->related_id }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted mb-1">Thao tác liên quan</div>
                    <div>
                        @if($notification->related_type === 'project')
                            <a href="{{ route('student.project') }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-diagram-3 me-1"></i>Xem đồ án của tôi
                            </a>
                        @elseif($notification->related_type === 'submission')
                            <a href="{{ route('student.submissions.index') }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="bi bi-file-earmark me-1"></i>Xem bài nộp
                            </a>
                        @elseif($notification->related_type === 'batch')
                            <a href="{{ route('student.batches.index') }}" 
                               class="btn btn-outline-info btn-sm">
                                <i class="bi bi-calendar-event me-1"></i>Xem thông tin đợt
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <div>
                <a href="{{ route('student.notifications.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                </a>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('student.notifications.destroy', $notification->id) }}" 
                      style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" 
                            onclick="return confirm('Bạn có chắc muốn xóa thông báo này?')">
                        <i class="bi bi-trash me-1"></i>Xóa thông báo
                    </button>
                </form>
                
                <a href="{{ route('student.notifications.index') }}" class="btn btn-primary">
                    <i class="bi bi-bell me-1"></i>Xem tất cả thông báo
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Help Section -->
<div class="alert alert-info mt-4">
    <i class="bi bi-lightbulb me-2"></i>
    <strong>Mẹo:</strong> Khi bạn click vào thông báo bất kỳ, hệ thống sẽ tự động đánh dấu là "đã đọc". 
    Bạn không cần nhấn thêm nút nào cả! Rất tiện lợi phải không? 😊
</div>

@endsection
