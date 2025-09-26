@extends('layouts.lecturer_dashboard')

@section('page-title', 'Quản lý Thông báo - Giảng viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-bell-fill me-3"></i>THÔNG BÁO CỦA TÔI
    </h1>
    <p class="lead text-muted">Quản lý và theo dõi tất cả thông báo từ hệ thống</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="bi bi-bell"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['total']) }}</h3>
                <p class="text-muted mb-0">Tổng thông báo</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="bi bi-bell-slash"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['unread']) }}</h3>
                <p class="text-muted mb-0">Chưa đọc</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['read']) }}</h3>
                <p class="text-muted mb-0">Đã đọc</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Actions -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-funnel me-2"></i>Bộ lọc và Thao tác
        </h5>
    </div>
    <div class="card-body p-4">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Đã đọc</option>
                </select>
            </div>
            <div class="col-md-4">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả loại</option>
                    <option value="info" {{ request('type') === 'info' ? 'selected' : '' }}>Thông tin</option>
                    <option value="success" {{ request('type') === 'success' ? 'selected' : '' }}>Thành công</option>
                    <option value="warning" {{ request('type') === 'warning' ? 'selected' : '' }}>Cảnh báo</option>
                    <option value="error" {{ request('type') === 'error' ? 'selected' : '' }}>Lỗi</option>
                    <option value="system" {{ request('type') === 'system' ? 'selected' : '' }}>Hệ thống</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm kiếm..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>

        <!-- Action Buttons -->
        <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-success" onclick="markAllAsRead()">
                <i class="bi bi-check-all me-1"></i>Đánh dấu tất cả đã đọc
            </button>
            <button type="button" class="btn btn-warning" onclick="bulkMarkAsRead()" id="markReadBtn" disabled>
                <i class="bi bi-check-circle me-1"></i>Đánh dấu đã đọc
            </button>
            <button type="button" class="btn btn-danger" onclick="bulkDelete()" id="deleteBtn" disabled>
                <i class="bi bi-trash me-1"></i>Xóa được chọn
            </button>
            <button type="button" class="btn btn-outline-danger" onclick="deleteAllConfirm()">
                <i class="bi bi-trash3 me-1"></i>Xóa tất cả
            </button>
        </div>
    </div>
</div>

<!-- Notifications Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list-ul me-2"></i>Danh sách thông báo ({{ $notifications->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($notifications->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="3%">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                            <th width="5%">Trạng thái</th>
                            <th width="30%">Tiêu đề</th>
                            <th width="35%">Nội dung</th>
                            <th width="12%">Loại</th>
                            <th width="10%">Thời gian</th>
                            <th width="5%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $notification)
                            <tr class="{{ !$notification->is_read ? 'table-warning' : '' }}">
                                <td>
                                    <input type="checkbox" class="form-check-input notification-checkbox" 
                                           value="{{ $notification->id }}">
                                </td>
                                <td class="text-center">
                                    @if($notification->is_read)
                                        <i class="bi bi-check-circle-fill text-success" title="Đã đọc"></i>
                                    @else
                                        <i class="bi bi-circle text-warning" title="Chưa đọc"></i>
                                    @endif
                                </td>
                                <td>
                                    <strong class="{{ !$notification->is_read ? 'text-primary' : '' }}">
                                        {{ Str::limit($notification->title, 50) }}
                                    </strong>
                                    @if(!$notification->is_read)
                                        <span class="badge bg-primary ms-1">Mới</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ Str::limit($notification->message, 80) }}
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $notification->type === 'success' ? 'success' : ($notification->type === 'error' ? 'danger' : ($notification->type === 'warning' ? 'warning' : 'info')) }}">
                                        {{ ucfirst($notification->type) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $notification->created_at->format('d/m/Y H:i') }}
                                        <br>
                                        <em>{{ $notification->created_at->diffForHumans() }}</em>
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('lecturer.notifications.show', $notification->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form method="POST" action="{{ route('lecturer.notifications.destroy', $notification->id) }}" 
                                              style="display: inline;" onsubmit="return confirm('Chắc chắn xóa thông báo này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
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
            <div class="d-flex justify-content-between align-items-center p-3">
                <div class="text-muted">
                    Hiển thị {{ $notifications->firstItem() }} - {{ $notifications->lastItem() }} 
                    trong tổng số {{ $notifications->total() }} thông báo
                </div>
                {{ $notifications->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Không có thông báo nào</h5>
                <p class="text-muted">Bạn chưa có thông báo nào trong hệ thống</p>
                <a href="{{ route('lecturer.dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-house me-1"></i>Về Dashboard
                </a>
            </div>
        @endif
    </div>
</div>

<script>
// Checkbox selection handling
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.notification-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateActionButtons();
});

document.querySelectorAll('.notification-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateActionButtons);
});

function updateActionButtons() {
    const checkedBoxes = document.querySelectorAll('.notification-checkbox:checked');
    const hasSelection = checkedBoxes.length > 0;
    
    document.getElementById('markReadBtn').disabled = !hasSelection;
    document.getElementById('deleteBtn').disabled = !hasSelection;
}

// Mark all as read
function markAllAsRead() {
    if (!confirm('Đánh dấu tất cả thông báo đã đọc?')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("lecturer.notifications.mark-all-read") }}';
    
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = '_token';
    csrfField.value = '{{ csrf_token() }}';
    form.appendChild(csrfField);
    
    document.body.appendChild(form);
    form.submit();
}

// Bulk mark as read
function bulkMarkAsRead() {
    const checkedBoxes = document.querySelectorAll('.notification-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Vui lòng chọn ít nhất một thông báo!');
        return;
    }
    
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("lecturer.notifications.mark-multiple-read") }}';
    
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = '_token';
    csrfField.value = '{{ csrf_token() }}';
    form.appendChild(csrfField);
    
    ids.forEach(id => {
        const idField = document.createElement('input');
        idField.type = 'hidden';
        idField.name = 'notification_ids[]';
        idField.value = id;
        form.appendChild(idField);
    });
    
    document.body.appendChild(form);
    form.submit();
}

// Bulk delete
function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.notification-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Vui lòng chọn ít nhất một thông báo!');
        return;
    }
    
    if (!confirm(`Chắc chắn xóa ${checkedBoxes.length} thông báo được chọn?`)) return;
    
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("lecturer.notifications.destroy-multiple") }}';
    
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = '_token';
    csrfField.value = '{{ csrf_token() }}';
    form.appendChild(csrfField);
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';
    form.appendChild(methodField);
    
    ids.forEach(id => {
        const idField = document.createElement('input');
        idField.type = 'hidden';
        idField.name = 'notification_ids[]';
        idField.value = id;
        form.appendChild(idField);
    });
    
    document.body.appendChild(form);
    form.submit();
}

// Delete all
function deleteAllConfirm() {
    if (!confirm('⚠️ CẢNH BÁO: Bạn có chắc chắn muốn xóa TẤT CẢ thông báo? Hành động này không thể hoàn tác!')) return;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("lecturer.notifications.destroy-all") }}';
    
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = '_token';
    csrfField.value = '{{ csrf_token() }}';
    form.appendChild(csrfField);
    
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';
    form.appendChild(methodField);
    
    document.body.appendChild(form);
    form.submit();
}
</script>

@endsection
