@extends('layouts.lecturer_layout')

@section('page-title', 'Chi tiết thông báo - Giảng viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1>
        <i class="bi bi-eye-fill me-2 text-brand"></i>Chi tiết thông báo
    </h1>
    <div class="breadcrumb-text">Xem thông tin chi tiết thông báo</div>
</div>

<div class="row">
    <div class="col">
        <div class="card-clean">
            <div class="card-header-clean d-flex justify-content-between align-items-center">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin thông báo</div>
                <span class="badge-simple">ID: #{{ str_pad($notification->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="card-body">
                <!-- Status Badge -->
                <div class="mb-3">
                    @if($notification->is_read)
                        <span class="badge-simple">
                            <i class="bi bi-check-circle me-1"></i>Đã đọc
                        </span>
                    @else
                        <span class="badge-simple">
                            <i class="bi bi-clock me-1"></i>Chưa đọc
                        </span>
                    @endif
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted mb-2">Tiêu đề</label>
                    <div class="p-2 bg-light rounded border">
                        <h6 class="mb-0">{{ $notification->title }}</h6>
                    </div>
                </div>

                <!-- Message -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted mb-2">Nội dung</label>
                    <div class="p-2 bg-light rounded border">
                        <p class="mb-0 text-prewrap" style="font-size: 0.9375rem;">{{ $notification->message }}</p>
                    </div>
                </div>

                <!-- Details Row -->
                <div class="row g-3 mb-3">
                    <!-- Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted mb-2">Loại thông báo</label>
                        <div class="p-2 bg-light rounded border">
                            <span class="badge-simple">{{ ucfirst($notification->type) }}</span>
                        </div>
                    </div>

                    <!-- Created Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted mb-2">Thời gian tạo</label>
                        <div class="p-2 bg-light rounded border">
                            <div style="font-size: 0.9375rem;">
                                <i class="bi bi-calendar me-2"></i>
                                {{ $notification->created_at->format('d/m/Y H:i:s') }}
                            </div>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>

                <!-- Related Info -->
                @if($notification->related_type && $notification->related_id)
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted mb-2">Liên quan đến</label>
                        <div class="p-2 bg-light rounded border">
                            <span style="font-size: 0.9375rem;">
                                <i class="bi bi-link me-2"></i>
                                <strong>{{ $notification->related_type }}</strong> 
                                <span class="text-muted">(ID: {{ $notification->related_id }})</span>
                            </span>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex gap-2 justify-content-between mt-4">
                    <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-secondary-clean">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                    
                    <div class="d-flex gap-2">
                        @if(!$notification->is_read)
                            <button onclick="markAsRead({{ $notification->id }})" class="btn btn-primary-clean">
                                <i class="bi bi-check-circle me-2"></i>Đánh dấu đã đọc
                            </button>
                        @endif
                        
                        <form method="POST" action="{{ route('lecturer.notifications.destroy', $notification->id) }}" 
                              style="display: inline;" onsubmit="return confirm('Chắc chắn xóa thông báo này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-clean">
                                <i class="bi bi-trash me-2"></i>Xóa
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/lecturer/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Lỗi đánh dấu thông báo: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra!');
    });
}
</script>

@endsection