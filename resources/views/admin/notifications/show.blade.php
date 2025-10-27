@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết thông báo - Admin')
@section('nav-notifications', 'active')

@section('dashboard-content')

<style>
    .notification-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .notification-header {
        border-radius: 15px 15px 0 0;
        background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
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
    }
    
    .user-info-card {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 12px;
        border: 1px solid #dee2e6;
    }
    
    .meta-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-bell-fill me-3"></i>CHI TIẾT THÔNG BÁO
    </h1>
    <p class="lead text-muted">Xem chi tiết nội dung thông báo hệ thống</p>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
</div>

<!-- Notification Card -->
<div class="card notification-card">
    <div class="card-header notification-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h4 class="card-title text-white mb-2">
                    <i class="bi bi-envelope-open me-2"></i>{{ $notification->title }}
                </h4>
                <div class="d-flex gap-2 align-items-center">
                    <span class="notification-badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' || $notification->type === 'danger' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }} text-white">
                        {{ ucfirst($notification->type) }}
                    </span>
                    <span class="badge bg-white text-dark">
                        <i class="bi bi-check-circle me-1"></i>Đã đọc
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
        
        <!-- User Info -->
        @if($notification->user)
        <div class="user-info-card p-3 mb-4">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-person-circle me-2 text-danger"></i>Thông tin người nhận
            </h6>
            <div class="row">
                <div class="col-md-6">
                    <strong>Tên:</strong> {{ $notification->user->display_name ?? $notification->user->username }}
                </div>
                <div class="col-md-6">
                    <strong>Username:</strong> {{ $notification->user->username }}
                </div>
                @if($notification->user->email)
                <div class="col-md-6 mt-2">
                    <strong>Email:</strong> {{ $notification->user->email }}
                </div>
                @endif
                <div class="col-md-6 mt-2">
                    <strong>Vai trò:</strong> 
                    <span class="badge bg-primary">{{ $notification->user->roles()->first()?->name ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Meta Information -->
        <div class="meta-info">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="small text-muted mb-1">Loại thông báo</div>
                    <div class="fw-semibold">{{ ucfirst($notification->type) }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted mb-1">Ngày tạo</div>
                    <div class="fw-semibold">{{ $notification->created_at->format('d/m/Y H:i:s') }}</div>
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
                    <div class="small text-muted mb-1">Thao tác</div>
                    <div>
                        @if($notification->related_type === 'project')
                            <a href="{{ route('admin.projects.show', $notification->related_id) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem dự án
                            </a>
                        @elseif($notification->related_type === 'submission')
                            <a href="{{ route('admin.submissions.show', $notification->related_id) }}" 
                               class="btn btn-outline-success btn-sm">
                                <i class="bi bi-file-earmark me-1"></i>Xem bài nộp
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
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                </a>
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}" 
                      style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" 
                            onclick="return confirm('Bạn có chắc muốn xóa thông báo này?')">
                        <i class="bi bi-trash me-1"></i>Xóa thông báo
                    </button>
                </form>
                
                @if($notification->user)
                <a href="{{ route('admin.notifications.create') }}?user_id={{ $notification->user->id }}" 
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-reply me-1"></i>Gửi thông báo mới
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- System Note -->
<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Lưu ý:</strong> Thông báo này đã được tự động đánh dấu là "đã đọc" khi bạn mở xem. 
    Người nhận sẽ thấy thông báo đã được đọc trong danh sách của họ.
</div>

@endsection
