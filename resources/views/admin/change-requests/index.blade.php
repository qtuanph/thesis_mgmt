@extends('layouts.admin_dashboard')

@section('page-title', 'Yêu cầu đổi GVHD - Admin')
@section('nav-change-requests', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-arrow-left-right me-3"></i>QUẢN LÝ YÊU CẦU ĐỔI GVHD
    </h1>
    <p class="lead text-muted">Xét duyệt các yêu cầu thay đổi giảng viên hướng dẫn từ sinh viên</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-list-ul text-primary fs-1 mb-2"></i>
                <h4 class="fw-bold text-primary">{{ $stats['total'] }}</h4>
                <small class="text-muted">Tổng yêu cầu</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-hourglass-split text-warning fs-1 mb-2"></i>
                <h4 class="fw-bold text-warning">{{ $stats['pending'] }}</h4>
                <small class="text-muted">Chờ xét duyệt</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-check-circle text-success fs-1 mb-2"></i>
                <h4 class="fw-bold text-success">{{ $stats['approved'] }}</h4>
                <small class="text-muted">Đã phê duyệt</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-x-circle text-danger fs-1 mb-2"></i>
                <h4 class="fw-bold text-danger">{{ $stats['rejected'] }}</h4>
                <small class="text-muted">Đã từ chối</small>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-funnel me-2"></i>Lọc và tìm kiếm
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.change-requests.index') }}" class="mb-3">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            Chờ xét duyệt ({{ $stats['pending'] }})
                        </option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                            Đã phê duyệt ({{ $stats['approved'] }})
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                            Đã từ chối ({{ $stats['rejected'] }})
                        </option>
                    </select>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm kiếm theo tên sinh viên hoặc mã dự án..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.change-requests.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <!-- Bulk Actions -->
        <div id="bulkActionsPanel" class="d-none">
            <div class="alert alert-info">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <strong>Đã chọn <span id="selectedCount">0</span> yêu cầu</strong>
                    </div>
                    <div class="col-md-4 text-end">
                        <button onclick="bulkApprove()" class="btn btn-success btn-sm me-2">
                            <i class="bi bi-check-all me-1"></i>Phê duyệt tất cả
                        </button>
                        <button onclick="clearSelection()" class="btn btn-secondary btn-sm">
                            <i class="bi bi-x me-1"></i>Hủy chọn
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Requests List -->
@if($changeRequests->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="card-title text-white mb-0">
                        <i class="bi bi-list me-2"></i>Danh sách yêu cầu ({{ $changeRequests->total() }})
                    </h5>
                </div>
                <div class="col-md-6 text-end">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                        <label class="form-check-label text-white" for="selectAll">Chọn tất cả</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%"></th>
                            <th width="15%">Sinh viên</th>
                            <th width="20%">Dự án</th>
                            <th width="15%">Loại GVHD</th>
                            <th width="15%">GVHD cũ → mới</th>
                            <th width="10%">Ngày yêu cầu</th>
                            <th width="10%">Trạng thái</th>
                            <th width="10%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($changeRequests as $request)
                            <tr>
                                <td class="text-center">
                                    @if($request->status === 'pending')
                                        <input type="checkbox" class="form-check-input request-checkbox" 
                                               value="{{ $request->id }}" onchange="updateBulkActions()">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $request->student->display_name ?? $request->student->username }}</div>
                                    <small class="text-muted">{{ $request->student->username }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-primary">{{ $request->project->title }}</div>
                                    <small class="text-muted">{{ $request->project->code }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $request->supervisor_type_display }}</span>
                                </td>
                                <td>
                                    <div class="small">
                                        <div class="text-muted">
                                            <del>{{ $request->oldSupervisor->display_name ?? 'Chưa có' }}</del>
                                        </div>
                                        <div class="text-success fw-semibold">
                                            {{ $request->newSupervisor->display_name }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small>{{ $request->formatted_created_at }}</small>
                                </td>
                                <td>
                                    {!! $request->status_badge !!}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.change-requests.show', $request->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        
                                        @if($request->status === 'pending')
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="showApproveModal({{ $request->id }})" title="Phê duyệt">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning" 
                                                    onclick="showRejectModal({{ $request->id }})" title="Từ chối">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        @endif
                                        
                                        <form method="POST" action="{{ route('admin.change-requests.destroy', $request->id) }}" 
                                              style="display: inline;" onsubmit="return confirm('Chắc chắn xóa yêu cầu này?')">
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
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $changeRequests->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-folder-x text-muted" style="font-size: 4rem;"></i>
        <h5 class="mt-3 text-muted">Không có yêu cầu đổi GVHD nào</h5>
        <p class="text-muted">
            @if(request('status') || request('search'))
                Không tìm thấy yêu cầu phù hợp với bộ lọc.
                <br><a href="{{ route('admin.change-requests.index') }}" class="btn btn-outline-primary mt-2">
                    <i class="bi bi-arrow-clockwise me-1"></i>Xem tất cả yêu cầu
                </a>
            @else
                Chưa có sinh viên nào gửi yêu cầu đổi GVHD.
            @endif
        </p>
    </div>
@endif

<!-- CSRF Token -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Bulk Action Form -->
<form method="POST" action="{{ route('admin.change-requests.bulk-action') }}" id="bulkActionForm">
    @csrf
    <input type="hidden" name="action" id="bulkAction">
    <div id="selectedIds"></div>
</form>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Phê duyệt yêu cầu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="approveForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="bi bi-info-circle me-2"></i>
                        Bạn có chắc muốn phê duyệt yêu cầu này? Hệ thống sẽ tự động cập nhật GVHD cho dự án.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ghi chú phê duyệt (tùy chọn)</label>
                        <textarea class="form-control" name="admin_response" rows="3" 
                                  placeholder="Nhập ghi chú về quyết định phê duyệt..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Phê duyệt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Từ chối yêu cầu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Vui lòng nhập lý do từ chối để sinh viên có thể hiểu và cải thiện.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Lý do từ chối <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="admin_response" rows="4" 
                                  placeholder="Nhập lý do từ chối yêu cầu..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-x-circle me-1"></i>Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showApproveModal(requestId) {
    const form = document.getElementById('approveForm');
    form.action = `/admin/change-requests/${requestId}/approve`;
    
    const modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}

function showRejectModal(requestId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/change-requests/${requestId}/reject`;
    
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    modal.show();
}

function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.request-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Vui lòng chọn ít nhất một yêu cầu!');
        return;
    }
    
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    // Set action and IDs
    document.getElementById('bulkAction').value = action;
    
    const selectedIdsDiv = document.getElementById('selectedIds');
    selectedIdsDiv.innerHTML = '';
    ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'request_ids[]';
        input.value = id;
        selectedIdsDiv.appendChild(input);
    });
    
    // Add bulk response if needed
    let bulkResponse = '';
    if (action === 'approve' || action === 'reject') {
        bulkResponse = prompt(`Nhập ghi chú cho việc ${action === 'approve' ? 'phê duyệt' : 'từ chối'} ${ids.length} yêu cầu:`);
        if (bulkResponse !== null) {
            const responseInput = document.createElement('input');
            responseInput.type = 'hidden';
            responseInput.name = 'bulk_response';
            responseInput.value = bulkResponse;
            selectedIdsDiv.appendChild(responseInput);
        } else {
            return; // User cancelled
        }
    }
    
    if (action === 'delete' && !confirm(`Chắc chắn xóa ${ids.length} yêu cầu được chọn?`)) {
        return;
    }
    
    document.getElementById('bulkActionForm').submit();
}

// Checkbox handling
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.request-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateActionButtons();
});

document.querySelectorAll('.request-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateActionButtons);
});

function updateActionButtons() {
    const checkedBoxes = document.querySelectorAll('.request-checkbox:checked');
    const hasSelection = checkedBoxes.length > 0;
    
    document.getElementById('approveBtn').disabled = !hasSelection;
    document.getElementById('rejectBtn').disabled = !hasSelection;
    document.getElementById('deleteBtn').disabled = !hasSelection;
}
</script>

@endsection
