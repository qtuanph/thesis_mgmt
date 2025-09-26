@extends('layouts.lecturer_dashboard')

@section('page-title', 'Chi tiết thông báo - Giảng viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-eye-fill me-3"></i>CHI TIẾT THÔNG BÁO
    </h1>
    <p class="lead text-muted">Xem thông tin chi tiết thông báo</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-white mb-0">
                        <i class="bi bi-info-circle me-2"></i>Thông tin thông báo
                    </h5>
                    <span class="badge bg-white text-dark">
                        ID: #{{ str_pad($notification->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <!-- Status Badge -->
                <div class="text-center mb-4">
                    @if($notification->is_read)
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="bi bi-check-circle me-2"></i>ĐÃ ĐỌC
                        </span>
                    @else
                        <span class="badge bg-warning fs-6 px-3 py-2">
                            <i class="bi bi-clock me-2"></i>CHƯA ĐỌC
                        </span>
                    @endif
                </div>

                <!-- Title -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted">TIÊU ĐỀ</label>
                    <div class="p-3 bg-light rounded-3 border">
                        <h4 class="mb-0">{{ $notification->title }}</h4>
                    </div>
                </div>

                <!-- Message -->
                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted">NỘI DUNG</label>
                    <div class="p-3 bg-light rounded-3 border">
                        <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $notification->message }}</p>
                    </div>
                </div>

                <!-- Details Row -->
                <div class="row g-3 mb-4">
                    <!-- Type -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">LOẠI THÔNG BÁO</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }} fs-6">
                                {{ ucfirst($notification->type) }}
                            </span>
                        </div>
                    </div>

                    <!-- Created Date -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">THỜI GIAN TẠO</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-calendar me-2"></i>
                            {{ $notification->created_at->format('d/m/Y H:i:s') }}
                            <br>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>

                <!-- Related Info -->
                @if($notification->related_type && $notification->related_id)
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-muted">LIÊN QUAN ĐẾN</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-link me-2"></i>
                            <strong>{{ $notification->related_type }}</strong> 
                            <span class="text-muted">(ID: {{ $notification->related_id }})</span>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="d-flex gap-2 justify-content-between">
                    <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-secondary btn-lg">
                        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                    </a>
                    
                    <div class="d-flex gap-2">
                        @if(!$notification->is_read)
                            <button onclick="markAsRead({{ $notification->id }})" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Đánh dấu đã đọc
                            </button>
                        @endif
                        
                        <form method="POST" action="{{ route('lecturer.notifications.destroy', $notification->id) }}" 
                              style="display: inline;" onsubmit="return confirm('Chắc chắn xóa thông báo này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-lg">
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
