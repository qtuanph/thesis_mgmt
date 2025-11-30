@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết thông báo - Admin')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Chi tiết thông báo</h1>
            <div class="breadcrumb-text">Quản trị / Thông báo / Chi tiết</div>
        </div>
        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary-clean">Quay lại</a>
    </div>
    <div class="mt-3 text-muted fs-0875">Xem chi tiết nội dung thông báo hệ thống</div>
</div>

<!-- Notification Card -->
<div class="card-clean">
    <div class="card-header-clean">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="section-title"><i class="bi bi-envelope-open me-2"></i>{{ $notification->title }}</div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' || $notification->type === 'danger' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }}">
                        {{ ucfirst($notification->type) }}
                    </span>
                    <span class="badge bg-secondary-subtle text-secondary">
                        <i class="bi bi-check-circle me-1"></i>Đã đọc
                    </span>
                </div>
            </div>
            <div class="text-end">
                <div class="small text-muted">
                    <i class="bi bi-calendar me-1"></i>{{ $notification->created_at->format('d/m/Y H:i') }}
                </div>
                <div class="small text-muted">
                    <i class="bi bi-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Notification Content -->
        <div class="mb-4">
            <div class="text-prewrap">
            {!! nl2br(e($notification->message)) !!}
            </div>
        </div>
        
        <!-- User Info -->
        @if($notification->user)
    <div class="border-soft rounded-2 p-3 mb-4">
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
    <div class="border-soft rounded-2 p-3">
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
                               class="btn btn-secondary-clean btn-sm">
                                <i class="bi bi-eye me-1"></i>Xem dự án
                            </a>
                        @elseif($notification->related_type === 'submission')
                            <a href="{{ route('admin.submissions.show', $notification->related_id) }}" 
                               class="btn btn-secondary-clean btn-sm">
                                <i class="bi bi-file-earmark me-1"></i>Xem bài nộp
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Action Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top-soft">
            <div>
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary-clean btn-sm">
                    <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                </a>
            </div>
            <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}" 
                class="d-inline-block">
                    @csrf
                    @method('DELETE')
            <button type="submit" class="btn btn-danger-clean btn-sm" 
                            onclick="return confirm('Bạn có chắc muốn xóa thông báo này?')">
                        <i class="bi bi-trash me-1"></i>Xóa thông báo
                    </button>
                </form>
                
                @if($notification->user)
                <a href="{{ route('admin.notifications.create') }}?user_id={{ $notification->user->id }}" 
                   class="btn btn-primary-clean btn-sm">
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
