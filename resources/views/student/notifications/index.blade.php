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
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nội dung</th>
                            <th>Loại</th>
                            <th>Tình trạng</th>
                            <th>Thời gian</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $notification)
                            <tr class="{{ !$notification->is_read ? 'table-warning' : '' }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if(!$notification->is_read)
                                            <div class="bg-warning rounded-circle me-2" style="width: 8px; height: 8px;"></div>
                                        @else
                                            <div class="bg-success rounded-circle me-2" style="width: 8px; height: 8px;"></div>
                                        @endif
                                        <div>
                                            <div class="fw-bold {{ !$notification->is_read ? 'text-dark' : 'text-muted' }}">
                                                {{ $notification->title }}
                                            </div>
                                            <small class="text-muted">
                                                {{ Str::limit($notification->message, 60) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }}">
                                        {{ ucfirst($notification->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if($notification->is_read)
                                        <span class="badge bg-success">Đã đọc</span>
                                    @else
                                        <span class="badge bg-warning">Chưa đọc</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $notification->created_at->format('d/m/Y H:i') }}
                                    <br><small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- FIX: XÓA BUTTON MARK AS READ VÌ ĐÃ AUTO -->
                                        <a href="{{ route('student.notifications.show', $notification->id) }}" 
                                           class="btn btn-outline-primary btn-sm" 
                                           title="Xem chi tiết (tự động đánh dấu đã đọc)">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        <form method="POST" action="{{ route('student.notifications.destroy', $notification->id) }}" 
                                              style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    title="Xóa thông báo"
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

@endsection