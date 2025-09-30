@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Người dùng - Admin')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
    /* Fix Bootstrap 5.3.8 pagination size issues */
    .pagination {
        font-size: 0.875rem !important;
        --bs-pagination-padding-x: 0.5rem;
        --bs-pagination-padding-y: 0.25rem;
    }
    
    .pagination .page-link {
        font-size: 0.875rem !important;
        padding: 0.25rem 0.5rem !important;
        line-height: 1.25;
    }
    
    .pagination .page-item:first-child .page-link {
        border-radius: 0.375rem 0 0 0.375rem;
    }
    
    .pagination .page-item:last-child .page-link {
        border-radius: 0 0.375rem 0.375rem 0;
    }
    
    .btn-close {
        font-size: 0.75rem !important;
        width: 0.75em;
        height: 0.75em;
    }
    
    /* Ensure consistent table row height */
    .table td {
        vertical-align: middle;
        padding: 0.75rem 0.5rem;
    }
    
    /* Fix badge spacing */
    .badge {
        font-size: 0.75rem;
    }
</style>

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-people-fill me-3"></i>QUẢN LÝ NGƯỜI DÙNG
    </h1>
    <p class="lead text-muted">Tạo, chỉnh sửa và quản lý tài khoản người dùng trong hệ thống</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{!! nl2br(e(session('success'))) !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>{!! nl2br(e(session('warning'))) !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-people text-primary fs-1"></i>
                <h4 class="mt-2">{{ $stats['total'] }}</h4>
                <small class="text-muted">Tổng người dùng</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-person-badge text-info fs-1"></i>
                <h4 class="mt-2">{{ $stats['students'] }}</h4>
                <small class="text-muted">Sinh viên</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-person-workspace text-success fs-1"></i>
                <h4 class="mt-2">{{ $stats['lecturers'] }}</h4>
                <small class="text-muted">Giảng viên</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body">
                <i class="bi bi-shield-check text-danger fs-1"></i>
                <h4 class="mt-2">{{ $stats['admins'] }}</h4>
                <small class="text-muted">Quản trị viên</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters & Actions -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-danger text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-funnel me-2"></i>Lọc và tìm kiếm
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select">
                    <option value="">Tất cả vai trò</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm theo tên đăng nhập, email, số điện thoại...">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-outline-danger flex-fill">
                        <i class="bi bi-search"></i> Tìm
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-table me-2"></i>Danh sách người dùng ({{ $users->total() }} kết quả)
        </h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-light btn-sm" onclick="toggleBulkActions()" id="bulkToggleBtn">
                <i class="bi bi-check-square me-1"></i>Chọn nhiều
            </button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tạo người dùng
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        @if($users->count() > 0)
            <!-- Bulk Actions Bar -->
            <div id="bulkActionsBar" class="bg-light p-3 border-bottom" style="display: none;">
                <form id="bulkDeleteForm" method="POST" action="{{ route('admin.users.bulk-destroy') }}">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span id="selectedCount">0</span> người dùng được chọn
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Bạn có chắc muốn xóa những người dùng đã chọn?')">
                                <i class="bi bi-trash me-1"></i>Xóa đã chọn
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearSelection()">
                                <i class="bi bi-x me-1"></i>Bỏ chọn
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" style="display: none;">
                                <span id="selectAllLabel">#</span>
                            </th>
                            <th>Người dùng</th>
                            <th>Vai trò</th>
                            <th>Liên hệ</th>
                            <th>Ngày tạo</th>
                            <th width="15%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Calculate correct row number based on current page
                            $currentPage = $users->currentPage();
                            $perPage = $users->perPage();
                            $startNumber = ($currentPage - 1) * $perPage;
                        @endphp
                        
                        @foreach($users as $index => $user)
                            <tr>
                                <td>
                                    <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" 
                                           class="user-checkbox" onchange="updateSelectedCount()" style="display: none;">
                                    <span class="row-number">{{ $startNumber + $index + 1 }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3" 
                                             style="width: 40px; height: 40px; font-size: 14px;">
                                            {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $user->display_name ?? $user->username }}</div>
                                            <small class="text-muted">{{ '@' . $user->username }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->roles && $user->roles->count() > 0)
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'lecturer' ? 'success' : 'info') }} me-1">
                                                {{ ucfirst($role->name) }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-secondary">Chưa có</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        @if($user->email)
                                            <div><i class="bi bi-envelope me-1 text-muted"></i>{{ $user->email }}</div>
                                        @endif
                                        @if($user->phone)
                                            <div><i class="bi bi-telephone me-1 text-muted"></i>{{ $user->phone }}</div>
                                        @endif
                                        @if(!$user->email && !$user->phone)
                                            <span class="text-muted">Chưa cập nhật</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="small">
                                        {{ $user->created_at->format('d/m/Y') }}
                                        <div class="text-muted">{{ $user->created_at->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 align-items-center">
                                        <a href="{{ route('admin.users.show', $user->id) }}" 
                                           class="btn btn-outline-info btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                                           class="btn btn-outline-warning btn-sm" title="Chỉnh sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        title="Xóa người dùng"
                                                        onclick="return confirm('Bạn có chắc muốn xóa người dùng {{ e($user->username) }}?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm" disabled title="Không thể xóa chính mình">
                                                <i class="bi bi-shield-check"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-3 d-flex justify-content-between align-items-center">
                <div class="small text-muted">
                    Hiển thị {{ $users->firstItem() }} - {{ $users->lastItem() }} trong tổng số {{ $users->total() }} người dùng
                </div>
                <div>
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Không tìm thấy người dùng nào</h5>
                <p class="text-muted">
                    @if(request('search') || request('role'))
                        Thử thay đổi bộ lọc để tìm thấy kết quả phù hợp
                    @else
                        Chưa có người dùng nào trong hệ thống
                    @endif
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    @if(request('search') || request('role'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i>Xóa bộ lọc
                        </a>
                    @endif
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tạo người dùng mới
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
let bulkMode = false;

function toggleBulkActions() {
    bulkMode = !bulkMode;
    const bulkActionsBar = document.getElementById('bulkActionsBar');
    const bulkToggleBtn = document.getElementById('bulkToggleBtn');
    const selectAll = document.getElementById('selectAll');
    const selectAllLabel = document.getElementById('selectAllLabel');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const rowNumbers = document.querySelectorAll('.row-number');
    
    if (bulkMode) {
        bulkActionsBar.style.display = 'block';
        bulkToggleBtn.innerHTML = '<i class="bi bi-x-lg me-1"></i>Hủy chọn';
        bulkToggleBtn.className = 'btn btn-outline-light btn-sm';
        
        selectAll.style.display = 'inline-block';
        selectAllLabel.style.display = 'none';
        
        checkboxes.forEach(cb => cb.style.display = 'inline-block');
        rowNumbers.forEach(rn => rn.style.display = 'none');
    } else {
        bulkActionsBar.style.display = 'none';
        bulkToggleBtn.innerHTML = '<i class="bi bi-check-square me-1"></i>Chọn nhiều';
        bulkToggleBtn.className = 'btn btn-light btn-sm';
        
        selectAll.style.display = 'none';
        selectAllLabel.style.display = 'inline';
        
        checkboxes.forEach(cb => {
            cb.style.display = 'none';
            cb.checked = false;
        });
        rowNumbers.forEach(rn => rn.style.display = 'inline');
        
        updateSelectedCount();
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateSelectedCount();
}

function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    const selectedCount = document.getElementById('selectedCount');
    selectedCount.textContent = checkboxes.length;
    
    // Update bulk delete form
    const bulkForm = document.getElementById('bulkDeleteForm');
    const existingInputs = bulkForm.querySelectorAll('input[name="user_ids[]"]');
    existingInputs.forEach(input => input.remove());
    
    checkboxes.forEach(checkbox => {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'user_ids[]';
        hiddenInput.value = checkbox.value;
        bulkForm.appendChild(hiddenInput);
    });
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const selectAll = document.getElementById('selectAll');
    
    checkboxes.forEach(checkbox => checkbox.checked = false);
    selectAll.checked = false;
    updateSelectedCount();
}
</script>

@endsection