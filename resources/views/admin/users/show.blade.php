@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết người dùng')
@section('nav-users-list', 'active')

@section('dashboard-content')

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
                <div class="d-flex gap-3 mb-4 pb-4 border-bottom-soft">
                    <div class="avatar-64 bg-brand rounded-2 d-flex align-items-center justify-content-center text-white fw-semibold">
                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <h3 class="mb-1 fw-semibold">
                            {{ $user->display_name ?? $user->username }}
                        </h3>
                        <p class="text-muted mb-2 fs-0875">&#64;{{ $user->username }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($user->roles as $role)
                                <span class="badge-simple">{{ ucfirst($role->name) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Email</div>
                            <div>{{ $user->email ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Số điện thoại</div>
                            <div>{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Khoa/Phòng ban</div>
                            <div>{{ $user->department ?? 'Chưa cập nhật' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Mã tài khoản</div>
                            <div>#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Ngày tạo</div>
                            <div>{{ $user->created_at->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="py-2 border-bottom-soft">
                            <div class="form-label mb-1">Cập nhật cuối</div>
                            <div>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}</div>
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
                            <div class="text-muted fs-0875">Chưa được phân quyền</div>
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
                            <button type="button" class="btn btn-primary-clean text-nowrap" onclick="updateUserRole()">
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
                        <div class="fs-0875 text-muted-600">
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
<div class="modal fade modal-accent" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary-clean">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade modal-accent" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Xóa người dùng</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0 text-muted-600">Bạn có chắc chắn muốn xóa người dùng <strong>{{ $user->username }}</strong>? Hành động này không thể hoàn tác.</p>
            </div>
            <div class="modal-footer">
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