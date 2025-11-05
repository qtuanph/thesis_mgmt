@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Người dùng')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
.page-header {
    background: #fef2f2;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    border: 2px solid #fecaca;
    border-left: 4px solid #dc2626;
}

.page-header h1 {
    color: #1e293b;
    font-weight: 600;
    margin: 0;
    font-size: 1.5rem;
}

.breadcrumb-text {
    color: #64748b;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.card-clean {
    border: 2px solid #fecaca;
    border-radius: 8px;
    background: white;
    box-shadow: 0 1px 3px rgba(220, 38, 38, 0.08);
}

.card-header-clean {
    background: #fef2f2;
    border-bottom: 2px solid #fecaca;
    padding: 1rem 1.25rem;
}

.section-title {
    color: #991b1b;
    font-weight: 600;
    font-size: 0.95rem;
    margin: 0;
}

.badge-simple {
    background: #fef2f2;
    color: #991b1b;
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.813rem;
    border: 2px solid #fecaca;
}

.badge-active {
    background: #dcfce7;
    color: #166534;
    border-color: #bbf7d0;
}

.badge-inactive {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fecaca;
}

.btn-primary-clean {
    background: #dc2626;
    border: none;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
}

.btn-primary-clean:hover {
    background: #b91c1c;
    color: white;
}

.btn-secondary-clean {
    background: white;
    border: 2px solid #fecaca;
    color: #dc2626;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
}

.btn-secondary-clean:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #dc2626;
}

.btn-danger-clean {
    background: white;
    border: 2px solid #fecaca;
    color: #dc2626;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
}

.btn-danger-clean:hover {
    background: #fef2f2;
    border-color: #fca5a5;
}

.table-clean thead th {
    background: #fef2f2;
    border-bottom: 2px solid #fecaca;
    color: #991b1b;
    font-weight: 600;
    font-size: 0.875rem;
}

.table-clean td, .table-clean th {
    vertical-align: middle;
    border-top: 1px solid #fee2e2;
    padding: 1rem 0.75rem;
}

.table-clean tbody tr:hover {
    background: #fff7f7;
}

/* Prevent action buttons from wrapping and keep column tight */
.table-clean td.actions, .table-clean th.actions {
    white-space: nowrap;
    width: 1%;
}

.filter-hint {
    color: #64748b;
    font-size: 0.875rem;
}

.bulk-bar {
    background: #fef2f2;
    border-bottom: 2px solid #fecaca;
}

.alert-success {
    background: #f0fdf4;
    border: 2px solid #bbf7d0;
    color: #166534;
    border-radius: 8px;
}

.alert-warning {
    background: #fffbeb;
    border: 2px solid #fde68a;
    color: #92400e;
    border-radius: 8px;
}

.form-control, .form-select {
    border: 2px solid #fecaca;
    border-radius: 6px;
    font-size: 0.875rem;
}

.form-control:focus, .form-select:focus {
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.form-label {
    font-size: 0.875rem;
    color: #475569;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background: #dc2626;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
}

.pagination {
    font-size: 0.875rem;
    margin: 0;
}

.page-link {
    color: #dc2626;
    border: 1px solid #fecaca;
    padding: 0.375rem 0.75rem;
}

.page-link:hover {
    background: #fef2f2;
    color: #b91c1c;
    border-color: #fca5a5;
}

.page-item.active .page-link {
    background: #dc2626;
    border-color: #dc2626;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.75rem;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.stat-item {
    background: #fef2f2;
    border: 2px solid #fecaca;
    border-radius: 6px;
    padding: 0.75rem;
    text-align: center;
}

.stat-label {
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 500;
}

.stat-value {
    font-size: 1.25rem;
    color: #991b1b;
    font-weight: 600;
}
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Quản lý người dùng</h1>
            <div class="breadcrumb-text">Quản trị / Người dùng</div>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary-clean">Tạo người dùng</a>
    </div>
    <div class="stats-grid mt-3 pt-3" style="border-top: 2px solid #fecaca;">
        <div class="stat-item">
            <div class="stat-label">Tổng</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Sinh viên</div>
            <div class="stat-value">{{ $stats['students'] }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Giảng viên</div>
            <div class="stat-value">{{ $stats['lecturers'] }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Admin</div>
            <div class="stat-value">{{ $stats['admins'] }}</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        {!! nl2br(e(session('success'))) !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
        {!! nl2br(e(session('warning'))) !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filters & Actions -->
<div class="card-clean mb-3">
    <div class="card-header-clean">
        <div class="section-title">Lọc và tìm kiếm</div>
    </div>
    <div class="card-body p-3">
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
            <div class="col-md-3">
                <label class="form-label">Trạng thái</label>
                <select name="active" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="1" {{ request('active')==='1' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="0" {{ request('active')==='0' ? 'selected' : '' }}>Đã khóa</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       value="{{ request('search') }}" 
                       placeholder="Tên, email, số điện thoại...">
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-clean flex-fill">Tìm</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">Xóa</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card-clean">
    <div class="card-body p-0">
        <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom: 2px solid #fecaca;">
            <div class="filter-hint">{{ $users->total() }} kết quả</div>
            <button type="button" class="btn btn-secondary-clean btn-sm" onclick="toggleBulkActions()" id="bulkToggleBtn">Chọn nhiều</button>
        </div>
        @if($users->count() > 0)
            <!-- Bulk Actions Bar -->
            <div id="bulkActionsBar" class="p-3 bulk-bar" style="display: none;">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="filter-hint">
                        <span id="selectedCount">0</span> người dùng được chọn
                    </div>
                    <div class="d-flex gap-2">
                        <form id="bulkLockForm" method="POST" action="{{ route('admin.users.bulk-set-active') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="active" value="0">
                        </form>
                        <form id="bulkUnlockForm" method="POST" action="{{ route('admin.users.bulk-set-active') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="active" value="1">
                        </form>
                        <button type="button" class="btn btn-secondary-clean btn-sm" onclick="submitBulkActive(0)">Khóa</button>
                        <button type="button" class="btn btn-primary-clean btn-sm" onclick="submitBulkActive(1)">Mở khóa</button>
                        <form id="bulkDeleteForm" method="POST" action="{{ route('admin.users.bulk-destroy') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger-clean btn-sm" onclick="return confirm('Bạn có chắc muốn xóa những người dùng đã chọn?')">Xóa</button>
                        </form>
                        <button type="button" class="btn btn-secondary-clean btn-sm" onclick="clearSelection()">Bỏ chọn</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" style="display: none;">
                                <span id="selectAllLabel">#</span>
                            </th>
                            <th>Người dùng</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Liên hệ</th>
                            <th>Ngày tạo</th>
                            <th class="actions">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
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
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold" style="color: #1e293b;">{{ $user->display_name ?? $user->username }}</div>
                                            <small class="text-muted">{{ '@' . $user->username }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->roles && $user->roles->count() > 0)
                                        @foreach($user->roles as $role)
                                            <span class="badge-simple me-1">{{ ucfirst($role->name) }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge-simple">Chưa có</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-simple {{ $user->active ? 'badge-active' : 'badge-inactive' }}">
                                        {{ $user->active ? 'Hoạt động' : 'Đã khóa' }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">
                                        @if($user->email)
                                            <div class="text-muted">{{ $user->email }}</div>
                                        @endif
                                        @if($user->phone)
                                            <div class="text-muted">{{ $user->phone }}</div>
                                        @endif
                                        @if(!$user->email && !$user->phone)
                                            <span class="text-muted">Chưa cập nhật</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">
                                        <div>{{ $user->created_at->format('d/m/Y') }}</div>
                                        <div class="text-muted">{{ $user->created_at->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td class="actions">
                                    <div class="d-flex flex-nowrap gap-1">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary-clean btn-sm">Xem</a>
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-secondary-clean btn-sm">Sửa</a>
                                        @if($user->id !== auth()->id())
                                            @if($user->active)
                                                <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-secondary-clean btn-sm" onclick="return confirm('Khóa tài khoản {{ e($user->username) }}?')">Khóa</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.activate', $user->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary-clean btn-sm">Mở</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-clean btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng {{ e($user->username) }}?')">Xóa</button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary-clean btn-sm" disabled>—</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="p-3 d-flex justify-content-between align-items-center" style="border-top: 2px solid #fecaca;">
                <div class="filter-hint">
                    Hiển thị {{ $users->firstItem() }} - {{ $users->lastItem() }} trong tổng số {{ $users->total() }} người dùng
                </div>
                <div>
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="text-muted mb-2" style="font-size: 1rem;">Không tìm thấy người dùng nào</div>
                <div class="filter-hint mb-3">
                    @if(request('search') || request('role'))
                        Thử thay đổi bộ lọc để tìm thấy kết quả phù hợp
                    @else
                        Chưa có người dùng nào trong hệ thống
                    @endif
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    @if(request('search') || request('role'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean btn-sm">Xóa bộ lọc</a>
                    @endif
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary-clean btn-sm">Tạo người dùng mới</a>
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
        bulkToggleBtn.textContent = 'Hủy chọn';
        
        selectAll.style.display = 'inline-block';
        selectAllLabel.style.display = 'none';
        
        checkboxes.forEach(cb => cb.style.display = 'inline-block');
        rowNumbers.forEach(rn => rn.style.display = 'none');
    } else {
        bulkActionsBar.style.display = 'none';
        bulkToggleBtn.textContent = 'Chọn nhiều';
        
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
    
    const forms = [
        document.getElementById('bulkDeleteForm'),
        document.getElementById('bulkLockForm'),
        document.getElementById('bulkUnlockForm')
    ];
    forms.forEach(form => {
        if (!form) return;
        const existingInputs = form.querySelectorAll('input[name="user_ids[]"]');
        existingInputs.forEach(input => input.remove());
        checkboxes.forEach(checkbox => {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'user_ids[]';
            hiddenInput.value = checkbox.value;
            form.appendChild(hiddenInput);
        });
    });
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    const selectAll = document.getElementById('selectAll');
    
    checkboxes.forEach(checkbox => checkbox.checked = false);
    selectAll.checked = false;
    updateSelectedCount();
}

function submitBulkActive(active) {
    const form = active ? document.getElementById('bulkUnlockForm') : document.getElementById('bulkLockForm');
    if (!form) return;
    form.submit();
}
</script>

@endsection