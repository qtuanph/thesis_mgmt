@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết người dùng - Admin')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
    .user-profile-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .user-header {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        border-radius: 20px 20px 0 0;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .user-avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        margin-bottom: 1rem;
    }

    .role-management-card {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        transition: all 0.3s ease;
    }

    .role-management-card:hover {
        border-color: #dc3545;
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.1);
    }

    .role-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .role-admin { background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); }
    .role-lecturer { background: linear-gradient(135deg, #28a745 0%, #218838 100%); }
    .role-student { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); }

    .stat-card {
        border-radius: 12px;
        border: none;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .action-button {
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .password-reset-form {
        background: #fff3cd;
        border: 2px solid #ffeaa7;
        border-radius: 12px;
        padding: 1.5rem;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="display-6 fw-bold" style="color: #dc3545;">
            <i class="bi bi-person-circle me-3"></i>CHI TIẾT NGƯỜI DÙNG
        </h1>
        <p class="lead text-muted">Xem thông tin và quản lý quyền hạn</p>
    </div>
    <div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
        </a>
    </div>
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
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- User Information -->
    <div class="col-lg-8">
        <div class="card user-profile-card mb-4">
            <div class="user-header">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="user-avatar-large mx-auto">
                            {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col-md-9">
                        <h3 class="mb-2">{{ $user->display_name ?? $user->username }}</h3>
                        <p class="mb-2">@{{ $user->username }}</p>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($user->roles as $role)
                                <span class="role-badge role-{{ $role->name }} text-white">
                                    @switch($role->name)
                                        @case('admin') 👑 Admin @break
                                        @case('lecturer') 👨‍🏫 Lecturer @break
                                        @case('student') 👨‍🎓 Student @break
                                        @default {{ ucfirst($role->name) }}
                                    @endswitch
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <h6 class="text-muted fw-bold mb-3">THÔNG TIN CƠ BẢN</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted">EMAIL</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-envelope me-2 text-primary"></i>
                                {{ $user->email ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">SỐ ĐIỆN THOẠI</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-telephone me-2 text-success"></i>
                                {{ $user->phone ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">KHOA/PHÒNG BAN</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-building me-2 text-info"></i>
                                {{ $user->department ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="col-md-6">
                        <h6 class="text-muted fw-bold mb-3">THÔNG TIN TÀI KHOẢN</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted">ID TÀI KHOẢN</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-hash me-2 text-secondary"></i>
                                #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">NGÀY TẠO</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-calendar-plus me-2 text-primary"></i>
                                {{ $user->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">CẬP NHẬT CUỐI</label>
                            <div class="p-2 bg-light rounded">
                                <i class="bi bi-clock-history me-2 text-warning"></i>
                                {{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="border-top pt-3 mt-4">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary action-button">
                            <i class="bi bi-pencil me-1"></i>Chỉnh sửa
                        </a>
                        @if($user->id !== auth()->id())
                            <button type="button" class="btn btn-warning action-button" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                                <i class="bi bi-key me-1"></i>Reset mật khẩu
                            </button>
                            <button type="button" class="btn btn-danger action-button" data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                                <i class="bi bi-trash me-1"></i>Xóa người dùng
                            </button>
                        @else
                            <span class="badge bg-info align-self-center">
                                <i class="bi bi-person-check me-1"></i>Tài khoản hiện tại
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- ROLE MANAGEMENT SECTION - DI CHUYỂN TỪ DASHBOARD -->
        <div class="card role-management-card">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-shield-exclamation me-2"></i>QUẢN LÝ PHÂN QUYỀN
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-danger mb-3">Vai trò hiện tại:</h6>
                        @if($user->roles->count() > 0)
                            @foreach($user->roles as $role)
                                <div class="d-flex align-items-center mb-2">
                                    <span class="role-badge role-{{ $role->name }} text-white me-3">
                                        @switch($role->name)
                                            @case('admin') 👑 Administrator @break
                                            @case('lecturer') 👨‍🏫 Lecturer @break
                                            @case('student') 👨‍🎓 Student @break
                                            @default {{ ucfirst($role->name) }}
                                        @endswitch
                                    </span>
                                    <small class="text-muted">
                                        Từ {{ $user->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Người dùng chưa được phân quyền!
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-danger mb-3">Thay đổi vai trò:</h6>
                        <form id="roleUpdateForm">
                            @csrf
                            <div class="mb-3">
                                <select class="form-select" id="newRole" name="role">
                                    <option value="">-- Chọn vai trò mới --</option>
                                    @foreach($availableRoles as $role)
                                        <option value="{{ $role->name }}" 
                                                {{ $user->roles->contains('name', $role->name) ? 'selected' : '' }}>
                                            @switch($role->name)
                                                @case('admin') 👑 Administrator @break
                                                @case('lecturer') 👨‍🏫 Lecturer @break
                                                @case('student') 👨‍🎓 Student @break
                                                @default {{ ucfirst($role->name) }}
                                            @endswitch
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" class="btn btn-outline-danger w-100" onclick="updateUserRole()">
                                <i class="bi bi-arrow-repeat me-2"></i>Cập nhật vai trò
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Role Permissions Info -->
                <div class="mt-4 pt-3 border-top">
                    <h6 class="fw-bold text-secondary mb-3">Quyền hạn theo vai trò:</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-body text-center p-3">
                                    <div class="fs-2 mb-2">👨‍🎓</div>
                                    <h6 class="text-primary">Student</h6>
                                    <small class="text-muted">
                                        • Đăng ký đồ án<br>
                                        • Nộp bài tập<br>
                                        • Xem tiến độ
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-success">
                                <div class="card-body text-center p-3">
                                    <div class="fs-2 mb-2">👨‍🏫</div>
                                    <h6 class="text-success">Lecturer</h6>
                                    <small class="text-muted">
                                        • Hướng dẫn sinh viên<br>
                                        • Chấm bài, feedback<br>
                                        • Quản lý dự án
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-danger">
                                <div class="card-body text-center p-3">
                                    <div class="fs-2 mb-2">👑</div>
                                    <h6 class="text-danger">Admin</h6>
                                    <small class="text-muted">
                                        • Quản lý toàn hệ thống<br>
                                        • Phân quyền users<br>
                                        • Cấu hình hệ thống
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics and Quick Actions -->
    <div class="col-lg-4">
        <!-- User Statistics -->
        <div class="card stat-card border-0 shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Thống kê người dùng
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Tổng thông báo:</span>
                    <strong>{{ $userStats['total_notifications'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Chưa đọc:</span>
                    <strong class="text-warning">{{ $userStats['unread_notifications'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Dự án tham gia:</span>
                    <strong class="text-primary">{{ $userStats['total_projects'] }}</strong>
                </div>
                @if($user->hasRole('lecturer'))
                    <div class="d-flex justify-content-between">
                        <span>Dự án giám sát:</span>
                        <strong class="text-success">{{ $userStats['supervised_projects'] }}</strong>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-warning text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>Thao tác nhanh
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="sendNotification()">
                        <i class="bi bi-bell me-1"></i>Gửi thông báo
                    </button>
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="viewActivity()">
                        <i class="bi bi-activity me-1"></i>Xem hoạt động
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="exportData()">
                        <i class="bi bi-download me-1"></i>Xuất dữ liệu
                    </button>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-shield-check me-2"></i>Trạng thái tài khoản
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Trạng thái:</span>
                    <span class="badge bg-success">Active</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Đăng nhập cuối:</span>
                    <small class="text-muted">{{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Chưa rõ' }}</small>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span>Email verified:</span>
                    <span class="badge bg-{{ $user->email_verified_at ? 'success' : 'warning' }}">
                        {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="bi bi-key me-2"></i>Reset mật khẩu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.reset-password', $user->id) }}">
                @csrf
                <div class="modal-body">
                    <div class="password-reset-form">
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-bold">Mật khẩu mới:</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   required minlength="6" placeholder="Nhập mật khẩu mới">
                        </div>
                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label fw-bold">Xác nhận mật khẩu:</label>
                            <input type="password" class="form-control" id="new_password_confirmation" 
                                   name="new_password_confirmation" required placeholder="Nhập lại mật khẩu">
                        </div>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Lưu ý:</strong> Mật khẩu mới sẽ được gửi thông báo đến người dùng.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-key me-1"></i>Reset mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete User Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash me-2"></i>Xác nhận xóa người dùng
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
                </div>
                <p>Bạn có chắc chắn muốn xóa người dùng <strong>{{ $user->username }}</strong>?</p>
                <p class="text-muted small">Tất cả dữ liệu liên quan sẽ bị xóa vĩnh viễn.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Xóa người dùng
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateUserRole() {
        const newRole = document.getElementById('newRole').value;
        
        if (!newRole) {
            alert('Vui lòng chọn vai trò mới!');
            return;
        }
        
        if (confirm(`Bạn có chắc muốn thay đổi vai trò thành "${newRole}"?`)) {
            fetch(`{{ route('admin.users.update-role', $user->id) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ role: newRole })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Lỗi: ' + data.message);
                }
            })
            .catch(error => {
                alert('Có lỗi xảy ra: ' + error.message);
            });
        }
    }

    function sendNotification() {
        alert('Tính năng gửi thông báo sẽ được triển khai sau.');
    }

    function viewActivity() {
        alert('Tính năng xem hoạt động sẽ được triển khai sau.');
    }

    function exportData() {
        alert('Tính năng xuất dữ liệu sẽ được triển khai sau.');
    }
</script>

<meta name="csrf-token" content="{{ csrf_token() }}">

@endsection
