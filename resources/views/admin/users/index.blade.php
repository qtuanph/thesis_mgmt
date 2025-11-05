@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Người dùng')
@section('nav-users-list', 'active')

@section('dashboard-content')


<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Quản lý người dùng</h1>
            <div class="breadcrumb-text">Quản trị / Người dùng</div>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary-clean">Tạo người dùng</a>
    </div>
    <div class="mt-3 pt-3 border-top-soft">
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                    <div class="fs-075 text-muted-600">Tổng</div>
                    <div class="fw-semibold text-danger">{{ $stats['total'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                    <div class="fs-075 text-muted-600">Sinh viên</div>
                    <div class="fw-semibold text-danger">{{ $stats['students'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                    <div class="fs-075 text-muted-600">Giảng viên</div>
                    <div class="fw-semibold text-danger">{{ $stats['lecturers'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                    <div class="fs-075 text-muted-600">Admin</div>
                    <div class="fw-semibold text-danger">{{ $stats['admins'] }}</div>
                </div>
            </div>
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
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom-soft">
            <div class="text-muted fs-0875">{{ $users->total() }} kết quả</div>
            <button type="button" class="btn btn-secondary-clean btn-sm" onclick="toggleBulkActions()" id="bulkToggleBtn">Chọn nhiều</button>
        </div>
        @if($users->count() > 0)
            <!-- Bulk Actions Bar -->
            <div id="bulkActionsBar" class="p-3 bg-body-tertiary border-bottom-soft d-none">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted fs-0875">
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
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="d-none">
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
                                           class="user-checkbox d-none" onchange="updateSelectedCount()">
                                    <span class="row-number">{{ $startNumber + $index + 1 }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-40 bg-brand rounded-2 d-flex align-items-center justify-content-center text-white fw-semibold fs-0875">
                                            {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $user->display_name ?? $user->username }}</div>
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
                                    <div class="fs-0875">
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
                                    <div class="fs-0875">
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
            <div class="p-3 d-flex justify-content-between align-items-center border-top-soft">
                <div class="text-muted fs-0875">
                    Hiển thị {{ $users->firstItem() }} - {{ $users->lastItem() }} trong tổng số {{ $users->total() }} người dùng
                </div>
                <div>
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="text-muted mb-2">Không tìm thấy người dùng nào</div>
                <div class="text-muted fs-0875 mb-3">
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
        bulkActionsBar.classList.remove('d-none');
        bulkToggleBtn.textContent = 'Hủy chọn';
        
        selectAll.classList.remove('d-none');
        selectAllLabel.style.display = 'none';
        
        checkboxes.forEach(cb => cb.classList.remove('d-none'));
        rowNumbers.forEach(rn => rn.classList.add('d-none'));
    } else {
        bulkActionsBar.classList.add('d-none');
        bulkToggleBtn.textContent = 'Chọn nhiều';
        
        selectAll.classList.add('d-none');
        selectAllLabel.style.display = 'inline';
        
        checkboxes.forEach(cb => {
            cb.classList.add('d-none');
            cb.checked = false;
        });
        rowNumbers.forEach(rn => rn.classList.remove('d-none'));
        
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