@extends('layouts.student_dashboard')

@section('page-title', 'Thông báo - Sinh viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <!-- FIX: PROPER TITLE RENDERING -->
    <h1 class="display-6 fw-bold" style="color: #003087; font-family: inherit;">
        <i class="bi bi-bell-fill me-3"></i>Thông báo
    </h1>
    <p class="lead text-muted">Xem tất cả thông báo từ hệ thống</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Notifications List -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="bi bi-list me-2"></i>Danh sách thông báo
            </h5>
            @if(Auth::user()->notifications()->where('is_read', false)->count() > 0)
                <form method="POST" action="{{ route('student.notifications.mark-all-read') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">
                        <i class="bi bi-check-all me-1"></i>Đọc tất cả
                    </button>
                </form>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        @php
            $notifications = Auth::user()->notifications()->orderBy('created_at', 'desc')->paginate(10);
        @endphp
        
        @if($notifications->count() > 0)
            @foreach($notifications as $notification)
                <div class="notification-item border-bottom p-4 {{ !$notification->is_read ? 'bg-light' : '' }}">
                    <div class="d-flex">
                        <div class="me-3">
                            @switch($notification->type)
                                @case('success')
                                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                    @break
                                @case('warning')
                                    <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
                                    @break
                                @case('error')
                                    <i class="bi bi-x-circle-fill text-danger fs-4"></i>
                                    @break
                                @default
                                    <i class="bi bi-info-circle-fill text-info fs-4"></i>
                            @endswitch
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-2 {{ !$notification->is_read ? 'text-primary' : '' }}">
                                {{ $notification->title }}
                                @if(!$notification->is_read)
                                    <span class="badge bg-warning ms-2">Mới</span>
                                @endif
                            </h6>
                            <p class="text-muted mb-2">{{ $notification->message }}</p>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $notification->created_at->format('d/m/Y H:i') }}
                                ({{ $notification->created_at->diffForHumans() }})
                            </small>
                        </div>
                        <div class="ms-3">
                            @if(!$notification->is_read)
                                <button class="btn btn-sm btn-outline-success" 
                                        onclick="markAsRead({{ $notification->id }})" title="Đánh dấu đã đọc">
                                    <i class="bi bi-check"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="p-3">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Không có thông báo</h5>
                <p class="text-muted">Bạn chưa có thông báo nào từ hệ thống</p>
            </div>
        @endif
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/student/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}
</script>

@endsection