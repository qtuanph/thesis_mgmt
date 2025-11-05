@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết người dùng')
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

.user-avatar {
    width: 64px;
    height: 64px;
    background: #dc2626;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    font-weight: 600;
}

.info-row {
    padding: 0.875rem 0;
    border-bottom: 2px solid #fee2e2;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    font-size: 0.813rem;
    color: #64748b;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.info-value {
    font-size: 0.938rem;
    color: #1e293b;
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

.badge-verified {
    background: #dcfce7;
    color: #166534;
    border-color: #bbf7d0;
}

.badge-unverified {
    background: #fef3c7;
    color: #92400e;
    border-color: #fde68a;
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

.status-item {
    background: #fef2f2;
    padding: 1rem;
    border-radius: 6px;
    border: 2px solid #fecaca;
}

.status-label {
    font-size: 0.75rem;
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.alert-clean {
    border-radius: 6px;
    border: 2px solid;
    padding: 0.75rem 1rem;
}

.alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #166534;
}

.alert-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #991b1b;
}

.modal-header-clean {
    background: #fef2f2;
    border-bottom: 2px solid #fecaca;
    padding: 1rem 1.25rem;
}

.modal-title {
    color: #1e293b;
    font-weight: 600;
    font-size: 1rem;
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
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Chi tiết người dùng</h1>
            <div class="breadcrumb-text">
                Quản lý người dùng / Chi tiết
            </div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">
            Quay lại
        </a>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

@if(session('success'))
    <div class="alert alert-success alert-clean mb-3" role="alert">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-clean mb-3" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
        <!-- User Profile Card -->
        <div class="card-clean mb-3">
            <div class="card-header-clean">
                <div class="section-title">Thông tin cá nhân</div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex gap-3 mb-4 pb-4" style="border-bottom: 2px solid #fee2e2;">
                    <div class="user-avatar">
                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <h3 class="mb-1" style="color: #1e293b; font-weight: 600; font-size: 1.25rem;">
                            {{ $user->display_name ?? $user->username }}
                        </h3>
                        <p class="text-muted mb-2" style="font-size: 0.875rem;">@{{ $user->username }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($user->roles as $role)
                                <span class="badge-simple">{{ ucfirst($role->name) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $user->email ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Số điện thoại</div>
                            <div class="info-value">{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Khoa/Phòng ban</div>
                            <div class="info-value">{{ $user->department ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Mã tài khoản</div>
                            <div class="info-value">#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Ngày tạo</div>
                            <div class="info-value">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="info-label">Cập nhật cuối</div>
                            <div class="info-value">{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="card-clean mb-3">
            <div class="card-header-clean">
                <div class="section-title">Thao tác</div>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary-clean">
                        Chỉnh sửa
                    </a>
                    @if($user->id !== auth()->id())
                        <button type="button" class="btn btn-secondary-clean" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                            Reset mật khẩu
                        </button>
                        <button type="button" class="btn btn-danger-clean" data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                            Xóa tài khoản
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Permissions Card -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title">Phân quyền</div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="info-label mb-2">Vai trò hiện tại</div>
                        @if($user->roles->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($user->roles as $role)
                                    <span class="badge-simple">{{ ucfirst($role->name) }}</span>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted" style="font-size: 0.875rem;">Chưa được phân quyền</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="newRole" class="form-label">Thay đổi vai trò</label>
                        <div class="d-flex gap-2">
                            <select class="form-select" id="newRole" name="role">
                                <option value="">-- Chọn vai trò --</option>
                                @foreach($availableRoles as $role)
                                    <option value="{{ $role->name }}" {{ $user->roles->contains('name', $role->name) ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-primary-clean" onclick="updateUserRole()" style="white-space: nowrap;">
                                Cập nhật
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title">Trạng thái tài khoản</div>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    <div class="status-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="status-label">Trạng thái</div>
                            <span class="badge-simple {{ $user->active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $user->active ? 'Hoạt động' : 'Đã khóa' }}
                            </span>
                        </div>
                    </div>

                    <div class="status-item">
                        <div class="status-label mb-2">Đăng nhập cuối</div>
                        <div style="font-size: 0.875rem; color: #475569;">
                            {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Chưa rõ' }}
                        </div>
                    </div>

                    <div class="status-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="status-label">Email</div>
                            <span class="badge-simple {{ $user->email_verified_at ? 'badge-verified' : 'badge-unverified' }}">
                                {{ $user->email_verified_at ? 'Đã xác thực' : 'Chưa xác thực' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border: 2px solid #fecaca; border-radius: 8px;">
            <div class="modal-header modal-header-clean">
                <h6 class="modal-title">Reset mật khẩu</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.reset-password', $user->id) }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Mật khẩu mới</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6" placeholder="Nhập mật khẩu mới">
                    </div>
                    <div class="mb-0">
                        <label for="new_password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required placeholder="Nhập lại mật khẩu">
                    </div>
                </div>
                <div class="modal-footer" style="background: #fef2f2; border-top: 2px solid #fecaca;">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary-clean">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border: 2px solid #fecaca; border-radius: 8px;">
            <div class="modal-header modal-header-clean">
                <h6 class="modal-title">Xóa người dùng</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0" style="color: #475569;">Bạn có chắc chắn muốn xóa người dùng <strong style="color: #1e293b;">{{ $user->username }}</strong>? Hành động này không thể hoàn tác.</p>
            </div>
            <div class="modal-footer" style="background: #fef2f2; border-top: 2px solid #fecaca;">
                <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-clean">Xóa</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updateUserRole() {
    const newRole = document.getElementById('newRole').value;
    if (!newRole) return alert('Vui lòng chọn vai trò mới');
    
    fetch(`{{ route('admin.users.update-role', $user->id) }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ role: newRole })
    })
    .then(r => r.json())
    .then(d => { 
        if (d.success) {
            alert('Cập nhật vai trò thành công');
            location.reload();
        } else {
            alert(d.message || 'Không cập nhật được');
        }
    })
    .catch(e => alert('Lỗi: ' + e.message));
}
</script>

@endsection