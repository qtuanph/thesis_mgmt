@extends('layouts.student_layout')

@section('page-title', 'Thông báo')
@section('nav-notifications', 'active')

@section('dashboard-content')

<style>
    .notification-row:hover {
        background-color: rgba(var(--bs-primary-rgb), 0.05);
    }
    .notification-unread {
        background-color: rgba(var(--bs-warning-rgb), 0.1);
        border-left: 4px solid var(--bs-warning);
    }
    .notification-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
</style>

<!-- Page header -->
<div class="page-header mb-4">
    <h1>
        <i class="bi bi-bell-fill me-2 text-brand"></i>Thông báo của tôi
    </h1>
    <div class="breadcrumb-text">Quản lý và theo dõi tất cả thông báo từ hệ thống</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-clean border-start border-5 border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Tổng số thông báo</h6>
                        <h3 class="mb-0 fw-bold text-primary">{{ $stats['total'] ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-envelope-fill text-primary" style="font-size: 2.5rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean border-start border-5 border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Chưa đọc</h6>
                        <h3 class="mb-0 fw-bold text-warning">{{ $stats['unread'] ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-envelope-open text-warning" style="font-size: 2.5rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean border-start border-5 border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Đã đọc</h6>
                        <h3 class="mb-0 fw-bold text-success">{{ $stats['read'] ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-envelope-check text-success" style="font-size: 2.5rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters & Actions -->
<div class="card-clean mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('student.notifications.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" placeholder="Tìm theo tiêu đề..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Đã đọc</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Loại</label>
                <select name="type" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="success" {{ request('type') === 'success' ? 'selected' : '' }}>Thành công</option>
                    <option value="info" {{ request('type') === 'info' ? 'selected' : '' }}>Thông tin</option>
                    <option value="warning" {{ request('type') === 'warning' ? 'selected' : '' }}>Cảnh báo</option>
                    <option value="error" {{ request('type') === 'error' ? 'selected' : '' }}>Lỗi</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary-clean">
                    <i class="bi bi-funnel me-1"></i>Lọc
                </button>
                <a href="{{ route('student.notifications.index') }}" class="btn btn-secondary-clean">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                @if($stats['unread'] > 0)
                    <form method="POST" action="{{ route('student.notifications.mark-all-read') }}" class="w-100">
                        @csrf
                        <button type="submit" class="btn btn-success-clean w-100">
                            <i class="bi bi-check-all me-1"></i>Đọc tất cả
                        </button>
                    </form>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Notifications List -->
<div class="card-clean">
    <div class="card-header-clean d-flex justify-content-between align-items-center">
        <div class="section-title">
            <i class="bi bi-list-ul me-2"></i>Danh sách thông báo
            @if($notifications->total() > 0)
                <span class="badge bg-primary ms-2">{{ $notifications->total() }}</span>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        @if($notifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;"></th>
                            <th>Nội dung</th>
                            <th style="width: 120px;">Loại</th>
                            <th style="width: 150px;">Thời gian</th>
                            <th style="width: 140px;" class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $notification)
                            <tr class="notification-row {{ !$notification->is_read ? 'notification-unread' : '' }}">
                                <td class="text-center">
                                    @if(!$notification->is_read)
                                        <div class="notification-dot bg-warning" title="Chưa đọc"></div>
                                    @else
                                        <i class="bi bi-check-circle-fill text-success" title="Đã đọc"></i>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-start">
                                        <div class="me-3">
                                            @php
                                                $iconMap = [
                                                    'success' => 'bi-check-circle-fill text-success',
                                                    'error' => 'bi-x-circle-fill text-danger',
                                                    'warning' => 'bi-exclamation-triangle-fill text-warning',
                                                    'info' => 'bi-info-circle-fill text-info'
                                                ];
                                                $icon = $iconMap[$notification->type] ?? 'bi-bell-fill text-primary';
                                            @endphp
                                            <i class="bi {{ $icon }}" style="font-size: 1.5rem;"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold {{ !$notification->is_read ? 'text-dark' : 'text-muted' }}">
                                                {{ $notification->title }}
                                            </div>
                                            <small class="text-muted d-block mt-1">
                                                {{ Str::limit($notification->message, 80) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $badgeMap = [
                                            'success' => 'success',
                                            'error' => 'danger',
                                            'warning' => 'warning',
                                            'info' => 'info'
                                        ];
                                        $badgeClass = $badgeMap[$notification->type] ?? 'primary';
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ ucfirst($notification->type) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="d-block">{{ $notification->created_at->format('d/m/Y') }}</small>
                                    <small class="text-muted">{{ $notification->created_at->format('H:i') }}</small>
                                    <small class="d-block text-muted fst-italic">{{ $notification->created_at->diffForHumans() }}</small>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('student.notifications.show', $notification->id) }}" 
                                           class="btn btn-sm btn-primary-clean" 
                                           title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <form method="POST" action="{{ route('student.notifications.destroy', $notification->id) }}" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger-clean" 
                                                    title="Xóa"
                                                    onclick="return confirm('Bạn có chắc muốn xóa thông báo này?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-3 border-top">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Không tìm thấy thông báo</h5>
                <p class="text-muted">
                    @if(request('search') || request('status') || request('type'))
                        Không có thông báo nào phù hợp với bộ lọc. 
                        <a href="{{ route('student.notifications.index') }}">Xóa bộ lọc</a>
                    @else
                        Bạn chưa có thông báo nào từ hệ thống.
                    @endif
                </p>
                <a href="{{ route('student.dashboard') }}" class="btn btn-primary-clean mt-3">
                    <i class="bi bi-house me-1"></i>Về Dashboard
                </a>
            </div>
        @endif
    </div>
</div>

@endsection