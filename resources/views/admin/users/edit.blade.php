@extends('layouts.admin_dashboard')

@section('page-title', 'Chỉnh sửa người dùng - Admin')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
    .edit-user-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.1);
    }

    .edit-user-header {
        background: linear-gradient(135deg, #ffc107 0%, #ff8f00 100%);
        border-radius: 20px 20px 0 0;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .edit-user-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20px;
        width: 100px;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(15deg);
    }

    .form-floating > label {
        color: #6c757d;
        font-weight: 600;
    }

    .form-floating > .form-control:focus ~ label {
        color: #ffc107;
    }

    .form-floating > .form-control:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }

    .btn-update-user {
        background: linear-gradient(135deg, #ffc107 0%, #ff8f00 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
        color: #212529;
    }

    .btn-update-user:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 193, 7, 0.3);
        background: linear-gradient(135deg, #ff8f00 0%, #e65100 100%);
        color: white;
    }

    .role-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .role-card:hover {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.05);
    }

    .role-card.selected {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.1);
    }

    .role-card input[type="radio"] {
        display: none;
    }

    .role-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="display-6 fw-bold" style="color: #dc3545;">
            <i class="bi bi-pencil-square me-3"></i>CHỈNH SỬA NGƯỜI DÙNG
        </h1>
        <p class="lead text-muted">Cập nhật thông tin tài khoản trong hệ thống</p>
    </div>
    <div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card edit-user-card">
            <div class="edit-user-header">
                <h3 class="mb-0">
                    <i class="bi bi-person-gear me-2"></i>
                    Cập nhật thông tin: {{ $user->username }}
                </h3>
                <p class="mb-0 mt-2 opacity-75">Chỉnh sửa thông tin tài khoản đã tồn tại</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}" id="editUserForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="{{ old('username', $user->username) }}" placeholder="Tên đăng nhập" required
                                       pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50">
                                <label for="username">Tên đăng nhập *</label>
                                <div class="form-text">Chỉ chứa chữ cái, số và dấu gạch dưới</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email', $user->email) }}" placeholder="Email" required>
                                <label for="email">Email *</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Mật khẩu mới" minlength="6">
                                <label for="password">Mật khẩu mới (để trống nếu không đổi)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_confirmation" 
                                       name="password_confirmation" placeholder="Xác nhận mật khẩu">
                                <label for="password_confirmation">Xác nhận mật khẩu</label>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="display_name" name="display_name" 
                                       value="{{ old('display_name', $user->display_name) }}" placeholder="Tên hiển thị">
                                <label for="display_name">Tên hiển thị</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', $user->phone) }}" placeholder="Số điện thoại">
                                <label for="phone">Số điện thoại</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="department" name="department" 
                                   value="{{ old('department', $user->department) }}" placeholder="Khoa/Phòng ban">
                            <label for="department">Khoa/Phòng ban</label>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-warning mb-3">Vai trò hiện tại *</label>
                        <div class="row g-3">
                            @foreach($roles as $role)
                                @php
                                    $roleIcons = [
                                        'student' => '👨‍🎓',
                                        'lecturer' => '👨‍🏫', 
                                        'admin' => '👑'
                                    ];
                                    $roleColors = [
                                        'student' => '#007bff',
                                        'lecturer' => '#28a745',
                                        'admin' => '#dc3545'
                                    ];
                                    $roleDescriptions = [
                                        'student' => 'Sinh viên thực hiện đồ án',
                                        'lecturer' => 'Giảng viên hướng dẫn',
                                        'admin' => 'Quản trị viên hệ thống'
                                    ];
                                    
                                    $isCurrentRole = $user->roles->contains('name', $role->name);
                                @endphp
                                <div class="col-md-4">
                                    <label class="role-card {{ $isCurrentRole ? 'selected' : '' }}" for="role_{{ $role->name }}">
                                        <input type="radio" name="role" value="{{ $role->name }}" 
                                               id="role_{{ $role->name }}" 
                                               {{ old('role', $user->roles->first()?->name) == $role->name ? 'checked' : '' }}
                                               onchange="selectRole('{{ $role->name }}')">
                                        <span class="role-icon" style="color: {{ $roleColors[$role->name] }}">
                                            {{ $roleIcons[$role->name] }}
                                        </span>
                                        <h6 class="fw-bold" style="color: {{ $roleColors[$role->name] }}">
                                            {{ ucfirst($role->name) }}
                                        </h6>
                                        <p class="small text-muted mb-0">
                                            {{ $roleDescriptions[$role->name] }}
                                        </p>
                                        @if($isCurrentRole)
                                            <div class="badge bg-warning text-dark mt-2">Vai trò hiện tại</div>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-info">
                                <i class="bi bi-eye me-2"></i>Xem chi tiết
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Hủy thay đổi
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="bi bi-arrow-clockwise me-2"></i>Khôi phục
                            </button>
                            <button type="submit" class="btn btn-update-user">
                                <i class="bi bi-check-lg me-2"></i>Cập nhật người dùng
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Current User Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-person-circle me-2"></i>Thông tin hiện tại
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>ID:</strong> #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
                </div>
                <div class="mb-2">
                    <strong>Tên đăng nhập:</strong> {{ $user->username }}
                </div>
                <div class="mb-2">
                    <strong>Email:</strong> {{ $user->email }}
                </div>
                <div class="mb-2">
                    <strong>Vai trò:</strong> 
                    @if($user->roles->count() > 0)
                        <span class="badge bg-primary">{{ ucfirst($user->roles->first()->name) }}</span>
                    @else
                        <span class="badge bg-secondary">Chưa có</span>
                    @endif
                </div>
                <div class="mb-2">
                    <strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}
                </div>
                <div>
                    <strong>Cập nhật cuối:</strong> {{ $user->updated_at->diffForHumans() }}
                </div>
            </div>
        </div>

        <!-- Edit Guidelines -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h6 class="card-title mb-0">
                    <i class="bi bi-lightbulb me-2"></i>Hướng dẫn chỉnh sửa
                </h6>
            </div>
            <div class="card-body">
                <h6 class="text-warning">✏️ Thay đổi được:</h6>
                <ul class="small">
                    <li>Tên đăng nhập (phải duy nhất)</li>
                    <li>Email (phải duy nhất)</li>
                    <li>Mật khẩu (để trống nếu không đổi)</li>
                    <li>Thông tin cá nhân</li>
                    <li>Vai trò trong hệ thống</li>
                </ul>
                
                <h6 class="text-danger mt-3">⚠️ Lưu ý quan trọng:</h6>
                <ul class="small">
                    <li>Thay đổi vai trò sẽ ảnh hưởng quyền truy cập</li>
                    <li>Người dùng sẽ nhận thông báo khi thay đổi</li>
                    <li>Không thể hoàn tác sau khi lưu</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRole(roleName) {
        // Remove selected class from all cards
        document.querySelectorAll('.role-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Add selected class to clicked card
        document.querySelector(`label[for="role_${roleName}"]`).classList.add('selected');
    }

    // Initialize selected role if exists
    document.addEventListener('DOMContentLoaded', function() {
        const selectedRole = document.querySelector('input[name="role"]:checked');
        if (selectedRole) {
            selectRole(selectedRole.value);
        }
    });

    // Form validation
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const role = document.querySelector('input[name="role"]:checked');
        
        if (password && password !== passwordConfirm) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return false;
        }
        
        if (!role) {
            e.preventDefault();
            alert('Vui lòng chọn vai trò cho người dùng!');
            return false;
        }
        
        if (confirm('Bạn có chắc muốn cập nhật thông tin người dùng này?')) {
            return true;
        } else {
            e.preventDefault();
            return false;
        }
    });
</script>

@endsection
